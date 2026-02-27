document.addEventListener('DOMContentLoaded', function() {
    var mod_grupo_notas_pteForm = document.getElementById('mod_grupo_notas_pte');
    if (mod_grupo_notas_pteForm !== null) {
        mod_grupo_notas_pteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let fecha = document.getElementById('fechacirugia').value;
            let pid = document.getElementById('pid').value;
            let id = document.getElementById('id').value;
                
            if(fecha == ""){
                document.getElementById('grupodiv').innerHTML = "<div class='mensajeerror'>La Fecha es obligatoria.</div>";
                return;
            }
        
            const xhr = new XMLHttpRequest();
            const url = `../../interlap/sistema/controllers/notas_enfermeria/verificar_grupo_pte.php`;

            const query = `SELECT count(id) FROM notasindex WHERE fechacirugia = '${fecha}' and pid = '${pid}' and id != '${id}'`;

            xhr.onreadystatechange = function() {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        const reschequear = JSON.parse(xhr.responseText);
                        console.log(reschequear);
                        // Realiza las acciones adicionales con los datos obtenidos
                        if(reschequear > 0){
                            document.getElementById('grupodiv').innerHTML = "<div class='mensajeerror'>Ya existe un grupo para este paciente con esta fecha.</div>";
                            return;
                        }

                        // Continúa con el envío del formulario
                        mod_grupo_notas_pteForm.submit();
                    }else{
                        console.error('Error en la solicitud:', xhr.status);
                    }
                }
            };

            xhr.open('GET', `${url}?query=${encodeURIComponent(query)}`);
            xhr.send();
        });
    }
}); 