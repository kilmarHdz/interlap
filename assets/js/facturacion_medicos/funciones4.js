function cargarMunicipios(departamentoCodigo) {
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/obtener_municipios.php?departamento=" +
      departamentoCodigo,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      document.getElementById("municipios").innerHTML = this.responseText;
    }
  };
  xhr.send();
}

function buscarMedicoAjax(valor) {
  if (valor.length < 1) {
    document.getElementById("resultados_medico").innerHTML = "";
    return;
  }
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cBuscar_medico.php?nombre=" +
      encodeURIComponent(valor),
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      // console.log("imprimiendo: ", this.responseText);
      document.getElementById("resultados_medico").innerHTML =
        this.responseText;
    }
  };
  xhr.send();
}

function seleccionarMedico(id, login, nombre, cel1, cel2, email, nit, origen) {
  console.log(id);
  document.getElementById("agregado_por").value = login;
  document.getElementById("buscar_medico").value = nombre;
  document.getElementById("nombre").value = nombre;
  document.getElementById("nit").value = nit || "";
  document.getElementById("resultados_medico").innerHTML = "";
  //validar que telefono se usara
  if (cel1 && cel1.trim() !== "") {
    document.getElementById("telefono").value = cel1;
  } else if (cel2 && cel2.trim() !== "") {
    document.getElementById("telefono").value = cel2;
  } else {
    document.getElementById("telefono").value = "";
  }
  document.getElementById("correo").value = email || "";
  document.getElementById("nombrecomercial").value = nombre || "";
  // Mostrar el enlace de modificar médico y actualizar href
  var enlaceModificar = document.getElementById("enlace_modificar_medico");
  console.log(origen);
  if (origen === "usuarios") {
    if (enlaceModificar) {
      enlaceModificar.href =
        "../system/index.php?acc=vFormModPersonal&id=" + encodeURIComponent(id);
      enlaceModificar.style.display = "inline";
    }
  } else if (origen === "medicos") {
    if (enlaceModificar) {
      enlaceModificar.href =
        "index.php?acc=vFormModMedico&id=" + encodeURIComponent(id);
      enlaceModificar.style.display = "inline";
    }
  }
}
window.onload = function () {
  var enlaceModificar = document.getElementById("enlace_modificar_medico");
  if (enlaceModificar) {
    enlaceModificar.style.display = "none";
  }
};
