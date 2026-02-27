function lookup_asesor(asesor) {
    if(asesor.length == 0) {
        
        $('#suggestions3_asesor').hide();
    } else {
        $.post("../../interlap/sistema/controllers/pacientes/obt_asesores.php", {queryString: ""+asesor+""}, function(data){
            if(data.length >0) {
                $('#suggestions3_asesor').show();
                $('#autoSuggestionsList_asesor').html(data);
            }
        });
    }
} 

function fill_asesor(thisValue) {
    $('#asesor').val(thisValue);
    setTimeout("$('#suggestions3_asesor').hide();", 200);
}