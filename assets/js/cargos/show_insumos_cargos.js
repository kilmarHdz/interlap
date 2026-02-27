function lookup_insumos_cargos_exp(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_insumos_cargos_exp').hide();
    } else {
        $.post("controllers/cargos/obt_insumos.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_insumos_cargos_exp').show();
                $('#autoSuggestionsList_insumos_cargos_exp').html(data);
            }
        });
    }
} 

function fill_insumos_cargos_exp(thisValue) {
    $('#inputString_insumos_cargos_exp').val(thisValue);
    setTimeout("$('#suggestions_insumos_cargos_exp').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------

function lookup_equipo_cargos_exp(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_equipo_cargos_exp').hide();
    } else {
        $.post("controllers/cargos/obt_equipos.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_equipo_cargos_exp').show();
                $('#autoSuggestionsList_equipo_cargos_exp').html(data);
            }
        });
    }
} 

function fill_equipo_cargos_exp(thisValue) {
    $('#inputString_equipo_cargos_exp').val(thisValue);
    setTimeout("$('#suggestions_equipo_cargos_exp').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------

function lookup_insumos_pres_exp(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_insumos_pres_exp').hide();
    } else {
        var selectValue = $('#area').val();

        $.post("controllers/cargos/obt_insumos_pres.php", {queryString: ""+inputString+"", selectValue: ""+selectValue+""}, function(data){
            if(data.length >0) {
                $('#suggestions_insumos_pres_exp').show();
                $('#autoSuggestionsList_insumos_pres_exp').html(data);
            }
        });
    }
} 

function fill_insumos_pres_exp(thisValue) {
    $('#inputString_insumos_pres_exp').val(thisValue);
    setTimeout("$('#suggestions_insumos_pres_exp').hide();", 200);
}