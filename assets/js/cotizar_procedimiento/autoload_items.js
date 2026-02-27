function autoload_items(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_items.php";
        
        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('items_cotizacion').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('items_cotizacion').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function autoload_items2(rol){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_items2.php";
        var rol = rol;
        
        var passData = "rol=" + rol + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('items_cotizacion').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('items_cotizacion').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function autoload_items3(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_items3.php";
        
        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('items_cotizacion').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('items_cotizacion').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}