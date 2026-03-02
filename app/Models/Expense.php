<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'created_by',
        'updated_by',
        'deleted_by', 'category_id', 'amount', 'date', 'description', 'account_id','payment_id'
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

    // public function category()
    // {
    //     return $this->belongsTo(ExpenseCategory::class);
    // }
    
    public function account()
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id');
    }
    
    public function payment()
    {
        return $this->belongsTo(ChartOfAccount::class, 'payment_id');
    }
    
}

?>
