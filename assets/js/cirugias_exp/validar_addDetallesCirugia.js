document.addEventListener('DOMContentLoaded', function() {
    var add_detalles_cirugia_expForm = document.getElementById('add_detalles_cirugia_exp');
    if (add_detalles_cirugia_expForm !== null) {
        add_detalles_cirugia_expForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let cirugia = document.getElementById('cirugia_exp').value;
            let tipo_cirugia = document.getElementById('tipo_cirugia_exp').value;
            let paquete = document.getElementById('paquete_exp').value;
            let tiempo = document.getElementById('tiempo_exp').value;
            let dias = document.getElementById('dias_exp').value;
            let anestesia = document.getElementById('anestesia_exp').value;
            let edad = document.getElementById('edad_exp').value;

            if(cirugia == "" || cirugia === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Nombre de Cirugía es obligatorio.</div>";
                return;
            }

            if(tipo_cirugia == "" || tipo_cirugia === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Tipo de Cirugía es obligatorio.</div>";
                return;
            }

            if(paquete == "" || paquete === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Tipo de Paquete es obligatorio.</div>";
                return;
            }

            if(tiempo == "" || tiempo === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Tiempo en sala de op. es obligatorio.</div>";
                return;
            }

            if(dias == "" || dias === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Días de estancia hosp. es obligatorio.</div>";
                return;
            }

            if(anestesia == "" || anestesia === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Tipo de anestesia es obligatoria.</div>";
                return;
            }

            if(edad == "" || edad === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Edad del paciente es obligatoria.</div>";
                return;
            }

            if (edad !== "") {
                if (isNaN(edad)) {
                    document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>La edad debe ser cantidad numérica.</div>";
                    return;
                }
            }

            this.submit();
        });
    }
});  