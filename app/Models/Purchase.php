<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Purchase extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'created_by',
        'updated_by',
        'deleted_by',
        'supplier_id',
        'purchase_date',
        'ref_id',
        'total_amount',
        'received_amount',
        'status',
        'note'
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
        'status' => 'integer',
    ];

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    
    public function payments()
    {
        return $this->hasMany(PurchasePayment::class);
    }
    
    public function updatePaymentSum()
    {
        $payments = $this->payments()->get();

        return [
            'total' => $payments->sum('amount'),
            'count' => $payments->count()
        ];
    }
    
    public function updatePaymentStatus()
    {
        $paid = $this->payments()->sum('amount');
    
        $this->received_amount = $paid;
    
        if (round($paid, 2) >= round($this->total_amount, 2)) {
            $this->status = '1';
        } else {
            $this->status = '0';
        }
    
        $this->save();
    }

}
