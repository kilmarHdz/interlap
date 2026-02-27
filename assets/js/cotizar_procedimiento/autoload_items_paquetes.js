//---------------------------------------------------------Medicamentos-------------------------------------------------------------------


function medicamentos_paquete_pre(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_meds.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('div_meds').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_meds').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Insumos-------------------------------------------------------------------

function insumos_paquete_pre(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_ins.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('div_ins').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_ins').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Equipos-------------------------------------------------------------------

function equipos_paquete_pre(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_equi.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('div_equi').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_equi').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Servicios-------------------------------------------------------------------

function servicios_paquete_pre(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_ser.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('div_ser').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_ser').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Exámenes-------------------------------------------------------------------

function examenes_paquete_pre(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_exa.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('div_exa').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_exa').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Alimentos-------------------------------------------------------------------

function alimentos_paquete_pre(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_ali.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('div_ali').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_ali').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------