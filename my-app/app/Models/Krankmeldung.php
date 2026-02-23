<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Krankmeldung extends Model
{
    use HasFactory;
    protected $table = 'krankmeldungen';

    protected $fillable = [
        'employee_name',
        'start_date',
        'end_date',
        'reason',
        'electronic_health_insurance_certificate',
        'unfall',
        'note',
        'image',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'electronic_health_insurance_certificate' => 'boolean',
        'unfall' => 'boolean',
    ];
}
