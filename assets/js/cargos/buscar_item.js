function buscarprodfunc_exp(combo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cargos/buscarproddev.php";

        var prodnombre = document.getElementById('buscarprodnombre').value;

        var user = document.getElementById('user').value;



        var passData = "prodnombre="+ prodnombre + "&combo=" + combo + "&user=" + user + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    document.getElementById('buscarproddiv').innerHTML = XMLHttpRequestObject.responseText;

                    document.getElementById('buscarprodboton').disabled = false;

                    document.getElementById('buscarprodboton').value = "Buscar";



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('buscarprodboton').disabled = true;

                document.getElementById('buscarprodboton').value = "Buscando...";

                document.getElementById('buscarproddiv').innerHTML = "<img src='assets/js/cargosno/cargando.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}