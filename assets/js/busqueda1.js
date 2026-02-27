function buscar_pacientes(inputString) {
    if (inputString.length == 0) {
        $('#suggestions_coti').hide();
        $('#searchbar').show();
    } else {
        $.post("./controllers/principal/cBuscar.php", { queryString: inputString }, function (data) {
            if (data.length > 0) {
                $('#searchbar').hide();
                $('#suggestions_coti').show();
                $('#autoSuggestionsList_coti').html(data);
            }
        });
    }
}
function buscar_cirugias(inputString) {
    if (inputString.length == 0) {
        $('#suggestions_coti2').hide();
        $('#searchbar2').show();
    } else {
        $.post("./controllers/principal/cBuscarCiru.php", { queryString: inputString }, function (data) {
            if (data.length > 0) {
                $('#searchbar2').hide();
                $('#suggestions_coti2').show();
                $('#autoSuggestionsList_coti2').html(data);
            }
        });
    }
}
