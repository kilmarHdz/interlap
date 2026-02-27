//---------------------------------------------------------Medicamentos-------------------------------------------------------------------

function modthismed_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/mod_this_med_paquete.php";
        var cantidad1 = document.getElementById('cantidad_medicamento_paquete').value;
        var id = document.getElementById('id_paquete_pre').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad1=" + cantidad1 + "&id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    mod_medicamentos_paquete_pre();
                    document.getElementById('inputString_medicamentos_paquete_mod').value = '';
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

function modthisins_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/mod_this_ins_paquete.php";
        var cantidad2 = document.getElementById('cantidad_insumo_paquete').value;
        var id = document.getElementById('id_paquete_pre').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad2=" + cantidad2 + "&id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    mod_insumos_paquete_pre();
                    document.getElementById('inputString_insumos_paquete_mod').value = '';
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

function modthisequi_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/mod_this_equi_paquete.php";
        var cantidad3 = document.getElementById('cantidad_equipo_paquete').value;
        var id = document.getElementById('id_paquete_pre').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad3=" + cantidad3 + "&id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    mod_equipos_paquete_pre();
                    document.getElementById('inputString_equipos_paquete_mod').value = '';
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

function modthisser_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/mod_this_ser_paquete.php";
        var cantidad4 = document.getElementById('cantidad_servicio_paquete').value;
        var id = document.getElementById('id_paquete_pre').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad4=" + cantidad4 + "&id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    mod_servicios_paquete_pre();
                    document.getElementById('inputString_servicios_paquete_mod').value = '';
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

function modthisexa_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/mod_this_exa_paquete.php";
        var cantidad5 = document.getElementById('cantidad_examen_paquete').value;
        var id = document.getElementById('id_paquete_pre').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad5=" + cantidad5 + "&id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    mod_examenes_paquete_pre();
                    document.getElementById('inputString_examenes_paquete_mod').value = '';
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

function modthisali_paquete(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/mod_this_ali_paquete.php";
        var cantidad6= document.getElementById('cantidad_alimento_paquete').value;
        var id = document.getElementById('id_paquete_pre').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad6=" + cantidad6 + "&id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    mod_alimentos_paquete_pre();
                    document.getElementById('inputString_alimentos_paquete_mod').value = '';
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