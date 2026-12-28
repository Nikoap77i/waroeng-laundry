<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupDelivery extends Model
{
    public const TYPE_PICKUP = 'pickup';
    public const TYPE_DELIVERY = 'delivery';
    public const TYPE_PICKUP_DELIVERY = 'pickup_delivery';

    public const SERVICE_TYPES = [
        self::TYPE_PICKUP,
        self::TYPE_DELIVERY,
        self::TYPE_PICKUP_DELIVERY,
    ];

    public const STATUS_PENDING = 'Pending';
    public const STATUS_SCHEDULED = 'Scheduled';
    public const STATUS_COMPLETED = 'Completed';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_SCHEDULED,
        self::STATUS_COMPLETED,
    ];

    public const SLOTS = ['pagi', 'siang', 'sore', 'malam'];

    protected $fillable = [
        'order_id',
        'service_type',
        'pickup_address',
        'delivery_address',
        'pickup_date',
        'pickup_slot',
        'delivery_date',
        'delivery_slot',
        'pickup_status',
        'delivery_status',
        'pickup_fee',
        'deliver_fee',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'pickup_date' => 'datetime',
            'delivery_date' => 'datetime',
            'pickup_fee' => 'decimal:2',
            'deliver_fee' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
