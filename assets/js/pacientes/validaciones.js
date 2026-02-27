document.addEventListener('DOMContentLoaded', function() {
    var addpacienteForm = document.getElementById('addpaciente');
    if (addpacienteForm !== null) {
        addpacienteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let nombre1 = document.getElementById('nombre1').value;
            let apellido1 = document.getElementById('apellido1').value;
            let sexo = document.getElementById('sexo').value;
            let fechanac = document.getElementById('fechanac').value;
            let email = document.getElementById('email').value;
            let numdoc = document.getElementById('numdoc').value;
            let pais = document.getElementById('pais').value;
            let codigopostal = document.getElementById('codigopostal').value;
            
            let departamento1 = document.getElementById('departamento_ss').value;
            let departamento2 = document.getElementById('departamento_hn').value;
            let departamento3 = document.getElementById('departamento_nc').value;
            let departamento4 = document.getElementById('departamento_gt').value;
            let departamento5 = document.getElementById('departamento_us').value;
            let departamento6 = document.getElementById('departamento_otros').value;

            let departamentos = [departamento1, departamento2, departamento3, departamento4, departamento5, departamento6];
            let departamento = "";

            for (let i = 0; i < departamentos.length; i++) {
                let dep = departamentos[i];
                if (dep !== "") {
                    departamento = dep;
                    break;
                }
            }

            let municipio1 = document.getElementById('municipio1').value;
            let municipio2 = document.getElementById('municipio2').value;
            let municipio3 = document.getElementById('municipio3').value;
            let municipio4 = document.getElementById('municipio4').value;
            let municipio5 = document.getElementById('municipio5').value;
            let municipio6 = document.getElementById('municipio6').value;
            let municipio7 = document.getElementById('municipio7').value;
            let municipio8 = document.getElementById('municipio8').value;
            let municipio9 = document.getElementById('municipio9').value;
            let municipio10 = document.getElementById('municipio10').value;
            let municipio11 = document.getElementById('municipio11').value;
            let municipio12 = document.getElementById('municipio12').value;
            let municipio13 = document.getElementById('municipio13').value;
            let municipio14 = document.getElementById('municipio14').value;

            let ciudad = document.getElementById('ciudad').value;
            let direccion = document.getElementById('direccion').value;
            let ocupacion = document.getElementById('ocupacion').value;
            let telefono = document.getElementById('telefono').value;
            let celular = document.getElementById('celular').value;
            let teloficina = document.getElementById('teloficina').value;
            let referidopor = document.getElementById('referidopor').value;

            let elseguro = document.getElementById('elseguro').value;
            let seguro = document.getElementById('seguro').value;
            let poliza = document.getElementById('poliza').value;

            let limite = document.getElementById('limite').value;
            let plazomaximo = document.getElementById('plazomaximo').value;
            let pac_privado = document.getElementById('pac_privado').value;
            let medicoprincipal = document.getElementById('medicoprincipal').value;
        
            if(apellido1 == ""){
                apprise('El campo apellidos es obligatorio');
                return;
            }

            if (nombre1 == "") {
                apprise('El campo nombres es obligatorio');
                return;
            }
                
            if(sexo == ""){
                apprise('Sexo es obligatorio');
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

            if(numdoc == ""){
                apprise('El numero de doc es obligatorio');
                return;
            }

            if (numdoc !== "") {
                var regex = /[^0-9A-Za-z\- ]/;
                if (regex.test(numdoc)) {
                    apprise("Sólo se permiten Números, letras y guión (-) en No. de Documento");
                    return;
                }
            }

            if(pais == ""){
                apprise('El País es obligatorio');
                return;
            }

            if(pais != "GTAAA" && pais != "SVAAA" && pais != "HNAAA" && pais != "NIAAA"){
                if(codigopostal == ""){
                    apprise('El Codigo Postal es obligatorio');
                    return;
                }
            }

            if(departamento == ""){
                apprise('El Departamento/Estado es obligatorio');
                return;
            }

            if(pais == "SVAAA"){
                if(departamento == "01"){
                    if(municipio1 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "02"){
                    if(municipio2 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "03"){
                    if(municipio3 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "04"){
                    if(municipio4 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "05"){
                    if(municipio5 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "06"){
                    if(municipio6 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "07"){
                    if(municipio7 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "08"){
                    if(municipio8 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "09"){
                    if(municipio9 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "10"){
                    if(municipio10 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "11"){
                    if(municipio11 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "12"){
                    if(municipio12 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "13"){
                    if(municipio13 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }else if(departamento == "14"){
                    if(municipio14 == ""){
                        apprise('La Ciudad es obligatoria');
                        return;
                    }
                }
            }else{
                if(ciudad == ""){
                    apprise('La Ciudad es obligatoria');
                    return;
                }
            }
                
            if(direccion == ""){
                apprise('La Dirección es obligatoria');
                return;
            }
                
            if(ocupacion == ""){
                apprise('La Ocupación es obligatoria');
                return;
            }

            let telefonosvacios = 0;

            if(telefono != ""){
                if(telefono.length < 5){
                    apprise('El Telefono de Casa debe tener un minimo de 5 caracteres');
                    return;
                }

                if (/[^0-9\(\)\- \_]/.test(telefono)) {
                    apprise('El Teléfono de Casa solo permite dígitos 0-9 y los símbolos: - _ ( )');
                    return;
                }
            }else{
                telefonosvacios++;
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
            }else{
                telefonosvacios++;
            }

            if(teloficina != ""){
                if(teloficina.length < 5){
                    apprise('El Telefono de Oficina debe tener un minimo de 5 caracteres');
                    return;
                }

                if (/[^0-9\(\)\- \_]/.test(teloficina)) {
                    apprise('Telefono de Oficina solo permite dígitos 0-9 y los símbolos: - _ ( )');
                    return;
                }
            }else{
                telefonosvacios++;
            }

            if(telefonosvacios > 1){
                apprise('Debe ingresar por lo menos 2 teléfonos (Casa, Celular u Oficina)');
                return;
            }
                
            if(referidopor == ""){
                apprise('Referido por es obligatorio');
                return;
            }

            if(pac_privado == "s"){
                if(medicoprincipal == ""){
                    apprise('Si el paciente será privado tiene que asignarle un médico principal.');
                    return;
                }
            }

            if(elseguro == ""){
                apprise('Indique si el paciente posee seguro médico');
                return;
            }
                
            if(elseguro == "si"){
                if(seguro == ""){
                    apprise('Seleccionó que el paciente SI posee seguro médico. Indique compañía de seguro');
                    return;
                }
                
                if(poliza == ""){
                    apprise('Seleccionó que el paciente SI posee seguro médico. Indique Número de Póliza');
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
        
            this.submit();
        });
    }
});  