document.addEventListener('DOMContentLoaded', function() {
    var ingreso = document.getElementById('idIngreso');
    var divAdicional = document.getElementById('diagAdicional');
    if (divAdicional) divAdicional.style.display = 'none';

    if (ingreso) {
        ingreso.addEventListener('change', function () {
            var selectedConsulta = this.value;


            if (selectedConsulta == "") {

                document.getElementById('mostrarDiagnostico').innerHTML = "";

                if (divAdicional) divAdicional.style.display = 'none';
                return;
            }
            //fetch('https://intercirugia.com/interlap/sistema/controllers/historia_clinica/datosIngresoEgreso.php?id=' + selectedConsulta)
            fetch('controllers/historia_clinica/datosIngresoEgreso.php?id=' + selectedConsulta)
                .then(response => response.json())
                .then(data => {
                    //Agregar el listado de elementos en el div
                    document.getElementById('mostrarDiagnostico').innerHTML = "<b>" + data.diagnostico + "</b>";
                })
                .catch(error => console.error(error));
        });
    }
});