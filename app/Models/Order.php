<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $connection = 'mongodb'; 
    protected $collection = 'orders';  

    const UPDATED_AT = null; // Only created_at is used

    protected $fillable = [
        'user_id',
        'total_quantity',
        'total_price',
        'status',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'total_quantity' => 'integer',
        'total_price' => 'integer',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_SHIPPED = 'shipped';
}