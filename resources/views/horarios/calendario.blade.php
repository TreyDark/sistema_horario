<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Calendário de Horários</title>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
</head>

<body>

<h2>Calendário de Horários</h2>

<div id="calendar"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {

        initialView: 'dayGridMonth',

        events: '/api/horarios',

        eventColor: 'blue'
    });

    calendar.render();
});
</script>

</body>
</html>