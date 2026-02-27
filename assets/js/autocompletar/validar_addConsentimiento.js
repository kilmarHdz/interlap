document.addEventListener('DOMContentLoaded', function() {
    var addconsisteForm = document.getElementById('add_consiste');
    if (addconsisteForm !== null) {
        addconsisteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre = document.getElementById('nombre').value;
            let consisteen = document.getElementById('consisteen').value;
            let complicaciones = document.getElementById('complicaciones').value;

            if (nombre == "") {
                document.getElementById('recetadiv').innerHTML = "<div class='mensajeerror'>Nombre del Consentimiento es obligatorio.</div>";
                return;
            }
                
            if(consisteen == ""){
                document.getElementById('recetadiv').innerHTML = "<div class='mensajeerror'>El campo Consiste En es obligatorio.</div>";
                return;
            }

            if(complicaciones == ""){
                document.getElementById('recetadiv').innerHTML = "<div class='mensajeerror'>El campo Complicaciones es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 