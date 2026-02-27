document.addEventListener('DOMContentLoaded', function() {
    var mod_perfil_usuarioForm = document.getElementById('mod_perfil_usuario');
    if (mod_perfil_usuarioForm !== null) {
        mod_perfil_usuarioForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombres = document.getElementById('nombres_user').value;
            let apellidos = document.getElementById('apellidos_user').value;
            let npwd = document.getElementById('npwd').value;
            let rnpwd = document.getElementById('rnpwd').value;
            let fechanac = document.getElementById('fechanac_user').value;
            let email = document.getElementById('email_inst_user').value;
            let telefono = document.getElementById('telefono_user').value;
            let numdoc = document.getElementById('dui_user').value;
            let direccion = document.getElementById('direccion_user').value;
        
            if(apellidos == ""){
                document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>El campo Apellidos es obligatorio.</div>";
                return;
            }

            if (nombres == "") {
                document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>El campo Nombres es obligatorio.</div>";
                return;
            }

            if(npwd != "" && rnpwd == ""){
                document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>Si va a cambiar la contraseña, ambas son obligatorias.</div>";
                exit();
            }
    
            if(npwd == "" && rnpwd != ""){
                document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>Si va a cambiar la contraseña, ambas son obligatorias.</div>";
                exit();
            }
    
            if(npwd != "" && rnpwd != ""){
                if(npwd != rnpwd){
                    document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>Ambas contraseñas deben ser iguales.</div>";
                    exit();
                }
            }

            if(fechanac == ""){
                document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>La Fecha de Nacimiento es obligatoria.</div>";
                return;
            }
                
            if(email == ""){
                document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>El Correo Electrónico es obligatorio.</div>";
                return;
            }

            if(email != ""){
                var emailRegex = /^[A-Za-z0-9_\-\.]+\@[A-Za-z0-9_\-\.]+\.[A-Za-z]{2,4}$/;
                if (!emailRegex.test(email)) {
                    document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>Formato de Correo Electrónico inválido. Utilice el formato: nombre@dominio.com.</div>";
                    return;
                }
            }

            if(telefono != ""){
                if(telefono.length < 5){
                    document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>El Telefono debe tener un minimo de 5 caracteres.</div>";
                    return;
                }
            }
                
            if(numdoc == ""){
                document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>El numero de DUI es obligatorio.</div>";
                return;
            }

            if (numdoc !== "") {
                var regex = /[^0-9A-Za-z\- ]/;
                if (regex.test(numdoc)) {
                    document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>Sólo se permiten Números, letras y guión (-) en No. de Documento.</div>";
                    return;
                }
            }
                
            if(direccion == ""){
                document.getElementById('perfildiv').innerHTML = "<div class='mensajeerror'>La Dirección es obligatoria.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 