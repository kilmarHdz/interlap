function borrar_medicamento(id_insumo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/borrar_insumo.php";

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



function borrar_insumos(id_insumo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/borrar_insumo.php";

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



function borrar_equipo(id_insumo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/borrar_insumo.php";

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



function borrar_servicio(id_insumo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/borrar_insumo.php";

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



function borrar_examenes(id_insumo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/borrar_insumo.php";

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



function borrar_alimentos(id_insumo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/borrar_insumo.php";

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