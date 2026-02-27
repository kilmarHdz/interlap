//script de los data tables
$(document).ready(function() {
    $('table.display').dataTable( {
        "pageLength": 100,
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

//script de programar cirugia
function docirujano() {
    let estevalor = document.getElementById("tipocirugia").value;

    if(estevalor = "") {
        document.getElementById("cirujanodiv").innerHTML = "<select name='cirujanoprincipal' id='cirujanoprincipal'><option value=''></option></select>";
    } else {
        getcirujanos(estevalor);
    }
}

function usercirujano() {
    let estevalor = document.getElementById("cirujanoprincipal").value;

    if(estevalor = "") {
        document.getElementById("cotizaciondiv").innerHTML = "<select name='cotizacion' id='cotizacion'><option value=''></option></select>";
    } else {
        getcotizaciones(estevalor);
    }
}

function getcirujanos(cirugia) {
    let XMLHttpRequestObject = false;

    if(window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if(window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }

    if(XMLHttpRequestObject) {
        let url = "getcirujanos.php";
        let estacirugia = encodeURIComponent(cirugia);

        let passData = "cirugia=" + estacirugia + "&t" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function() {
            if(XMLHttpRequestObject.readyState == 4) {
                if(XMLHttpRequestObject.status == 200) {
                    document.getElementById("cirujanodiv").innerHTML = XMLHttpRequestObject.responseText;
                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            } else {
                document.getElementById("cirujanodiv").innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

function getcotizaciones(cirugia) {
    let XMLHttpRequestObject = false;

    if(window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if(window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }

    if(XMLHttpRequestObject) {
        let url = "getcotizaciones.php";
        let estemed = encodeURIComponent(cirugia);

        let passData = "estemed=" + estemed + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function() {
            if(XMLHttpRequestObject.readyState == 4) {
                if(XMLHttpRequestObject.status == 200) {
                    document.getElementById('cotizaciondiv').innerHTML = XMLHttpRequestObject.resposnseText;
                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                } else {
                    document.getElementById('cotizaciondiv').innerHTML = "<img src='loading.gif'>";
                }
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//Ver expedientes
function mostrarcuadro() {
    document.getElementById('mostrarcuadrodiv').style.display = 'inline';
    document.getElementById('botonasignarnueva').disabled = true;
    document.getElementById('botonasignarmanual').disabled = true;
}

function ocultarcuadro() {
    document.getElementById('mostrarcuadrodiv').style.display = 'none';
    document.getElementById('botonasignarnueva').disabled = false;
    document.getElementById('botonasignarmanual').disabled = false;
    document.getElementById('credenciales3').innerHTML = '';
}

function borrarpac() {
    let agree = confirm("PRECAUCIÓN: Seguro desea eliminar este paciente? TODOS sus datos serán eliminados. Esta acción es irreversible");

    if(agree) {
        return true;
    } else {
        return false;
    }
}

//Tab sms y mail de expediente
