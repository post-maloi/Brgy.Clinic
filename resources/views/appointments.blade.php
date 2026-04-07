@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Appointment Records</h1>
            <p class="text-gray-500 text-sm font-medium">View and manage all scheduled patient visits</p>
        </div>
        
        <div class="flex items-center gap-3 w-full md:w-auto">
            <form action="{{ route('appointments.index') }}" method="GET" class="relative flex-1 md:w-72">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search patient..." 
                       class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-400 outline-none transition-all shadow-sm">
            </form>

        
        </div>
    </div>

    {{-- Success Message Alert --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3 animate-fade-in">
            <i class="fa-solid fa-circle-check"></i>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Table Container --}}
    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50 text-slate-400 text-[11px] uppercase font-bold tracking-widest">
                    <tr>
                        <th class="px-8 py-5">Date & Time</th>
                        <th class="px-8 py-5">Patient Details</th>
                        <th class="px-8 py-5">Service Type</th>
                        <th class="px-8 py-5 text-center">Status</th>
                        <th class="px-8 py-5 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($appointments as $app)
                    <tr class="hover:bg-slate-50/30 transition-colors">
                        <td class="px-8 py-5">
                            <div class="text-sm font-bold text-slate-800">
                                {{ \Carbon\Carbon::parse($app->appointment_date)->format('M d, Y') }}
                            </div>
                            <div class="text-xs text-slate-400 flex items-center gap-1.5 mt-0.5">
                                <i class="fa-regular fa-clock text-[10px]"></i>
                                {{ \Carbon\Carbon::parse($app->appointment_time)->format('g:i A') }}
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            @if($app->patient)
                                <div class="text-sm font-bold text-slate-700">
                                    {{ $app->patient->first_name }} {{ $app->patient->last_name }}
                                </div>
                                <div class="text-[10px] font-mono text-blue-500 uppercase tracking-wider mt-0.5">
                                    {{ $app->patient->patient_id }}
                                </div>
                            @else
                                <div class="text-sm font-bold text-rose-400 italic">Deleted Patient</div>
                                <div class="text-[10px] font-mono text-slate-300 uppercase">ID: {{ $app->patient_id }}</div>
                            @endif
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-4 py-1 bg-blue-50 text-blue-600 rounded-full text-[11px] font-bold border border-blue-100/50">
                                {{ $app->service_type }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @php
                                $statusKey = strtolower($app->status);
                                $colors = [
                                    'pending'   => 'bg-amber-50 text-amber-600 border-amber-100',
                                    'confirmed' => 'bg-blue-50 text-blue-600 border-blue-100',
                                    'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                    'cancelled' => 'bg-rose-50 text-rose-600 border-rose-100'
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold border {{ $colors[$statusKey] ?? 'bg-slate-50 border-slate-100 text-slate-500' }}">
                                {{ ucfirst($app->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="flex justify-center items-center gap-4">
                                {{-- Complete --}}
                                @if($statusKey !== 'completed' && $statusKey !== 'cancelled')
                                    <form action="{{ route('appointments.complete', $app->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-slate-300 hover:text-emerald-500 transition" title="Complete">
                                            <i class="fa-solid fa-circle-check text-lg"></i>
                                        </button>
                                    </form>
                                @endif

                                {{-- EDIT ACTION (Triggers Modal) --}}
<button 
    data-app='@json($app->load("patient"))'
    onclick="openEditModal(this)"
    class="text-slate-300 hover:text-blue-600 transition"
    title="Edit">
    <i class="fa-solid fa-pen-to-square"></i>
</button>
                                {{-- Cancel --}}
                                @if($statusKey !== 'cancelled' && $statusKey !== 'completed')
                                    <form action="{{ route('appointments.cancel', $app->id) }}" method="POST" class="inline" onsubmit="return confirm('Cancel this appointment?')">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-slate-300 hover:text-rose-500 transition" title="Cancel">
                                            <i class="fa-solid fa-calendar-xmark"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fa-regular fa-calendar-xmark text-5xl text-slate-100 mb-4"></i>
                                <p class="text-slate-400 font-bold">No records found.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- --- MODERN EDIT MODAL --- --}}
<div id="editAppointmentModal" class="fixed inset-0 z-[100] hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300">
    <div class="flex items-center justify-center min-h-screen p-6">
        <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-2xl overflow-hidden border border-slate-100 relative transition-all duration-300 transform scale-95 opacity-0" id="modalContainer">
            
            {{-- Close --}}
            <button onclick="closeEditModal()" class="absolute top-10 right-10 text-slate-300 hover:text-slate-500 transition">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>

            <form id="editForm" method="POST" class="p-12">
                @csrf @method('PUT')

                <div class="mb-10">
                    <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Edit Appointment</h1>
                    <p class="text-slate-500 mt-2 font-medium">Update the scheduled details for this visit.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    {{-- Patient (Read Only Style) --}}
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">Patient Details</label>
                        <div class="w-full px-6 py-4 bg-slate-50 border border-slate-100 rounded-2xl">
                            <div class="text-sm font-bold text-slate-800" id="edit_patient_name">--</div>
                            <div class="text-[10px] font-mono text-blue-500 uppercase tracking-wider mt-0.5" id="edit_patient_id">--</div>
                        </div>
                    </div>

                    {{-- Date --}}
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">Appointment Date</label>
                        <input type="date" name="appointment_date" id="edit_date" required 
                               class="w-full px-6 py-4 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none text-slate-800 text-sm shadow-sm transition-all">
                    </div>

                    {{-- Time --}}
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">Appointment Time</label>
                        <input type="time" name="appointment_time" id="edit_time" required 
                               class="w-full px-6 py-4 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none text-slate-800 text-sm shadow-sm transition-all">
                    </div>

                    {{-- Service --}}
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">Service Type</label>
                        <input type="text" name="service_type" id="edit_service" required 
                               class="w-full px-6 py-4 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none text-slate-800 text-sm shadow-sm transition-all">
                    </div>

                    {{-- Status --}}
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">Current Status</label>
                        <select name="status" id="edit_status" required 
                                class="w-full px-6 py-4 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-50 focus:border-blue-400 outline-none appearance-none text-slate-800 text-sm shadow-sm transition-all">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div class="mt-12 flex flex-col md:flex-row-reverse gap-4">
                    <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white px-10 py-4.5 rounded-2xl font-bold shadow-xl shadow-blue-100 transition active:scale-95">
                        Confirm & Save
                    </button>
                    <button type="button" onclick="closeEditModal()" class="w-full md:w-auto bg-slate-100 hover:bg-slate-200 text-slate-600 px-10 py-4.5 rounded-2xl font-bold transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditModal(btn) {
    const app = JSON.parse(btn.getAttribute('data-app'));

    const modal = document.getElementById('editAppointmentModal');
    const container = document.getElementById('modalContainer');
    const form = document.getElementById('editForm');

    // Set action and data
    form.action = `/appointments/${app.id}`;
    document.getElementById('edit_patient_name').innerText = app.patient 
        ? `${app.patient.first_name} ${app.patient.last_name}` 
        : 'N/A';

    document.getElementById('edit_patient_id').innerText = app.patient 
        ? app.patient.patient_id 
        : 'ID: N/A';

    document.getElementById('edit_date').value = app.appointment_date;
    document.getElementById('edit_time').value = app.appointment_time 
        ? app.appointment_time.substring(0, 5) 
        : '';

    document.getElementById('edit_service').value = app.service_type;
    document.getElementById('edit_status').value = app.status;

    // Show modal
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.add('opacity-100');
        container.classList.remove('scale-95', 'opacity-0');
        container.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeEditModal() {
    const modal = document.getElementById('editAppointmentModal');
    const container = document.getElementById('modalContainer');

    modal.classList.remove('opacity-100');
    container.classList.replace('scale-100', 'scale-95');
    container.classList.add('opacity-0');

    setTimeout(() => modal.classList.add('hidden'), 300);
}

window.onclick = (e) => { 
    if (e.target == document.getElementById('editAppointmentModal')) {
        closeEditModal();
    }
}
</script>
@endsection