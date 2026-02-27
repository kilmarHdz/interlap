document.addEventListener('DOMContentLoaded', function() {
    var add_enfermedad_padeceForm = document.getElementById('add_enfermedad_padece');
    if (add_enfermedad_padeceForm !== null) {
        add_enfermedad_padeceForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let factor = document.getElementById('factor_enfermedad').value;
            let num = 0.99;

            if (factor > num) {
                apprise('El Factor tiene que estar entre 0.01 y 0.9.');
                return;
            }
        
            this.submit();
        });
    }
}); 