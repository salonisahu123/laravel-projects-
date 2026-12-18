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

class ScheduledRescheduledEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Driver $driver,
        public Ride $ride,
        public string $oldTime,
        public string $newTime,
        public ?string $reason = null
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
        return 'scheduled.rescheduled';
    }

    public function broadcastWith(): array
    {
        return [
            'event' => 'scheduled.rescheduled',
            'data' => [
                'rideId' => $this->ride->id,
                'rideCode' => $this->ride->ride_code,
                'customerName' => $this->ride->user->name ?? 'Passenger',
                'previousPickupTime' => $this->oldTime,
                'updatedPickupTime' => $this->newTime,
                'pickupAddress' => $this->ride->pickup_address,
                'dropoffAddress' => $this->ride->dropoff_address,
                'rescheduledBy' => 'Passenger',
                'reason' => $this->reason ?: 'Customer requested timing shift via mobile app',
                'timestamp' => now()->toIso8601String(),
            ],
        ];
    }
}

