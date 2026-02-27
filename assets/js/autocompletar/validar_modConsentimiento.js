document.addEventListener('DOMContentLoaded', function() {
    var modconsentimientoForm = document.getElementById('mod_cosentimiento');
    if (modconsentimientoForm !== null) {
        modconsentimientoForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre = document.getElementById('nombre').value;
            let consisteen = document.getElementById('consisteen').value;
            let complicaciones = document.getElementById('complicacion').value;

            if (nombre == "") {
                document.getElementById('moddiv').innerHTML = "<div class='mensajeerror'>Nombre del Consentimiento es obligatorio.</div>";
                return;
            }
                
            if(consisteen == ""){
                document.getElementById('moddiv').innerHTML = "<div class='mensajeerror'>El campo Consiste En es obligatorio.</div>";
                return;
            }

            if(complicaciones == ""){
                document.getElementById('moddiv').innerHTML = "<div class='mensajeerror'>El campo Complicaciones es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 