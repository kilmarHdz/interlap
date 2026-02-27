function borrar_insumo_detalle_exp(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "https://huespedelsalvador.com/INTERLAP-MVC/sistema/controllers/cirugias_exp/borrar_insumo.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    show_items_admin();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('show_items_admin').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

function borrar_insumo_detalle_exp2(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "https://huespedelsalvador.com/INTERLAP-MVC/sistema/controllers/cirugias_exp/borrar_insumo.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    show_items_enfmed();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('show_items_admin').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}