function lookup_insumos_sin_exp(inputString) {

    if(inputString.length == 0) {

        

        $('#suggestions_sin_exp').hide();

    } else {

        $.post("controllers/cirugias/obt_insumos.php", {queryString: ""+inputString+""}, function(data){

            if(data.length >0) {

                $('#suggestions_sin_exp').show();

                $('#autoSuggestionsList_sin_exp').html(data);

            }

        });

    }

} 



function fill_insumos_sin_exp(thisValue) {

    $('#inputString_insumos_cargos').val(thisValue);

    setTimeout("$('#suggestions_sin_exp').hide();", 200);

}



//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------



function lookupp_equipo_sin_exp(inputStringg) {

    if(inputStringg.length == 0) {

        

        $('#suggestionss_sin_exp').hide();

    } else {

        $.post("controllers/cirugias/obt_equipos_examen.php", {queryString: ""+inputStringg+""}, function(data){

            if(data.length >0) {

                $('#suggestionss_sin_exp').show();

                $('#autoSuggestionsListt_sin_exp').html(data);

            }

        });

    }

} 



function filll_equipo_sin_exp(thisValue) {

    $('#inputStringg_sin_exp').val(thisValue);

    setTimeout("$('#suggestionss_sin_exp').hide();", 200);

}



//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------



function lookup_insumos2(inputString) {

    if(inputString.length == 0) {

        

        $('#suggestions').hide();

    } else {

        $.post("controllers/cirugias/obt_insumos2.php", {queryString: ""+inputString+""}, function(data){

            if(data.length >0) {

                $('#suggestions').show();

                $('#autoSuggestionsList').html(data);

            }

        });

    }

}



function fill_insumos2(thisValue) {

    $('#inputString').val(thisValue);

    setTimeout("$('#suggestions').hide();", 200);

}



//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------



function lookup_examen(inputStringgg) {

    if(inputStringgg.length == 0) {

        

        $('#suggestionsss').hide();

    } else {

        $.post("controllers/cirugias/obt_examen.php", {queryString: ""+inputStringgg+""}, function(data){

            if(data.length >0) {

                $('#suggestionsss').show();

                $('#autoSuggestionsListtt').html(data);

            }

        });

    }

} 



function fill_examen(thisValue) {

    $('#inputStringgg').val(thisValue);

    setTimeout("$('#suggestionsss').hide();", 200);

}