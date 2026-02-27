document.addEventListener('DOMContentLoaded', function() {
    var mod_edad_del_pacienteForm = document.getElementById('mod_edad_del_paciente');
    if (mod_edad_del_pacienteForm !== null) {
        mod_edad_del_pacienteForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let factor = document.getElementById('factor_edad_paciente').value;
            let num = 5;

            if (factor > num) {
                apprise('El Factor tiene que estar entre 0.01 y 5.');
                return;
            }
        
            this.submit();
        });
    }
}); 