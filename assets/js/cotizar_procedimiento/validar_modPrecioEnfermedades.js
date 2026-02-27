document.addEventListener('DOMContentLoaded', function() {
    var mod_enfermedades_padeceForm = document.getElementById('mod_enfermedades_padece');
    if (mod_enfermedades_padeceForm !== null) {
        mod_enfermedades_padeceForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let factor = document.getElementById('factor_enfermedades').value;
            let num = 0.99;

            if (factor > num) {
                apprise('El Factor tiene que estar entre 0.01 y 0.9.');
                return;
            }
        
            this.submit();
        });
    }
}); 