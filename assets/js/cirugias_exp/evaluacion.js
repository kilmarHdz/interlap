function doevaluacion(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cirugias_exp/send_evaluacion.php";
        var id = document.getElementById("id").value;
        var pid = document.getElementById("pid").value;
        var email = document.getElementById("email").value;

        var passData = "id="+ id + "&pid=" + pid + "&email=" + email + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('resultados').innerHTML = "<div class='mensajeok'><b>La Evaluacion ha sido enviada</b></div>";
                    document.getElementById('esteboton').disabled = true;
                    document.getElementById('esteboton').value = "Enviar Evaluación";

                    
                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('esteboton').disabled = true;
                document.getElementById('esteboton').value = "Enviando...";
                document.getElementById('resultados').innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}