@if (Auth::check())
<script>
    // Función principal que consulta al servidor y muestra las alertas
    function verificarYMostrarAlertas() {
        // Opcional: Solo mostrar si el usuario está viendo la pestaña (mejora la UX)
        if (document.visibilityState !== 'visible') return;

        fetch("{{ route('verificar.alertas') }}")
            .then(response => response.json())
            .then(data => {
                // 1. Alerta de Recepción
                if (data.recepcion && data.recepcion.length > 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: '¡Atención: Documentos sin Recepcionar!',
                        html: `Tienes <strong>${data.recepcion.length}</strong> documento(s) que llevan más de 7 días laborables en tu bandeja sin ser recepcionados.<br><br>Por favor, regulariza esta situación.`,
                        confirmButtonText: 'Entendido, revisaré luego',
                        confirmButtonColor: '#ffc107',
                        allowOutsideClick: true // Permite cerrar haciendo clic fuera
                    });
                }

                // 2. Alerta de Finalización (con ligero retraso si también hay la primera)
                if (data.finalizar && data.finalizar.length > 0) {
                    setTimeout(function() {
                        Swal.fire({
                            icon: 'error',
                            title: '¡Documentos Vencidos en Revisión!',
                            html: `Tienes <strong>${data.finalizar.length}</strong> documento(s) recepcionados que llevan más de 7 días laborables sin ser finalizados.`,
                            confirmButtonText: 'Entendido',
                            confirmButtonColor: '#dc3545',
                            allowOutsideClick: true
                        });
                    }, data.recepcion.length > 0 ? 2000 : 0); // 2 seg de retraso si hay doble alerta
                }
            })
            .catch(error => console.error('Error al verificar alertas:', error));
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Swal === 'undefined') {
            console.error('SweetAlert2 no está cargado');
            return;
        }

        // 1. Ejecutar inmediatamente al cargar la página
        verificarYMostrarAlertas();

        // 2. Programar la verificación cada 5 minutos (5 * 60 * 1000 = 300000 ms)
        setInterval(verificarYMostrarAlertas, 300000);
    });
</script>
@endif
