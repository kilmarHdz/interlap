document.addEventListener('DOMContentLoaded', function() {
    var modcirugialistaForm = document.getElementById('mod_cirugia_lista');
    if (modcirugialistaForm !== null) {
        modcirugialistaForm.addEventListener('submit', function(event) {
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