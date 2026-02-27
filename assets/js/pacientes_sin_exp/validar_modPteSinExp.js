document.addEventListener('DOMContentLoaded', function() {
    var mod_pte_sin_expForm = document.getElementById('mod_pte_sin_exp');
    if (mod_pte_sin_expForm !== null) {
        mod_pte_sin_expForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre1 = document.getElementById('nombres').value;
            let apellido1 = document.getElementById('apellidos').value;
            let fechanac = document.getElementById('fechanac').value;
            let email = document.getElementById('email').value;
            //let celular = document.getElementById('celular').value;
            let limite = document.getElementById('limite').value;
            let plazomaximo = document.getElementById('plazomaximo').value;
            let saldoactual = document.getElementById('saldoactual').value;
        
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

            if(limite == ""){
                apprise('Indique el Límite de Crédito');
                return;
            }

            if(limite != ""){
                if (!/^(\d+(\.\d{1,2})?)$/.test(limite)) {
                    apprise('Límite de Crédito tiene que ser cantidad númerica');
                    return;
                }
            }

            if(plazomaximo != ""){
                if(limite == ""){
                    apprise('Al asignar Plazo Máximo tiene que asignar también Límite de Crédito');
                    return;
                }
            }

            if(limite != "" && plazomaximo != ""){
                if(limite < saldoactual){
                    apprise('El Límite de Crédito no puede ser menor a US$ '.saldoactual);
                    return;
                }
            }

            /*if(celular != ""){
                if(celular.length < 5){
                    apprise('El Celular debe tener un minimo de 5 caracteres');
                    return;
                }

                if (/[^0-9\(\)\- \_]/.test(celular)) {
                    apprise('Celular solo permite dígitos 0-9 y los símbolos: - _ ( )');
                    return;
                }
            }*/
        
            this.submit();
        });
    }
});  