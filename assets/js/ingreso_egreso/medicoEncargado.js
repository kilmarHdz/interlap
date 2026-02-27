function lookup_medico_a_cargo(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_medico_a_cargo').hide();
    } else {
        $.post("../../interlap/sistema/controllers/pacientes/ingreso_egreso/medicos_search.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_medico_a_cargo').show();
                $('#autoSuggestionsList_medico_a_cargo').html(data);
            }
        });
    }
} 

function fill_medico_a_cargo(thisValue) {
    $('#medico').val(thisValue);
    setTimeout("$('#suggestions_medico_a_cargo').hide();", 200);
}