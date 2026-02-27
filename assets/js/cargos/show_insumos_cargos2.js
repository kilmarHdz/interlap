function lookup_insumos_cargos_exp2(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_insumos_cargos_exp2').hide();
    } else {
        $.post("controllers/cargos/obt_insumos2.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_insumos_cargos_exp2').show();
                $('#autoSuggestionsList_insumos_cargos_exp2').html(data);
            }
        });
    }
} 

function fill_insumos_cargos_exp2(thisValue) {
    $('#inputString_insumos_cargos_exp2').val(thisValue);
    setTimeout("$('#suggestions_insumos_cargos_exp2').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------

function lookup_equipo_cargos_exp2(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_equipo_cargos_exp2').hide();
    } else {
        $.post("controllers/cargos/obt_equipos2.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_equipo_cargos_exp2').show();
                $('#autoSuggestionsList_equipo_cargos_exp2').html(data);
            }
        });
    }
} 

function fill_equipo_cargos_exp2(thisValue) {
    $('#inputString_equipo_cargos_exp2').val(thisValue);
    setTimeout("$('#suggestions_equipo_cargos_exp2').hide();", 200);
}

//-------------------------------------------------------------------------------------------------------------------------------

function lookup_insumos_pres_exp2(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_insumos_pres_exp2').hide();
    } else {
        var selectValue = $('#area2').val();

        $.post("controllers/cargos/obt_insumos_pres2.php", {queryString: ""+inputString+"", selectValue: ""+selectValue+""}, function(data){
            if(data.length >0) {
                $('#suggestions_insumos_pres_exp2').show();
                $('#autoSuggestionsList_insumos_pres_exp2').html(data);
            }
        });
    }
} 

function fill_insumos_pres_exp2(thisValue) {
    $('#inputString_insumos_pres_exp2').val(thisValue);
    setTimeout("$('#suggestions_insumos_pres_exp2').hide();", 200);
}