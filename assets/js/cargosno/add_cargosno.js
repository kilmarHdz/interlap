function add_this_insumo_cargosno(codigo,tipo,existencia){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }

    if(XMLHttpRequestObject) {
        var url = "controllers/cargosno/add_this_insumo_cargosno.php";
        var cuenta = document.getElementById('cuenta').value;
        var user = document.getElementById('user').value;
        var cantidad = document.getElementById('cantidad').value;
        var exist = existencia;

        if(cantidad > exist){
            alert('Quiere agregar ' + cantidad + ' del código ' + codigo + ' y sólo hay ' + exist + ' disponibles. NO SE AGREGÓ');
            return;
        }

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cuenta=" + cuenta + "&user=" + user + "&cantidad=" + cantidad + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    contenido_cuenta_sin_exp(cuenta, user);
                    document.getElementById('inputString_insumos_cargos').value = '';
                    document.getElementById('cantidad').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }

        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function add_this_equipo_cargosno(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }

    if(XMLHttpRequestObject) {
        var url = "controllers/cargosno/add_this_equipo_cargosno.php";
        var cuenta = document.getElementById('cuenta').value;
        var user = document.getElementById('user').value;
        var cantidadd = document.getElementById('cantidadd').value;

        if(cantidadd == ""){
            alert('La cantidad es obligatoria');
            return;
        }

        if(isNaN(cantidadd)){
            alert('La cantidad que ingresó en Renta de Equipo o Servicio NO es un número VÁLIDO');
            return;
        }else{
            if(cantidadd <= 0){
                alert('No puede ingresar cantidad CERO o NEGATIVA');
                return;
            }
        }

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cuenta=" + cuenta + "&user=" + user + "&cantidadd=" + cantidadd + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    contenido_cuenta_sin_exp(cuenta, user);
                    document.getElementById('inputString_equipo_cargos').value = '';
                    document.getElementById('cantidadd').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }

        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function add_insumos_pres_cargos(codigo, tipo, existencia, id_area, id_item){
    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }

    if(XMLHttpRequestObject) {
        var url = "controllers/cargosno/add_insumos_pres_cargos.php";

        var cuenta = document.getElementById('cuenta').value;
        var user = document.getElementById('user').value;
        var cantidad = document.getElementById('cantidad3').value;
        var exist = existencia;
        var id_area = id_area;
        var id_item = id_item;

        if(cantidad > exist){
            alert('Quiere agregar ' + cantidad + ' del código ' + codigo + ' y sólo hay ' + exist + ' disponibles. NO SE AGREGÓ');
            return;
        }

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cuenta=" + cuenta + "&user=" + user + "&cantidad=" + cantidad + "&id_area=" + id_area + "&id_item=" + id_item + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    //eval(XMLHttpRequestObject.responseText);
                    contenido_cuenta_sin_exp(cuenta, user);
                    document.getElementById('inputString_insumos_pres_exp').value = '';
                    document.getElementById('cantidad3').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }

        XMLHttpRequestObject.send(passData);
    }
}