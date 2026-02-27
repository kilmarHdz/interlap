function domodemisorfact(form){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "views/emisor_facturas/mod_emisor_facturas2.php";
        var nombre = document.getElementById('nombre').value;
        var nit = document.getElementById('nit').value;
        var nrc = document.getElementById('nrc').value;
        var cod_actividad = document.getElementById('cod_actividad').value;
        var descripcion_act = document.getElementById('descripcion_act').value;
        var telefono = document.getElementById('telefono').value;
        var correo = document.getElementById('correo').value;
        var nombre_comercial = document.getElementById('nombre_comercial').value;
        var tipo_establecimiento = document.getElementById('tipo_establecimiento').value;
        var direccion = document.getElementById('direccion').value;
        var departamento = document.getElementById('departamento').value;

        var cod_est_mh = document.getElementById('cod_est_mh').value;
        var cod_est = document.getElementById('cod_est').value;
        var cod_punto_venta_mh = document.getElementById('cod_punto_venta_mh').value;
        var cod_punto_venta = document.getElementById('cod_punto_venta').value;
        var id_emisor = document.getElementById('id_emisor').value;

        if(departamento == "01"){
            var municipio = document.getElementById("municipio1").value;
        }else if(departamento == "02"){
            var municipio = document.getElementById("municipio2").value;
        }else if(departamento == "03"){
            var municipio = document.getElementById("municipio3").value;
        }else if(departamento == "04"){
            var municipio = document.getElementById("municipio4").value;
        }else if(departamento == "05"){
            var municipio = document.getElementById("municipio5").value;
        }else if(departamento == "06"){
            var municipio = document.getElementById("municipio6").value;
        }else if(departamento == "07"){
            var municipio = document.getElementById("municipio7").value;
        }else if(departamento == "08"){
            var municipio = document.getElementById("municipio8").value;
        }else if(departamento == "09"){
            var municipio = document.getElementById("municipio9").value;
        }else if(departamento == "10"){
            var municipio = document.getElementById("municipio10").value;
        }else if(departamento == "11"){
            var municipio = document.getElementById("municipio11").value;
        }else if(departamento == "12"){
            var municipio = document.getElementById("municipio12").value;
        }else if(departamento == "13"){
            var municipio = document.getElementById("municipio13").value;
        }else if(departamento == "14"){
            var municipio = document.getElementById("municipio14").value;
        }

        var passData = "nombre=" + nombre + "&nit=" + nit + "&nrc=" + nrc + "&cod_actividad=" + cod_actividad + "&descripcion_act=" + descripcion_act + "&telefono=" + telefono + "&correo=" + correo + "&nombre_comercial=" + nombre_comercial + "&tipo_establecimiento=" + tipo_establecimiento + "&direccion=" + direccion + "&departamento=" + departamento + "&municipio=" + municipio + "&cod_est_mh=" + cod_est_mh + "&cod_est=" + cod_est + "&cod_punto_venta_mh=" + cod_punto_venta_mh + "&cod_punto_venta=" + cod_punto_venta + "&id_emisor=" + id_emisor + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('divmessage').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botonemisor').disabled = false;
                    document.getElementById('botonemisor').value = "Modificar Datos";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById('divmessage').innerHTML = "<div class='mensajeok'><b>Datos modificados con exito.</b> <br /><b><a href='index.php?acc=vEmisorFact'>Regresar al inicio</a>.</b></div>";
                        document.getElementById('botonemisor').disabled = true;
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('botonemisor').disabled = true;
                document.getElementById('botonemisor').value = "Modificando...";
                document.getElementById('divmessage').innerHTML = "<img src='../../assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}