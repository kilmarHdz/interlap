function deshabilitar(){

    var inputs = document.getElementsByTagName("input");

    for (var i = 0; i < inputs.length; i++) {

        if (inputs[i].type === 'button') {

            inputs[i].disabled = true;

        }

    }

}

    

    

function autodevoluciones_exp(id){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cargos/autoload_devoluciones.php";

        

        var passData = "id=" + id + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    document.getElementById('auto_devoluciones_exp').innerHTML = XMLHttpRequestObject.responseText;

                    

                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('auto_devoluciones_exp').innerHTML = "<img src='assets/js/cargosno/cargando.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}