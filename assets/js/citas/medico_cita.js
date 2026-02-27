function lookup_medico_cita(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_medico_cita').hide();
    } else {
        $.post("../../interlap/sistema/controllers/citas/obt_medico.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_medico_cita').show();
                $('#autoSuggestionsList_medico_cita').html(data);
            }
        });
    }
} 

function fill_medico_cita(thisValue) {
    $('#medico_cita').val(thisValue);
    setTimeout("$('#suggestions_medico_cita').hide();", 200);
}