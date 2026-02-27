document.addEventListener('DOMContentLoaded', function() {
    var add_honorario_citaForm = document.getElementById('add_honorario_cita');
    if (add_honorario_citaForm !== null) {
        add_honorario_citaForm.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let monto = document.getElementById('monto').value;

            if(monto == "" || monto === null){
                document.getElementById('honodiv').innerHTML = "<div class='mensajeerror'>El Monto es obligatorio.</div>";
                return;
            }

            if(monto != ""){
                var regex = /^[-+]?[0-9]+(\.[0-9]+)?$/;
                if (!regex.test(monto)) {
                    document.getElementById('honodiv').innerHTML = "<div class='mensajeerror'>El Monto solo permite datos numericos.</div>";
                    return;
                }
            }

            this.submit();
        });
    }
}); 