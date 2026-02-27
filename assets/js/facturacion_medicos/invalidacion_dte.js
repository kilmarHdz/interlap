//----------------------------------------------------------------------------------------------------------------------------------------------------------

function invaliddtemh(form) {
  var XMLHttpRequestObject = false;
  if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
  } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
  }
  if (XMLHttpRequestObject) {
    var url = "cInvalidar_consumidorfinal2.php";
    var id_fact = document.getElementById("id_fact").value;
    var razon = document.getElementById("razon").value;
    if(razon==""){
     document.getElementById("divmessages").innerHTML =
              "<div class='mensajeerror' style='background:#ffe6e6;border:1px solid #f44336;color:#b71c1c;padding:10px 15px;border-radius:5px;margin-top:10px;font-weight:bold;text-align:center;'><b>Debe ingresar un motivo para invalidar la factura.</b></div>";
      return false;
    }
    var passData =
      "id_fact=" + id_fact + "&razon=" + razon + "&t=" + new Date().getTime();
    XMLHttpRequestObject.open("POST", url);
    XMLHttpRequestObject.setRequestHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );
    XMLHttpRequestObject.onreadystatechange = function () {
      if (XMLHttpRequestObject.readyState == 4) {
        if (XMLHttpRequestObject.status == 200) {
          document.getElementById("divmessages").innerHTML =
            XMLHttpRequestObject.responseText;
          document.getElementById("doinvalidfact").disabled = false;
          document.getElementById("doinvalidfact").value =
            "Invalidar Factura";

          if (XMLHttpRequestObject.responseText == 1) {
            document.getElementById("divmessages").innerHTML =
              "<div class='mensajeok' style='background:#e6ffe6;border:1px solid #4CAF50;color:#256029;padding:10px 15px;border-radius:5px;margin-top:10px;font-weight:bold;text-align:center;'><b>Factura enviada e invalidada con éxito.</b></div>";
            document.getElementById("doinvalidfact").disabled = true;
          }else{
            document.getElementById("divmessages").innerHTML =
              "<div class='mensajeerror' style='background:#ffe6e6;border:1px solid #f44336;color:#b71c1c;padding:10px 15px;border-radius:5px;margin-top:10px;font-weight:bold;text-align:center;'><b>Error al invalidar la factura. Inténtelo de nuevo.</b><br><br>Respuesta: " + XMLHttpRequestObject.responseText + "</div>";
          }
          //   delete XMLHttpRequestObject;
          XMLHttpRequestObject = null;
        }
      } else {
        document.getElementById("doinvalidfact").disabled = true;
        document.getElementById("doinvalidfact").value = "Enviando...";
        document.getElementById("divmessages").innerHTML =
          "<img src='../../assets/images/loading.gif'>";
      }
    };
    XMLHttpRequestObject.send(passData);
  }
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------
