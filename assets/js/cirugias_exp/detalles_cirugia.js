function lookup_insumos_exp(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_exp').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cirugias_exp/obt_insumos.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_exp').show();
                $('#autoSuggestionsList_exp').html(data);
            }
        });
    }
} 

function fill_insumos_exp(thisValue) {
    $('#inputString_exp').val(thisValue);
    setTimeout("$('#suggestions_exp').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookupp_equipo_exp(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestionss_exp').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cirugias_exp/obt_equipos_examen.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestionss_exp').show();
                $('#autoSuggestionsListt_exp').html(data);
            }
        });
    }
} 

function filll_equipo_exp(thisValue) {
    $('#inputStringg_exp').val(thisValue);
    setTimeout("$('#suggestionss_exp').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_insumos_exp2(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestionssuggestions_exp2').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cirugias_exp/obt_insumos2.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_exp2').show();
                $('#autoSuggestionsList_exp2').html(data);
            }
        });
    }
}

function fill_insumos_exp2(thisValue) {
    $('#inputString_exp2').val(thisValue);
    setTimeout("$('#suggestions_exp2').hide();", 200);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_examen_exp(inputStringgg) {
    if(inputStringgg.length == 0) {
        
        $('#suggestionsss_exp').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cirugias_exp/obt_examen.php", {queryString: ""+inputStringgg+""}, function(data){
            if(data.length >0) {
                $('#suggestionsss_exp').show();
                $('#autoSuggestionsListtt_exp').html(data);
            }
        });
    }
} 

function fill_examen_exp(thisValue) {
    $('#inputStringgg_exp').val(thisValue);
    setTimeout("$('#suggestionsss_exp').hide();", 200);
}