function lookup_asignar_exp(inputString) {

    if(inputString.length == 0) {

        

        $('#suggestions').hide();

    } else {

        $.post("controllers/cirugias/asignar_exp.php", {queryString: ""+inputString+""}, function(data){

            if(data.length >0) {

                $('#suggestions').show();

                $('#autoSuggestionsList').html(data);

            }

        });

    }

} 



function fill_asignar_exp(thisValue) {

    $('#inputString').val(thisValue);

    setTimeout("$('#suggestions').hide();", 200);

}