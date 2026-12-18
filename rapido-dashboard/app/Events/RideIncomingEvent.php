<?php

namespace App\Events;

use App\Models\Driver;
use App\Models\Ride;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RideIncomingEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Driver $driver,
        public Ride $ride,
        public array $telemetry = []
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('driver.' . $this->driver->id),
            new Channel('driver.radar'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ride.incoming';
    }

    public function broadcastWith(): array
    {
        return [
            'event' => 'ride.incoming',
            'data' => [
                'rideId' => $this->ride->id,
                'rideCode' => $this->ride->ride_code,
                'customer' => [
                    'name' => $this->ride->user->name ?? 'Passenger',
                    'phone' => $this->ride->user->phone ?? '+251912345678',
                    'rating' => 4.90,
                ],
                'pickupAddress' => $this->ride->pickup_address,
                'dropoffAddress' => $this->ride->dropoff_address,
                'distanceKm' => (float) $this->ride->distance_km,
                'estimatedFare' => (float) $this->ride->fare_amount,
                'currency' => 'ETB',
                'vehicleType' => $this->ride->vehicle_type,
                'paymentMethod' => $this->ride->payment_method ?? 'CASH',
                'expiresInSeconds' => 15,
                'acceptEndpoint' => url('/api/v1/driver/trips/' . $this->ride->id . '/accept'),
                'rejectEndpoint' => url('/api/v1/driver/trips/' . $this->ride->id . '/reject'),
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }
}

