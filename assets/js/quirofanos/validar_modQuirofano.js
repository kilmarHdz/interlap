document.addEventListener('DOMContentLoaded', function() {
    var mod_quirofanoForm = document.getElementById('mod_quirofano');
    if (mod_quirofanoForm !== null) {
        mod_quirofanoForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre_quirofano = document.getElementById('nombre_quirofano').value;

            if (nombre_quirofano == "") {
                document.getElementById('quirofanodiv').innerHTML = "<div class='mensajeerror'>Nombre de Quirófano es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 