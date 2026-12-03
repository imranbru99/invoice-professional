<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProfessionalSupply extends Model
{
    protected $table = 'b0610_supply';

    protected $fillable = ['supplier_name', 'next_delivery', 'contract_until', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
