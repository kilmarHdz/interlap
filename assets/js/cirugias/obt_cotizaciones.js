function getcotizaciones(cirugia){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/get_cotizaciones.php";

        var estemed = encodeURIComponent(cirugia);



        var passData = "estemed=" + estemed + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    document.getElementById('cotizaciondiv').innerHTML = XMLHttpRequestObject.responseText;



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('cotizaciondiv').innerHTML = "<img src='loading.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}