<?php

namespace App\CPU;

use App\Models\Booking;
use App\Models\Purchase;
use App\Model\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class Helpers
{
    public static function get_booking_by_id($id)
    {
        return Booking::findOrFail($id);
    }
    
    public static function get_supplier_balance_by_id($supplier_id)
    {
        $purchases = Purchase::where('supplier_id', $supplier_id);
    
        $total_amount = $purchases->sum('total_amount');
        $received_amount = $purchases->sum('received_amount');
    
        $balance = $total_amount - $received_amount;
    
        return [
            'total_amount' => $total_amount,
            'received_amount' => $received_amount,
            'balance' => $balance,
        ];
    }
    
    public static function module_permission_check($module)
    {
        if (!auth()->check()) {
            return false;
        }
        
        if (auth()->user()->role->title == 'Admin') {
            return true;
        }
    
        return DB::table('user_permissions')
            ->where('user_id', auth()->id())
            ->where('module', $module)
            ->where('can_view', 1)
            ->exists();
    }

    public static function convertNumberToWords($number)
    {
        $dictionary = [
            0 => 'Zero',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen',
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Forty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety',
            100 => 'Hundred',
            1000 => 'Thousand',
            100000 => 'Lakh',
            10000000 => 'Crore'
        ];
    
        if (!is_numeric($number)) {
            return false;
        }
    
        if ($number < 0) {
            return 'Negative ' . self::convertNumberToWords(abs($number));
        }
    
        $string = '';
    
        // Remove decimals
        $number = (int) $number;
    
        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens = ((int) ($number / 10)) * 10;
                $units = $number % 10;
                $string = $dictionary[$tens];
                if ($units) {
                    $string .= '-' . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds = (int) ($number / 100);
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                if ($remainder) {
                    $string .= ' and ' . self::convertNumberToWords($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int) ($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = self::convertNumberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                if ($remainder) {
                    $string .= ' ' . self::convertNumberToWords($remainder);
                }
                break;
        }
    
        return $string;
    }
}

