function lookup_medico_asignado(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_medico_asignado').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/obt_medico.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_medico_asignado').show();
                $('#autoSuggestionsList_medico_asignado').html(data);
            }
        });
    }
} 

function fill_medico_asignado(thisValue) {
    $('#medico_asignado').val(thisValue);
    setTimeout("$('#suggestions_medico_asignado').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_items_admins1(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_items_admins1').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/items_admins1.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_items_admins1').show();
                $('#autoSuggestionsList_items_admins1').html(data);
            }
        });
    }
} 

function fill_items_admins1(thisValue) {
    $('#inputString_items_admins1').val(thisValue);
    setTimeout("$('#suggestions_items_admins1').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookupp_items_admins2(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestionss_items_admins2').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/items_admins2.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestionss_items_admins2').show();
                $('#autoSuggestionsListt_items_admins2').html(data);
            }
        });
    }
} 

function filll_items_admins2(thisValue) {
    $('#inputStringg_items_admins2').val(thisValue);
    setTimeout("$('#suggestionss_items_admins2').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_items_admins_enf(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_items_admins_enf').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/items_admins_enf.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_items_admins_enf').show();
                $('#autoSuggestionsList_items_admins_enf').html(data);
            }
        });
    }
} 

function fill_items_admins_enf(thisValue) {
    $('#inputString_items_admins_enf').val(thisValue);
    setTimeout("$('#suggestions_items_admins_enf').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_items_admins_enf2(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestionss_items_admins_enf2').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/items_admins_enf2.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestionss_items_admins_enf2').show();
                $('#autoSuggestionsListt_items_admins_enf2').html(data);
            }
        });
    }
} 

function fill_items_admins_enf2(thisValue) {
    $('#inputStringg_items_admins_enf2').val(thisValue);
    setTimeout("$('#suggestionss_items_admins_enf2').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_items_meds(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_items_meds').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/items_meds.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_items_meds').show();
                $('#autoSuggestionsList_items_meds').html(data);
            }
        });
    }
} 

function fill_items_meds(thisValue) {
    $('#inputString_items_meds').val(thisValue);
    setTimeout("$('#suggestions_items_meds').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_items_meds2(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestionss_items_meds2').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/items_meds2.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestionss_items_meds2').show();
                $('#autoSuggestionsListt_items_meds2').html(data);
            }
        });
    }
} 

function fill_items_meds2(thisValue) {
    $('#inputStringg_items_meds2').val(thisValue);
    setTimeout("$('#suggestionss_items_meds2').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function suma_subtotal1() {
    var tipo_cirugia = document.getElementById("tipo_cirugia_cot").value;
    var paquete = document.getElementById('paquete_cot').value;
    var tiempo = document.getElementById('tiempo_cot').value;
    var dias = document.getElementById('dias_cot').value;
    var anestesia = document.getElementById('anestesia_cot').value;
    var edad = document.getElementById('edad_cot').value;
    var area = document.getElementById('area_cot').value;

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

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function getmontos(tipo_cirugia,paquete,tiempo,dias,anestesia,edad,area,e1a,e2a,e3a,e4a,e5a,e6a,e7a,c1a,c2a,c3a,c4a,d1a,d2a,d3a,d4a,d5a){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/sub_total1.php";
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

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function suma_subtotal2(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/sub_total2.php";

        var passData = "t=" + new Date().getTime();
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

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function suma_total() {
    var tipo_cirugia = document.getElementById("tipo_cirugia_cot").value;
    var paquete = document.getElementById('paquete_cot').value;
    var tiempo = document.getElementById('tiempo_cot').value;
    var dias = document.getElementById('dias_cot').value;
    var anestesia = document.getElementById('anestesia_cot').value;
    var edad = document.getElementById('edad_cot').value;
    var area = document.getElementById('area_cot').value;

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

    total_final(tipo_cirugia,paquete,tiempo,dias,anestesia,edad,area,e1a,e2a,e3a,e4a,e5a,e6a,e7a,c1a,c2a,c3a,c4a,d1a,d2a,d3a,d4a,d5a);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function total_final(tipo_cirugia,paquete,tiempo,dias,anestesia,edad,area,e1a,e2a,e3a,e4a,e5a,e6a,e7a,c1a,c2a,c3a,c4a,d1a,d2a,d3a,d4a,d5a){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cotizar_procedimiento/suma_total.php";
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

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------