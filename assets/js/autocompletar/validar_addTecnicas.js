document.addEventListener('DOMContentLoaded', function() {
    var addtecnicaForm = document.getElementById('add_tecnica');
    if (addtecnicaForm !== null) {
        addtecnicaForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre = document.getElementById('nombre').value;
            let detalle = document.getElementById('detalle').value;

            if (nombre == "") {
                document.getElementById('recetadiv').innerHTML = "<div class='mensajeerror'>Nombre de Técnica es obligatorio.</div>";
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