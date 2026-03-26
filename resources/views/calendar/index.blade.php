@extends('layouts.app')
@section('title', 'Calendar')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-white font-semibold text-lg">Content Calendar</h2>
        <p class="text-gray-500 text-sm mt-0.5">Visualisasi jadwal konten kamu</p>
    </div>
    <a href="{{ route('posts.create') }}" class="btn-primary flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Buat Post
    </a>
</div>

<div class="card-lunivo p-5">
    <div id="calendar"></div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const events = @json($posts);

    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        locale: 'id',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        events: events,
        eventClick: function(info) {
            window.location.href = '/posts/' + info.event.id + '/edit';
        },
        themeSystem: 'standard',
        height: 'auto',
        buttonText: {
            today: 'Hari ini',
            month: 'Bulan',
            week: 'Minggu',
            list: 'List'
        },
    });

    calendar.render();
});
</script>

<style>
    .fc { color: #9ca3af; font-family: 'Inter', sans-serif; font-size: 13px; }
    .fc .fc-toolbar-title { color: #ffffff; font-size: 1rem; font-weight: 600; }
    .fc .fc-button { background: #21262d; border-color: #21262d; color: #9ca3af; font-size: 12px; padding: 6px 12px; }
    .fc .fc-button:hover { background: #30363d; border-color: #30363d; color: #ffffff; }
    .fc .fc-button-primary:not(:disabled).fc-button-active { background: #1D9E75; border-color: #1D9E75; color: #ffffff; }
    .fc .fc-col-header-cell-cushion { color: #6b7280; font-size: 12px; font-weight: 500; }
    .fc .fc-daygrid-day-number { color: #6b7280; font-size: 12px; }
    .fc .fc-daygrid-day.fc-day-today { background: rgba(29,158,117,0.08); }
    .fc-theme-standard td, .fc-theme-standard th { border-color: #21262d; }
    .fc-theme-standard .fc-scrollgrid { border-color: #21262d; }
    .fc .fc-event { border-radius: 6px; border: none; font-size: 11px; padding: 2px 6px; cursor: pointer; }
    .fc .fc-daygrid-more-link { color: #1D9E75; font-size: 11px; }
</style>
@endpush

@endsection