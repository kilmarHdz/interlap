// document.addEventListener('DOMContentLoaded', function() {
//     var add_cita_pacienteForm = document.getElementById('add_cita_paciente');
//     if (add_cita_pacienteForm !== null) {
//         add_cita_pacienteForm.addEventListener('submit', function(event) {
//             event.preventDefault();

//             let fecha = document.getElementById('fechacita').value;
//             let desde = document.getElementById('desde').value;
//             let duracion_cita = document.getElementById('duracion_cita').value;
//             let medico_nombre = document.getElementById('medico_cita').value;
//             let medico_user = document.getElementById('medico_cita_user').value;

//             if(fecha == ""){
//                 document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>Tiene que escoger la fecha en la que se realizá la cita.</div>";
//                 return;
//             }

//             if(desde == ""){
//                 document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>Tiene que escoger hora de inicio.</div>";
//                 return;
//             }

//             if(duracion_cita == ""){
//                 document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>Tiene que escoger duración de la cita.</div>";
//                 return;
//             }

//             if(medico_nombre == ""){
//                 document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>El Medico es obligatorio.</div>";
//                 return;
//             }

//             function calcularHoraHasta(hora, sumar) {
//                 // Obtener las horas y minutos de la hora ingresada
//                 var [horaBase, minutoBase] = hora.split(':');

//                 // Convertir las horas y minutos a enteros
//                 horaBase = parseInt(horaBase);
//                 minutoBase = parseInt(minutoBase);

//                 // Calcular la cantidad total de minutos
//                 var minutosTotales = horaBase * 60 + minutoBase + sumar;

//                 // Calcular la hora hasta
//                 var horaHasta = Math.floor(minutosTotales / 60) % 24;
//                 var minutoHasta = minutosTotales % 60;

//                 // Formatear la hora hasta en el formato HH:MM
//                 horaHasta = ('0' + horaHasta).slice(-2);
//                 minutoHasta = ('0' + minutoHasta).slice(-2);
//                 var horaHastaFormateada = horaHasta + ':' + minutoHasta;

//                 return horaHastaFormateada;
//             }

//             let hasta = calcularHoraHasta(desde, duracion_cita);

//             let timestampdesde = fecha + " " + desde + ":00";
//             let timestamphasta = fecha + " " + hasta + ":00";

//             const xhr = new XMLHttpRequest();
//             const url = `controllers/citas/verificar_disponibilidad_medico.php`;

//             const query = `SELECT event_id FROM events WHERE medico='${medico_user}' AND ((tipo='Cita' AND modo='Presencial') OR tipo='Cirugia') AND ((start_date <='${timestampdesde}' AND end_date >= '${timestamphasta}') OR (start_date <= '${timestampdesde}' AND end_date > '${timestampdesde}') OR (start_date < '${timestamphasta}' AND end_date >= '${timestamphasta}') OR (start_date > '${timestampdesde}' AND end_date < '${timestamphasta}'))`;

//             xhr.onreadystatechange = function() {
//                 if (xhr.readyState === XMLHttpRequest.DONE) {
//                     if (xhr.status === 200) {
//                         const reschequear = JSON.parse(xhr.responseText).numRows;
//                         console.log(reschequear);
//                         // Realiza las acciones adicionales con los datos obtenidos
//                         if(reschequear >= 1){
//                             document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>Este especialista ya tiene una cita o cirugía asignada en este período.</div>";
//                             return;
//                         }

//                         // Continúa con el envío del formulario
//                         add_cita_pacienteForm.submit();
//                     }else{
//                         console.error('Error en la solicitud:', xhr.status);
//                     }
//                 }
//             };

//             xhr.open('GET', `${url}?query=${encodeURIComponent(query)}`);
//             xhr.send();
//         });
//     }
// });
document.addEventListener('DOMContentLoaded', function () {
    var add_cita_pacienteForm = document.getElementById('add_cita_paciente');

    if (add_cita_pacienteForm !== null) {
        add_cita_pacienteForm.addEventListener('submit', function (event) {
            event.preventDefault();

            let fecha = document.getElementById('fechacita').value;
            let desde = document.getElementById('desde').value;
            let duracion_cita = document.getElementById('duracion_cita').value;
            let medico_nombre = document.getElementById('medico_cita').value;
            let medico_user = document.getElementById('medico_cita_user').value;

            if (fecha === "") {
                document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>Tiene que escoger la fecha en la que se realiza la cita.</div>";
                return;
            }

            if (desde === "") {
                document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>Tiene que escoger hora de inicio.</div>";
                return;
            }

            if (duracion_cita === "") {
                document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>Tiene que escoger duración de la cita.</div>";
                return;
            }

            if (medico_nombre === "") {
                document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>El Médico es obligatorio.</div>";
                return;
            }

            function calcularHoraHasta(hora, sumar) {
                let [horaBase, minutoBase] = hora.split(':').map(Number);
                let minutosTotales = horaBase * 60 + minutoBase + parseInt(sumar);
                let horaHasta = Math.floor(minutosTotales / 60) % 24;
                let minutoHasta = minutosTotales % 60;
                return ('0' + horaHasta).slice(-2) + ':' + ('0' + minutoHasta).slice(-2);
            }

            let hasta = calcularHoraHasta(desde, duracion_cita);

            let timestampdesde = `${fecha} ${desde}:00`;
            let timestamphasta = `${fecha} ${hasta}:00`;

            const payload = {
                medico: medico_user,
                desde: timestampdesde,
                hasta: timestamphasta
            };

            fetch('controllers/citas/verificar_disponibilidad_medico.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.numRows >= 1) {
                        document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>Este especialista ya tiene una cita o cirugía asignada en este período.</div>";
                    } else {
                        add_cita_pacienteForm.submit(); // envía el formulario si no hay conflictos
                    }
                })
                .catch(error => {
                    console.error('Error en la verificación:', error);
                    document.getElementById('citadiv').innerHTML = "<div class='mensajeerror'>Error al verificar disponibilidad del médico.</div>";
                });
        });
    }
});
