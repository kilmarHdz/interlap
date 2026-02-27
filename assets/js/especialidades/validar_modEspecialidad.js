document.addEventListener('DOMContentLoaded', function() {
    var modespecialidadForm = document.getElementById('mod_especialidad');
    if (modespecialidadForm !== null) {
        modespecialidadForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre_especialidad = document.getElementById('nombre_especialidad').value;

            if (nombre_especialidad == "") {
                document.getElementById('especialidaddiv').innerHTML = "<div class='mensajeerror'>Nombre de Especialidad es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 