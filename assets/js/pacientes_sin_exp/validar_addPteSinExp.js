document.addEventListener('DOMContentLoaded', function() {
    var add_pte_sin_expForm = document.getElementById('add_pte_sin_exp');
    if (add_pte_sin_expForm !== null) {
        add_pte_sin_expForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre1 = document.getElementById('nombres').value;
            let apellido1 = document.getElementById('apellidos').value;
            let fechanac = document.getElementById('fechanac').value;
            let email = document.getElementById('email').value;
            let celular = document.getElementById('celular').value;
        
            if(apellido1 == ""){
                apprise('El campo apellidos es obligatorio');
                return;
            }

            if (nombre1 == "") {
                apprise('El campo nombres es obligatorio');
                return;
            }
                
            if(fechanac == ""){
                apprise('La Fecha de Nacimiento es obligatoria');
                return;
            }
                
            if(email == ""){
                apprise('El Correo Electrónico es obligatorio');
                return;
            }

            if(email != ""){
                var emailRegex = /^[A-Za-z0-9_\-\.]+\@[A-Za-z0-9_\-\.]+\.[A-Za-z]{2,4}$/;
                if (!emailRegex.test(email)) {
                    apprise('Formato de Correo Electrónico inválido. Utilice el formato: nombre@dominio.com');
                    return;
                }
            }

            if(celular != ""){
                if(celular.length < 5){
                    apprise('El Celular debe tener un minimo de 5 caracteres');
                    return;
                }

                if (/[^0-9\(\)\- \_]/.test(celular)) {
                    apprise('Celular solo permite dígitos 0-9 y los símbolos: - _ ( )');
                    return;
                }
            }
        
            this.submit();
        });
    }
});  