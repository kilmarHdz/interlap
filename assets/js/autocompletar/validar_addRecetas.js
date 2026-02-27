document.addEventListener('DOMContentLoaded', function() {
    var addrecetaForm = document.getElementById('add_receta');
    if (addrecetaForm !== null) {
        addrecetaForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre = document.getElementById('nombre').value;
            let detalle = document.getElementById('detalle').value;

            if (nombre == "") {
                document.getElementById('recetadiv').innerHTML = "<div class='mensajeerror'>Nombre de Receta Rápida es obligatorio.</div>";
                return;
            }
                
            if(detalle == ""){
                document.getElementById('recetadiv').innerHTML = "<div class='mensajeerror'>Detalle es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 