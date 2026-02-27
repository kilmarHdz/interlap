document.addEventListener('DOMContentLoaded', function() {
    var add_desc_cuenta_cargosForm = document.getElementById('add_desc_cuenta_cargos');
    if (add_desc_cuenta_cargosForm !== null) {
        add_desc_cuenta_cargosForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let estedesc1 = document.getElementById('desval1').value;
            let estedesc2 = document.getElementById('desval2').value;
            let estedesc3 = document.getElementById('desval3').value;
            let estedesc4 = document.getElementById('desval4').value;
            let estedesc5 = document.getElementById('desval5').value;
            let estedesc6 = document.getElementById('desval6').value;
            let estedesc7 = document.getElementById('desval7').value;
            let rol = document.getElementById('rol').value;
        
            if (document.getElementById("des1").value != ""){
                if(estedesc1 == ""){
                    apprise("Si escogió cantidad o porcentaje, debe ingresar el valor en descuento de MEDICAMENTOS");
                    return;
                }else{
                    if(document.getElementById("des1").value == "Porcentaje" && (rol == "2" || rol == "15")){
                        if(estedesc1 > 40){
                            apprise("El porcentaje para MEDICAMENTOS tiene que ser entre el 0 y 40%.");
                            return;
                        }
                    }
                    
                    if(isNaN(estedesc1)){
                        apprise("El Descuento de MEDICAMENTOS debe ser cantidad numérica");
                        return;
                    }
                }
            }
                
            if (document.getElementById("des2").value != ""){
                if(estedesc2 == ""){
                    apprise("Si escogió cantidad o porcentaje, debe ingresar el valor en descuento de INSUMOS");
                    return;
                }else{
                    if(document.getElementById("des2").value == "Porcentaje" && (rol == "2" || rol == "15")){
                        if(estedesc2 > 40){
                            apprise("El porcentaje para INSUMOS tiene que ser entre el 0 y 40%.");
                            return;
                        }
                    }
                    
                    if(isNaN(estedesc2)){
                        apprise("El Descuento de INSUMOS debe ser cantidad numérica");
                        return;
                    }
                }
            }

            if (document.getElementById("des7").value != ""){
                if(estedesc7 == ""){
                    apprise("Si escogió cantidad o porcentaje, debe ingresar el valor en descuento de INSUMOS PARA PRESTACIÓN DE SERVICIOS");
                    return;
                }else{
                    if(document.getElementById("des7").value == "Porcentaje" && (rol == "2" || rol == "15")){
                        if(estedesc7 > 40){
                            apprise("El porcentaje para INSUMOS PARA PRESTACIÓN DE SERVICIOS tiene que ser entre el 0 y 40%.");
                            return;
                        }
                    }
                    
                    if(isNaN(estedesc7)){
                        apprise("El Descuento de INSUMOS PARA PRESTACIÓN DE SERVICIOS debe ser cantidad numérica");
                        return;
                    }
                }
            }

            if (document.getElementById("des3").value != ""){
                if(estedesc3 == ""){
                    apprise("Si escogió cantidad o porcentaje, debe ingresar el valor en descuento de ALIMENTOS");
                    return;
                }else{
                    if(document.getElementById("des3").value == "Porcentaje" && (rol == "2" || rol == "15")){
                        if(estedesc3 > 40){
                            apprise("El porcentaje para ALIMENTOS tiene que ser entre el 0 y 40%.");
                            return;
                        }
                    }
                    
                    if(isNaN(estedesc3)){
                        apprise("El Descuento de ALIMENTOS debe ser cantidad numérica");
                        return;
                    }
                }
            }

            if (document.getElementById("des4").value != ""){
                if(estedesc4 == ""){
                    apprise("Si escogió cantidad o porcentaje, debe ingresar el valor en descuento de RENTA DE EQUIPOS");
                    return;
                }else{
                    if(document.getElementById("des4").value == "Porcentaje" && (rol == "2" || rol == "15")){
                        if(estedesc4 > 40){
                            apprise("El porcentaje para RENTA DE EQUIPOS tiene que ser entre el 0 y 40%.");
                            return;
                        }
                    }

                    if(isNaN(estedesc4)){
                        apprise("El Descuento de RENTA DE EQUIPOS debe ser cantidad numérica");
                        return;
                    }
                }
            }

            if (document.getElementById("des5").value != ""){
                if(estedesc5 == ""){
                    apprise("Si escogió cantidad o porcentaje, debe ingresar el valor en descuento de SERVICIOS");
                    return;
                }else{
                    if(document.getElementById("des5").value == "Porcentaje" && (rol == "2" || rol == "15")){
                        if(estedesc5 > 40){
                            apprise("El porcentaje para SERVICIOS tiene que ser entre el 0 y 40%.");
                            return;
                        }
                    }

                    if(isNaN(estedesc5)){
                        apprise("El Descuento de SERVICIOS debe ser cantidad numérica");
                        return;
                    }
                }
            }
            
            if (document.getElementById("des6").value != ""){
                if(estedesc6 == ""){
                    apprise("Si escogió cantidad o porcentaje, debe ingresar el valor en descuento de EXAMENES");
                    return;
                }else{
                    if(document.getElementById("des6").value == "Porcentaje" && (rol == "2" || rol == "15")){
                        if(estedesc6 > 40){
                            apprise("El porcentaje para EXAMENES tiene que ser entre el 0 y 40%.");
                            return;
                        }
                    }

                    if(isNaN(estedesc6)){
                        apprise("El Descuento de EXAMENES debe ser cantidad numérica");
                        return;
                    }
                }
            }
        
            this.submit();
        });
    }
});