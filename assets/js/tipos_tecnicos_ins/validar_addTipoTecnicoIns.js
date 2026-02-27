document.addEventListener('DOMContentLoaded', function() {
    var add_tipos_tecnicosForm = document.getElementById('add_tipos_tecnicos');
    if (add_tipos_tecnicosForm !== null) {
        add_tipos_tecnicosForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nom_tipo_tecnico = document.getElementById('nom_tipo_tecnico').value;

            if (nom_tipo_tecnico == "") {
                document.getElementById('tipotecnicodiv').innerHTML = "<div class='mensajeerror'>Nombre del Tipo Técnico es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 