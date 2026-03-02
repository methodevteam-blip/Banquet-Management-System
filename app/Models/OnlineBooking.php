<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OnlineBooking extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'online_bookings';

    protected $fillable = [
        'form_name',
        'form_phone',
        'form_guests',
        'event_datetime',
        'event_type',
        'form_email',
        'portion',
        'form_message',
        'status'
    ];

    protected $dates = [
        'event_datetime',
        'deleted_at'
        ];
    
    protected $casts = [
        'portion' => 'array',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
