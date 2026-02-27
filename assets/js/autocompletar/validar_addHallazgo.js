document.addEventListener('DOMContentLoaded', function() {
    var addhallazgoForm = document.getElementById('add_hallazgo');
    if (addhallazgoForm !== null) {
        addhallazgoForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre = document.getElementById('nombre').value;
            let detalle = document.getElementById('detalle').value;

            if (nombre == "") {
                document.getElementById('recetadiv').innerHTML = "<div class='mensajeerror'>Nombre de Hallazgo es obligatorio.</div>";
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