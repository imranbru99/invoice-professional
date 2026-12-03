<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProfessionalDiary extends Model
{
    protected $table = 'b0610_diary';

    protected $fillable = ['entry_title', 'attachment_ref', 'minutes_spent', 'public_flag', 'next_step', 'diary_note'];

    protected $casts = ['public_flag' => 'boolean'];
}
