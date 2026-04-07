@extends('layouts.app')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    {{-- Breadcrumb / Back Button --}}
    <div class="mb-8">
        <a href="{{ route('services.index') }}" class="text-slate-500 hover:text-slate-800 flex items-center gap-2 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span class="font-medium">Back to Services</span>
        </a>
    </div>

    <div class="mb-10">
        <h1 class="text-3xl font-bold text-slate-800">{{ $serviceName }} - Patient Records</h1>
        <p class="text-slate-500 mt-1">Showing all patients currently enrolled in this medical service.</p>
    </div>

    {{-- Patient Table --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50">
            <h2 class="text-xl font-bold text-slate-800">Enrolled Patients</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-wider">
                        <th class="px-8 py-4">Patient Name</th>
                        <th class="px-8 py-4">Age</th>
                        <th class="px-8 py-4">Gender</th>
                        <th class="px-8 py-4">Address</th>
                        <th class="px-8 py-4">Date Added</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($patients as $patient)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-5">
                                <span class="font-bold text-slate-700">{{ $patient->first_name }} {{ $patient->last_name }}</span>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-slate-600">{{ $patient->age_display }} Years Old</span>
                            </td>
                            <td class="px-8 py-5 text-slate-600">
                                {{ $patient->gender }}
                            </td>
                            <td class="px-8 py-5 text-slate-600">
                                {{ $patient->address }}
                            </td>
                            <td class="px-8 py-5 text-slate-400 text-sm">
                                {{ $patient->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-12 text-center text-slate-400 italic">
                                No patients found for this service.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection