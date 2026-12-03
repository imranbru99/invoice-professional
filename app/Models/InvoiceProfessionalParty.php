<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProfessionalParty extends Model
{
    protected $table = 'b0610_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'due_on', 'window_end', 'source_name'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime'];
}
