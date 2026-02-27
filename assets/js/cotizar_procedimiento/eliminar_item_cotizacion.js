function borrar_items_cotizacion(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/borrar_item.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    autoload_items();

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

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function borrar_items_cotizacion2(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/borrar_item.php";
        var itemid = id_insumo;
        var rol = document.getElementById("user_rol").value;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    autoload_items2(rol);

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

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function borrar_items_cotizacion3(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/borrar_item.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    autoload_items3();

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