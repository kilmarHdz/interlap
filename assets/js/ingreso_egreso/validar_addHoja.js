document.addEventListener('DOMContentLoaded', function() {
    let addHojaForm = document.getElementById('hojaForm');

    if(addHojaForm !== null) {
        addHojaForm.addEventListener('submit', function(event) {
            event.preventDefault();

            let familiar = document.getElementById('familiar').value;
            let medico = document.getElementById('medico').value;
            let diagnostico = document.getElementById('diagnostico').value;
            let habitaciones = document.getElementById('habitacion').value;

            if(habitaciones === "" || habitaciones === null) {
                Swal.fire({
                    icon: 'error',
                    title: 'Seleccione una habitación disponible.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                return;
            }

            if(familiar === "" || familiar === null) {
                Swal.fire({
                    icon: 'error',
                    title: 'Familiar responsable es obligatorio.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                document.getElementById('error_div').innerHTML = "<div class='mensajeerror'>Familiar responsable es obligatorio.</div>";
                return;
            }

            if(medico === "" || medico === null) {
                document.getElementById('error_div').innerHTML = "<div class='mensajeerror'>Médico acargo es obligatorio.</div>";
                return;
            }

            if(diagnostico === "" || diagnostico === null) {
                document.getElementById('error_div').innerHTML = "<div class='mensajeerror'>Diagnóstico de ingreso es obligatorio.</div>";
                return;
            }

            this.submit();
        });
    }
});