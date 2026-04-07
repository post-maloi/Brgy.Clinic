<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\BmiRecord;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PatientController extends Controller
{
    // --- 1. DASHBOARD ---
    public function dashboard()
    {
        $today_apps = Appointment::whereDate('appointment_date', Carbon::today())
                        ->with('patient')
                        ->get();

        $stats = [
            'total_patients' => Patient::count(),
            'total_calcs'    => BmiRecord::count(),
            'high_risk'      => BmiRecord::whereIn('category', ['Overweight', 'Obese'])->count(),
            'today_apps'     => $today_apps->count(),
        ];

        $allActivity = $this->getUnifiedActivity();

       return view('dashboard', [
    'allActivity' => $allActivity,
    'stats' => $stats,
    'today_apps' => $today_apps,
]);
    }

    // --- 2. PATIENTS LIST ---
    public function index(Request $request)
    {
        $search = $request->input('search');

        $patients = Patient::when($search, function($query, $search) {
            return $query->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('patient_id', 'like', "%{$search}%");
        })
        ->latest()
        ->get();

        return view('patients', [
    'patients' => $patients,
]);
    }

    // --- 3. APPOINTMENTS LIST ---
    public function appointments(Request $request)
    {
        $search = $request->input('search');
        $patientFilter = $request->input('patient_id');

        $appointments = Appointment::with('patient')
            ->when($patientFilter, function($query, $patientFilter) {
                return $query->where('patient_id', $patientFilter);
            })
            ->when($search, function($query, $search) {
                return $query->whereHas('patient', function($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%");
                })->orWhere('service_type', 'like', "%{$search}%")
                  ->orWhere('patient_id', 'like', "%{$search}%");
            })
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'asc')
            ->get();

        $filteredPatient = $patientFilter ? Patient::where('patient_id', $patientFilter)->first() : null;

        return view('appointments', [
    'appointments' => $appointments,
    'filteredPatient' => $filteredPatient,
]);
    }

    // --- 4. STORE APPOINTMENT ---
    public function storeAppointment(Request $request)
    {
        $validated = $request->validate([
            'patient_id'       => 'required|exists:patients,patient_id', 
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'service_type'     => 'required|string',
        ]);

        Appointment::create([
            'patient_id'       => $request->patient_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'service_type'     => $request->service_type,
            'status'           => 'pending',
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment scheduled!');
    }

    // --- 5. SERVICES LIST (Updated for Tabs & Stats) ---
    public function indexServices()
    {
        $currentDay = Carbon::now()->format('l');

        $services = [
            [
                'name' => 'General Check-up',
                'desc' => 'Routine physical examination and health monitoring.',
                'icon' => 'fa-stethoscope',
                'color' => 'bg-blue-500',
                'schedule' => 'Mon - Fri, 8:00 AM - 5:00 PM',
                'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'total' => Appointment::where('service_type', 'General Check-up')->count(),
                'month' => Appointment::where('service_type', 'General Check-up')
                            ->whereMonth('appointment_date', Carbon::now()->month)->count(),
            ],
            [
                'name' => 'Immunization',
                'desc' => 'Vaccination services for children and adults.',
                'icon' => 'fa-syringe',
                'color' => 'bg-emerald-500',
                'schedule' => 'Wed & Fri, 9:00 AM - 3:00 PM',
                'days' => ['Wednesday', 'Friday'],
                'total' => Appointment::where('service_type', 'Immunization')->count(),
                'month' => Appointment::where('service_type', 'Immunization')
                            ->whereMonth('appointment_date', Carbon::now()->month)->count(),
            ],
            [
                'name' => 'BMI Assessment',
                'desc' => 'Body mass index calculation and nutritional advice.',
                'icon' => 'fa-weight-scale',
                'color' => 'bg-purple-500',
                'schedule' => 'Daily, 8:00 AM - 5:00 PM',
                'days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'total' => BmiRecord::count(),
                'month' => BmiRecord::whereMonth('created_at', Carbon::now()->month)->count(),
            ],
            [
                'name' => 'Maternal Health',
                'desc' => 'Prenatal check-ups and post-natal care.',
                'icon' => 'fa-person-pregnant',
                'color' => 'bg-pink-500',
                'schedule' => 'Mondays, 8:00 AM - 12:00 PM',
                'days' => ['Monday'],
                'total' => Appointment::where('service_type', 'Maternal Health')->count(),
                'month' => Appointment::where('service_type', 'Maternal Health')
                            ->whereMonth('appointment_date', Carbon::now()->month)->count(),
            ]
        ];

        return view('services', [
    'services' => $services,
    'currentDay' => $currentDay,
]);
       
    }

    // --- 6. DASHBOARD HELPERS ---
    private function getUnifiedActivity()
    {
        $patients = Patient::latest()->take(5)->get()->map(function($item) {
            return [
                'name'  => "{$item->first_name} {$item->last_name}",
                'type'  => 'Patient Registration',
                'detail'=> "New Record: {$item->patient_id}",
                'date'  => $item->created_at,
                'icon'  => 'fa-user-plus',
                'color' => 'text-blue-500'
            ];
        });

        $appointments = Appointment::with('patient')->latest()->take(5)->get()->map(function($item) {
            return [
                'name'  => $item->patient ? "{$item->patient->first_name} {$item->patient->last_name}" : 'Unknown Patient',
                'type'  => 'Appointment',
                'detail'=> "Service: {$item->service_type}",
                'date'  => $item->created_at,
                'icon'  => 'fa-calendar-check',
                'color' => 'text-emerald-500'
            ];
        });

        return $patients->concat($appointments)->sortByDesc('date');
    }
    // --- 7. SHOW CREATE PATIENT FORM ---
public function create()
{
    return view('patients_create'); // Ensure this blade file exists
}

// --- 8. SAVE NEW PATIENT ---
public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'birthday'   => 'required|date',
            'gender'     => 'required',
            'address'    => 'required',
        ]);

        // 1. DEFINE the variable before using it
        $patientId = 'PAT-' . strtoupper(substr(uniqid(), -5));

        // 2. Create the record
        Patient::create([
            'patient_id' => $patientId, // Now this variable exists!
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'birthday'   => $request->birthday,
            'gender'     => $request->gender,
            'address'    => $request->address,
            // Since 'service' was causing an error, 
            // we provide a default value here:
            'service'    => 'General Consultation', 
        ]);

        return redirect()->route('patients.index')->with('success', 'Patient registered successfully!');
    }

    // Add this inside your PatientController class
public function calendar()
{
    // If you are still using the Appointments table for now:
    $events = \App\Models\Appointment::all(); 
    return view('calendar', ['events' => $events]);
}
}