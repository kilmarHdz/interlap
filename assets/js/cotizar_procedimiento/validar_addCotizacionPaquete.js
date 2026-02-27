document.addEventListener('DOMContentLoaded', function() {
    var add_cotizacion_paqueteForm = document.getElementById('add_cotizacion_paquete');
    if (add_cotizacion_paqueteForm !== null) {
        add_cotizacion_paqueteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let cirugia = document.getElementById('cirugia_paquete').value;
            let especialidad = document.getElementById('especialidad_paquete').value;

            if(especialidad == "" || especialidad === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Especialidad es obligatoria.</div>";
                return;
            }

            if(cirugia == "" || cirugia === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Seleccione una Cirugía de la lista.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 