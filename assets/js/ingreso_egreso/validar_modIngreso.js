document.addEventListener('DOMContentLoaded', function() {
    var mod_ingresoForm = document.getElementById('mod_ingreso');
    if (mod_ingresoForm !== null) {
        mod_ingresoForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let fechaingreso = document.getElementById('fecha').value;
            let familiar = document.getElementById('familiar').value;
            let medico_name = document.getElementById('medico_a_cargo').value;
            let diagnostico = document.getElementById('diagnostico').value;
            let fechaegreso = document.getElementById('fechaegreso').value;
            let horaingreso = document.getElementById('hora').value;
            let horaegreso = document.getElementById('horaegreso').value;

            // Obtener la fecha actual
            var fechaActual = new Date(); // Esto representa la fecha y hora actuales

            // Sumar un día a la fecha actual
            fechaActual.setDate(fechaActual.getDate() + 1);

            // Obtener el año, mes y día de la fecha actual actualizada
            var anio = fechaActual.getFullYear();
            var mes = fechaActual.getMonth() + 1; // Los meses van de 0 a 11, se suma 1 para obtener el mes correcto
            var dia = fechaActual.getDate();

            // Formatear la fecha actualizada
            var fechaActualizada = anio + '-' + (mes < 10 ? '0' : '') + mes + '-' + (dia < 10 ? '0' : '') + dia;

            if (familiar == "") {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>Familiar Responsable es obligatorio.</div>";
                return;
            }

            if (medico_name == "") {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>Médico a Cargo es obligatorio.</div>";
                return;
            }

            if (diagnostico == "") {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>Diagnostico de Ingreso es obligatorio.</div>";
                return;
            }

            if (fechaegreso < fechaingreso) {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>La Fecha Egreso debe ser mayor o igual a Fecha Ingreso.</div>";
                return;
            }

            if (fechaegreso > fechaActualizada) {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>La Fecha Egreso solo puede ser mayor un día a la Fecha Actual.</div>";
                return;
            }

            if (fechaegreso == fechaingreso) {
                if(horaegreso < horaingreso){
                    document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>La Hora Egreso debe ser mayor a Hora Ingreso.</div>";
                    return;
                }
            }
        
            this.submit();
        });
    }
}); 