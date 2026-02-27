function borrar_item_devolucion(contador){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cargosno/borrar_item_devolucion.php";



        var esteitem = "itemid"+contador;

        var estecombooo = "combooo"+contador;



        var itemid = document.getElementById(esteitem).value;

        var combooo = document.getElementById(estecombooo).value;



        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    autodevoluciones(combooo);



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                document.getElementById('auto_devoluciones').innerHTML = "<img src='cargando.gif'>";

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}