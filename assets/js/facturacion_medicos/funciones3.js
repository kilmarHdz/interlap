function buscarActividadEconomica(valor, idDiv) {
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cBuscar_actividad_economica.php?valor=" +
      encodeURIComponent(valor) +
      "&idDiv=" +
      encodeURIComponent(idDiv),
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      document.getElementById(idDiv).innerHTML = this.responseText;
    }
  };
  xhr.send();
}

function seleccionarActividad(codigo, valor, idDiv) {
  // console.log(idDiv);
  if (idDiv === "resultados_actividad") {
    document.getElementById("codactividadeconomica").value = codigo;
    document.getElementById("actividadeconomica").value = valor;
    document.getElementById("resultados_actividad").innerHTML = "";
  } else if (idDiv === "resultados_actividad2") {
    document.getElementById("codigo_actividad").value = codigo;
    document.getElementById("giro").value = valor;
    document.getElementById("resultados_actividad2").innerHTML = "";
  } else if (idDiv === "resultados_actividad3") {
    document.getElementById("codigoactividad").value = codigo;
    document.getElementById("giro").value = valor;
    document.getElementById("resultados_actividad3").innerHTML = "";
  }
}
document.addEventListener("DOMContentLoaded", function () {
  var form = document.querySelector("#natural form");
  if (form) {
    form.addEventListener("submit", function (e) {
      var pais = document.getElementById("pais1").value;
      if (pais === "SVAAA") {
        var depSelect = document.querySelector(
          '#mostrardepartamentos select[name="departamento"]'
        );
        var munSelect = document.querySelector(
          '#mostrarmunicipios select[name="municipio"]'
        );
        if (!depSelect || !depSelect.value) {
          alert("Seleccione un departamento.");
          e.preventDefault();
          return false;
        }
        if (!munSelect || !munSelect.value) {
          alert("Seleccione un municipio.");
          e.preventDefault();
          return false;
        }
      }
    });
  }
});
//para vmodificarclienteprivado.php
document.addEventListener("DOMContentLoaded", function () {
  var tipoPersonaSelect = document.getElementById("tipopersona");
  console.log(tipoPersonaSelect);
  if (tipoPersonaSelect) {
    mostrarCampos(tipoPersonaSelect.value);
  }
});
document.addEventListener("DOMContentLoaded", function () {
  var pais = document.getElementById("pais");
  console.log(pais);
  if (pais) {
    cambiarPais(pais.value);
  }
});

function mostrarCampos(tipo) {
  if (tipo === "Persona Natural") {
    //mostrar tipo de documento select
    document.getElementById("tipodocumento").style.display = "block";
    document.getElementById("tipodocumentolabel").style.display = "block";
    // document.getElementById("numdocumento").value = "";
    document.getElementById("numdocumentolabel").style.display = "block";
    document.getElementById("numdocumento").style.display = "block";
    //ocultar nombre contacto
    document.getElementById("nomcontacto").value = "";
    document.getElementById("nomcontactolabel").style.display = "none";
    document.getElementById("nomcontacto").style.display = "none";
    //ocultar prefijo contacto
    document.getElementById("prefijocontacto").value = "";
    document.getElementById("prefijocontactolabel").style.display = "none";
    document.getElementById("prefijocontacto").style.display = "none";
    //ocultar telefono contacto
    // document.getElementById("telcontacto").value = "";
    // document.getElementById("telcontactolabel").style.display = "none";
    // document.getElementById("telcontacto").style.display = "none";
    document.getElementById("telcontacto_block").style.display = "none";
  } else if (tipo === "Persona Juridica") {
    //ocultar el select de tipo de documento
    document.getElementById("tipodocumento").style.display = "none";
    document.getElementById("tipodocumentolabel").style.display = "none";
    //ocultar el campo numero documento
    document.getElementById("numdocumento").value = "";
    document.getElementById("numdocumentolabel").style.display = "none";
    document.getElementById("numdocumento").style.display = "none";
    //mostar nombre contacto
    // document.getElementById("nomcontacto").value = "";
    document.getElementById("nomcontactolabel").style.display = "block";
    document.getElementById("nomcontacto").style.display = "block";
    //mostrar prefijo contacto
    // document.getElementById("prefijocontacto").value = "";
    document.getElementById("prefijocontactolabel").style.display = "block";
    document.getElementById("prefijocontacto").style.display = "block";

    document.getElementById("telcontacto_block").style.display = "flex";
  }
}

function cambiarPais(pais) {
  var depSelect = document.getElementById("departamento_select");
  var depInput = document.getElementById("departamento_input");
  var munSelect = document.getElementById("municipio_select");
  var munInput = document.getElementById("municipio_input");
  var depLabel = document.getElementById("departamentolabel");
  var munLabel = document.getElementById("municipiolabel");
  if (pais === "SVAAA") {
    if (depSelect) depSelect.style.display = "block";
    if (depInput) depInput.style.display = "none";
    if (depLabel) depLabel.style.display = "block";
    if (munSelect) munSelect.style.display = "block";
    if (munInput) munInput.style.display = "none";
    if (munLabel) munLabel.style.display = "block";
  } else {
    if (depSelect) depSelect.style.display = "none";
    if (depInput) depInput.style.display = "block";
    if (depLabel) depLabel.style.display = "block";
    if (munSelect) munSelect.style.display = "none";
    if (munInput) munInput.style.display = "block";
    if (munLabel) munLabel.style.display = "block";
  }
}

function buscarMunicipio(departamento_codigo) {
  // document.getElementById("municipiolabel").style.display = "none";
  // document.getElementById("municipio_select").style.display = "none";
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/obtener_municipios.php?departamento=" +
      departamento_codigo,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log(this.responseText);
      document.getElementById("mostrarmunicipios").innerHTML =
        this.responseText;
    }
  };
  xhr.send();
}
