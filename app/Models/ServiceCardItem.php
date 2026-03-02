<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceCardItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'pricing_type',
        'price',
        'unit_label',
        'is_active',
        'service_category',
    ];

    public function bookingServices()
    {
        return $this->hasMany(BookingService::class, 'service_id');
    }

    public function scopeStatus($query, $status)
    {
        if ($status === 'active') return $query->where('is_active', 1);
        if ($status === 'inactive') return $query->where('is_active', 0);
        return $query;
    }

    public function scopeFilterService($query, $serviceId)
    {
        return $serviceId ? $query->where('id', $serviceId) : $query;
    }
}
