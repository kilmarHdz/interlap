function lookup_medicoprincipal(medicoprincipal) {
    if(medicoprincipal.length == 0) {
        
        $('#suggestions3_medicoprincipal').hide();
    } else {
        $.post("../../interlap/sistema/controllers/pacientes/obt_cirujano.php", {queryString: ""+medicoprincipal+""}, function(data){
            if(data.length >0) {
                $('#suggestions3_medicoprincipal').show();
                $('#autoSuggestionsList_medicoprincipal').html(data);
            }
        });
    }
} 

function fill_medicoprincipal(thisValue) {
    $('#medicoprincipal').val(thisValue);
    setTimeout("$('#suggestions3_medicoprincipal').hide();", 200);
}