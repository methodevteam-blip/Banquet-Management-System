<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Estimate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'date',
        
        'client_name',
        'client_cell1',

        'date_program',
        'day_program',
        'total_persons',
        'type_program',
        'service_type',
        'portion',

        'total_charges',
        'withholding_tax',
        'sales_tax',
        'others',

        'grand_total',
        
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    
    protected static function booted()
    {
        static::saving(function ($model) {
            $userId = Auth::id() ?? 1;
    
            if ($model->exists) {
                $model->updated_by = $userId;
            } else {
                $model->created_by = $userId;
            }
    
        });
    
        static::deleting(function ($model) {
            if (in_array(SoftDeletes::class, class_uses($model))) {
                $model->deleted_by = Auth::id() ?? 1;
                
                $model->timestamps = false;
                $model->updateQuietly(['deleted_by' => $model->deleted_by]);
            }
        });

    }

    protected $casts = [
        'portion' => 'array',
        'date' => 'date',
        'date_program' => 'date',
        'total_charges' => 'decimal:2',
        'withholding_tax' => 'decimal:2',
        'sales_tax' => 'decimal:2',
        'others' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];
    
    public function services()
    {
        return $this->hasMany(EstimateService::class);
    }
}
