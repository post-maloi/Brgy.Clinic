<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Patient extends Model
{
    // Primary Key Configuration
    protected $primaryKey = 'patient_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'patient_id', 
        'first_name', 
        'middle_name', 
        'last_name', 
        'age',
        'birthday', 
        'gender', 
        'service', 
        'address'
    ];

    /**
     * The attributes that should be cast to native types.
     * This ensures 'birthday' is always a Carbon instance.
     */
    protected $casts = [
        'birthday' => 'date',
    ];

    /**
     * Auto-calculate age before saving to the database.
     */
    protected static function boot()
{
    parent::boot();

    static::saving(function ($patient) {
        // Handle Age
        if ($patient->birthday) {
            $patient->age = \Carbon\Carbon::parse($patient->birthday)->age;
        }

        // Handle missing Service field
        if (empty($patient->service)) {
            $patient->service = 'None'; // or any default value
        }
    });
}

    /**
     * Relationships
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id', 'patient_id');
    }
}