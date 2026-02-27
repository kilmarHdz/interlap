function buscarMunicipios(departamentoCodigo) {
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/obtener_municipios.php?departamento=" +
      departamentoCodigo,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      document.getElementById("municipio").innerHTML = this.responseText;
    }
  };
  xhr.send();
}
