@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 relative">
    
    {{-- Main Container - Matched to Modal Rounded Style --}}
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-100 border border-slate-100 overflow-hidden relative">
        
        {{-- Custom X Close Icon Header (Redirects Back) --}}
        <div class="absolute top-10 right-10 z-10">
            <a href="{{ route('appointments.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <i class="fa-solid fa-xmark text-3xl"></i>
            </a>
        </div>

        {{-- Main Content Padding --}}
        <div class="p-10 md:p-12">
            
            {{-- Title --}}
            <div class="mb-10">
                <h1 class="text-4xl font-extrabold text-slate-800 tracking-tight">Edit Appointment</h1>
                <p class="text-slate-500 mt-2 font-medium">Update the scheduled details for this visit.</p>
            </div>

            <form action="{{ route('appointments.update', $appointment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    {{-- PATIENT (Locked/Read-Only) --}}
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Patient Details</label>
                        <div class="w-full px-5 py-4.5 bg-slate-50 border border-slate-100 rounded-2xl">
                            <div class="text-sm font-bold text-slate-800">
                                {{ $appointment->patient->first_name ?? 'N/A' }} {{ $appointment->patient->last_name ?? '' }}
                            </div>
                            <div class="text-[10px] font-mono text-blue-500 uppercase tracking-wider mt-0.5">
                                {{ $appointment->patient->patient_id ?? 'ID: N/A' }}
                            </div>
                        </div>
                    </div>

                    {{-- DATE --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Appointment Date</label>
                        <input type="date" name="appointment_date" 
                               value="{{ $appointment->appointment_date }}"
                               required
                               class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-slate-800 text-sm shadow-sm transition-all duration-150">
                    </div>

                    {{-- TIME --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Appointment Time</label>
                        <input type="time" name="appointment_time" 
                               value="{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}"
                               required
                               class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-slate-800 text-sm shadow-sm transition-all duration-150">
                    </div>

                    {{-- SERVICE TYPE --}}
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Service Type</label>
                        <input type="text" name="service_type" 
                               value="{{ $appointment->service_type }}" 
                               required
                               placeholder="e.g. Immunization, Consultation, Dental Checkup" 
                               class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-slate-800 text-sm shadow-sm transition-all duration-150">
                    </div>

                    {{-- STATUS --}}
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Current Status</label>
                        <select name="status" required class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 text-slate-800 text-sm shadow-sm appearance-none transition-all duration-150">
                            <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $appointment->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                </div>

                {{-- Action Buttons --}}
                <div class="mt-12 flex flex-col md:flex-row-reverse md:justify-end gap-4 border-t border-slate-100 pt-10">
                    
                    {{-- Blue "Save" Button - Matched style --}}
                    <button type="submit" 
                            class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white px-10 py-4.5 rounded-2xl font-bold flex items-center justify-center gap-2 shadow-xl shadow-blue-100 transition-all duration-150 active:scale-95">
                        Confirm & Save Changes
                    </button>
                    
                    {{-- Slate "Cancel" Button - Matched style --}}
                    <a href="{{ route('appointments.index') }}" 
                       class="w-full md:w-auto bg-slate-100 hover:bg-slate-200 text-slate-700 px-10 py-4.5 rounded-2xl font-bold flex items-center justify-center transition-all duration-150 active:scale-95">
                        Discard & Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection