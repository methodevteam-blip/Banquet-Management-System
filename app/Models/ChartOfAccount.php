<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChartOfAccount extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'name', 'code', 'parent_id', 'type', 'balance_type', 'is_group', 'is_payment_method', 'status'
    ];

    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }
    
    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class, 'coa_id');
    }
    
    public function openingBalances()
    {
        return $this->hasMany(OpeningBalance::class, 'account_id');
    }
}
