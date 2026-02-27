document.addEventListener('DOMContentLoaded', function() {
    let addHojaForm = document.getElementById('modHojaForm');

    if(addHojaForm !== null) {
        addHojaForm.addEventListener('submit', function(event) {
            event.preventDefault();

            let familiar = document.getElementById('familiar').value;
            let medico = document.getElementById('medico').value;
            let diagnostico = document.getElementById('diagnostico').value;

            if(familiar === "" || familiar === null) {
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

function borrarHoja(id, idHabitacion) {
    let agree = confirm("PRECAUCIÓN: ¿Seguro desea borrar la hoja de ingreso-egreso?");
    if (agree){
        window.location="index.php?acc=deleteHojaIngresoEgreso&id="+id+"&idHabitacion="+idHabitacion;
     }else{
        return false ;
     }
}