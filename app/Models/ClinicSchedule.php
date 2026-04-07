<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClinicSchedule extends Model
{
    use HasFactory;

    // These must match your database column names exactly
    protected $fillable = [
        'title',
        'appointment_date',
        'appointment_time',
        'service_type',
        'status'
    ];
}