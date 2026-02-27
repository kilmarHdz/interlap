document.addEventListener('DOMContentLoaded', function() {
    var mod_cirugia_sin_Exp_EnfMedForm = document.getElementById('mod_cirugia_sin_Exp_EnfMed');
    if (mod_cirugia_sin_Exp_EnfMedForm !== null) {
        mod_cirugia_sin_Exp_EnfMedForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let fechacirugia = document.getElementById('fechacirugia').value;
            let paciente = document.getElementById('paciente').value;
            let desde = document.getElementById('desde').value;
            let duracion_cirugia = document.getElementById('duracion_cirugia').value;
            let procedimiento = document.getElementById('procedimiento_pro_sin_exp').value;
            let cirujano = document.getElementById('cirujano_sin_expp').value;
            let quirofano = document.getElementById('quirofano').value;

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
        
            this.submit();
        });
    }
});  