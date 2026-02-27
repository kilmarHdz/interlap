document.addEventListener('DOMContentLoaded', function() {
    var modrecetaForm = document.getElementById('mod_receta');
    if (modrecetaForm !== null) {
        modrecetaForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre = document.getElementById('nombre').value;
            let detalle = document.getElementById('detalle').value;

            if (nombre == "") {
                document.getElementById('moddiv').innerHTML = "<div class='mensajeerror'>Nombre de Receta Rápida es obligatorio.</div>";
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