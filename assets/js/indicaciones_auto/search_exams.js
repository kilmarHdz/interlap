//------------------------------------------------------------------------------------------------------------------------------------------------------------------
function lookup_list_exmas(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_list_exmas').hide();
    } else {
        $.post("../../interlap/sistema/controllers/indicaciones_auto/obt_list_exams.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_list_exmas').show();
                $('#autoSuggestionsList_list_exmas').html(data);
            }
        });
    }
} 

function fill_list_exmas(thisValue) {
    $('#datoInputExamen').val(thisValue);
    setTimeout("$('#suggestions_list_exmas').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_list_exmas_gab(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_list_exmas_gab').hide();
    } else {
        $.post("../../interlap/sistema/controllers/indicaciones_auto/obt_list_exams_gab.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_list_exmas_gab').show();
                $('#autoSuggestionsList_list_exmas_gab').html(data);
            }
        });
    }
} 

function fill_list_exmas_gab(thisValue) {
    $('#datoInputGabinete').val(thisValue);
    setTimeout("$('#suggestions_list_exmas_gab').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------------------------