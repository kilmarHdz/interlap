document.addEventListener('DOMContentLoaded', function() {
    var add_honorario_medico_cargosForm = document.getElementById('add_honorario_medico_cargos');
    if (add_honorario_medico_cargosForm !== null) {
        add_honorario_medico_cargosForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let doctor = document.getElementById('medico_honorario').value;
            let monto = document.getElementById('monto').value;
        
            if(doctor == ""){
                document.getElementById('resultado_honorario').innerHTML = "<div class='mensajeerror'>El Médico es obligatorio.</div>";
                return;
            }

            if(monto != ""){
                if(monto < 0){
                    document.getElementById('resultado_honorario').innerHTML = "<div class='mensajeerror'>El Monto no puede ser negativo.</div>";
                    return;
                }

                if(monto == 0){
                    document.getElementById('resultado_honorario').innerHTML = "<div class='mensajeerror'>El Monto no puede ser igual a 0.</div>";
                    return;
                }
            }
        
            this.submit();
        });
    }
});  