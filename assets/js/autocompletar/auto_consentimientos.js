function autoconsentimientos(){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "assets/js/autocompletar/auto_consentimientos.php";



        var passData = "t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    document.getElementById('autoconsiste').innerHTML = XMLHttpRequestObject.responseText;



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('autoconsiste').innerHTML = "<img src='loading.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function autoconsentimientos_user(user){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "assets/js/autocompletar/auto_consentimientos2.php";

        var user = user;



        var passData = "user=" + user + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    document.getElementById('autoconsiste').innerHTML = XMLHttpRequestObject.responseText;



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('autoconsiste').innerHTML = "<img src='loading.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



/*function autocomplicaciones(){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "http://localhost:8080/INTERLAP-MVC/sistema/assets/js/autocompletar/auto_complicaciones.php";



        var passData = "t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    document.getElementById('autocomplicaciones').innerHTML = XMLHttpRequestObject.responseText;



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('autocomplicaciones').innerHTML = "<img src='loading.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function autocomplicaciones_user(user){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "http://localhost:8080/INTERLAP-MVC/sistema/assets/js/autocompletar/auto_complicaciones2.php";

        var user = user;



        var passData = "user=" + user + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    document.getElementById('autocomplicaciones').innerHTML = XMLHttpRequestObject.responseText;



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('autocomplicaciones').innerHTML = "<img src='loading.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}*/