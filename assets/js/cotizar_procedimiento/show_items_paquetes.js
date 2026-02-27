//------------------------------------------------------------------Medicamentos------------------------------------------------------------------

function lookup_medicamentos_paquete(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_medicamentos_paquete').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/medicamentos_paquete.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_medicamentos_paquete').show();
                $('#autoSuggestionsList_medicamentos_paquete').html(data);
            }
        });
    }
} 

function fill_medicamentos_paquete(thisValue) {
    $('#inputString_medicamentos_paquete').val(thisValue);
    setTimeout("$('#suggestions_medicamentos_paquete').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Insumos------------------------------------------------------------------

function lookup_insumos_paquete(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_insumos_paquete').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/insumos_paquete.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_insumos_paquete').show();
                $('#autoSuggestionsList_insumos_paquete').html(data);
            }
        });
    }
} 

function fill_insumos_paquete(thisValue) {
    $('#inputString_insumos_paquete').val(thisValue);
    setTimeout("$('#suggestions_insumos_paquete').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Equipos------------------------------------------------------------------

function lookup_equipos_paquete(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_equipos_paquete').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/equipos_paquete.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_equipos_paquete').show();
                $('#autoSuggestionsList_equipos_paquete').html(data);
            }
        });
    }
} 

function fill_equipos_paquete(thisValue) {
    $('#inputString_equipos_paquete').val(thisValue);
    setTimeout("$('#suggestions_equipos_paquete').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Servicios------------------------------------------------------------------

function lookup_servicios_paquete(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_servicios_paquete').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/servicios_paquete.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_servicios_paquete').show();
                $('#autoSuggestionsList_servicios_paquete').html(data);
            }
        });
    }
} 

function fill_servicios_paquete(thisValue) {
    $('#inputString_servicios_paquete').val(thisValue);
    setTimeout("$('#suggestions_servicios_paquete').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Exámenes------------------------------------------------------------------

function lookup_examenes_paquete(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_examenes_paquete').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/examenes_paquete.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_examenes_paquete').show();
                $('#autoSuggestionsList_examenes_paquete').html(data);
            }
        });
    }
} 

function fill_examenes_paquete(thisValue) {
    $('#inputString_examenes_paquete').val(thisValue);
    setTimeout("$('#suggestions_examenes_paquete').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------------------Alimentos------------------------------------------------------------------

function lookup_alimentos_paquete(inputStringg) {
    if(inputStringg.length == 0) {
        
        $('#suggestions_alimentos_paquete').hide();
    } else {
        $.post("../../interlap/sistema/controllers/cotizar_procedimiento/alimentos_paquete.php", {queryString: ""+inputStringg+""}, function(data){
            if(data.length >0) {
                $('#suggestions_alimentos_paquete').show();
                $('#autoSuggestionsList_alimentos_paquete').html(data);
            }
        });
    }
} 

function fill_alimentos_paquete(thisValue) {
    $('#inputString_alimentos_paquete').val(thisValue);
    setTimeout("$('#suggestions_alimentos_paquete').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------------------