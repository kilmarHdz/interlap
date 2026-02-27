function mostrarOcultarMedico(valor) {
  var divMedico = document.getElementById("oculto");
  if (valor === "s") {
    divMedico.style.display = "block";
    document.getElementById("medico").setAttribute("required", "required");
  } else {
    divMedico.style.display = "none";
    document.getElementById("medico").removeAttribute("required");
    document.getElementById("medico").value = "";
  }
}

function buscarMedico(valor) {
  // if (valor.length < 3) {
  //     document.getElementById('resultados_medico').innerHTML = '';
  //     return;
  // }
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cBuscar_medico.php?nombre=" +
      encodeURIComponent(valor),
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      document.getElementById("resultados_medico").innerHTML =
        this.responseText;
    }
  };
  xhr.send();
}

function seleccionarMedico(login, nombre) {
  document.getElementById("medico").value = nombre;
  document.getElementById("usuario").value = login;
  document.getElementById("resultados_medico").innerHTML = "";
}
