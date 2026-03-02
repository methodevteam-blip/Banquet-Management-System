<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class OpeningBalance  extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [ 
        'created_by',
        'updated_by',
        'deleted_by', 'account_id', 'type', 'as_of_date', 'debit', 'credit'];
    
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

    public function account()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
}
