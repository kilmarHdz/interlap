document.addEventListener('DOMContentLoaded', function() {
    var add_notas_pteForm = document.getElementById('add_notas_pte');
    if (add_notas_pteForm !== null) {
        add_notas_pteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let fecha = document.getElementById('fecha').value;
            let hora = document.getElementById('hora').value;
            let contenido = document.getElementById('contenido').value;
                
            if(fecha == ""){
                document.getElementById('notadiv').innerHTML = "<div class='mensajeerror'>La Fecha es obligatoria.</div>";
                return;
            }

            if(hora == ""){
                document.getElementById('notadiv').innerHTML = "<div class='mensajeerror'>La Hora es obligatoria.</div>";
                return;
            }

            if(hora != ""){
                const horaRegex = /^([01]?[0-9]|2[0-3]):[0-5][0-9]$/;
                if(!horaRegex.test(hora)) {
                    document.getElementById('notadiv').innerHTML = "<div class='mensajeerror'>Formato de hora inválido. Use HH:MM (ej: 14:30).</div>";
                    return;
                }
            }

            if(contenido == ""){
                document.getElementById('notadiv').innerHTML = "<div class='mensajeerror'>El Contenido de la nota es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 