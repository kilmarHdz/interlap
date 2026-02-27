function dobuscarp() {
  document.getElementById("botonfiltro").disabled = true;
  document.getElementById("botonfiltro").value = "BUSCANDO...";
  document.getElementById("resultados").innerHTML =
    "<img src='../../assets/images/loading.gif'>";
  var XMLHttpRequestObject = false;
  if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
  } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
  }
  if (XMLHttpRequestObject) {
    var url = "../../views/facturacion_medicos/vLibroContProcesadas2.php";
    var mes = document.getElementById("mes").value;
    var anho = document.getElementById("anho").value;
    var usuariooculto = document.getElementById("usuariooculto").value;
    var passData =
      "mes=" +
      mes +
      "&anho=" +
      anho +
      "&usuariooculto=" +
      usuariooculto +
      "&t=" +
      new Date().getTime();
    XMLHttpRequestObject.open("POST", url);
    XMLHttpRequestObject.setRequestHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );
    XMLHttpRequestObject.onreadystatechange = function () {
      // console.log(XMLHttpRequestObject.readyState);
      if (XMLHttpRequestObject.readyState == 4) {
        if (XMLHttpRequestObject.status == 200) {
          document.getElementById("resultados").innerHTML =
            XMLHttpRequestObject.responseText;
          $(document).ready(function () {
            $("#estatabla").DataTable({
              //"order": [[2, "asc"]],
              //"pageLength": 500
              ordering: false,
              pageLength: 100,
            });
          });
          document.getElementById("botonfiltro").disabled = false;
          document.getElementById("botonfiltro").value = "GENERAR";
          delete XMLHttpRequestObject;
          XMLHttpRequestObject = null;
        }
      } else {
        document.getElementById("botonfiltro").disabled = true;
        document.getElementById("botonfiltro").value = "BUSCANDO...";
        document.getElementById("resultados").innerHTML =
          "<img src='../../assets/images/loading.gif'>";
      }
    };
    XMLHttpRequestObject.send(passData);
  }
}
