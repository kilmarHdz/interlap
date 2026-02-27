$(function() {
    $('#medico_principal').autocomplete({
        source: function(request, response) {
            $.ajax({
                url: '../../interlap/sistema/controllers/pacientes/meds_add.php',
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
            console.log(ui.item);
        }
    });
});