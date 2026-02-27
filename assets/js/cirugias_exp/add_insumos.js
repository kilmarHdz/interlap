function add_this_insumo_exp(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cirugias_exp/add_this_insumo.php";
        var cantidad_exp = document.getElementById('cantidad_exp').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad_exp=" + cantidad_exp + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    show_items_admin();
                    document.getElementById('inputString_exp').value = '';
                    document.getElementById('cantidad_exp').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------

function add_this_equipo_examen_exp(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cirugias_exp/add_this_equipo_examen.php";
        var cantidadd_exp = document.getElementById('cantidadd_exp').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidadd_exp=" + cantidadd_exp + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    show_items_admin();
                    document.getElementById('inputStringg_exp').value = '';
                    document.getElementById('cantidadd_exp').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------

function add_this_insumo_exp2(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cirugias_exp/add_this_insumo2.php";
        var cantidad_exp2 = document.getElementById('cantidad_exp2').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad_exp2=" + cantidad_exp2 + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    show_items_enfmed();
                    document.getElementById('inputString_exp2').value = '';
                    document.getElementById('cantidad_exp2').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------

function add_this_examen_exp(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cirugias_exp/add_this_examen.php";
        var cantidaddd_exp = document.getElementById('cantidaddd_exp').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidaddd_exp=" + cantidaddd_exp + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    show_items_enfmed();
                    document.getElementById('inputStringgg_exp').value = '';
                    document.getElementById('cantidaddd_exp').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}