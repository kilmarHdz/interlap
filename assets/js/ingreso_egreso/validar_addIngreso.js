document.addEventListener('DOMContentLoaded', function() {
    var add_ingresoForm = document.getElementById('add_ingreso');
    if (add_ingresoForm !== null) {
        add_ingresoForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let familiar = document.getElementById('familiar').value;
            let medico_name = document.getElementById('medico_a_cargo').value;
            let diagnostico = document.getElementById('diagnostico').value;
            let diagnostico_limpio = diagnostico.trim();

            if (familiar === "") {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>Familiar Responsable es obligatorio.</div>";
                return;
            }

            if (medico_name === "") {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>Médico a Cargo es obligatorio.</div>";
                return;
            }

            if (diagnostico_limpio === "") {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>Diagnóstico de Ingreso es obligatorio.</div>";
                return;
            }

            const regexSoloPalabras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/; 

            if (!regexSoloPalabras.test(diagnostico_limpio)) {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>Diagnóstico solo debe contener letras y espacios. No se permiten números ni otros caracteres especiales.</div>";
                return;
            }

            const palabras = diagnostico_limpio.match(/\S+/g) || [];
            
            if (palabras.length < 1) {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>Diagnóstico debe contener al menos una palabras relacionadas al campo.</div>";
                return;
            }

            // --- Validar Longitud Mínima de 5 caracteres ---
            
            if (diagnostico_limpio.length < 5) {
                document.getElementById('ingresodiv').innerHTML = "<div class='mensajeerror'>Diagnóstico debe tener al menos cinco caracteres válidos.</div>";
                return;
            }
        
            this.submit();
        });
    }
}); 