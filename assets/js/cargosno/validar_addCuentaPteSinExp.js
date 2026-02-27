document.addEventListener('DOMContentLoaded', function() {
    var add_grupo_cuentaForm = document.getElementById('add_grupo_cuenta');
    if (add_grupo_cuentaForm !== null) {
        add_grupo_cuentaForm.addEventListener('submit', function(event) {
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