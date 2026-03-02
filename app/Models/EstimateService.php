<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EstimateService extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'estimate_id',
        'service_id',
        'service_title',
        'pricing_type',
        'unit_price',
        'discount',
        'quantity',
        'persons',
        'total',
    ];
    
    protected $casts = [
        'unit_price' => 'float',
        'discount' => 'float',
        'quantity'   => 'integer',
        'persons'    => 'integer',
        'total'      => 'float',
    ];
    
    public function cardItem()
    {
        return $this->belongsTo(ServiceCardItem::class, 'service_id', 'id');
    }

}
