document.addEventListener('DOMContentLoaded', function() {
    var diagnostico = document.getElementById('frmSubsecuenteMod');
    var divAdicional = document.getElementById("diagAdicional");
    if (divAdicional) divAdicional.style.display = "block";

    if (diagnostico) {
        diagnostico.addEventListener('change', function () {
            var selectedConsulta = this.value;

            if(selectedConsulta == "") {
                //Mostrar el peso en el input
                document.getElementById('pesoahorita').value = "";

                //Mostrar altura en el input
                document.getElementById('estatura').value = "";

                //Limpiar IMC
                document.getElementById('calculoimc').value = "";

                document.getElementById("cat0").innerHTML = "";

                document.getElementById('mostrarDiagnostico').innerHTML = "<b>...</b>";



                if (divAdicional) divAdicional.style.display = "none";
                return;
            }

            //fetch('https://intercirugia.com/interlap/sistema/controllers/historia_clinica/datosDiagnosticoHx.php?id=' + selectedConsulta)
            fetch('controllers/historia_clinica/datosDiagnosticoHx.php?id=' + selectedConsulta)
                .then(response => response.json())
                .then(data => {
                    const diagnosticosArray = data.diagnostico.split(",");

                    let diagnostico_principal2 = data.diagnostico_principal;

                    var listaHtml = "<b>" + diagnostico_principal2 + "</b>";

                    listaHtml += "<ul>";

                    diagnosticosArray.forEach(diagnostico => {
                        listaHtml += "<li><b>" + diagnostico.trim() + "</b></li>";
                    });

                    listaHtml += "</ul>";

                    //Agregar el listado de elementos en el div
                    document.getElementById('mostrarDiagnostico').innerHTML = listaHtml;

                    //Mostrar el peso en el input
                    document.getElementById('pesoahorita').value = data.peso;

                    //Mostrar altura en el input
                    document.getElementById('estatura').value = data.altura;

                    call0(data.altura);
                })
                .catch(error => console.error(error));


        });
    }
});

function call0(valorEstatura) {
    var pesoAct = document.getElementById("pesoahorita").value;
    var divAdicional = document.getElementById("diagAdicional");

    if(pesoAct < 0) {
        pesoAct = pesoAct * (-1);
    }

    if(isNaN(pesoAct)) {
        document.getElementById("calculoimc").value = "error";
    } else {
        valorEstatura = valorEstatura/100;

        estatcuad = valorEstatura * valorEstatura;

        pesoAct = pesoAct/(2.2);

        imc = pesoAct/estatcuad;

        imc = Math.round(imc*10)/10;

        document.getElementById("calculoimc").value = imc;
        var diagnostico_old = document.getElementById("categoriaIMC")
        diagnostico_old.style.display = "none";

        if(imc < 18.5){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Bajo Peso";
            divAdicional.style.display = "block";
        }

        if(imc >= 18.5 && imc <= 24.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Normal";
            divAdicional.style.display = "none";
        }

        if(imc >= 25 && imc <= 29.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Sobrepeso";
            divAdicional.style.display = "block";
        }

        if(imc >= 30 && imc <= 34.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Obesidad grado I";
            divAdicional.style.display = "block";
        }

        if(imc >= 35 && imc <= 39.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Obesidad grado II";
            divAdicional.style.display = "block";
        }

        if(imc >= 40 && imc <= 49.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Obesidad grado III";
            divAdicional.style.display = "block";
        }

        if(imc >= 50 && imc <= 59.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Súper-Obesidad";
            divAdicional.style.display = "block";
        }

        if(imc >= 60){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Súper-Súper-Obesidad";
            divAdicional.style.display = "block";
        }
    }
}
