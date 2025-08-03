<!DOCTYPE html>
<html>
<head>
    <title>Appointment Calendar</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>
    <style>
        #calendar {
            max-width: 800px;
            margin: 50px auto;
        }
    </style>
</head>
<body>

    <h2 style="text-align:center;">My Appointments Calendar</h2>
    <div id="calendar"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: 'db_appointment.php' // This gets data from PHP
            });
            calendar.render();
        });
    </script>

</body>
</html>
