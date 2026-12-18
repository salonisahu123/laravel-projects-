<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'message',
        'icon',
        'icon_bg',
        'icon_color',
        'link',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Scope a query to only include unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(): bool
    {
        return $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Helper to create a new notification cleanly.
     */
    public static function notify(
        string $title,
        string $message,
        string $type = 'system',
        ?string $link = null,
        ?string $icon = null,
        ?string $iconBg = null,
        ?string $iconColor = null
    ): self {
        $defaults = match ($type) {
            'ride' => [
                'icon' => 'fa-solid fa-route',
                'bg' => '#fee2e2',
                'color' => '#dc2626',
            ],
            'parcel' => [
                'icon' => 'fa-solid fa-box',
                'bg' => '#e0f2fe',
                'color' => '#0284c7',
            ],
            'driver' => [
                'icon' => 'fa-solid fa-circle-check',
                'bg' => '#dcfce7',
                'color' => '#16a34a',
            ],
            'user' => [
                'icon' => 'fa-solid fa-user-plus',
                'bg' => '#e0e7ff',
                'color' => '#4f46e5',
            ],
            'payment' => [
                'icon' => 'fa-solid fa-wallet',
                'bg' => '#fef3c7',
                'color' => '#d97706',
            ],
            'broadcast' => [
                'icon' => 'fa-solid fa-bullhorn',
                'bg' => '#fce7f3',
                'color' => '#db2777',
            ],
            'warning' => [
                'icon' => 'fa-solid fa-triangle-exclamation',
                'bg' => '#fef3c7',
                'color' => '#d97706',
            ],
            default => [
                'icon' => 'fa-solid fa-bell',
                'bg' => '#fee2e2',
                'color' => '#dc2626',
            ]
        };

        return self::create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'icon' => $icon ?? $defaults['icon'],
            'icon_bg' => $iconBg ?? $defaults['bg'],
            'icon_color' => $iconColor ?? $defaults['color'],
            'is_read' => false,
        ]);
    }
}
