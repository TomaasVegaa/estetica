// assets/js/app.js
document.addEventListener('DOMContentLoaded', () => {
    // Cargar profesionales al inicio
    fetch('api/get_profesionales.php')
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const select = document.getElementById('selectProfesional');
                data.data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.nombre + ' (' + p.especialidad + ')';
                    select.appendChild(opt);
                });
            }
        });
});

function toggleMenu() {
    const nav = document.getElementById('navLinks');
    nav.classList.toggle('active');
}

function openReservaModal(servicioId, servicioNombre) {
    document.getElementById('selectedServicio').value = servicioId;
    document.getElementById('reservaServicioNombre').textContent = servicioNombre;
    document.getElementById('reservaModal').classList.add('active');
    
    // Reset defaults
    document.getElementById('selectFecha').value = '';
    document.getElementById('timeSlots').innerHTML = '<p style="grid-column: span 4; text-align:center; color:#999;">Selecciona una fecha primero</p>';
    document.getElementById('selectedHora').value = '';
    goToStep1();
}

function closeModal(id) {
    document.getElementById(id).classList.remove('active');
}

function cargarDisponibilidad() {
    const fecha = document.getElementById('selectFecha').value;
    const profesional_id = document.getElementById('selectProfesional').value;
    const servicio_id = document.getElementById('selectedServicio').value;
    const container = document.getElementById('timeSlots');

    if (!fecha) return;

    container.innerHTML = '<p style="grid-column: span 4; text-align:center;">Cargando...</p>';

    let url = `api/get_disponibilidad.php?fecha=${fecha}&servicio_id=${servicio_id}`;
    if (profesional_id) url += `&profesional_id=${profesional_id}`;

    fetch(url)
        .then(res => res.json())
        .then(data => {
            container.innerHTML = '';
            if (data.status === 'success' && data.data.length > 0) {
                data.data.forEach(hora => {
                    const div = document.createElement('div');
                    div.className = 'time-slot';
                    div.textContent = hora;
                    div.onclick = () => selectHora(div, hora);
                    container.appendChild(div);
                });
            } else {
                container.innerHTML = '<p style="grid-column: span 4; text-align:center; color:#dc3545;">No hay turnos disponibles.</p>';
            }
        })
        .catch(err => {
            container.innerHTML = '<p style="grid-column: span 4; text-align:center; color:#dc3545;">Error al cargar horarios.</p>';
        });
}

function selectHora(element, hora) {
    document.querySelectorAll('.time-slot').forEach(el => el.classList.remove('selected'));
    element.classList.add('selected');
    document.getElementById('selectedHora').value = hora;
}

function goToStep1() {
    document.getElementById('step1').style.display = 'block';
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step3').style.display = 'none';
}

function goToStep2() {
    if (!document.getElementById('selectFecha').value || !document.getElementById('selectedHora').value) {
        alert("Por favor selecciona una fecha y un horario.");
        return;
    }
    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = 'block';
}

function confirmarReserva() {
    const data = new FormData();
    data.append('servicio_id', document.getElementById('selectedServicio').value);
    data.append('profesional_id', document.getElementById('selectProfesional').value);
    data.append('fecha', document.getElementById('selectFecha').value);
    data.append('hora', document.getElementById('selectedHora').value);
    data.append('nombre', document.getElementById('clienteNombre').value);
    data.append('telefono', document.getElementById('clienteTelefono').value);
    data.append('email', document.getElementById('clienteEmail').value);
    data.append('notas', document.getElementById('clienteNotas').value);

    fetch('api/crear_reserva.php', {
        method: 'POST',
        body: data
    })
    .then(res => res.json())
    .then(res => {
        if (res.status === 'success') {
            document.getElementById('step2').style.display = 'none';
            document.getElementById('step3').style.display = 'block';
            document.getElementById('codigoReserva').textContent = res.codigo;
        } else {
            alert('Error: ' + res.message);
        }
    });
}
