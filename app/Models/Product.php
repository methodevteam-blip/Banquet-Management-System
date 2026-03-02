<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'current_stock',
        'cost_price',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_active',
    ];

    protected $casts = [
        'current_stock' => 'decimal:2',
        'cost_price'    => 'decimal:2',
        'is_active'     => 'boolean',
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
                $model->updateQuietly([
                    'deleted_by' => $model->deleted_by
                ]);
            }
        });
    }
}