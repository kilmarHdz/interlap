document.addEventListener('DOMContentLoaded', function() {
    var add_abono_cuenta_cargosnoForm = document.getElementById('add_abono_cuenta_cargosno');
    if (add_abono_cuenta_cargosnoForm !== null) {
        add_abono_cuenta_cargosnoForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let fechapago = document.getElementById('fechapago').value;
            let pago = document.getElementById('pago').value;
            let metodo = document.getElementById('metodo').value;
            let cuenta = document.getElementById('cuenta').value;
            let chequenumero = document.getElementById('chequenumero').value;
            let pos = document.getElementById('pos').value;
        
            if(metodo == "Efectivo"){
                if(pago == ""){
                    apprise('Monto del Pago es obligatorio.');
                    return;
                }

                if(pago != ""){
                    if(isNaN(pago)){
                        apprise('El Abono debe ser cantidad válida.');
                        return;
                    }

                    if(pago <= 0){
                        apprise('El Abono no puede ser Cero o Negativo.');
                        return;
                    }
                }

                if(fechapago == ""){
                    apprise('Fecha del Abono es obligatoria.');
                    return;
                }

                if(cuenta == ""){
                    apprise('Cuenta a Abonar es obligatoria.');
                    return;
                }
            }

            if(metodo == "Tarjeta"){
                if(pago == ""){
                    apprise('Monto del Pago es obligatorio.');
                    return;
                }

                if(pago != ""){
                    if(isNaN(pago)){
                        apprise('El Abono debe ser cantidad válida.');
                        return;
                    }

                    if(pago <= 0){
                        apprise('El Abono no puede ser Cero o Negativo.');
                        return;
                    }
                }

                if(fechapago == ""){
                    apprise('Fecha del Abono es obligatoria.');
                    return;
                }

                if(cuenta == ""){
                    apprise('Cuenta a Abonar es obligatoria.');
                    return;
                }

                if(pos == ""){
                    apprise('POS es obligatorio.');
                    return;
                }
            }

            if(metodo == "Cheque"){
                if(pago == ""){
                    apprise('Monto del Pago es obligatorio.');
                    return;
                }

                if(pago != ""){
                    if(isNaN(pago)){
                        apprise('El Abono debe ser cantidad válida.');
                        return;
                    }

                    if(pago <= 0){
                        apprise('El Abono no puede ser Cero o Negativo.');
                        return;
                    }
                }

                if(fechapago == ""){
                    apprise('Fecha del Abono es obligatoria.');
                    return;
                }

                if(cuenta == ""){
                    apprise('Cuenta a Abonar es obligatoria.');
                    return;
                }

                if(chequenumero == ""){
                    apprise('Número de cheque es obligatorio.');
                    return;
                }
            }
        
            this.submit();
        });
    }
});  