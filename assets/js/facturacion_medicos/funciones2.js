function mostrarFormularioCliente(tipo) {
  if (tipo === "natural") {
    document.getElementById("natural").style.display = "block";
    document.getElementById("juridico").style.display = "none";
  } else if (tipo === "juridico") {
    document.getElementById("natural").style.display = "none";
    document.getElementById("juridico").style.display = "block";
    // Sincronizar email2 con emailfacturacion2 cada vez que se muestra el formulario jurídico
    var emailInput2 = document.getElementById("email2");
    var emailFactInput2 = document.getElementById("emailfacturacion2");
    if (
      emailInput2 &&
      emailFactInput2 &&
      !emailInput2.hasAttribute("data-sync")
    ) {
      emailInput2.addEventListener("input", function () {
        emailFactInput2.value = emailInput2.value;
      });
      emailInput2.setAttribute("data-sync", "true");
    }
  }
}

function mostrarTipoDocumento(tipo) {
  var label = document.getElementById("label_num_documento");
  var docDiv = document.getElementById("documentooculto");
  if (tipo === "dui") {
    label.textContent = "Número de DUI:";
    docDiv.style.display = "block";
  } else if (tipo === "pasaporte") {
    label.textContent = "Número de pasaporte:";
    docDiv.style.display = "block";
  } else if (tipo === "documento_centroamericano") {
    label.textContent = "Número de documento centroamericano:";
    docDiv.style.display = "block";
  } else {
    docDiv.style.display = "none";
  }
}

// Sincronizar el valor de num_documento con nit
document.addEventListener("DOMContentLoaded", function () {
  var numDocumentoInput = document.getElementById("num_documento");
  var nitInput = document.getElementById("nit");
  if (numDocumentoInput && nitInput) {
    numDocumentoInput.addEventListener("input", function () {
      nitInput.value = numDocumentoInput.value;
    });
  }
  // Sincronizar el valor de email con emailfacturacion
  var emailInput = document.getElementById("email2");
  var emailFactInput = document.getElementById("emailfacturacion2");
  if (emailInput && emailFactInput) {
    emailInput.addEventListener("input", function () {
      emailFactInput.value = emailInput.value;
    });
  }
  // Sincronizar el valor de email con emailfacturacion
  var emailInput = document.getElementById("email");
  var emailFactInput = document.getElementById("emailfacturacion");
  if (emailInput && emailFactInput) {
    emailInput.addEventListener("input", function () {
      emailFactInput.value = emailInput.value;
    });
  }
});
// Función para buscar departamentos según el país seleccionado
function buscarDepartamento(pais) {
  // Mapeo de país a prefijo
  var paisPrefijo = {
    SVAAA: "+503", // El Salvador
    CAAAA: "+1", // Canada
    USAAA: "+1", // USA
    GTAAA: "+502", // Guatemala
    HNAAA: "+504", // Honduras
    PAAAA: "+507", // Panama
    CRAAA: "+506", // Costa Rica
  };
  var prefijoSeleccionar = paisPrefijo[pais] || "";
  if (prefijoSeleccionar) {
    var prefijo1 = document.getElementById("prefijo1");
    if (prefijo1) {
      for (var i = 0; i < prefijo1.options.length; i++) {
        if (prefijo1.options[i].value === prefijoSeleccionar) {
          prefijo1.selectedIndex = i;
          break;
        }
      }
    }
    var prefijo2 = document.getElementById("prefijo2");
    if (prefijo2) {
      for (var i = 0; i < prefijo2.options.length; i++) {
        if (prefijo2.options[i].value === prefijoSeleccionar) {
          prefijo2.selectedIndex = i;
          break;
        }
      }
    }
  }
  if (pais === "SVAAA") {
    var xhr = new XMLHttpRequest();
    xhr.open(
      "GET",
      "./controllers/facturacion_medicos/cBuscarDepartamentos.php?pais=" +
        pais +
        "&accion=1",
      true
    );
    xhr.onload = function () {
      if (this.status == 200) {
        document.getElementById("mostrardepartamentos").innerHTML =
          this.responseText;
      }
    };
    xhr.send();
    // Ocultar los inputs de departamento y municipio
    var depInput = document.getElementById("departamentosinput");
    if (depInput) depInput.style.display = "none";
    var munInput = document.getElementById("municipiosinput");
    if (munInput) munInput.style.display = "none";
  } else {
    document.getElementById("mostrardepartamentos").innerHTML = "";
    document.getElementById("departamentosinput").style.display = "block";
    document.getElementById("municipiosinput").style.display = "block";
    document.getElementById("mostrarmunicipios").innerHTML = "";
  }
}

function buscarDepartamento2(pais) {
  console.log(pais);
  if (pais === "SVAAA") {
    var xhr = new XMLHttpRequest();
    xhr.open(
      "GET",
      "./controllers/facturacion_medicos/cBuscarDepartamentos.php?pais=" +
        pais +
        "&accion=2",
      true
    );
    xhr.onload = function () {
      if (this.status == 200) {
        document.getElementById("mostrardepartamentos2").innerHTML =
          this.responseText;
      }
    };
    xhr.send();
    // Ocultar los inputs de departamento y municipio
    var depInput2 = document.getElementById("departamentosinput2");
    if (depInput2) depInput2.style.display = "none";
    var munInput2 = document.getElementById("municipiosinput2");
    if (munInput2) munInput2.style.display = "none";
  } else {
    document.getElementById("mostrardepartamentos2").innerHTML = "";
    document.getElementById("departamentosinput2").style.display = "block";
    document.getElementById("municipiosinput2").style.display = "block";
    document.getElementById("mostrarmunicipios2").innerHTML = "";
  }
}
//funcion para buscar municipios segun el departamento seleccionado
function buscarMunicipio(departamentoId) {
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/obtener_municipios.php?departamento=" +
      departamentoId,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log(this.responseText);
      document.getElementById("mostrarmunicipios").innerHTML =
        this.responseText;
      // reloadPage();
    }
  };
  xhr.send();
}

function buscarMunicipio2(departamentoId) {
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/obtener_municipios.php?departamento=" +
      departamentoId,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log(this.responseText);
      document.getElementById("mostrarmunicipios2").innerHTML =
        this.responseText;
      // reloadPage();
    }
  };
  xhr.send();
}
//buscar prefijos
function cambiarPrefijos(pais) {
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cBuscarPrefijos.php?pais=" + pais,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      // console.log(this.responseText);
      document.getElementById("mostrarmunicipios").innerHTML =
        this.responseText;
      // reloadPage();
    }
  };
  xhr.send();
}
