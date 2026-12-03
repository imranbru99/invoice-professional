<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProfessionalCash extends Model
{
    protected $table = 'b0610_cash';

    protected $fillable = ['money_title', 'tax_amount', 'paid_amount', 'chase_on', 'receipt_sent', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
