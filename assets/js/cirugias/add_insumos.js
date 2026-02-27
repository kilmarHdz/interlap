function add_this_insumo_sin_exp(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_this_insumo.php";

        var cantidad = document.getElementById('cantidad').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad=" + cantidad + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    //eval(XMLHttpRequestObject.responseText);

                    showticketactual();

                    document.getElementById('inputString_sin_exp').value = '';

                    document.getElementById('cantidad').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function add_this_equipo_examen_sin_exp(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_this_equipo_examen.php";

        var cantidadd = document.getElementById('cantidadd').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidadd=" + cantidadd + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    //eval(XMLHttpRequestObject.responseText);

                    showticketactual();

                    document.getElementById('inputStringg_sin_exp').value = '';

                    document.getElementById('cantidadd').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function add_this_insumo2(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_this_insumo.php";

        var cantidad = document.getElementById('cantidad').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad=" + cantidad + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    //eval(XMLHttpRequestObject.responseText);

                    showticketactual2();

                    document.getElementById('inputString').value = '';

                    document.getElementById('cantidad').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function add_this_examen(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_this_examen.php";

        var cantidaddd = document.getElementById('cantidaddd').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidaddd=" + cantidaddd + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    //eval(XMLHttpRequestObject.responseText);

                    showticketactual2();

                    document.getElementById('inputStringgg').value = '';

                    document.getElementById('cantidaddd').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}