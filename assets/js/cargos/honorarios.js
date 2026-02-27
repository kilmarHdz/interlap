function d1(selectTag) {

    if (selectTag.value == 'Si') {

        document.getElementById('paciente1').style.visibility = "visible";

        document.getElementById('aseguradora2').style.visibility = "visible";

        document.getElementById('porcentaje1').style.visibility = "visible";

        document.getElementById('porcentaje2').style.visibility = "visible";

        //document.getElementById('por1').style.visibility = "visible";

        //document.getElementById('por2').style.visibility = "visible";

        document.getElementById('nom_ase').style.visibility = "visible";

        document.getElementById('nombre_aseguradora').style.visibility = "visible";

    } else {

        document.getElementById('paciente1').style.visibility = "hidden";

        document.getElementById('aseguradora2').style.visibility = "hidden";

        document.getElementById('porcentaje1').style.visibility = "hidden";

        document.getElementById('porcentaje2').style.visibility = "hidden";

        //document.getElementById('por1').style.visibility = "hidden";

        //document.getElementById('por2').style.visibility = "hidden";

        document.getElementById('nom_ase').style.visibility = "hidden";

        document.getElementById('nombre_aseguradora').style.visibility = "hidden";

    }

}



//--------------------------------------------------------------------------------------------------------------------------------------------------



function lookup_medico_honorario(inputString) {

    if (inputString.length == 0) {



        $('#suggestions_medico_honorario').hide();

    } else {

        $.post("controllers/cargos/obt_medico.php", { queryString: "" + inputString + "" }, function (data) {

            if (data.length > 0) {

                $('#suggestions_medico_honorario').show();

                $('#autoSuggestionsList_medico_honorario').html(data);

            }

        });

    }

}



function fill_medico_honorario(thisValue) {

    $('#medico_honorario').val(thisValue);

    setTimeout("$('#suggestions_medico_honorario').hide();", 200);

}

function buscar_medico2(inputString) {
    if (inputString.length == 0) {
        $('#suggestions_medico_honorario').hide();
    } else {
        $.post("controllers/cargos/obt_medico2.php", { queryString: "" + inputString + "" }, function (data) {
            if (data.length > 0) {
                $('#suggestions_medico_honorario').show();
                $('#autoSuggestionsList_medico_honorario').html(data);
            }
        });
    }
}
function fill_medico_honorario2(thisValue) {
    $('#medico_honorario').val(thisValue);
    setTimeout("$('#suggestions_medico_honorario').hide();", 200);
}