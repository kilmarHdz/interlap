document.addEventListener('DOMContentLoaded', function() {
    var add_grupo_indicaciones_conjuntasForm = document.getElementById('add_grupo_indicaciones_conjuntas');
    if (add_grupo_indicaciones_conjuntasForm !== null) {
        add_grupo_indicaciones_conjuntasForm.addEventListener('submit', function(event) {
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