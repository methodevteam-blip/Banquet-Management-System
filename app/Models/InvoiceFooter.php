<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceFooter extends Model
{
    protected $table = 'invoice_footer';

      protected $fillable = [
        'header',
        'body',
        'footer',
        'signature_manager',
        'ac_unit_note',
        'signature_organizer',
    ];

}
