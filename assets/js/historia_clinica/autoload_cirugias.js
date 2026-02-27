function fill3(thisValue) {
    $('#medico').val(thisValue);
    setTimeout("$('#suggestions3').hide();", 200);
}


//Autocompletar de tipo de cirugia
function lookup(tipodecirugia) {
    if(tipodecirugia.length == 0) {
        
        $('#suggestions').hide();
    } else {
        $.post("https://intercirugia.com/interlap/sistema/controllers/historia_clinica/cirugias_search.php", {queryString: ""+tipodecirugia+""}, function(data){
            if(data.length >0) {
                $('#suggestions').show();
                $('#autoSuggestionsList').html(data);
            }
        });
    }
} 

function fill(thisValue) {
    $('#tipodecirugia').val(thisValue);
    setTimeout("$('#suggestions').hide();", 200);
}