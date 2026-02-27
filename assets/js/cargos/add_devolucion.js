function add_devolucion_exp(counter, checkoriginal, checkyadevueltos){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }

    if(XMLHttpRequestObject) {
        var url = "controllers/cargos/add_devolucion.php";
        var esteproductoid = "prodid"+counter;
        var esteproductocod = "prodcod"+counter;
        var esteproductocombo = "comboprod"+counter;
        var esteproductocantidad = "cantprod"+counter;
        var esteproductotipo = "tipoprod"+counter;
        var esteproductocosto = "costoprod"+counter;
        var esteuser = "user"+counter;
        var esteproductoidarea = "prodidarea"+counter;
        var addthisprodbutton = 'addthisprodbutton'+counter;
        var thisproddiv = 'thisproddiv'+counter;

        var productoid = document.getElementById(esteproductoid).value;
        var productocod = document.getElementById(esteproductocod).value;
        var productocombo = document.getElementById(esteproductocombo).value;
        var productocantidad = document.getElementById(esteproductocantidad).value;
        var productotipo = document.getElementById(esteproductotipo).value;
        var productocosto = document.getElementById(esteproductocosto).value;
        var user = document.getElementById(esteuser).value;
        var productoidarea = document.getElementById(esteproductoidarea).value;

        if(productocantidad == ""){
            alert('Debe ingresar una cantidad');
            return;
        }

        if(productocantidad != ""){
            if(isNaN(productocantidad)){
                alert('La cantidad debe ser número válido');
                return;
            }
        }

        if((parseInt(productocantidad) + parseInt(checkyadevueltos)) > checkoriginal){
            alert('No se puede devolver una cantidad mayor a la ingresada para este item');
            return;
        }else{
            if(checkyadevueltos >= checkoriginal){
                alert('Este item ya fue devuelto en su totalidad');
                return;
            }
        }

        var passData = "productoid=" + productoid + "&productocod=" + productocod + "&productocombo=" + productocombo + "&productocantidad=" + productocantidad + "&productocosto=" + productocosto + "&productotipo=" + productotipo + "&user=" + user + "&productoidarea=" + productoidarea + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById(thisproddiv).innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById(addthisprodbutton).disabled = true;
                    document.getElementById(addthisprodbutton).value = "OK";
                    document.getElementById(thisproddiv).innerHTML = "<b>Devuelto</b>";

                    autodevoluciones_exp(productocombo);
                    autodevoluciones_exp(productocombo);

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById(addthisprodbutton).disabled = true;
                document.getElementById(addthisprodbutton).value = "Agregando...";
                document.getElementById(thisproddiv).innerHTML = "<img src='assets/js/cargosno/cargando.gif'>";
            }
        }

        XMLHttpRequestObject.send(passData);
    }
}