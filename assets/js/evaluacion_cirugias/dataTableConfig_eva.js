$(document).ready(function() {
    $('table.display').dataTable( {
        "pageLength": 50,
        "order": [[ 0, "desc" ]],
        "language": {
            "decimal": "",
            "emptyTable": "No hay información",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
            "infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
            "infoFiltered": "(Filtrado de _MAX_ total entradas)",
            "infoPostFix": "",
            "thousands": ",",
            "lengthMenu": "Mostrar _MENU_ Entradas",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "search": "Buscar:",
            "zeroRecords": "Sin resultados encontrados",
            "paginate": {
                "first": "Primero",
                "last": "Ultimo",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        },
    } );
} );

function borrar(numero, id) {
    let agree = confirm("Seguro desea borrar el usuario "+ numero +"?");
    if(agree) {
        window.location=""+id;
    } else {
        return false;
    }
}