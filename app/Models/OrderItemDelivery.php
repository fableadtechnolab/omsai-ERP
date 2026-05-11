<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItemDelivery extends Model
{
    use HasFactory;

    protected $table = 'order_item_deliveries';

    protected $fillable = [
        'order_item_id',
        'delivery_date',
        'status',
        'created_by',
    ];

    protected $casts = [
        'delivery_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}