function autotecnicas(){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "assets/js/autocompletar/auto_tecnicas.php";



        var passData = "t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    document.getElementById('autotecnicas').innerHTML = XMLHttpRequestObject.responseText;



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('autotecnicas').innerHTML = "<img src='loading.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function autotecnicas_user(user){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "assets/js/autocompletar/auto_tecnicas2.php";

        var user = user;



        var passData = "user=" + user + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    document.getElementById('autotecnicas').innerHTML = XMLHttpRequestObject.responseText;



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('autotecnicas').innerHTML = "<img src='loading.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}