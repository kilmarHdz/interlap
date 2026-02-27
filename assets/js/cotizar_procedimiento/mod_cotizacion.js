function showticketactual(id){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/autoload_mod.php";
        var id = id;

        var passData = "id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('ticketactualdiv').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('ticketactualdiv').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_mod_cotizacion(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_mod_cotizacion').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/obt_medins.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_mod_cotizacion').show();
                $('#autoSuggestionsList_mod_cotizacion').html(data);
            }
        });
    }
} 

function fill_mod_cotizacion(thisValue) {
    $('#inputString_mod_cotizacion').val(thisValue);
    setTimeout("$('#suggestions_mod_cotizacion').hide();", 200);
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookupp_mod_cotizacion(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestionss_mod_cotizacion').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/obt_rentequi.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestionss_mod_cotizacion').show();
                $('#autoSuggestionsListt_mod_cotizacion').html(data);
            }
        });
    }
} 

function filll_mod_cotizacion(thisValue) {
    $('#inputStringg_mod_cotizacion').val(thisValue);
    setTimeout("$('#suggestionss_mod_cotizacion').hide();", 200);
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function addthisprod_mod_cotizacion(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/add_medins.php";
        var cantidad = document.getElementById('cantidad_mod_cotizacion').value;
        var id_cotizacion = document.getElementById('id').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad=" + cantidad + "&id_cotizacion=" + id_cotizacion + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    showticketactual(id_cotizacion);
                    document.getElementById('inputString_mod_cotizacion').value = '';
                    document.getElementById('cantidad_mod_cotizacion').value = '1';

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

function addthisprodd_mod_cotizacion(codigo,tipo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/add_rentequi.php";
        var cantidadd = document.getElementById('cantidadd_mod_cotizacion').value;
        var id_cotizacion = document.getElementById('id').value;

        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidadd=" + cantidadd + "&id_cotizacion=" + id_cotizacion + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    showticketactual(id_cotizacion);
                    document.getElementById('inputStringg_mod_cotizacion').value = '';
                    document.getElementById('cantidadd_mod_cotizacion').value = '1';

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{

            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function borrar_mod_cotizacion(id_insumo){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/delinsumo_mod.php";
        var itemid = id_insumo;
        var id_cotizacion = document.getElementById('id').value;

        var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    if(XMLHttpRequestObject.responseText == 1){
                        showticketactual(id_cotizacion);
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('ticketactualdiv').innerHTML = "<img src='cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function sum1() {
    var tipo_cirugia = document.getElementById("tipo_cirugia").value;
    var paquete = document.getElementById('paquete').value;
    var tiempo = document.getElementById('tiempo').value;
    var dias = document.getElementById('dias').value;
    var anestesia = document.getElementById('anestesia').value;
    var edad = document.getElementById('edad').value;
    var area = document.getElementById('area').value;

    if(document.getElementById('e1').checked){
        var e1a= document.getElementById('e1').value;
    }else{
        var e1a = "";
    }

    if(document.getElementById('e2').checked){
        var e2a= document.getElementById('e2').value;
    }else{
        var e2a = "";
    }

    if(document.getElementById('e3').checked){
        var e3a= document.getElementById('e3').value;
    }else{
        var e3a = "";
    }

    if(document.getElementById('e4').checked){
        var e4a= document.getElementById('e4').value;
    }else{
        var e4a = "";
    }

    if(document.getElementById('e5').checked){
        var e5a= document.getElementById('e5').value;
    }else{
        var e5a = "";
    }

    if(document.getElementById('e6').checked){
        var e6a= document.getElementById('e6').value;
    }else{
        var e6a = "";
    }

    if(document.getElementById('e7').checked){
        var e7a= document.getElementById('e7').value;
    }else{
        var e7a = "";
    }

    //Equipo de Coagulación Requerido
    if(document.getElementById('c1').checked){
        var c1a= document.getElementById('c1').value;
    }else{
        var c1a = "";
    }
        
    if(document.getElementById('c2').checked){
        var c2a= document.getElementById('c2').value;
    }else{
        var c2a = "";
    }
        
    if(document.getElementById('c3').checked){
        var c3a= document.getElementById('c3').value;
    }else{
        var c3a = "";
    }
        
    if(document.getElementById('c4').checked){
        var c4a= document.getElementById('c4').value;
    }else{
        var c4a = "";
    }

    //Otro Equipo Requerido
    if(document.getElementById('d1').checked){
        var d1a= document.getElementById('d1').value;
    }else{
        var d1a = "";
    }
        
    if(document.getElementById('d2').checked){
        var d2a= document.getElementById('d2').value;
    }else{
        var d2a = "";
    }
        
    if(document.getElementById('d3').checked){
        var d3a= document.getElementById('d3').value;
    }else{
        var d3a = "";
    }
        
    if(document.getElementById('d4').checked){
        var d4a= document.getElementById('d4').value;
    }else{
        var d4a = "";
    }

    if(document.getElementById('d5').checked){
        var d5a= document.getElementById('d5').value;
    }else{
        var d5a = "";
    }

    getmontos(tipo_cirugia,paquete,tiempo,dias,anestesia,edad,area,e1a,e2a,e3a,e4a,e5a,e6a,e7a,c1a,c2a,c3a,c4a,d1a,d2a,d3a,d4a,d5a);
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function getmontos(tipo_cirugia,paquete,tiempo,dias,anestesia,edad,area,e1a,e2a,e3a,e4a,e5a,e6a,e7a,c1a,c2a,c3a,c4a,d1a,d2a,d3a,d4a,d5a){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/subtotales.php";
        var tipo_cirugia = encodeURIComponent(tipo_cirugia);
        var paquete = encodeURIComponent(paquete);
        var tiempo = encodeURIComponent(tiempo);
        var dias = encodeURIComponent(dias);
        var anestesia = encodeURIComponent(anestesia);
        var edad = encodeURIComponent(edad);
        var area = encodeURIComponent(area);
        var e1a = encodeURIComponent(e1a);
        var e2a = encodeURIComponent(e2a);
        var e3a = encodeURIComponent(e3a);
        var e4a = encodeURIComponent(e4a);
        var e5a = encodeURIComponent(e5a);
        var e6a = encodeURIComponent(e6a);
        var e7a = encodeURIComponent(e7a);
        var c1a = encodeURIComponent(c1a);
        var c2a = encodeURIComponent(c2a);
        var c3a = encodeURIComponent(c3a);
        var c4a = encodeURIComponent(c4a);
        var d1a = encodeURIComponent(d1a);
        var d2a = encodeURIComponent(d2a);
        var d3a = encodeURIComponent(d3a);
        var d4a = encodeURIComponent(d4a);
        var d5a = encodeURIComponent(d5a);

        var passData = "tipo_cirugia=" + tipo_cirugia + "&paquete=" + paquete + "&tiempo=" + tiempo + "&dias=" + dias + "&anestesia=" + anestesia + "&edad=" + edad + "&area=" + area + "&e1a=" + e1a + "&e2a=" + e2a + "&e3a=" + e3a + "&e4a=" + e4a + "&e5a=" + e5a + "&e6a=" + e6a + "&e7a=" + e7a + "&c1a=" + c1a + "&c2a=" + c2a + "&c3a=" + c3a + "&c4a=" + c4a + "&d1a=" + d1a + "&d2a=" + d2a + "&d3a=" + d3a + "&d4a=" + d4a + "&d5a=" + d5a + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('div_cal1').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_cal1').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function sum2(id){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/subtotal2_mod.php";
        var id = id;

        var passData = "id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('div_cal2').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('div_cal2').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function total_final(tipo_cirugia,paquete,tiempo,dias,anestesia,edad,area,id,e1a,e2a,e3a,e4a,e5a,e6a,e7a,c1a,c2a,c3a,c4a,d1a,d2a,d3a,d4a,d5a){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/suma_total_mod.php";
        var tipo_cirugia = encodeURIComponent(tipo_cirugia);
        var paquete = encodeURIComponent(paquete);
        var tiempo = encodeURIComponent(tiempo);
        var dias = encodeURIComponent(dias);
        var anestesia = encodeURIComponent(anestesia);
        var edad = encodeURIComponent(edad);
        var area = encodeURIComponent(area);
        var id = encodeURIComponent(id);
        var e1a = encodeURIComponent(e1a);
        var e2a = encodeURIComponent(e2a);
        var e3a = encodeURIComponent(e3a);
        var e4a = encodeURIComponent(e4a);
        var e5a = encodeURIComponent(e5a);
        var e6a = encodeURIComponent(e6a);
        var e7a = encodeURIComponent(e7a);
        var c1a = encodeURIComponent(c1a);
        var c2a = encodeURIComponent(c2a);
        var c3a = encodeURIComponent(c3a);
        var c4a = encodeURIComponent(c4a);
        var d1a = encodeURIComponent(d1a);
        var d2a = encodeURIComponent(d2a);
        var d3a = encodeURIComponent(d3a);
        var d4a = encodeURIComponent(d4a);
        var d5a = encodeURIComponent(d5a);

        var passData = "tipo_cirugia=" + tipo_cirugia + "&paquete=" + paquete + "&tiempo=" + tiempo + "&dias=" + dias + "&anestesia=" + anestesia + "&edad=" + edad + "&area=" + area + "&id=" + id + "&e1a=" + e1a + "&e2a=" + e2a + "&e3a=" + e3a + "&e4a=" + e4a + "&e5a=" + e5a + "&e6a=" + e6a + "&e7a=" + e7a + "&c1a=" + c1a + "&c2a=" + c2a + "&c3a=" + c3a + "&c4a=" + c4a + "&d1a=" + d1a + "&d2a=" + d2a + "&d3a=" + d3a + "&d4a=" + d4a + "&d5a=" + d5a + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('total_suma').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('total_suma').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function total() {
    var tipo_cirugia = document.getElementById("tipo_cirugia").value;
    var paquete = document.getElementById('paquete').value;
    var tiempo = document.getElementById('tiempo').value;
    var dias = document.getElementById('dias').value;
    var anestesia = document.getElementById('anestesia').value;
    var edad = document.getElementById('edad').value;
    var area = document.getElementById('area').value;
    var id = document.getElementById('id').value;

    if(document.getElementById('e1').checked){
        var e1a= document.getElementById('e1').value;
    }else{
        var e1a = "";
    }

    if(document.getElementById('e2').checked){
        var e2a= document.getElementById('e2').value;
    }else{
        var e2a = "";
    }

    if(document.getElementById('e3').checked){
        var e3a= document.getElementById('e3').value;
    }else{
        var e3a = "";
    }

    if(document.getElementById('e4').checked){
        var e4a= document.getElementById('e4').value;
    }else{
        var e4a = "";
    }

    if(document.getElementById('e5').checked){
        var e5a= document.getElementById('e5').value;
    }else{
        var e5a = "";
    }

    if(document.getElementById('e6').checked){
        var e6a= document.getElementById('e6').value;
    }else{
        var e6a = "";
    }

    if(document.getElementById('e7').checked){
        var e7a= document.getElementById('e7').value;
    }else{
        var e7a = "";
    }

    //Equipo de Coagulación Requerido
    if(document.getElementById('c1').checked){
        var c1a= document.getElementById('c1').value;
    }else{
        var c1a = "";
    }
        
    if(document.getElementById('c2').checked){
        var c2a= document.getElementById('c2').value;
    }else{
        var c2a = "";
    }
        
    if(document.getElementById('c3').checked){
        var c3a= document.getElementById('c3').value;
    }else{
        var c3a = "";
    }
        
    if(document.getElementById('c4').checked){
        var c4a= document.getElementById('c4').value;
    }else{
        var c4a = "";
    }

    //Otro Equipo Requerido
    if(document.getElementById('d1').checked){
        var d1a= document.getElementById('d1').value;
    }else{
        var d1a = "";
    }
        
    if(document.getElementById('d2').checked){
        var d2a= document.getElementById('d2').value;
    }else{
        var d2a = "";
    }
        
    if(document.getElementById('d3').checked){
        var d3a= document.getElementById('d3').value;
    }else{
        var d3a = "";
    }
        
    if(document.getElementById('d4').checked){
        var d4a= document.getElementById('d4').value;
    }else{
        var d4a = "";
    }

    if(document.getElementById('d5').checked){
        var d5a= document.getElementById('d5').value;
    }else{
        var d5a = "";
    }

    total_final(tipo_cirugia,paquete,tiempo,dias,anestesia,edad,area,id,e1a,e2a,e3a,e4a,e5a,e6a,e7a,c1a,c2a,c3a,c4a,d1a,d2a,d3a,d4a,d5a);
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function modestacot(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/mod_cotizacion2.php";
        var cirugia = document.getElementById('cirugia').value;
        var tipo_cirugia = document.getElementById('tipo_cirugia').value;
        var paquete = document.getElementById('paquete').value;
        var tiempo = document.getElementById('tiempo').value;
        var dias = document.getElementById('dias').value;
        var anestesia = document.getElementById('anestesia').value;
        var edad = document.getElementById('edad').value;
        var area = document.getElementById('area').value;
        var id = document.getElementById('id').value;
        var info = document.getElementById('info').value;

        if(document.getElementById('e1').checked){
            var e1a= document.getElementById('e1').value;
        }else{
            var e1a = "";
        }

        if(document.getElementById('e2').checked){
            var e2a= document.getElementById('e2').value;
        }else{
            var e2a = "";
        }

        if(document.getElementById('e3').checked){
            var e3a= document.getElementById('e3').value;
        }else{
            var e3a = "";
        }

        if(document.getElementById('e4').checked){
            var e4a= document.getElementById('e4').value;
        }else{
            var e4a = "";
        }

        if(document.getElementById('e5').checked){
            var e5a= document.getElementById('e5').value;
        }else{
            var e5a = "";
        }

        if(document.getElementById('e6').checked){
            var e6a= document.getElementById('e6').value;
        }else{
            var e6a = "";
        }

        if(document.getElementById('e7').checked){
            var e7a= document.getElementById('e7').value;
        }else{
            var e7a = "";
        }

        //Equipo de Coagulación Requerido
        if(document.getElementById('c1').checked){
            var c1a= document.getElementById('c1').value;
        }else{
            var c1a = "";
        }
            
        if(document.getElementById('c2').checked){
            var c2a= document.getElementById('c2').value;
        }else{
            var c2a = "";
        }
            
        if(document.getElementById('c3').checked){
            var c3a= document.getElementById('c3').value;
        }else{
            var c3a = "";
        }
            
        if(document.getElementById('c4').checked){
            var c4a= document.getElementById('c4').value;
        }else{
            var c4a = "";
        }

        //Otro Equipo Requerido
        if(document.getElementById('d1').checked){
            var d1a= document.getElementById('d1').value;
        }else{
            var d1a = "";
        }
            
        if(document.getElementById('d2').checked){
            var d2a= document.getElementById('d2').value;
        }else{
            var d2a = "";
        }
            
        if(document.getElementById('d3').checked){
            var d3a= document.getElementById('d3').value;
        }else{
            var d3a = "";
        }
            
        if(document.getElementById('d4').checked){
            var d4a= document.getElementById('d4').value;
        }else{
            var d4a = "";
        }

        if(document.getElementById('d5').checked){
            var d5a= document.getElementById('d5').value;
        }else{
            var d5a = "";
        }

        var passData = "cirugia=" + cirugia + "&tipo_cirugia=" + tipo_cirugia + "&paquete=" + paquete + "&tiempo=" + tiempo + "&dias=" + dias + "&anestesia=" + anestesia + "&edad=" + edad + "&info=" + info + "&e1a=" + e1a + "&e2a=" + e2a + "&e3a=" + e3a + "&e4a=" + e4a + "&e5a=" + e5a + "&e6a=" + e6a + "&e7a=" + e7a + "&c1a=" + c1a + "&c2a=" + c2a + "&c3a=" + c3a + "&c4a=" + c4a + "&area=" + area + "&d1a=" + d1a + "&d2a=" + d2a + "&d3a=" + d3a + "&d4a=" + d4a + "&d5a=" + d5a + "&id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('resdiv').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('modcotizacion').disabled = false;
                    document.getElementById('modcotizacion').value = "Modificar Cotización";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById('resdiv').innerHTML = "<div class='mensajeok'><b>Cotización modificada exitosamente.</b></div>";
                        document.getElementById('modcotizacion').disabled = true;
                        document.getElementById('modcotizacion').value = "Modificada OK";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('modcotizacion').disabled = true;
                document.getElementById('modcotizacion').value = "Procesando...";
                document.getElementById('resdiv').innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------