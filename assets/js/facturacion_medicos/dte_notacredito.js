function enviarJSON() {
  var XMLHttpRequestObject = false;
  if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
  } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
  }
  if (XMLHttpRequestObject) {
    var url = "../../controllers/facturacion_medicos/cNotasCredito2.php";
    var id = document.getElementById("id").value;
    var monto = document.getElementById("monto1").value;
    // console.log('tipo de compra es ' + tipocompra2);
    var passData =
      "id=" + id + "&monto=" + monto + "&t=" + new Date().getTime();

    // Mostrar loading una sola vez, justo antes de enviar
    document.getElementById("dosendfact").disabled = true;
    document.getElementById("dosendfact").value = "Enviando...";
    document.getElementById("divmessageerror").innerHTML =
      "<img src='../../assets/images/loading.gif'>";

    XMLHttpRequestObject.open("POST", url);
    XMLHttpRequestObject.setRequestHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );
    XMLHttpRequestObject.onreadystatechange = function () {
      if (XMLHttpRequestObject.readyState == 4) {
        if (XMLHttpRequestObject.status == 200) {
          // console.log("Respuesta:", XMLHttpRequestObject.responseText);
          var respuesta = XMLHttpRequestObject.responseText.trim();
          if (respuesta == "1") {
            document.getElementById("divmessageerror").innerHTML =
              "<div class='mensajeok' style='background:#e6ffe6;border:1px solid #4CAF50;color:#256029;padding:10px 15px;border-radius:5px;margin-top:10px;font-weight:bold;text-align:center;'><b>Nota de crédito procesada con éxito.</b></div>";
            document.getElementById("dosendfact").disabled = true;
          } else {
            document.getElementById("divmessageerror").innerHTML =
              "<div class='mensajeerror' style='background:#ffe6e6;border:1px solid #f44336;color:#a94442;padding:10px 15px;border-radius:5px;margin-top:10px;font-weight:bold;text-align:center;'>" + respuesta + "</div>";
            document.getElementById("dosendfact").disabled = false;
            document.getElementById("dosendfact").value =
              "Procesar nota de credito";
          }
          XMLHttpRequestObject = null;
        }
      }
    };

    XMLHttpRequestObject.send(passData);
  }
}
