function lookup_medico_asoc(cirujano) {
    if(cirujano.length == 0) {
        $('#suggestions_medico_asoc').hide();
    } else {
        $.post("controllers/pacientes/obt_cirujano2.php", {queryString: ""+cirujano+""}, function(data){
            if(data.length >0) {
                $('#suggestions_medico_asoc').show();
                $('#autoSuggestionsList_medico_asoc').html(data);
            }
        });
    }
} 

function fill_medico_asoc(thisValue) {
    $('#medico_nombre').val(thisValue);
    setTimeout("$('#suggestions_medico_asoc').hide();", 200);
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------
