document.addEventListener('DOMContentLoaded', function() {
    var mod_tipos_tecnicosForm = document.getElementById('mod_tipos_tecnicos');
    if (mod_tipos_tecnicosForm !== null) {
        mod_tipos_tecnicosForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nom_tipo_tecnico = document.getElementById('nom_tipo_tecnico').value;

            if (nom_tipo_tecnico == "") {
                document.getElementById('tipotecnicodiv').innerHTML = "<div class='mensajeerror'>Nombre de Tipo Técnico es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 