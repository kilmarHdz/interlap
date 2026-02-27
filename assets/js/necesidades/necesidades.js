function d4(){
    document.getElementById('formnec').style.visibility = "hidden";
    document.getElementById('formnec').style.display = "none";
    document.getElementById('texto').style.display = "inline";
}

function code_ins_med(selectTag){
    if(selectTag.value == 'Si'){
        document.getElementById('proveedor').style.visibility = "hidden";
        document.getElementById('nom_proveedor').style.visibility = "hidden";
        document.getElementById('nom_descripcion').style.visibility = "hidden";
        document.getElementById('descripcion_insumo').style.visibility = "hidden";
    }else{
        document.getElementById('proveedor').style.visibility = "visible";
        document.getElementById('nom_proveedor').style.visibility = "visible";
        document.getElementById('nom_descripcion').style.visibility = "visible";
        document.getElementById('descripcion_insumo').style.visibility = "visible";
    }
}

//Obtener médico para las Necesidades No Cubiertas.
function lookup_medico_necesidad(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_medico_necesidad').hide();
    } else {
        $.post("../../interlap/sistema/controllers/necesidades/obt_medico.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_medico_necesidad').show();
                $('#autoSuggestionsList_medico_necesidad').html(data);
            }
        });
    }
} 

function fill_medico_necesidad(thisValue) {
    $('#medico_necesidad').val(thisValue);
    setTimeout("$('#suggestions_medico_necesidad').hide();", 200);
}

//Obtener Insumos y Medicamentos.
function lookup_med_ins_necesidad(inputString) {
    if(inputString.length == 0) {
        
        $('#suggestions_med_ins_necesidad').hide();
    } else {
        $.post("../../interlap/sistema/controllers/necesidades/obt_meds_ins.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_med_ins_necesidad').show();
                $('#autoSuggestionsList_med_ins_necesidad').html(data);
            }
        });
    }
} 

function fill_med_ins_necesidad(thisValue) {
    $('#med_ins_necesidad').val(thisValue);
    setTimeout("$('#suggestions_med_ins_necesidad').hide();", 200);
}