<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\Ride;
use DomainException;
use Illuminate\Support\Facades\Log;

class TripStateMachine
{
    // =========================================================================
    // PART E: 10 TRIP FINITE STATE MACHINE (FSM) STATES
    // =========================================================================
    public const STATE_PENDING_OFFER = 'PENDING_OFFER';
    public const STATE_ACCEPTED = 'ACCEPTED';
    public const STATE_ARRIVED_PICKUP = 'ARRIVED_PICKUP';
    public const STATE_IN_PROGRESS = 'IN_PROGRESS';
    public const STATE_ARRIVED_DROPOFF = 'ARRIVED_DROPOFF';
    public const STATE_PAYMENT_PENDING = 'PAYMENT_PENDING';
    public const STATE_COMPLETED = 'COMPLETED';
    public const STATE_CANCELLED_BY_USER = 'CANCELLED_BY_USER';
    public const STATE_CANCELLED_BY_DRIVER = 'CANCELLED_BY_DRIVER';
    public const STATE_EXPIRED = 'EXPIRED';

    /**
     * Allowed State Transitions Matrix.
     */
    protected const ALLOWED_TRANSITIONS = [
        self::STATE_PENDING_OFFER => [
            self::STATE_ACCEPTED,
            self::STATE_CANCELLED_BY_USER,
            self::STATE_EXPIRED,
        ],
        self::STATE_ACCEPTED => [
            self::STATE_ARRIVED_PICKUP,
            self::STATE_IN_PROGRESS, // Fallback direct start
            self::STATE_CANCELLED_BY_USER,
            self::STATE_CANCELLED_BY_DRIVER,
        ],
        self::STATE_ARRIVED_PICKUP => [
            self::STATE_IN_PROGRESS,
            self::STATE_CANCELLED_BY_USER,
            self::STATE_CANCELLED_BY_DRIVER,
        ],
        self::STATE_IN_PROGRESS => [
            self::STATE_ARRIVED_DROPOFF,
            self::STATE_PAYMENT_PENDING,
            self::STATE_COMPLETED,
        ],
        self::STATE_ARRIVED_DROPOFF => [
            self::STATE_PAYMENT_PENDING,
            self::STATE_COMPLETED,
        ],
        self::STATE_PAYMENT_PENDING => [
            self::STATE_COMPLETED,
        ],
        self::STATE_COMPLETED => [],
        self::STATE_CANCELLED_BY_USER => [],
        self::STATE_CANCELLED_BY_DRIVER => [],
        self::STATE_EXPIRED => [],
    ];

    /**
     * Normalize legacy or arbitrary state strings to standard FSM constant.
     */
    public static function normalizeState(?string $state): string
    {
        if (! $state) {
            return self::STATE_PENDING_OFFER;
        }

        $clean = strtoupper(trim(str_replace(['-', ' '], '_', $state)));

        return match ($clean) {
            'PENDING', 'SEARCHING', 'SEARCHING_DRIVERS', 'PENDING_OFFER' => self::STATE_PENDING_OFFER,
            'CONFIRMED', 'ACCEPTED' => self::STATE_ACCEPTED,
            'ARRIVED', 'ARRIVED_AT_PICKUP', 'ARRIVED_PICKUP' => self::STATE_ARRIVED_PICKUP,
            'IN_PROGRESS', 'ACTIVE', 'ONGOING' => self::STATE_IN_PROGRESS,
            'ARRIVED_DROPOFF', 'ARRIVED_AT_DROPOFF' => self::STATE_ARRIVED_DROPOFF,
            'PAYMENT_PENDING', 'PAYMENT_COLLECTION' => self::STATE_PAYMENT_PENDING,
            'COMPLETED', 'FINISHED', 'ENDED' => self::STATE_COMPLETED,
            'CANCELLED_BY_USER', 'CANCELLED' => self::STATE_CANCELLED_BY_USER,
            'CANCELLED_BY_DRIVER' => self::STATE_CANCELLED_BY_DRIVER,
            'EXPIRED', 'TIMEOUT' => self::STATE_EXPIRED,
            default => $clean,
        };
    }

    /**
     * Check if transition is valid from current state to target state.
     */
    public static function canTransition(Ride|string $currentState, string $targetState): bool
    {
        $from = $currentState instanceof Ride
            ? self::normalizeState($currentState->fsm_state ?: $currentState->status)
            : self::normalizeState($currentState);

        $to = self::normalizeState($targetState);

        // Idempotent transitions are always valid
        if ($from === $to) {
            return true;
        }

        $allowed = self::ALLOWED_TRANSITIONS[$from] ?? [];

        return in_array($to, $allowed, true);
    }

    /**
     * Execute state transition on Ride, update timestamps, cancellation fees, and persist.
     *
     * @throws DomainException
     */
    public static function transition(Ride $ride, string $targetState, array $meta = []): Ride
    {
        $normalizedTarget = self::normalizeState($targetState);
        $currentNormalized = self::normalizeState($ride->fsm_state ?: $ride->status);

        if (! self::canTransition($currentNormalized, $normalizedTarget)) {
            Log::warning("[TripFSM] Invalid state transition rejected from {$currentNormalized} to {$normalizedTarget} on Ride {$ride->id}");
            throw new DomainException("Cannot transition ride {$ride->ride_code} from state [{$currentNormalized}] to [{$normalizedTarget}].");
        }

        $ride->fsm_state = $normalizedTarget;

        // Legacy compatibility sync
        $ride->status = match ($normalizedTarget) {
            self::STATE_PENDING_OFFER => 'pending',
            self::STATE_ACCEPTED => 'accepted',
            self::STATE_ARRIVED_PICKUP => 'arrived',
            self::STATE_IN_PROGRESS => 'in_progress',
            self::STATE_ARRIVED_DROPOFF => 'arrived_dropoff',
            self::STATE_PAYMENT_PENDING => 'payment_pending',
            self::STATE_COMPLETED => 'completed',
            self::STATE_CANCELLED_BY_USER => 'cancelled',
            self::STATE_CANCELLED_BY_DRIVER => 'cancelled',
            self::STATE_EXPIRED => 'cancelled',
            default => strtolower($normalizedTarget),
        };

        // Timestamp & state specific logic
        switch ($normalizedTarget) {
            case self::STATE_ACCEPTED:
                $ride->accepted_at = now();
                if (isset($meta['driver_id'])) {
                    $ride->driver_id = $meta['driver_id'];
                }
                break;

            case self::STATE_ARRIVED_PICKUP:
                $ride->arrived_at = now();
                if (isset($meta['latitude'])) {
                    $ride->driver_lat_at_pickup = $meta['latitude'];
                }
                if (isset($meta['longitude'])) {
                    $ride->driver_lng_at_pickup = $meta['longitude'];
                }
                break;

            case self::STATE_IN_PROGRESS:
                $ride->started_at = now();
                break;

            case self::STATE_ARRIVED_DROPOFF:
                $ride->arrived_dropoff_at = now();
                break;

            case self::STATE_PAYMENT_PENDING:
                // Trip ended by driver; waiting for fare collection
                break;

            case self::STATE_COMPLETED:
                $ride->completed_at = now();
                $ride->payment_status = 'paid';
                if (isset($meta['cash_collected'])) {
                    $ride->cash_collected = (float) $meta['cash_collected'];
                }
                break;

            case self::STATE_CANCELLED_BY_USER:
                $ride->cancelled_at = now();
                $ride->cancellation_reason = $meta['reason'] ?? 'PASSENGER_CANCELLED';

                // FSM Rule: cancellation fee applied if cancelled > 2 mins (120s) after driver accepted
                $acceptedTime = $ride->accepted_at ?? ($ride->driver_id ? $ride->created_at : null);
                if ($acceptedTime && $acceptedTime->diffInSeconds(now()) > 120) {
                    $fee = (float) ($meta['cancellation_fee'] ?? 25.00);
                    $ride->cancellation_fee_credited = $fee;

                    // Credit driver's wallet
                    if ($ride->driver_id) {
                        $driver = Driver::find($ride->driver_id);
                        if ($driver && $driver->wallet) {
                            $driver->wallet->increment('balance', $fee);
                        }
                    }
                }
                break;

            case self::STATE_CANCELLED_BY_DRIVER:
                $ride->cancelled_at = now();
                $ride->cancellation_reason = $meta['reason'] ?? 'DRIVER_CANCELLED';
                break;

            case self::STATE_EXPIRED:
                $ride->cancelled_at = now();
                $ride->cancellation_reason = 'EXPIRED_NO_DRIVER_FOUND';
                break;
        }

        $ride->save();

        Log::info("[TripFSM] Ride {$ride->ride_code} transitioned to [{$normalizedTarget}]");

        return $ride;
    }

    /**
     * Get all 10 states as an array.
     */
    public static function allStates(): array
    {
        return [
            self::STATE_PENDING_OFFER,
            self::STATE_ACCEPTED,
            self::STATE_ARRIVED_PICKUP,
            self::STATE_IN_PROGRESS,
            self::STATE_ARRIVED_DROPOFF,
            self::STATE_PAYMENT_PENDING,
            self::STATE_COMPLETED,
            self::STATE_CANCELLED_BY_USER,
            self::STATE_CANCELLED_BY_DRIVER,
            self::STATE_EXPIRED,
        ];
    }
}
