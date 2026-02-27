document.addEventListener('DOMContentLoaded', function() {
    var mod_aseguradoraForm = document.getElementById('mod_aseguradora');
    if (mod_aseguradoraForm !== null) {
        mod_aseguradoraForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre_aseguradora = document.getElementById('nombre_aseguradora').value;
            let tel_habiles = document.getElementById('tel_habiles').value;
            let tel_nohabiles = document.getElementById('tel_nohabiles').value;
            let email = document.getElementById('email').value;
                
            if(nombre_aseguradora == ""){
                document.getElementById('aseguradorasdiv').innerHTML = "<div class='mensajeerror'>Nombre de Aseguradora es obligatorio.</div>";
                return;
            }

            if(tel_habiles != ""){
                if(tel_habiles.length < 5){
                    document.getElementById('aseguradorasdiv').innerHTML = "<div class='mensajeerror'>El Teléfono de Horas Hábiles debe tener un minimo de 5 caracteres.</div>";
                    return;
                }

                if (/[^0-9\(\)\- \_]/.test(tel_habiles)) {
                    document.getElementById('aseguradorasdiv').innerHTML = "<div class='mensajeerror'>El Teléfono de Horas Hábiles solo permite dígitos 0-9 y los símbolos: - _ ( ).</div>";
                    return;
                }
            }

            if(tel_nohabiles != ""){
                if(tel_nohabiles.length < 5){
                    document.getElementById('aseguradorasdiv').innerHTML = "<div class='mensajeerror'>El Teléfono de Horas No Hábiles debe tener un minimo de 5 caracteres.</div>";
                    return;
                }

                if (/[^0-9\(\)\- \_]/.test(tel_nohabiles)) {
                    document.getElementById('aseguradorasdiv').innerHTML = "<div class='mensajeerror'>El Teléfono de Horas No Hábiles solo permite dígitos 0-9 y los símbolos: - _ ( ).</div>";
                    return;
                }
            }

            if(email != ""){
                var emailRegex = /^[A-Za-z0-9_\-\.]+\@[A-Za-z0-9_\-\.]+\.[A-Za-z]{2,4}$/;
                if (!emailRegex.test(email)) {
                    document.getElementById('aseguradorasdiv').innerHTML = "<div class='mensajeerror'>Formato de Correo Electrónico inválido. Utilice el formato: nombre@dominio.com.</div>";
                    return;
                }
            }
        
            this.submit();
        });
    }
}); 