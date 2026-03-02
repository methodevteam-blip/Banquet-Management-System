<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginLead extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'banquet_details',
        'ip_address'
    ];
}
