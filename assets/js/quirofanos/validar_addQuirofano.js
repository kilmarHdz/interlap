document.addEventListener('DOMContentLoaded', function() {
    var add_quirofanoForm = document.getElementById('add_quirofano');
    if (add_quirofanoForm !== null) {
        add_quirofanoForm.addEventListener('submit', function(event) {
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