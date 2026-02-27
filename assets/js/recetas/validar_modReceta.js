document.addEventListener('DOMContentLoaded', function() {
    var mod_receta_pacienteForm = document.getElementById('mod_receta_paciente');
    if (mod_receta_pacienteForm !== null) {
        mod_receta_pacienteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let detalle = document.getElementById('detalle').value;
                
            if(detalle == ""){
                document.getElementById('moddiv').innerHTML = "<div class='mensajeerror'>El Detalle de la Receta es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 