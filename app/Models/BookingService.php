<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingService extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'booking_id',
        'service_id',
        'service_title',
        'pricing_type',
        'unit_price',
        'quantity',
        'persons',
        'discount',
        'total',
        'service_category',
    ];
    
    protected $casts = [
        'unit_price' => 'float',
        'discount' => 'float',
        'quantity'   => 'integer',
        'persons'    => 'integer',
        'total'      => 'float',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function scopeOthers($query)
    {
        return $query->where('service_category', 'other');
    }

    public function scopeDrinkAndWater($query)
    {
        return $query->where('service_category', 'drink_water');
    }
    
    public function cardItem()
    {
        return $this->belongsTo(ServiceCardItem::class, 'service_id', 'id');
    }

}
