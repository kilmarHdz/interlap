//---------------------------------------------------------Medicamentos-------------------------------------------------------------------

function borrar_medicamento_paquete_pre_mod(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/borrar_items_paquete_pre.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    mod_medicamentos_paquete_pre();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_meds2').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Insumos-------------------------------------------------------------------

function borrar_insumo_paquete_pre_mod(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/borrar_items_paquete_pre.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    mod_insumos_paquete_pre();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_ins2').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Equipos-------------------------------------------------------------------

function borrar_equipos_paquete_pre_mod(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/borrar_items_paquete_pre.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    mod_equipos_paquete_pre();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_equi2').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Servicios-------------------------------------------------------------------

function borrar_servicios_paquete_pre_mod(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/borrar_items_paquete_pre.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    mod_servicios_paquete_pre();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_ser2').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Exámenes-------------------------------------------------------------------

function borrar_examenes_paquete_pre_mod(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/borrar_items_paquete_pre.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    mod_examenes_paquete_pre();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_exa2').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Alimentos-------------------------------------------------------------------

function borrar_alimentos_paquete_pre_mod(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/borrar_items_paquete_pre.php";
        var itemid = id_insumo;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    mod_alimentos_paquete_pre();

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_ali2').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------