document.addEventListener('DOMContentLoaded', function() {
    var add_paquete_preestablecido_cirugiaForm = document.getElementById('add_paquete_preestablecido_cirugia');
    if (add_paquete_preestablecido_cirugiaForm !== null) {
        add_paquete_preestablecido_cirugiaForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let especialidad = document.getElementById('especialidad_paquete_pre').value;
            let cirugia = document.getElementById('cirugia_paquete_pre').value;
            let tiempo = document.getElementById('tiempo_paquete_pre').value;
            let dias = document.getElementById('dias_paquete_pre').value;
            let anestesia = document.getElementById('anestesia_paquete_pre').value;
            let total_meds = document.getElementById('total_meds').value;
            let total_insumos = document.getElementById('total_insumos').value;
            let total_equipos = document.getElementById('total_equipos').value;
            let total_servicios = document.getElementById('total_servicios').value;
            let total_examenes = document.getElementById('total_examenes').value;
            let total_alimentos = document.getElementById('total_alimentos').value;
            let precio_paquete = document.getElementById('precio_paquete_pre').value;

            if(especialidad == "" || especialidad === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Especialidad es obligatoria.</div>";
                return;
            }

            if(cirugia == "" || cirugia === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Nombre de Cirugía es obligatorio.</div>";
                return;
            }

            if(tiempo == "" || tiempo === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Duración de Procedimiento es obligatorio.</div>";
                return;
            }

            if(dias == "" || dias === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Días de Estancia es obligatorio.</div>";
                return;
            }

            if(anestesia == "" || anestesia === null){
                document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Tipo de Anestesia es obligatorio.</div>";
                return;
            }

            if (total_meds !== "") {
                var regex = /^-?\d+(\.\d+)?$/;
                if (!regex.test(total_meds)) {
                  document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Sólo se permiten números enteros o decimales en Total de medicamentos.</div>";
                  return;
                }
            }

            if (total_insumos !== "") {
                var regex = /^-?\d+(\.\d+)?$/;
                if (!regex.test(total_insumos)) {
                  document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Sólo se permiten números enteros o decimales en Total de Insumos.</div>";
                  return;
                }
            }

            if (total_equipos !== "") {
                var regex = /^-?\d+(\.\d+)?$/;
                if (!regex.test(total_equipos)) {
                  document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Sólo se permiten números enteros o decimales en Total de Equipos.</div>";
                  return;
                }
            }

            if (total_servicios !== "") {
                var regex = /^-?\d+(\.\d+)?$/;
                if (!regex.test(total_servicios)) {
                  document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Sólo se permiten números enteros o decimales en Total de Servicios.</div>";
                  return;
                }
            }

            if (total_examenes !== "") {
                var regex = /^-?\d+(\.\d+)?$/;
                if (!regex.test(total_examenes)) {
                  document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Sólo se permiten números enteros o decimales en Total de Exámenes.</div>";
                  return;
                }
            }

            if (total_alimentos !== "") {
                var regex = /^-?\d+(\.\d+)?$/;
                if (!regex.test(total_alimentos)) {
                  document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Sólo se permiten números enteros o decimales en Total de Alimentos.</div>";
                  return;
                }
            }

            if (precio_paquete !== "") {
                var regex = /^-?\d+(\.\d+)?$/;
                if (!regex.test(precio_paquete)) {
                  document.getElementById('resdiv').innerHTML = "<div class='mensajeerror'>Sólo se permiten números enteros o decimales en Precio en Paquete.</div>";
                  return;
                }
            }
        
            this.submit();
        });
    }
}); 