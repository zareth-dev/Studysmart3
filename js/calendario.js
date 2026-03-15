// js/calendario.js
document.addEventListener('DOMContentLoaded', function() {
    const calendarLink = document.querySelector('.nav-link[href="#"]'); // Link Calendario
    const calendarContainer = document.getElementById('calendar-container');

    // Inicializa FullCalendar pero no lo renderizamos todavía
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        events: 'includes/get_tareas.php', // PHP devuelve JSON con tareas del usuario
        eventColor: '#378006',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        }
    });

    // Mostrar/ocultar calendario al hacer click en el link
    calendarLink.addEventListener('click', function(e) {
        e.preventDefault(); // Evita scroll hacia arriba
        if (calendarContainer.style.display === 'none') {
            calendarContainer.style.display = 'block';
            calendar.render(); // Renderizamos solo cuando se muestra
        } else {
            calendarContainer.style.display = 'none';
        }
    });
});