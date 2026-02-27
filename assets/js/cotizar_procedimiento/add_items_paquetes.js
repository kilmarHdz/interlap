//---------------------------------------------------------Medicamentos-------------------------------------------------------------------

function addthismed_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/add_this_med_paquete.php";
        var cantidad1 = document.getElementById('cantidad_medicamento_paquete').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad1=" + cantidad1 + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    medicamentos_paquete_pre();
                    document.getElementById('inputString_medicamentos_paquete').value = '';
                    document.getElementById('cantidad_medicamento_paquete').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//----------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Insumos-------------------------------------------------------------------

function addthisins_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/add_this_ins_paquete.php";
        var cantidad = document.getElementById('cantidad_insumo_paquete').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad=" + cantidad + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    insumos_paquete_pre();
                    document.getElementById('inputString_insumos_paquete').value = '';
                    document.getElementById('cantidad_insumo_paquete').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//----------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Equipos-------------------------------------------------------------------

function addthisequi_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/add_this_equi_paquete.php";
        var cantidad3 = document.getElementById('cantidad_equipo_paquete').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad3=" + cantidad3 + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    equipos_paquete_pre();
                    document.getElementById('inputString_equipos_paquete').value = '';
                    document.getElementById('cantidad_equipo_paquete').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//----------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Servicios-------------------------------------------------------------------

function addthisser_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/add_this_ser_paquete.php";
        var cantidad4 = document.getElementById('cantidad_servicio_paquete').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad4=" + cantidad4 + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    servicios_paquete_pre();
                    document.getElementById('inputString_servicios_paquete').value = '';
                    document.getElementById('cantidad_servicio_paquete').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//----------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Exámenes-------------------------------------------------------------------

function addthisexa_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/add_this_exa_paquete.php";
        var cantidad5 = document.getElementById('cantidad_examen_paquete').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad5=" + cantidad5 + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    examenes_paquete_pre();
                    document.getElementById('inputString_examenes_paquete').value = '';
                    document.getElementById('cantidad_examen_paquete').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//----------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------Alimentos-------------------------------------------------------------------

function addthisali_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/add_this_ali_paquete.php";
        var cantidad6 = document.getElementById('cantidad_alimento_paquete').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad6=" + cantidad6 + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    alimentos_paquete_pre();
                    document.getElementById('inputString_alimentos_paquete').value = '';
                    document.getElementById('cantidad_alimento_paquete').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//----------------------------------------------------------------------------------------------------------------------------------------