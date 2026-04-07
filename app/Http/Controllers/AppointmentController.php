<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Patient;

class AppointmentController extends Controller
{
    /**
     * Show the form for editing an appointment.
     */
    public function edit(Appointment $appointment)
    {
        $patients = Patient::all();
       return view('appointments.edit', [
    'appointment' => $appointment,
    'patients' => $patients,
]);
    }

    /**
     * Update the specified appointment in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'patient_id'       => 'required|exists:patients,id', // added validation for patient
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'service_type'     => 'required|string|max:255',
            'status'           => 'required|in:pending,completed,cancelled', // allowed statuses
        ]);

        $appointment->update($validated);

        return redirect()->route('appointments.index')
                         ->with('success', 'Appointment updated successfully!');
    }

    /**
     * Mark the appointment as completed.
     */
    public function complete(Appointment $appointment)
    {
        $appointment->update(['status' => 'completed']);

        return back()->with('success', 'Appointment marked as completed.');
    }

    /**
     * Cancel the appointment.
     */
    public function cancel(Appointment $appointment)
    {
        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Appointment has been cancelled.');
    }
}