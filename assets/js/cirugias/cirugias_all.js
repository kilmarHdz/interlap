function lookup_pro_sin_exp(procedimiento) {
    if(procedimiento.length == 0) {
        $('#suggestions_pro_sin_exp').hide();
    } else {
        $.post("controllers/cirugias/obt_cirugia.php", {queryString: ""+procedimiento+""}, function(data){
            if(data.length >0) {
                $('#suggestions_pro_sin_exp').show();
                $('#autoSuggestionsList_pro_sin_exp').html(data);
            }
        });
    }
} 

function fill_pro_sin_exp(thisValue) {
    $('#procedimiento_pro_sin_exp').val(thisValue);
    setTimeout("$('#suggestions_pro_sin_exp').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_cirujano_sin_exp(cirujano) {
    if(cirujano.length == 0) {
        $('#suggestions_cirujano_sin_exp').hide();
    } else {
        $.post("controllers/cirugias/obt_cirujano.php", {queryString: ""+cirujano+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cirujano_sin_exp').show();
                $('#autoSuggestionsList_cirujano_sin_exp').html(data);
            }
        });
    }
} 

function fill_cirujano_sin_exp(thisValue) {
    $('#cirujano_sin_exp').val(thisValue);
    setTimeout("$('#suggestions_cirujano_sin_exp').hide();", 200);
}

function usercirujano_sin_exp() {
    var estevalor = document.getElementById("cirujano_user_sin_exp").value;

    if(estevalor == ""){
        document.getElementById("cotizaciondiv").innerHTML = "<select name='cotizacion' id='cotizacion'><option value=''></option></select>";
    }else{
        getcotizaciones(estevalor);
    }
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_anestesiologo_sin_exp(anestesiologo) {
    if(anestesiologo.length == 0) {
        $('#suggestions_anestesiologo_sin_exp').hide();
    } else {
        $.post("controllers/cirugias/obt_anestesiologo.php", {queryString: ""+anestesiologo+""}, function(data){
            if(data.length >0) {
                $('#suggestions_anestesiologo_sin_exp').show();
                $('#autoSuggestionsList_anestesiologo_sin_exp').html(data);
            }
        });
    }
} 

function fill_anestesiologo_sin_exp(thisValue) {
    $('#anestesiologoanestesiologo_sin_exp').val(thisValue);
    setTimeout("$('#suggestions_anestesiologo_sin_exp').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function pagador_nom(){
    if (document.getElementById("pagador").value == "Otro"){
        document.getElementById("nompagador1").style.display = 'inline';
        document.getElementById("nompagador2").style.display = 'inline';
    }else{
        document.getElementById("nompagador1").style.display = 'none';
        document.getElementById("nompagador2").style.display = 'none';
    } 
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_cirujano_sin_expp(cirujano) {
    if(cirujano.length == 0) {
        $('#suggestions_cirujano_sin_expp').hide();
    } else {
        $.post("controllers/cirugias/obt_cirujano2.php", {queryString: ""+cirujano+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cirujano_sin_expp').show();
                $('#autoSuggestionsList_cirujano_sin_expp').html(data);
            }
        });
    }
} 

function fill_cirujano_sin_expp(thisValue) {
    $('#cirujano_sin_expp').val(thisValue);
    setTimeout("$('#suggestions_cirujano_sin_expp').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_cotizacion_sin_exp(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cotizacion').hide();
    } else {
        $.post("controllers/cirugias/obt_cotizaciones.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cotizacion').show();
                $('#autoSuggestionsList_cotizacion').html(data);
            }
        });
    }
} 

function fill_cotizacion_sin_exp(thisValue) {
    $('#cotizacion').val(thisValue);
    setTimeout("$('#suggestions_cotizacion').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_payudante_sin_exp(payudante) {
    if(payudante.length == 0) {
        $('#suggestions_payudante_sin_exp').hide();
    } else {
        $.post("controllers/cirugias/obt_primerayudante.php", {queryString: ""+payudante+""}, function(data){
            if(data.length >0) {
                $('#suggestions_payudante_sin_exp').show();
                $('#autoSuggestionsList_payudante_sin_exp').html(data);
            }
        });
    }
} 

function fill_payudante_sin_exp(thisValue) {
    $('#payudante_sin_exp').val(thisValue);
    setTimeout("$('#suggestions_payudante_sin_exp').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_sayudante_sin_exp(sayudante) {
    if(sayudante.length == 0) {
        $('#suggestions_sayudante_sin_exp').hide();
    } else {
        $.post("controllers/cirugias/obt_segundoayudante.php", {queryString: ""+sayudante+""}, function(data){
            if(data.length >0) {
                $('#suggestions_sayudante_sin_exp').show();
                $('#autoSuggestionsList_sayudante_sin_exp').html(data);
            }
        });
    }
} 

function fill_sayudante_sin_exp(thisValue) {
    $('#sayudante_sin_exp').val(thisValue);
    setTimeout("$('#suggestions_sayudante_sin_exp').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_instrumentista_sin_exp(instrumentista) {
    if(instrumentista.length == 0) {
        $('#suggestions_instrumentista_sin_exp').hide();
    } else {
        $.post("controllers/cirugias/obt_instrumentista.php", {queryString: ""+instrumentista+""}, function(data){
            if(data.length >0) {
                $('#suggestions_instrumentista_sin_exp').show();
                $('#autoSuggestionsList_instrumentista_sin_exp').html(data);
            }
        });
    }
} 

function fill_instrumentista_sin_exp(thisValue) {
    $('#instrumentista_sin_exp').val(thisValue);
    setTimeout("$('#suggestions_instrumentista_sin_exp').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_circulante_sin_exp(circulante) {
    if(circulante.length == 0) {
        $('#suggestions_circulante_sin_exp').hide();
    } else {
        $.post("controllers/cirugias/obt_circulante.php", {queryString: ""+circulante+""}, function(data){
            if(data.length >0) {
                $('#suggestions_circulante_sin_exp').show();
                $('#autoSuggestionsList_circulante_sin_exp').html(data);
            }
        });
    }
} 

function fill_circulante_sin_exp(thisValue) {
    $('#circulante_sin_exp').val(thisValue);
    setTimeout("$('#suggestions_circulante_sin_exp').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------