document.addEventListener('DOMContentLoaded', function() {
    var mod_grupo_indicaciones_conjuntasForm = document.getElementById('mod_grupo_indicaciones_conjuntas');
    if (mod_grupo_indicaciones_conjuntasForm !== null) {
        mod_grupo_indicaciones_conjuntasForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre_conjuntas = document.getElementById('nombre_conjuntas').value;

            if (nombre_conjuntas == "") {
                document.getElementById('grupodiv').innerHTML = "<div class='mensajeerror'>El Nombre del Grupo es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 