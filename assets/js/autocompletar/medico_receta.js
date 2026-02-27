function lookup_medico_receta(inputString) {

    if(inputString.length == 0) {

        

        $('#suggestions_medico_receta').hide();

    } else {

        $.post("controllers/autocompletar/obt_medico.php", {queryString: ""+inputString+""}, function(data){

            if(data.length >0) {

                $('#suggestions_medico_receta').show();

                $('#autoSuggestionsList_medico_receta').html(data);

            }

        });

    }

} 



function fill_medico_receta(thisValue) {

    $('#creado_por_nombre').val(thisValue);

    setTimeout("$('#suggestions_medico_receta').hide();", 200);

}





function dReceta(selectTag){

    if(selectTag.value == 'Si'){

        document.getElementById('label_nombre_med').style.visibility = "visible";

    }else{

        document.getElementById('label_nombre_med').style.visibility = "hidden";

    }

}