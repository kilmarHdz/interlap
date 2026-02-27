function lookup_list_examss_gab_pte(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_list_examss_gab').hide();
    } else {
        $.post("./controllers/gabinete/obt_list_exams_gab.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_list_examss_gab').show();
                $('#autoSuggestionsList_list_examss_gab').html(data);
            }
        });
    }
} 

function fill_list_examss_gab_pte(thisValue) {
    $('#datoInputGabinete').val(thisValue);
    setTimeout("$('#suggestions_list_examss_gab').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_search_estudio(inputString, pid) {
    if(inputString.length == 0) {
        
        $('#suggestions_search_estudio').hide();
    } else {
        $.post("./controllers/gabinete/obt_estudio_gabinete.php", {queryString: ""+inputString+"", pid: ""+pid+""}, function(data){
            if(data.length >0) {
                $('#suggestions_search_estudio').show();
                $('#autoSuggestionsList_search_estudio').html(data);
            }
        });
    }
} 

function fill_search_estudio(thisValue) {
    $('#search_estudio').val(thisValue);
    setTimeout("$('#suggestions_search_estudio').hide();", 200);
}