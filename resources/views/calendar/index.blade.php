@extends('layouts.app')

@section('title', 'Kalender Jadwal')

@section('content')
<div class="container mx-auto mt-8">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Kalender Jadwal Lapangan</h2>
    <div id="calendar" class="bg-white p-4 rounded shadow"></div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let calendarEl = document.getElementById('calendar');
        let calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            themeSystem: 'standard',
            height: 'auto',
            events: "{{ route('calendar.events') }}",
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
        });
        calendar.render();
    });
</script>
@endpush

