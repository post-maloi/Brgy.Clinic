@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-[2rem] p-10 shadow-sm border border-slate-100">
    <div class="mb-8 text-center">
        <div class="bg-blue-50 w-16 h-16 rounded-2xl flex items-center justify-center text-blue-600 mx-auto mb-4">
            <i class="fa-solid fa-user-plus text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-slate-800">Register New Patient</h2>
        <p class="text-slate-400">Create a new medical record for the clinic database.</p>
    </div>

    <form action="{{ route('patients.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="grid grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">First Name</label>
                <input type="text" name="first_name" placeholder="John" required 
                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Last Name</label>
                <input type="text" name="last_name" placeholder="Doe" required 
                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Birthdate</label>
                <input type="date" name="birthdate" required 
                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition">
            </div>
            <div class="space-y-2">
                <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Gender</label>
                <select name="gender" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
        </div>

        <div class="space-y-2">
            <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Home Address</label>
            <textarea name="address" rows="3" placeholder="Street, Barangay, City" required 
                      class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-400 outline-none transition"></textarea>
        </div>

        <div class="flex gap-4 pt-4">
            <a href="{{ route('patients.index') }}" class="flex-1 text-center py-4 bg-slate-100 text-slate-600 font-bold rounded-2xl hover:bg-slate-200 transition">
                Cancel
            </a>
            <button type="submit" class="flex-1 py-4 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-100 hover:bg-blue-700 transition">
                Save Record
            </button>
        </div>
    </form>
</div>
@endsection