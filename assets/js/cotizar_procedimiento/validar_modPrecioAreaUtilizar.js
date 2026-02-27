document.addEventListener('DOMContentLoaded', function() {
    var mod_area_utilizarForm = document.getElementById('mod_area_utilizar');
    if (mod_area_utilizarForm !== null) {
        mod_area_utilizarForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let factor = document.getElementById('factor_area_utilizar').value;
            let num = 1.0;

            if (factor > num) {
                apprise('El Factor tiene que estar entre 0 y 1.0.');
                return;
            }
        
            this.submit();
        });
    }
});