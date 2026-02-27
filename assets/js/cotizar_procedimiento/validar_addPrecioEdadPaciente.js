document.addEventListener('DOMContentLoaded', function() {
    var add_edad_pacienteForm = document.getElementById('add_edad_paciente');
    if (add_edad_pacienteForm !== null) {
        add_edad_pacienteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let factor = document.getElementById('factor_paciente').value;
            let num = 5;

            if (factor > num) {
                apprise('El Factor tiene que estar entre 0.01 y 5.');
                return;
            }
        
            this.submit();
        });
    }
}); 