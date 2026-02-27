//------------------------------------------------------------------------------------------------------------------------------------------------------------------
function lookup_uno_reporte(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_uno_reporte').hide();
    } else {
        $.post("../../interlap/sistema/controllers/reportes_operatorios/obt_medico.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_uno_reporte').show();
                $('#autoSuggestionsList_uno_reporte').html(data);
            }
        });
    }
} 

function fill_uno_reporte(thisValue) {
    $('#uno').val(thisValue);
    setTimeout("$('#suggestions_uno_reporte').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_dos_reporte(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_dos_reporte').hide();
    } else {
        $.post("../../interlap/sistema/controllers/reportes_operatorios/obt_medico_ayudante1.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_dos_reporte').show();
                $('#autoSuggestionsList_dos_reporte').html(data);
            }
        });
    }
} 

function fill_dos_reporte(thisValue) {
    $('#dos').val(thisValue);
    setTimeout("$('#suggestions_dos_reporte').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_tres_reporte(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_tres_reporte').hide();
    } else {
        $.post("../../interlap/sistema/controllers/reportes_operatorios/obt_medico_ayudante2.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_tres_reporte').show();
                $('#autoSuggestionsList_tres_reporte').html(data);
            }
        });
    }
} 

function fill_tres_reporte(thisValue) {
    $('#tres').val(thisValue);
    setTimeout("$('#suggestions_tres_reporte').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_cuatro_reporte(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_cuatro_reporte').hide();
    } else {
        $.post("../../interlap/sistema/controllers/reportes_operatorios/obt_anestesiologo.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cuatro_reporte').show();
                $('#autoSuggestionsList_cuatro_reporte').html(data);
            }
        });
    }
} 

function fill_cuatro_reporte(thisValue) {
    $('#cuatro').val(thisValue);
    setTimeout("$('#suggestions_cuatro_reporte').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_cinco_reporte(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_cinco_reporte').hide();
    } else {
        $.post("../../interlap/sistema/controllers/reportes_operatorios/obt_enfermeria.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cinco_reporte').show();
                $('#autoSuggestionsList_cinco_reporte').html(data);
            }
        });
    }
} 

function fill_cinco_reporte(thisValue) {
    $('#cinco').val(thisValue);
    setTimeout("$('#suggestions_cinco_reporte').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------------------------