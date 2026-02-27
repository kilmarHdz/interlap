document.addEventListener('DOMContentLoaded', function() {
    var mod_ubicacion_habitacionForm = document.getElementById('mod_ubicacion_habitacion');
    if (mod_ubicacion_habitacionForm !== null) {
        mod_ubicacion_habitacionForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre_ubicacion = document.getElementById('nombre_ubicacion').value;

            if (nombre_ubicacion == "") {
                document.getElementById('uhabitaciondiv').innerHTML = "<div class='mensajeerror'>Nombre de Ubicación es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 