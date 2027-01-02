<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /**
     * @var array<string, list<string>>
     */
    public const TRANSITIONS = [
        'pending' => ['paid', 'cancelled'],
        'paid' => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped' => [],
        'cancelled' => [],
    ];

    protected $fillable = [
        'order_number',
        'user_id',
        'recipient_name',
        'phone',
        'shipping_address',
        'courier',
        'shipping_cost',
        'subtotal',
        'total_amount',
        'status',
        'tracking_number',
        'payment_reference',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'integer',
            'subtotal' => 'integer',
            'total_amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
