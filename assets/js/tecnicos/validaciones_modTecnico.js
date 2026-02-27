document.addEventListener('DOMContentLoaded', function() {
    var modtecnicoForm = document.getElementById('modtecnico');
    if (modtecnicoForm !== null) {
        modtecnicoForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre = document.getElementById('nombre').value;
            let fechanac = document.getElementById('fechanac').value;
            let celular = document.getElementById('telefono1').value;
            let telefono = document.getElementById('telefono2').value;
            let email = document.getElementById('email').value;
            let jvpm = document.getElementById('jvpm').value;
            let cat = document.getElementById('cat').value;
            let tipo = document.getElementById('tipo').value;

            if (nombre == "") {
                document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>Nombre del Técnico es obligatorio.</div>";
                return;
            }
                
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

                if (/[^0-9\(\)\- \_]/.test(celular)) {
                    document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>Celular solo permite dígitos 0-9.</div>";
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

                if (/[^0-9\(\)\- \_]/.test(telefono)) {
                    document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>El Teléfono solo permite dígitos 0-9.</div>";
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

            if (cat != "" && cat == "Enfermería") {
                if(tipo == ""){
                    document.getElementById('directoriodiv').innerHTML = "<div class='mensajeerror'>Tipo es obligatorio.</div>";
                    return;
                }
            }
        
            this.submit();
        });
    }
}); 