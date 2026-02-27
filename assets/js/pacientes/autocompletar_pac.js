$(function() {
    $('#nombre_pac').autocomplete({
        source: function(request, response) {
            $.ajax({
                url: 'http://localhost:8080/MVC-INTERLAP/controllers/pacientes/pacientes_search.php',
                dataType: 'json',
                data: {
                    term: request.term
                },
                success: function(data) {
                    response(data);
                }
            });
        },
        minLength: 2,
        select: function(event, ui) {
            // Acción a realizar cuando se selecciona un resultado en el autocompletar
            //console.log(ui.item);
            window.location.href = 'index.php?acc=go_to_mod&pid=' + ui.item.id;
        }
    });
});