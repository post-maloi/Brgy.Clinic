@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-800 tracking-tight">Clinic Calendar</h1>
            <p class="text-slate-500 mt-1 font-medium">Schedule holidays, doctor availability, and clinic-wide events</p>
        </div>
        <button onclick="openModalForCreate()" 
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3.5 rounded-2xl font-bold flex items-center gap-3 shadow-xl shadow-indigo-200 transition-all active:scale-95">
            <i class="fa-solid fa-calendar-plus"></i>
            <span>Mark Date as Event/Holiday</span>
        </button>
    </div>

    <div id="calendar" class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100"></div>
</div>

{{-- Modal for create/edit --}}
<div id="eventModal" class="fixed inset-0 z-[100] hidden overflow-y-auto bg-slate-900/60 backdrop-blur-md">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="bg-indigo-600 p-10 text-white relative">
                <h3 id="modalTitle" class="text-3xl font-bold">Clinic Status</h3>
                <p id="modalSubtitle" class="text-indigo-100 opacity-80 mt-1">Set the availability for this date</p>
                <button onclick="closeModal()" class="absolute top-8 right-8 text-white/40 hover:text-white">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>

            <form id="eventForm" action="{{ route('clinic-schedules.store') }}" method="POST" class="p-10 space-y-6">
                @csrf
                <div id="methodField"></div>
                <input type="hidden" name="id" id="event_id">

                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Event/Holiday Title</label>
                    <input type="text" name="title" id="title" placeholder="e.g. Christmas Day or Dr. Cruz Leave" required 
                           class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all">
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Category</label>
                        <select name="type" id="type" required class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="Holiday">Holiday</option>
                            <option value="Doctor_Absent">Doctor Absent</option>
                            <option value="Clinic_Event">General Event</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Date</label>
                        <input type="date" name="start_date" id="start_date" required class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>

                <div class="flex flex-col gap-3 pt-4">
                    <button type="submit" id="submitBtn" class="w-full py-5 rounded-[1.5rem] bg-indigo-600 text-white font-bold text-lg shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-[0.98]">
                        Save
                    </button>
                    <button type="button" id="deleteBtn" onclick="handleDelete()" class="hidden w-full py-4 rounded-[1.5rem] bg-red-50 text-red-600 font-bold border border-red-100 hover:bg-red-100 transition-all">
                        Remove from Calendar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

   
const eventsData = JSON.parse('{!! json_encode($events) !!}');
    if (!calendarEl) return;

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: eventsData,

        eventClick: function (info) {
            document.getElementById('modalTitle').innerText = 'Edit Event';
            document.getElementById('title').value = info.event.title;

            if (info.event.extendedProps.type) {
                document.getElementById('type').value = info.event.extendedProps.type;
            }

            document.getElementById('start_date').value = info.event.startStr.split('T')[0];
            document.getElementById('event_id').value = info.event.id;

            document.getElementById('deleteBtn').classList.remove('hidden');

            const form = document.getElementById('eventForm');
            form.action = `/clinic-schedules/${info.event.id}`;

            document.getElementById('methodField').innerHTML =
                '<input type="hidden" name="_method" value="PUT">';

            openModal();
        }
    });

    calendar.render();
});

// Modal functions
function openModal() {
    document.getElementById('eventModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('eventModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function openModalForCreate() {
    document.getElementById('eventForm').reset();
    document.getElementById('eventForm').action = "{{ route('clinic-schedules.store') }}";
    document.getElementById('deleteBtn').classList.add('hidden');
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('modalTitle').innerText = 'Add New Event';
    openModal();
}

function handleDelete() {
    const id = document.getElementById('event_id').value;
    if (!id) return;

    if (confirm("Are you sure you want to delete this event?")) {
        fetch(`/clinic-schedules/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        }).then(res => {
            if (res.ok) {
                window.location.reload();
            } else {
                alert('Failed to delete event.');
            }
        });
    }
}
</script>
@endsection