document.addEventListener('DOMContentLoaded', function() {
    var addcirugialistaForm = document.getElementById('add_cirugia_lista');
    if (addcirugialistaForm !== null) {
        addcirugialistaForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre_cirugia = document.getElementById('nombre_cirugia').value;

            if (nombre_cirugia == "") {
                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>Nombre de la Cirugía es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 