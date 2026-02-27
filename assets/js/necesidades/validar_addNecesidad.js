document.addEventListener('DOMContentLoaded', function() {
    var add_necesidad_pacienteForm = document.getElementById('add_necesidad_paciente');
    if (add_necesidad_pacienteForm !== null) {
        add_necesidad_pacienteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let fechacita = document.getElementById('fechacita').value;
                
            if(fechacita == ""){
                document.getElementById('necesidadesdiv').innerHTML = "<div class='mensajeerror'>La Fecha es obligatoria.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 