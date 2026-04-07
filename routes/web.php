<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\BMICalculatorController;
use App\Http\Controllers\ClinicScheduleController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Patient;
use App\Models\Medicine;
use App\Models\BmiRecord;

Route::get('/calendar', [ClinicScheduleController::class, 'index'])->name('calendar.index');
Route::post('/clinic-schedules', [ClinicScheduleController::class, 'store'])->name('clinic-schedules.store');
// Guest Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Protected Routes
Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');

    Route::get('/api/stats', function () {
        return response()->json([
            'totalPatients' => Patient::count(),
            'totalBmi' => BmiRecord::count(),
            'medicineStock' => Medicine::sum('stock'),
            'lowStockCount' => Medicine::where('stock', '<', 10)->count(),
        ]);
    })->name('api.stats');

    // BMI Calculator
    Route::get('/bmi-calculator', [BMICalculatorController::class, 'index'])->name('bmi.index');
    Route::post('/bmi-calculator', [BMICalculatorController::class, 'store'])->name('bmi.store');

    // Medicine Management
    Route::resource('medicines', MedicineController::class);
    Route::post('/medicines/{medicine}/restock', [MedicineController::class, 'restock'])->name('medicines.restock');

    // Patient Management
    Route::resource('patients', PatientController::class);

    // Health Services
    Route::get('/services', [PatientController::class, 'indexServices'])->name('services.index');
    Route::get('/services/{serviceName}', [PatientController::class, 'showServiceDetails'])->name('services.show');
    
    // --- APPOINTMENT & CALENDAR ROUTES ---
    Route::get('/appointments', [PatientController::class, 'appointments'])->name('appointments.index');
    Route::get('/calendar', [PatientController::class, 'calendar'])->name('calendar');
    Route::post('/appointments/store', [PatientController::class, 'storeAppointment'])->name('appointments.store');

    // Appointment Actions (Status Updates & Editing)
    Route::prefix('appointments')->name('appointments.')->group(function() {
        Route::patch('/{id}/complete', [AppointmentController::class, 'complete'])->name('complete');
        Route::patch('/{id}/cancel', [AppointmentController::class, 'cancel'])->name('cancel');
        Route::get('/{id}/edit', [AppointmentController::class, 'edit'])->name('edit'); // <-- THIS FIXES THE ERROR
        Route::put('/{id}', [AppointmentController::class, 'update'])->name('update');
    });

    // Clinic Schedules (For Event management)
    Route::resource('clinic-schedules', ClinicScheduleController::class);
    
    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});