function borrar_medicamento_exp(id_insumo){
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
                    showticketactual_meds();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_meds').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------

function borrar_insumos_exp(id_insumo){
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
                    showticketactual_ins();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_ins').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------

function borrar_equipo_exp(id_insumo){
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
                    showticketactual_equi();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_equi').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------

function borrar_servicio_exp(id_insumo){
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
                    showticketactual_ser();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_ser').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------

function borrar_examenes_exp(id_insumo){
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
                    showticketactual_exa();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_exa').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------

function borrar_alimentos_exp(id_insumo){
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
                    showticketactual_ali();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_ali').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}