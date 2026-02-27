//------------------------------------------------------------------Medicamentos------------------------------------------------------------------

function lookup_medicamentos_paquete_mod(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_medicamentos_paquete_mod').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/medicamentos_paquete2.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_medicamentos_paquete_mod').show();
                $('#autoSuggestionsList_medicamentos_paquete_mod').html(data);
            }
        });
    }
} 

function fill_medicamentos_paquete_mod(thisValue) {
    $('#inputString_medicamentos_paquete_mod').val(thisValue);
    setTimeout("$('#suggestions_medicamentos_paquete_mod').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Insumos------------------------------------------------------------------

function lookup_insumos_paquete_mod(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_insumos_paquete_mod').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/insumos_paquete2.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_insumos_paquete_mod').show();
                $('#autoSuggestionsList_insumos_paquete_mod').html(data);
            }
        });
    }
} 

function fill_insumos_paquete_mod(thisValue) {
    $('#inputString_insumos_paquete_mod').val(thisValue);
    setTimeout("$('#suggestions_insumos_paquete_mod').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Equipos------------------------------------------------------------------

function lookup_equipos_paquete_mod(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_equipos_paquete_mod').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/equipos_paquete2.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_equipos_paquete_mod').show();
                $('#autoSuggestionsList_equipos_paquete_mod').html(data);
            }
        });
    }
} 

function fill_equipos_paquete_mod(thisValue) {
    $('#inputString_equipos_paquete_mod').val(thisValue);
    setTimeout("$('#suggestions_equipos_paquete_mod').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Servicios------------------------------------------------------------------

function lookup_servicios_paquete_mod(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_servicios_paquete_mod').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/servicios_paquete2.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_servicios_paquete_mod').show();
                $('#autoSuggestionsList_servicios_paquete_mod').html(data);
            }
        });
    }
} 

function fill_servicios_paquete_mod(thisValue) {
    $('#inputString_servicios_paquete_mod').val(thisValue);
    setTimeout("$('#suggestions_servicios_paquete_mod').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Exámenes------------------------------------------------------------------

function lookup_examenes_paquete_mod(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_examenes_paquete_mod').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/examenes_paquete2.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_examenes_paquete_mod').show();
                $('#autoSuggestionsList_examenes_paquete_mod').html(data);
            }
        });
    }
} 

function fill_examenes_paquete_mod(thisValue) {
    $('#inputString_examenes_paquete_mod').val(thisValue);
    setTimeout("$('#suggestions_examenes_paquete_mod').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Alimentos------------------------------------------------------------------

function lookup_alimentos_paquete_mod(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_alimentos_paquete_mod').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/alimentos_paquete2.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_alimentos_paquete_mod').show();
                $('#autoSuggestionsList_alimentos_paquete_mod').html(data);
            }
        });
    }
} 

function fill_alimentos_paquete_mod(thisValue) {
    $('#inputString_alimentos_paquete_mod').val(thisValue);
    setTimeout("$('#suggestions_alimentos_paquete_mod').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------