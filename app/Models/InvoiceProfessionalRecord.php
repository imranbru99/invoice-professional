<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProfessionalRecord extends Model
{
    protected $table = 'b0610_record';

    protected $fillable = ['invoice_no', 'bill_to', 'tax_amount', 'invoice_note', 'location_name', 'quantity_count'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
