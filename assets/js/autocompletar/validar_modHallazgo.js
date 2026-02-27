document.addEventListener('DOMContentLoaded', function() {
    var modhallazgoForm = document.getElementById('mod_hallazgo');
    if (modhallazgoForm !== null) {
        modhallazgoForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre = document.getElementById('nombre').value;
            let detalle = document.getElementById('detalle').value;

            if (nombre == "") {
                document.getElementById('moddiv').innerHTML = "<div class='mensajeerror'>Nombre de Hallazgo es obligatorio.</div>";
                return;
            }
                
            if(detalle == ""){
                document.getElementById('moddiv').innerHTML = "<div class='mensajeerror'>Detalle es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 