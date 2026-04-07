<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 
        'appointment_date', 
        'appointment_time', 
        'service_type', 
        'status'
    ];


    // This function allows you to access $appointment->patient
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id');
    }
}
