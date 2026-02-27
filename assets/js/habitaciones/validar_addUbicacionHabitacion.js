document.addEventListener('DOMContentLoaded', function() {
    var add_ubicacion_habitacionForm = document.getElementById('add_ubicacion_habitacion');
    if (add_ubicacion_habitacionForm !== null) {
        add_ubicacion_habitacionForm.addEventListener('submit', function(event) {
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