function addReporteOperatorio(form){
    var XMLHttpRequestObject = false;
    if(window.XMLHttpRequest){
        XMLHttpRequestObject = new XMLHttpRequest();
    }else if(window.ActiveXObject){
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject){
        var url = "controllers/reportes_operatorios/addReporteOperatorio.php";
        pid = form.pid.value;
        uno = form.uno.value;
        dos = form.dos.value;
        tres = form.tres.value;
        cuatro = form.cuatro.value;
        cinco = form.cinco.value;

        anestesiadesdeehoras = form.anestesiadesdeehoras.value;
        anestesiadesdeemin = form.anestesiadesdeemin.value;
        anestesiahastaahoras = form.anestesiahastaahoras.value;
        anestesiahastaamin = form.anestesiahastaamin.value;

        operatoriodesdeehoras = form.operatoriodesdeehoras.value;
        operatoriodesdeemin = form.operatoriodesdeemin.value;
        operatoriohastaahoras = form.operatoriohastaahoras.value;
        operatoriohastaamin = form.operatoriohastaamin.value;

        otracirugia = form.otracirugia.value;
        codigo = form.codigo.value;
        postoperatorio = form.postoperatorio.value;
        hallazgo = form.hallazgo.value;
        tecnica = form.tecnica.value;
        drenajes = form.drenajes.value;
        especimenes = form.especimenes.value;
        habitacion = form.habitacion.value;
        registro = form.registro.value;
        observaciones = form.observaciones.value;
        dxpreopnew = form.dxpreopnew.value;
        preoperatorio = form.preoperatorio.value;
        fechareporte = form.fechareporte.value;
        id_cirugia = form.id_cirugia.value;
        var passData = "uno=" + uno + "&dos=" + dos + "&tres=" + tres + "&cuatro=" + cuatro + "&cinco=" + cinco + "&anestesiadesdeehoras=" + anestesiadesdeehoras + "&anestesiadesdeemin=" + anestesiadesdeemin + "&anestesiahastaahoras=" + anestesiahastaahoras + "&anestesiahastaamin=" + anestesiahastaamin + "&operatoriodesdeehoras=" + operatoriodesdeehoras + "&operatoriodesdeemin=" + operatoriodesdeemin + "&operatoriohastaahoras=" + operatoriohastaahoras + "&operatoriohastaamin=" + operatoriohastaamin + "&otracirugia=" + otracirugia + "&codigo=" + codigo + "&postoperatorio=" + postoperatorio + "&hallazgo=" + hallazgo + "&tecnica=" + tecnica + "&drenajes=" + drenajes + "&especimenes=" + especimenes + "&habitacion=" + habitacion + "&registro=" + registro + "&observaciones=" + observaciones + "&dxpreopnew=" + dxpreopnew + "&pid=" + pid + "&preoperatorio=" + preoperatorio + "&fechareporte=" + fechareporte + "&id_cirugia=" + id_cirugia + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function(){
            if(XMLHttpRequestObject.readyState == 4){
                if(XMLHttpRequestObject.status == 200){
                    document.getElementById('mensajes2').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('mensajes').innerHTML = "";
                    document.getElementById('addboton').disabled = false;
                    document.getElementById('addboton').value = "Agregar Reporte";

                    eval(XMLHttpRequestObject.responseText);

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('addboton').disabled = true;
                document.getElementById('addboton').value = "Agregando Reporte...";
                document.getElementById('mensajes').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
                document.getElementById('mensajes2').innerHTML = "";
            }
        }

        XMLHttpRequestObject.send(passData);
    }
}