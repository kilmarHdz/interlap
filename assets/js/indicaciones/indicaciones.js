function lookup_medico_indicaciones(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_medico_indicaciones').hide();
    } else {
        $.post("../../interlap/sistema/controllers/indicaciones/obt_medico.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_medico_indicaciones').show();
                $('#autoSuggestionsList_medico_indicaciones').html(data);
            }
        });
    }
} 

function fill_medico_indicaciones(thisValue) {
    $('#medico_indicaciones').val(thisValue);
    setTimeout("$('#suggestions_medico_indicaciones').hide();", 200);
}

function clonar_grupo_indicaciones(estepid){
    var agree = confirm("Se clonará el último grupo con todo su contenido ¿Desea continuar?");
    if (agree){
        window.location="index.php?acc=vClonarGrupoIndicaciones&pid="+estepid;
    }else{
        return false ;
    }
}