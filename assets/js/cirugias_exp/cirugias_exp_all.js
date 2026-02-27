//PACIENTE CON EXPEDIENTE

function lookup_pte_exp(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_pte_exp').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_paciente.php", {queryString: ""+inputString+""}, function(data){
        $.post("controllers/cirugias_exp/obt_paciente.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_pte_exp').show();
                $('#autoSuggestionsList_pte_exp').html(data);
            }
        });
    }
} 

function fill_pte_exp(thisValue) {
    $('#inputString_pte_exp').val(thisValue);
    setTimeout("$('#suggestions_pte_exp').hide();", 200);
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------
//CIRUJANO PRINCIPAL

function lookup_cirujano_principal_exp(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_cirujano_principal_exp').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_cirujano.php", {queryString: ""+inputString+""}, function(data){
        $.post("controllers/cirugias_exp/obt_cirujano.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cirujano_principal_exp').show();
                $('#autoSuggestionsList_cirujano_principal_exp').html(data);
            }
        });
    }
} 

function fill_cirujano_principal_exp(thisValue) {
    $('#cirujano_principal_exp').val(thisValue);
    setTimeout("$('#suggestions_cirujano_principal_exp').hide();", 200);
}

function usercirujano_con_exp() {
    var estevalor = document.getElementById("cirujano_user_principal_exp").value;
    if(estevalor == ""){
        document.getElementById("cotizaciondiv").innerHTML = "<select name='cotizacion' id='cotizacion'><option value=''></option></select>";
    }else{
        getcotizaciones(estevalor);
    }
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------
//CIRUGIAS

function lookup_pro_con_exp(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_pro_con_exp').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_cirugias.php", {queryString: ""+inputString+""}, function(data){
        $.post("controllers/cirugias_exp/obt_cirugias.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_pro_con_exp').show();
                $('#autoSuggestionsList_pro_con_exp').html(data);
            }
        });
    }
} 

function fill_pro_con_exp(thisValue) {
    $('#procedimiento_con_exp').val(thisValue);
    setTimeout("$('#suggestions_pro_con_exp').hide();", 200);
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------
//PRIMER AYUDANTE

function lookup_primerayudante(primerayudante) {
    if(primerayudante.length == 0) {
        
        $('#suggestions_primerayudante').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_primerayudante.php", {queryString: ""+primerayudante+""}, function(data){
        $.post("controllers/cirugias_exp/obt_primerayudante.php", {queryString: ""+primerayudante+""}, function(data){
            if(data.length >0) {
                $('#suggestions_primerayudante').show();
                $('#autoSuggestionsList_primerayudante').html(data);
            }
        });
    }
} 

function fill_primerayudante(thisValue) {
    $('#primerayudante').val(thisValue);
    setTimeout("$('#suggestions_primerayudante').hide();", 200);
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------
//SEGUNDO AYUDANTE

function lookup_segundoayudante(segundoayudante) {
    if(segundoayudante.length == 0) {
        
        $('#suggestions_segundoayudante').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_segundoayudante.php", {queryString: ""+segundoayudante+""}, function(data){
        $.post("controllers/cirugias_exp/obt_segundoayudante.php", {queryString: ""+segundoayudante+""}, function(data){
            if(data.length >0) {
                $('#suggestions_segundoayudante').show();
                $('#autoSuggestionsList_segundoayudante').html(data);
            }
        });
    }
} 

function fill_segundoayudante(thisValue) {
    $('#segundoayudante').val(thisValue);
    setTimeout("$('#suggestions_segundoayudante').hide();", 200);
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------
//ANESTESIOLOGO

function lookup_anestesiologo_con_exp(anestesiologo) {
    if(anestesiologo.length == 0) {
        
        $('#suggestions_anestesiologo_con_exp').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_anestesiologo.php", {queryString: ""+anestesiologo+""}, function(data){
        $.post("controllers/cirugias_exp/obt_anestesiologo.php", {queryString: ""+anestesiologo+""}, function(data){
            if(data.length >0) {
                $('#suggestions_anestesiologo_con_exp').show();
                $('#autoSuggestionsList_anestesiologo_con_exp').html(data);
            }
        });
    }
} 

function fill_anestesiologo_con_exp(thisValue) {
    $('#anestesiologo_con_exp').val(thisValue);
    setTimeout("$('#suggestions_anestesiologo_con_exp').hide();", 200);
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------
//ENFERMERÍA

function lookup_enfermera(enfermera) {
    if(enfermera.length == 0) {
        
        $('#suggestions_enfermera').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_enfermera.php", {queryString: ""+enfermera+""}, function(data){
        $.post("controllers/cirugias_exp/obt_enfermera.php", {queryString: ""+enfermera+""}, function(data){
            if(data.length >0) {
                $('#suggestions_enfermera').show();
                $('#autoSuggestionsList_enfermera').html(data);
            }
        });
    }
} 

function fill_enfermera(thisValue) {
    $('#enfermera').val(thisValue);
    setTimeout("$('#suggestions_enfermera').hide();", 200);
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------
//ASESOR

function lookup_asesor_cirugia(asesor_cirugia) {
    if(asesor_cirugia.length == 0) {
        
        $('#suggestions_asesor_cirugia').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_asesor_cirugia.php", {queryString: ""+asesor_cirugia+""}, function(data){
        $.post("controllers/cirugias_exp/obt_asesor_cirugia.php", {queryString: ""+asesor_cirugia+""}, function(data){
            if(data.length >0) {
                $('#suggestions_asesor_cirugia').show();
                $('#autoSuggestionsList_asesor_cirugia').html(data);
            }
        });
    }
} 

function fill_asesor_cirugia(thisValue) {
    $('#asesor_cirugia').val(thisValue);
    setTimeout("$('#suggestions_asesor_cirugia').hide();", 200);
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------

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

function lookup_cotizacion_sin_exp(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_cotizacion').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_cotizaciones.php", {queryString: ""+inputString+""}, function(data){
        $.post("controllers/cirugias_exp/obt_cotizaciones.php", {queryString: ""+inputString+""}, function(data){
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

function lookup_circulante(enfermera) {
    if(enfermera.length == 0) {
        
        $('#suggestions_circulante').hide();
    } else {
        //$.post("../../interlap/sistema/controllers/cirugias_exp/obt_circulante.php", {queryString: ""+enfermera+""}, function(data){
        $.post("controllers/cirugias_exp/obt_circulante.php", {queryString: ""+enfermera+""}, function(data){
            if(data.length >0) {
                $('#suggestions_circulante').show();
                $('#autoSuggestionsList_circulante').html(data);
            }
        });
    }
} 

function fill_circulante(thisValue) {
    $('#circulante').val(thisValue);
    setTimeout("$('#suggestions_circulante').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------