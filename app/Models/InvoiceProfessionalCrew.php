<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProfessionalCrew extends Model
{
    protected $table = 'b0610_crew';

    protected $fillable = ['crew_name', 'hired_on', 'review_on', 'overtime_ok', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
