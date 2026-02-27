function showticketactual_meds(){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/edit_autoload_meds.php";

        var id_detalles_cirugia = document.getElementById('id_detalles_cirugia').value;

        

        var passData = "id_detalles_cirugia=" + id_detalles_cirugia + "&t=" + new Date().getTime();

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

                document.getElementById('div_meds').innerHTML = "<img src='cargando.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function showticketactual_ins(){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/edit_autoload_ins.php";

        var id_detalles_cirugia = document.getElementById('id_detalles_cirugia').value;

        

        var passData = "id_detalles_cirugia=" + id_detalles_cirugia + "&t=" + new Date().getTime();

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

                document.getElementById('div_ins').innerHTML = "<img src='cargando.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function showticketactual_equi(){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/edit_autoload_equi.php";

        var id_detalles_cirugia = document.getElementById('id_detalles_cirugia').value;

        

        var passData = "id_detalles_cirugia=" + id_detalles_cirugia + "&t=" + new Date().getTime();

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

                document.getElementById('div_equi').innerHTML = "<img src='cargando.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function showticketactual_ser(){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/edit_autoload_ser.php";

        var id_detalles_cirugia = document.getElementById('id_detalles_cirugia').value;

        

        var passData = "id_detalles_cirugia=" + id_detalles_cirugia + "&t=" + new Date().getTime();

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

                document.getElementById('div_ser').innerHTML = "<img src='cargando.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function showticketactual_exa(){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/edit_autoload_exa.php";

        var id_detalles_cirugia = document.getElementById('id_detalles_cirugia').value;

        

        var passData = "id_detalles_cirugia=" + id_detalles_cirugia + "&t=" + new Date().getTime();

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

                document.getElementById('div_exa').innerHTML = "<img src='cargando.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function showticketactual_ali(){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/edit_autoload_ali.php";

        var id_detalles_cirugia = document.getElementById('id_detalles_cirugia').value;

        

        var passData = "id_detalles_cirugia=" + id_detalles_cirugia + "&t=" + new Date().getTime();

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

                document.getElementById('div_ali').innerHTML = "<img src='cargando.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}