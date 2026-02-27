document.addEventListener('DOMContentLoaded', function() {
    var add_receta_pacienteForm = document.getElementById('add_receta_paciente');
    if (add_receta_pacienteForm !== null) {
        add_receta_pacienteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let detalle = document.getElementById('detalle').value;
                
            if(detalle == ""){
                document.getElementById('recetadiv').innerHTML = "<div class='mensajeerror'>El Detalle de la Receta es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 