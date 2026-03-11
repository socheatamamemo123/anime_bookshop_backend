<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'orders';

    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'total_quantity',
        'total_price',
        'subtotal',
        'discount_amount',
        'discount_type',
        'discount_breakdown',
        'status',
    ];

    protected $casts = [
        'user_id'          => 'string',
        'total_quantity'   => 'integer',
        'total_price'      => 'float',
        'subtotal'         => 'float',
        'discount_amount'  => 'float',
    ];

    const STATUS_PENDING    = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED  = 'completed';
    const STATUS_SHIPPED    = 'shipped';
    const STATUS_CANCELLED  = 'cancelled';

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}