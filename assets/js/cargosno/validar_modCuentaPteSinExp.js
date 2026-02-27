document.addEventListener('DOMContentLoaded', function() {
    var mod_grupo_cuentaForm = document.getElementById('mod_grupo_cuenta');
    if (mod_grupo_cuentaForm !== null) {
        mod_grupo_cuentaForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let fechacirugia = document.getElementById('fechacirugia').value;
        
            if(fechacirugia == ""){
                apprise('La Fecha es obligatoria.');
                return;
            }
        
            this.submit();
        });
    }
});  