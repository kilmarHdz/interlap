document.addEventListener('DOMContentLoaded', function() {

    var addcirsinexpForm = document.getElementById('addcirsinexp');

    if (addcirsinexpForm !== null) {

        addcirsinexpForm.addEventListener('submit', function(event) {

            event.preventDefault();

        

            let fechacirugia = document.getElementById('fechacirugia').value;

            let paciente = document.getElementById('paciente').value;

            let desde = document.getElementById('desde').value;

            let duracion_cirugia = document.getElementById('duracion_cirugia').value;

            let procedimiento = document.getElementById('procedimiento_pro_sin_exp').value;

            let cirujano = document.getElementById('cirujano_sin_exp').value;

            let cirujano_user = document.getElementById('cirujano_user_sin_exp').value;

            let quirofano = document.getElementById('quirofano').value;

            let pagador = document.getElementById('pagador').value;

            let nom_pagador = document.getElementById('nom_pagador').value;



            function calcularHoraHasta(hora, sumar) {

                var [horaBase, minutoBase] = hora.split(':');

                

                horaBase = parseInt(horaBase);

                minutoBase = parseInt(minutoBase);

                

                var minutosSumar = sumar * 60;

                

                var horaHasta = horaBase;

                var minutoHasta = minutoBase + minutosSumar;

                

                if (minutoHasta >= 60) {

                    horaHasta += Math.floor(minutoHasta / 60);

                    minutoHasta %= 60;

                }

                

                if (horaHasta >= 24) {

                    horaHasta %= 24;

                }

                

                horaHasta = ('0' + horaHasta).slice(-2) + ':' + ('0' + minutoHasta).slice(-2);

                

                return horaHasta;

            }



            let hasta = calcularHoraHasta(desde, duracion_cirugia);



            let timestampdesde = fechacirugia + ' ' + desde + ':00';

            let timestamphasta = fechacirugia + ' ' + hasta + ':00';

            

            if(fechacirugia == "" || fechacirugia === null){

                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>La Fecha de Cirugía es Obligatoria.</div>";

                return;

            }



            if(desde == "" || desde === null){

                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>La Hora de Inicio es Obligatoria.</div>";

                return;

            }



            if(duracion_cirugia == "" || duracion_cirugia === null){

                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>La Duración de Cirugía es Obligatoria.</div>";

                return;

            }



            if(paciente == "" || paciente === null){

                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Paciente es Obligatorio.</div>";

                return;

            }



            if(procedimiento == "" || procedimiento === null){

                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Procedimiento es Obligatorio.</div>";

                return;

            }



            if(cirujano == "" || cirujano === null){

                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Cirujano es Obligatorio.</div>";

                return;

            }



            if(quirofano == "" || quirofano === null){

                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Quirofano es Obligatorio.</div>";

                return;

            }



            if(pagador == "Otro" && nom_pagador == ""){

                document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>El Nombre del Pagador es Obligatorio.</div>";

                return;

            }



            //Validar si existe alguna cita o procedimiento/cirugía para el cirujano asignado.

            const xhr = new XMLHttpRequest();

            const url = `controllers/cirugias/verificar_disponibilidad_medico.php`;



            const query = `SELECT event_id FROM events WHERE medico='${cirujano_user}' AND ((tipo='Cita' AND modo='Presencial') OR tipo='Cirugia') AND ((start_date <='${timestampdesde}' AND end_date >= '${timestamphasta}') OR (start_date <= '${timestampdesde}' AND end_date > '${timestampdesde}') OR (start_date < '${timestamphasta}' AND end_date >= '${timestamphasta}') OR (start_date > '${timestampdesde}' AND end_date < '${timestamphasta}'))`;



            xhr.onreadystatechange = function() {

                if (xhr.readyState === XMLHttpRequest.DONE) {

                    if (xhr.status === 200) {

                        const reschequear = JSON.parse(xhr.responseText).numRows;

                        console.log(reschequear);

                        // Realiza las acciones adicionales con los datos obtenidos

                        if(reschequear >= 1){

                            document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>Este especialista ya tiene una cita o cirugía asignada en este período.</div>";

                            return;

                        }



                        // Continúa con el envío del formulario

                        //addcirsinexpForm.submit();

                    }else{

                        console.error('Error en la solicitud:', xhr.status);

                    }

                }

            };



            xhr.open('GET', `${url}?query=${encodeURIComponent(query)}`);

            xhr.send();

            //------------------------------------------------------------------------------------------------------------------------------------------------------------------------



            //Validar si existe algún procedimiento asignado para el quirofano seleccionado.

            const xhrz = new XMLHttpRequest();

            const urlz = `controllers/cirugias/verificar_disponibilidad_medico.php`;



            const query2 = `SELECT event_id FROM events WHERE quirofano='${quirofano}' AND (tipo='Cirugia') AND ((start_date <='${timestampdesde}' AND end_date >= '${timestamphasta}') OR (start_date <= '${timestampdesde}' AND end_date > '${timestampdesde}') OR (start_date < '${timestamphasta}' AND end_date >= '${timestamphasta}') OR (start_date > '${timestampdesde}' AND end_date < '${timestamphasta}'))`;



            xhrz.onreadystatechange = function() {

                if (xhrz.readyState === XMLHttpRequest.DONE) {

                    if (xhrz.status === 200) {

                        const reschequear2 = JSON.parse(xhrz.responseText).numRows;

                        console.log(reschequear2);

                        // Realiza las acciones adicionales con los datos obtenidos

                        if(reschequear2 >= 1){

                            document.getElementById('cirugiadiv').innerHTML = "<div class='mensajeerror'>Ya existe un procedimiento programado para este Quirófano en este período.</div>";

                            return;

                        }



                        // Continúa con el envío del formulario

                        addcirsinexpForm.submit();

                    }else{

                        console.error('Error en la solicitud:', xhrz.status);

                    }

                }

            };



            xhrz.open('GET', `${urlz}?query=${encodeURIComponent(query2)}`);

            xhrz.send();

            //------------------------------------------------------------------------------------------------------------------------------------------------------------------------

        

            //this.submit();

        });

    }

});  