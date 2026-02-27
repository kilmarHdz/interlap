function paquete_cirugia() {
    var estevalor = document.getElementById("especialidad_paquete").value;
    
    if(estevalor == ""){
        document.getElementById("cirugiasdiv").innerHTML = "<select name='cirugia_paquete' id='cirugia_paquete'><option value=''></option></select>";
    }else{
        get_paquete_preestablecido(estevalor);
    }
    
}

function get_paquete_preestablecido(especialidad){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/get_paquetes_cirugia.php";
        var estaespecialidad = encodeURIComponent(especialidad);


        var passData = "especialidad=" + estaespecialidad + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('cirugiasdiv').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('cirugiasdiv').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}