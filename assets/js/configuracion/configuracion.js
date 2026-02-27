function lookup_medico_asoc(cirujano) {
    if(cirujano.length == 0) {
        $('#suggestions_medico_asoc').hide();
    } else {
        $.post("controllers/configuracion/obt_cirujano.php", {queryString: ""+cirujano+""}, function(data){
            if(data.length >0) {
                $('#suggestions_medico_asoc').show();
                $('#autoSuggestionsList_medico_asoc').html(data);
            }
        });
    }
} 

function fill_medico_asoc(thisValue) {
    $('#medico_nombre').val(thisValue);
    setTimeout("$('#suggestions_medico_asoc').hide();", 200);
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function domedico(){
    if (document.getElementById("rol").value == 11){
        document.getElementById("med1").style.display = 'inline';
        document.getElementById("med2").style.display = 'inline';
    }else{
        document.getElementById("med1").style.display = 'none';
        document.getElementById("med2").style.display = 'none';
        document.getElementById("medico_nombre").value = "";
        document.getElementById("medico_id").value = "";
    } 
}