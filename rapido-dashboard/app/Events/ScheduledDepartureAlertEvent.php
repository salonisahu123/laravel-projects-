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

class ScheduledDepartureAlertEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Driver $driver,
        public Ride $ride,
        public int $minutesUntilPickup = 35
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('driver.' . $this->driver->id),
            new Channel('driver.scheduled'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'scheduled.departure_alert';
    }

    public function broadcastWith(): array
    {
        return [
            'event' => 'scheduled.departure_alert',
            'data' => [
                'rideId' => $this->ride->id,
                'rideCode' => $this->ride->ride_code,
                'alertTitle' => 'Upcoming Scheduled Ride: Departure Alert',
                'alertMessage' => "Pickup scheduled in {$this->minutesUntilPickup} minutes at {$this->ride->pickup_address}. Please start heading towards pickup location.",
                'minutesUntilPickup' => $this->minutesUntilPickup,
                'scheduledPickupTime' => $this->ride->scheduled_at ? $this->ride->scheduled_at->toIso8601String() : now()->addMinutes($this->minutesUntilPickup)->toIso8601String(),
                'pickupAddress' => $this->ride->pickup_address,
                'customerName' => $this->ride->user->name ?? 'Passenger',
                'customerPhone' => $this->ride->user->phone ?? '+251912345678',
                'action' => 'NAVIGATE_TO_PICKUP',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }
}

