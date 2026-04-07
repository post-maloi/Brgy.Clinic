@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Patients Record</h1>
            <p class="text-gray-500 text-sm">Manage patient information and medical records</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <form action="{{ route('patients.index') }}" method="GET" class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                </span>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       class="pl-10 pr-4 py-2.5 w-full sm:w-64 bg-white border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-400 transition shadow-sm" 
                       placeholder="Search name or ID...">
            </form>

            <button onclick="openCreateModal()" class="bg-blue-600 text-white px-6 py-2 rounded-xl flex items-center gap-2 hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                <i class="fa-solid fa-plus"></i> New Patient
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold">
                    <tr>
                        <th class="px-6 py-4">Patient ID</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Age</th>
                        <th class="px-6 py-4">Gender</th>
                        <th class="px-6 py-4">Address</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($patients as $patient)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-blue-50 text-blue-600 rounded-md text-xs font-mono font-bold uppercase">
                                {{ $patient->patient_id }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-slate-800">{{ $patient->first_name }} {{ $patient->last_name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $patient->age }} Years Old</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $patient->gender }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $patient->address }}</td>
                        
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-4 text-slate-400">
                                <a href="{{ route('patients.show', $patient->patient_id) }}" title="View Profile" class="hover:text-blue-500 transition">
                                    <i class="fa-solid fa-eye text-lg"></i>
                                </a>

                                <button onclick="openAppointmentModal(this)" 
                                        data-patient-id="{{ $patient->patient_id }}" 
                                        data-full-name="{{ $patient->first_name }} {{ $patient->last_name }}"
                                        title="Schedule Appointment" 
                                        class="hover:text-emerald-500 transition">
                                    <i class="fa-solid fa-calendar-plus text-lg"></i>
                                </button>

                                <button onclick="editPatient(this)" data-patient='@json($patient)' title="Edit" class="hover:text-orange-400 transition">
                                    <i class="fa-solid fa-pen text-lg"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-20 bg-slate-50/30">
                                <p class="text-slate-400 italic">No patients found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- PATIENT FORM MODAL --}}
<div id="patientModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="toggleModal('patientModal')"></div>
        
        <div class="relative bg-white rounded-[2rem] shadow-2xl max-w-2xl w-full overflow-hidden p-10">
            <div class="flex justify-between items-center mb-8">
                <h3 id="modalTitle" class="text-2xl font-bold text-slate-800">Add New Patient</h3>
                <button onclick="toggleModal('patientModal')" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>

            <form id="patientForm" action="{{ route('patients.store') }}" method="POST" class="space-y-6">
                @csrf
                <div id="methodContainer"></div> 
                
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">First Name</label>
                        <input type="text" name="first_name" id="field_first_name" required 
                               class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition text-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Last Name</label>
                        <input type="text" name="last_name" id="field_last_name" required 
                               class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition text-slate-800">
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Birthday</label>
                        <input type="date" name="birthday" id="field_birthday" onchange="calculateAge(this.value)" required 
                               class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition text-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Age</label>
                        <div class="w-full px-5 py-3.5 bg-slate-100 text-slate-700 rounded-xl font-bold border border-slate-200">
                            <span id="display_age">0</span> Years Old
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Gender</label>
                        <select name="gender" id="field_gender" required 
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition text-slate-800">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Address</label>
                        <input type="text" name="address" id="field_address" required 
                               class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition text-slate-800">
                    </div>
                </div>

                <div class="flex gap-4 pt-4 mt-6">
                    <button type="button" onclick="toggleModal('patientModal')" 
                            class="flex-1 px-6 py-4 bg-slate-100 text-slate-600 font-bold rounded-2xl hover:bg-slate-200 transition">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="flex-1 px-6 py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 shadow-xl shadow-blue-100 transition">
                        Confirm & Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- APPOINTMENT MODAL --}}
<div id="appointmentModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="toggleModal('appointmentModal')"></div>
        <div class="relative bg-white rounded-[2rem] shadow-2xl max-w-lg w-full overflow-hidden p-10">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-bold text-slate-800">New Appointment</h3>
                <button onclick="toggleModal('appointmentModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>

            <form action="{{ route('appointments.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="patient_id" id="appt_patient_id">
                
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Scheduling For</label>
                    <input type="text" id="appt_patient_name" disabled 
                           class="w-full px-5 py-3.5 bg-slate-100 text-lg border border-slate-200 rounded-xl font-bold text-slate-800">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Date</label>
                        <input type="date" name="appointment_date" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Time</label>
                        <input type="time" name="appointment_time" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Service Type</label>
                    <select name="service_type" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                        <option value="General Check-up">General Check-up</option>
                        <option value="Immunization">Immunization</option>
                        <option value="Consultation">Free Consultation</option>
                    </select>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="toggleModal('appointmentModal')" class="flex-1 px-4 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-100 transition">Confirm Appointment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleModal(id) {
        document.getElementById(id).classList.toggle("hidden");
    }

    function calculateAge(birthdayValue) {
        if (!birthdayValue) return;
        const birthDate = new Date(birthdayValue);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) { age--; }
        document.getElementById('display_age').innerText = age >= 0 ? age : 0;
    }

    function openCreateModal() {
        document.getElementById('modalTitle').innerText = "Add New Patient";
        document.getElementById('patientForm').action = "{{ route('patients.store') }}";
        document.getElementById('methodContainer').innerHTML = '';
        document.getElementById('patientForm').reset();
        document.getElementById('display_age').innerText = '0';
        toggleModal('patientModal');
    }

    function openAppointmentModal(btn) {
        const pid = btn.getAttribute('data-patient-id');
        const name = btn.getAttribute('data-full-name');
        document.getElementById('appt_patient_id').value = pid;
        document.getElementById('appt_patient_name').value = name;
        toggleModal('appointmentModal');
    }

    function editPatient(btn) {
        const patient = JSON.parse(btn.getAttribute('data-patient'));
        document.getElementById('modalTitle').innerText = "Edit Patient Record";
        document.getElementById('patientForm').action = "/patients/" + patient.patient_id; 
        document.getElementById('methodContainer').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('field_first_name').value = patient.first_name;
        document.getElementById('field_last_name').value = patient.last_name;
        document.getElementById('field_birthday').value = patient.birthday;
        document.getElementById('field_gender').value = patient.gender;
        document.getElementById('field_address').value = patient.address;
        
        calculateAge(patient.birthday);
        toggleModal('patientModal');
    }
</script>
@endsection