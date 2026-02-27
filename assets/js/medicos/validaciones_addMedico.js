document.addEventListener('DOMContentLoaded', function() {
    var addmedicoForm = document.getElementById('addmedico');
    if (addmedicoForm !== null) {
        addmedicoForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let apellidos = document.getElementById('apellidos').value;
            let nombres = document.getElementById('nombres').value;
            let user = document.getElementById('usuariorandom').value;
            let fechanac = document.getElementById('fechanac').value;
            //let dui = document.getElementById('dui').value;
            //let nit = document.getElementById('nit').value;
            let celular = document.getElementById('telefono1').value;
            let telefono = document.getElementById('telefono2').value;
            let email = document.getElementById('email').value;
            let jvpm = document.getElementById('jvpm').value;

            if (apellidos == "") {
                document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>Apellidos del Médico son obligatorios.</div>";
                return;
            }

            if (nombres == "") {
                document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>Nombres del Médico son obligatorios.</div>";
                return;
            }
                
            if(user == ""){
                document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>Nombre de Usuario es obligatorio.</div>";
                return;
            }

            //---------------------------------------Realizar una consulta a través de AJAX-----------------------------------------------
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "../sistema/controllers/medicos/verificar_user.php?user=" + user, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    // Obtener el resultado de la consulta y guardarlo en una variable llamada "resultado"
                    let resultado = xhr.responseText;
                    
                    // Hacer algo con el resultado obtenido
                    console.log(resultado);

                    let verificar_user = resultado;

                    if(verificar_user > 0){
                        document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>El Nombre de Usuario ya esta registrado, por favor intente con uno distinto.</div>";
                        return;
                    }
                }
            };
            xhr.send();
            //-----------------------------------------------------------------------------------------------------------------------------
                
            if(fechanac == ""){
                document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>La Fecha de Nacimiento es obligatoria.</div>";
                return;
            }

            if (fechanac !== "") {
                var fechaNacimiento = new Date(fechanac);
                var fechaActual = new Date();
            
                var edad = fechaActual.getFullYear() - fechaNacimiento.getFullYear();
            
                // Verificar si la edad está fuera del rango permitido
                if (edad < 15 || edad > 100) {
                    document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>La edad debe estar entre 15 y 100 años.</div>";
                    return;
                }
            }

            /*if (dui == "") {
                document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>DUI es obligatorio.</div>";
                return;
            }

            if (nit == "") {
                document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>NIT es obligatorio.</div>";
                return;
            }*/

            if(email != ""){
                var emailRegex = /^[A-Za-z0-9_\-\.]+\@[A-Za-z0-9_\-\.]+\.[A-Za-z]{2,4}$/;
                if (!emailRegex.test(email)) {
                    document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>Formato de Correo Electrónico inválido. Utilice el formato: nombre@dominio.com</div>";
                    return;
                }
            }

            let telefonosvacios = 0;

            if(celular != ""){
                if(celular.length < 8){
                    document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>El Celular debe tener un máximo de 8 caracteres.</div>";
                    return;
                }

                if (/[^0-9]/.test(celular)) {
                    document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>Celular solo permite dígitos del 0 al 9.</div>";
                    return;
                }
            }else{
                telefonosvacios++;
            }

            if(telefono != ""){
                if(telefono.length < 8){
                    document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>El Telefono debe tener un máximo de 8 caracteres.</div>";
                    return;
                }

                if (/[^0-9]/.test(telefono)) {
                    document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>El Teléfono solo permite dígitos del 0 al 9.</div>";
                    return;
                }
            }else{
                telefonosvacios++;
            }

            if(telefonosvacios > 1){
                document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>Debe ingresar por lo menos 1 número de contacto.</div>";
                return;
            }

            if (jvpm == "") {
                document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>El JVPM es obligatorio.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 