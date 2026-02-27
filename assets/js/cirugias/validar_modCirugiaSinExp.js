document.addEventListener('DOMContentLoaded', function() {
    var mod_cirugia_sin_ExpForm = document.getElementById('mod_cirugia_sin_Exp');
    if (mod_cirugia_sin_ExpForm !== null) {
        mod_cirugia_sin_ExpForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let fechacirugia = document.getElementById('fechacirugia').value;
            let paciente = document.getElementById('paciente').value;
            let desde = document.getElementById('desde').value;
            let duracion_cirugia = document.getElementById('duracion_cirugia').value;
            let procedimiento = document.getElementById('procedimiento_pro_sin_exp').value;
            let cirujano = document.getElementById('cirujano_sin_exp').value;
            let quirofano = document.getElementById('quirofano').value;
            let pagador = document.getElementById('pagador').value;
            let nom_pagador = document.getElementById('nom_pagador').value;

            if(fechacirugia == "" || fechacirugia === null){
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>La Fecha de Cirugía es Obligatoria.</div>";
                return;
            }

            if(desde == "" || desde === null){
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>La Hora de Inicio es Obligatoria.</div>";
                return;
            }

            if(duracion_cirugia == "" || duracion_cirugia === null){
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>La Hora de Finalizacion es Obligatoria.</div>";
                return;
            }

            if(paciente == "" || paciente === null){
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Paciente es Obligatorio.</div>";
                return;
            }

            if(procedimiento == "" || procedimiento === null){
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Procedimiento es Obligatorio.</div>";
                return;
            }

            if(cirujano == "" || cirujano === null){
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Cirujano es Obligatorio.</div>";
                return;
            }

            if(quirofano == "" || quirofano === null){
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Quirofano es Obligatorio.</div>";
                return;
            }

            if(pagador == "Otro" && nom_pagador == ""){
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Nombre del Pagador es Obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
});  