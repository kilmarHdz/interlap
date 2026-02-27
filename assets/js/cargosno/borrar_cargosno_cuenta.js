function delete_insumo_cargosno(contador){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cargosno/delete_insumo_cargosno.php";

        var esteitem = "itemid" + contador;

        var estecombooo = "combooo" + contador;

        var esteuser = "user" + contador

        var itemid = document.getElementById(esteitem).value;

        var combooo = document.getElementById(estecombooo).value;

        var user = document.getElementById(esteuser).value;



        var passData = "itemid=" + itemid + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    contenido_cuenta_sin_exp(combooo, user);



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{

                

            }

        }

        XMLHttpRequestObject.send(passData);

    }

}