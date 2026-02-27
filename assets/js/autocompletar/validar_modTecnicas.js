document.addEventListener('DOMContentLoaded', function() {
    var modtecnicaForm = document.getElementById('mod_tecnica');
    if (modtecnicaForm !== null) {
        modtecnicaForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre = document.getElementById('nombre').value;
            let detalle = document.getElementById('detalle').value;

            if (nombre == "") {
                document.getElementById('moddiv').innerHTML = "<div class='mensajeerror'>Nombre de Técnica es obligatorio.</div>";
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