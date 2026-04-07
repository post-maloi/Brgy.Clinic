<?php

namespace App\Http\Controllers;

use App\Models\ClinicSchedule;
use Illuminate\Http\Request;

class ClinicScheduleController extends Controller
{
    public function index()
    {
        // We format the data here so the JS doesn't have to
        $events = ClinicSchedule::all()->map(function($item) {
            return [
                'id'    => $item->id,
                'title' => $item->title ?? $item->service_type,
                // FullCalendar needs 'start' in YYYY-MM-DDTHH:mm:ss format
                'start' => $item->appointment_date . 'T' . $item->appointment_time,
                'color' => $item->status == 'completed' ? '#10b981' : '#3b82f6',
            ];
        });

        return view('calendar', [
    'events' => $events,
]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'service_type'     => 'nullable|string',
            'status'           => 'required'
        ]);

        ClinicSchedule::create($validated);

        return redirect()->back()->with('success', 'Schedule added successfully!');
    }
}