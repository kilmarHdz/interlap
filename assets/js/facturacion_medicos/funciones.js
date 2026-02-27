function cambiarTipoFactura(valor) {
  idfactura = document.getElementById("idfactura").value;
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=1&tipofactura=" +
      valor +
      "&idfactura=" +
      idfactura,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log("correcto");
      reloadPage();
    }
  };
  xhr.send();
}

function cambiarTipoPago(valor) {
  // if (valor === 'Tarjeta') {
  //     document.getElementById('metodotarjeta').style.display = 'block';
  // } else {
  //     document.getElementById('metodotarjeta').style.display = 'none';
  // }
  var idfactura = document.getElementById("idfactura").value;
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=2&tipopago=" +
      valor +
      "&idfactura=" +
      idfactura,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log("correcto");
      reloadPage();
    }
  };
  xhr.send();
}

function cambiarTipoPago2(valor, idpost, post, numero_banco) {
  //todos estos datos es por si se tendra que seleccionar tarjetas y cuentas de banco, aun en confirmacion x parte del doctor
  var idfactura = document.getElementById("idfactura").value;
  var valor2 = document.getElementById("tarjetas").value;
  if (valor2 === "") {
    alert("Seleccione una tarjeta");
    return;
  }
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=2&tipopago=" +
      valor +
      "&idfactura=" +
      idfactura +
      "&idpost=" +
      encodeURIComponent(idpost) +
      "&post=" +
      encodeURIComponent(post) +
      "&numero_banco=" +
      encodeURIComponent(numero_banco),
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log("correcto");
      reloadPage();
    }
  };
  xhr.send();
}

function cambiarDescuento(valor) {
  // console.log("descuento es " + valor);
  idfactura = document.getElementById("idfactura").value;
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=3&descuento=" +
      valor +
      "&idfactura=" +
      idfactura,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log("correcto");
      reloadPage();
    }
  };
  xhr.send();
}

function reloadPage() {
  location.reload();
}

function buscarClienteFacturaMedicos(valor) {
  if (valor.length == 0) {
    document.getElementById("resultado_cliente").innerHTML = "";
    return;
  }
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cBuscarClienteFacturaMedicos.php?cliente=" +
      valor,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      document.getElementById("resultado_cliente").innerHTML =
        this.responseText;
    }
  };
  xhr.send();
}

function buscarPacienteFacturaMedicos(valor) {
  if (valor.length == 0) {
    document.getElementById("resultado_paciente").innerHTML = "";
    return;
  }
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cBuscarPacienteFacturaMedicos.php?paciente=" +
      valor,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      document.getElementById("resultado_paciente").innerHTML =
        this.responseText;
    }
  };
  xhr.send();
}

function seleccionarCliente(id, nombre) {
  document.getElementById("cliente").value = nombre;
  document.getElementById("idcliente").value = id;
  document.getElementById("resultado_cliente").innerHTML = "";
  idfactura = document.getElementById("idfactura").value;
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=4&idcliente=" +
      id +
      "&idfactura=" +
      idfactura +
      "&nombre=" +
      encodeURIComponent(nombre),
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log("correcto");
      reloadPage();
    }
  };
  xhr.send();
}

function seleccionarPaciente(id, nombre, tipopaciente) {
  pacientename = document.getElementById("paciente").value = nombre;

  document.getElementById("resultado_paciente").innerHTML = "";
  idfactura = document.getElementById("idfactura").value;
  document.getElementById("tipopaciente").value = tipopaciente;
  console.log("tipo paciente es " + tipopaciente);
  if (tipopaciente === "np") {
  } else {
    document.getElementById("cliente").value = nombre;
  }
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=5&idpaciente=" +
      id +
      "&idfactura=" +
      idfactura +
      "&pacientename=" +
      encodeURIComponent(pacientename) +
      "&tipopaciente=" +
      encodeURIComponent(tipopaciente),
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log("correcto");
      console.log(xhr.responseText);
    }
    reloadPage();
  };
  xhr.send();
}

function cambiarFechaImpresion() {
  idfactura = document.getElementById("idfactura").value;
  valor = document.getElementById("fecha_impresion").value;
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=6&idfactura=" +
      idfactura +
      "&fecha_impresion=" +
      valor,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log("correcto", valor);
      reloadPage();
    }
  };
  xhr.send();
}

function aplicarRetencion(valor) {
  var idfactura = document.getElementById("idfactura").value;
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=7&idfactura=" +
      idfactura +
      "&retencion=" +
      valor,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      console.log("correcto", valor);
      reloadPage();
    }
  };
  xhr.send();
}

function cargarContenidoFactura(pagada, dte_procesado) {
  // console.log("pagada es " + pagada);
  var idfactura = document.getElementById("idfactura").value;
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cCargarContenidoFactura.php?idfactura=" +
      idfactura +
      "&pagada=" +
      pagada +
      "&dte_procesado=" +
      dte_procesado,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      document.getElementById("contenidoamostrar").innerHTML =
        this.responseText;
    }
  };
  xhr.send();
}

function buscarItemFacturaMedicos(valor) {
  if (valor.length == 0) {
    document.getElementById("buscaritem").value = "";
    return;
  }
  var idfactura = document.getElementById("idfactura").value;
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cBuscarItemFacturaMedicos.php?item=" +
      valor +
      "&idfactura=" +
      idfactura,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      document.getElementById("busquedafinal").innerHTML = this.responseText;
      // cargarContenidoFactura();
    }
  };
  xhr.send();
}

function agregarItemFacturaMedicos(codigo, idfactura, fila, tipo) {
  var xhr = new XMLHttpRequest();
  // console.log("fila es " + fila + " y tipo es " + tipo);
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=8&codigo=" +
      codigo +
      "&idfactura=" +
      idfactura +
      "&fila=" +
      fila +
      "&tipo=" +
      tipo,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      // console.log(this.responseText);
      document.getElementById("buscaritem").value = "";
      document.getElementById("busquedafinal").innerHTML = "";
      cargarContenidoFactura();
    }
  };
  xhr.send();
}
//eliminar item
function eliminarItem(fila) {
  var idfactura = document.getElementById("idfactura").value;
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=9&fila=" +
      fila +
      "&idfactura=" +
      idfactura,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      // console.log(this.responseText);
      cargarContenidoFactura();
    }
  };
  xhr.send();
}
//modificar precio
function modificarPrecio(fila, valor) {
  var idfactura = document.getElementById("idfactura").value;
  // console.log('factura id es ' + idfactura + ' id item es ' + fila + ' y valor es ' + valor);
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=10&fila=" +
      fila +
      "&idfactura=" +
      idfactura +
      "&valor=" +
      valor,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      // console.log(this.responseText);
      cargarContenidoFactura();
    }
  };
  xhr.send();
}
//modificar cantidad
function modificarCantidad(fila, valor) {
  var idfactura = document.getElementById("idfactura").value;
  // console.log(
  //   "factura id es " +
  //     idfactura +
  //     " id item es " +
  //     fila +
  //     " y cantidad es " +
  //     valor
  // );
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=11&fila=" +
      fila +
      "&idfactura=" +
      idfactura +
      "&valor=" +
      valor,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      // console.log(this.responseText);
      cargarContenidoFactura();
    }
  };
  xhr.send();
}
//modificar nombre del item
function modificarNombre(fila, valor) {
  var idfactura = document.getElementById("idfactura").value;
  // console.log(
  //   "factura id es " +
  //     idfactura +
  //     " id item es " +
  //     fila +
  //     " y nombre es " +
  //     valor
  // );
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cActualizarDatos.php?accion=12&fila=" +
      fila +
      "&idfactura=" +
      idfactura +
      "&valor=" +
      encodeURIComponent(valor),
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      // console.log(this.responseText);
      cargarContenidoFactura();
    }
  };
  xhr.send();
}
// function validarPagoFactura() {
//   var cliente = document.getElementById("cliente").value.trim();
//   var paciente = document.getElementById("paciente").value.trim();
//   var tipofactura = document.getElementById("tipofactura").value.trim();
//   var tipopago = document.getElementById("tipopago").value.trim();
//   if (!cliente || !paciente || !tipofactura || !tipopago) {
//     alert(
//       "Debe completar Cliente, Paciente, Tipo de factura y Forma de pago antes de pagar."
//     );
//     return false;
//   }
//   var idfactura = document.getElementById("idfactura").value;
//   var url =
//     "index.php?acc=vPagarFacturaMedicos&idfactura=" +
//     idfactura +
//     "&tipopago=" +
//     encodeURIComponent(tipopago);
//   window.location.href = url;
//   return false;
// }
function validarPagoFactura() {
  var cliente = document.getElementById("cliente").value.trim();
  var paciente = document.getElementById("paciente").value.trim();
  var tipofactura = document.getElementById("tipofactura").value.trim();
  var tipopago = document.getElementById("tipopago").value.trim();
  var tipopaciente = document.getElementById("tipopaciente").value.trim();
  var facturacion_permiso = document
    .getElementById("facturacion_permiso")
    .value.trim();
  if (tipopaciente === "np" && cliente == "Cliente no encontrado") {
    alert("Debe seleccionar un cliente válido para este tipo de paciente.");
    return false;
  }
  if (!cliente || !paciente || !tipofactura || !tipopago) {
    alert(
      "Debe completar Cliente, Paciente, Tipo de factura y Forma de pago antes de pagar."
    );
    return false;
  }
  var cliente2 = cliente.toLowerCase();
  var paciente2 = paciente.toLowerCase();
  if (cliente2 === "no seleccionado") {
    alert("Debe seleccionar un cliente válido.");
    return false;
  }
  if (facturacion_permiso != "s") {
    if (paciente2 === "no seleccionado") {
      alert("Debe seleccionar un paciente válido.");
      return false;
    }
  }
  console.log("fac permiso: " + facturacion_permiso);
  var idfactura = document.getElementById("idfactura").value;
  var url =
    "./controllers/facturacion_medicos/cPagarFactura.php?idfactura=" +
    idfactura +
    "&tipopago=" +
    encodeURIComponent(tipopago);

  // Usar fetch para enviar la solicitud
  fetch(url)
    .then((response) => response.text())
    .then((result) => {
      // console.log(result);
      if (result.trim() === "1") {
        enviar_dte_api();
      } else {
        alert("Error al pagar factura");
        window.location.href = "index.php?acc=vFacturacionMedicos";
      }
    })
    .catch((error) => {
      // console.error("Error en la solicitud de pago:", error);
      alert("Ocurrió un error al procesar el pago.");
    });

  return false;
}

function enviar_dte_api() {
  var idfactura = document.getElementById("idfactura").value;
  var tipofactura = document.getElementById("tipofactura").value;
  // console.log("enviando dte de factura " + idfactura + " tipo " + tipofactura);
  var xhr = new XMLHttpRequest();
  if (tipofactura === "Consumidor Final") {
    xhr.open(
      "POST",
      "./controllers/facturacion_medicos/cEnviarDTE_consumidor_final2.php",
      true
    );
  } else if (tipofactura === "CCF") {
    xhr.open(
      "POST",
      "./controllers/facturacion_medicos/cEnviarDTE_ccf2.php",
      true
    );
  } else {
    alert("Tipo de factura no soportado para envío de DTE.");
    return;
  }
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function () {
    document.getElementById("mensaje_envio").style.display = "block";
    if (this.status == 200) {
      var respuesta = this.responseText.trim();
      if (respuesta === "1") {
        var mensajeDiv = document.getElementById("mensaje_envio");
        mensajeDiv.innerHTML = "Factura procesada con éxito.";
        mensajeDiv.style.backgroundColor = "#d4edda";
        mensajeDiv.style.color = "#155724";
        mensajeDiv.style.border = "1px solid #155724";
        setTimeout(function () {
          reloadPage();
        }, 3000);
      } else {
        var mensajeDiv = document.getElementById("mensaje_envio");
        mensajeDiv.innerHTML = "Error al procesar el DTE: " + respuesta;
        mensajeDiv.style.backgroundColor = "#ffdddd";
        mensajeDiv.style.color = "#a94442";
        mensajeDiv.style.border = "1px solid #a94442";
      }
    } else {
      // document.getElementById("mensaje_envio").innerHTML =
      //   "Error en la solicitud al procesar el DTE.";
      document.getElementById("mensaje_envio").innerHTML = xhr.responseText;
    }
    // setTimeout(function () {
    //   reloadPage();
    // }, 3000);
  };
  xhr.send("idfactura=" + encodeURIComponent(idfactura));
}
function enviar_dte() {
  //id de factura
  var idfactura = document.getElementById("idfactura").value;
  // console.log("enviando dte de factura " + idfactura);
  //ajax para enviar dte
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cEnviarDTE_consumidor_final.php?idfactura=" +
      idfactura,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      // console.log(this.responseText);
      window.open(
        "./controllers/facturacion_medicos/cEnviarDTE_consumidor_final.php?idfactura=" +
          idfactura,
        "_blank"
      );
    }
  };
  xhr.send();
}
function enviar_dte_ccf() {
  //id de factura
  var idfactura = document.getElementById("idfactura").value;
  // console.log("enviando dte de factura " + idfactura);
  //ajax para enviar dte
  var xhr = new XMLHttpRequest();
  xhr.open(
    "GET",
    "./controllers/facturacion_medicos/cEnviarDTE_ccf.php?idfactura=" +
      idfactura,
    true
  );
  xhr.onload = function () {
    if (this.status == 200) {
      // console.log(this.responseText);
      window.open(
        "./controllers/facturacion_medicos/cEnviarDTE_ccf.php?idfactura=" +
          idfactura,
        "_blank"
      );
    }
  };
  xhr.send();
}
