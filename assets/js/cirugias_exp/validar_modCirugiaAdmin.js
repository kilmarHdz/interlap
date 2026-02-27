document.addEventListener('DOMContentLoaded', function() {
    var update_cirugia_con_expForm = document.getElementById('update_cirugia_con_exp');
    if (update_cirugia_con_expForm !== null) {
        update_cirugia_con_expForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let fechacirugia = document.getElementById('fechacirugia').value;
            let paciente = document.getElementById('inputString_pte_exp').value;
            let desde = document.getElementById('desde').value;
            let duracion_cirugia = document.getElementById('duracion_cirugia').value;
            let procedimiento = document.getElementById('procedimiento_con_exp').value;
            let cirujano = document.getElementById('cirujano_principal_exp').value;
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
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>La Duración de Cirugía es Obligatoria.</div>";
                return;
            }

            if(paciente == "" || paciente === null){
                if(document.getElementById('id_pac') == null){
                    document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Paciente es Obligatorio.</div>";
                    return;
                }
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