<?php
session_start();
require("../../models/conexion-latin1.php");
require("../../models/facturacion_medicos/mFacturacionMedicos.php");
$obj = new mFacturacionMedicos();
$idrol = $_SESSION['vsRol'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Descargar PDFS de facturas procesadas</title>
    <!-- <link rel="stylesheet" href="../../assets/css/general.css"> -->
    <link rel="stylesheet" href="../../assets/css/facturacion_medicos/vAdd.css">
    <script language=javascript type=text/javascript>
        function stopRKey(evt) {
            var evt = (evt) ? evt : ((event) ? event : null);
            var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
            if ((evt.keyCode == 13) && (node.type == "text")) {
                return false;
            }
        }
        document.onkeypress = stopRKey;
    </script>
    <script src="../../assets/js/scw.js"></script>
    <!-- <script src="../../assets/js/libro-factura/buscar_new_inv.js"></script> -->
    <script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" type="text/css" media="all">
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css" media="all">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/css/bootstrap-select.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/js/bootstrap-select.js"></script>
    <!-- <script src="../../assets/js/facturacion_medicos/libro4.js"></script> -->
    <script>
        function descargar2() {
            // var usuario = document.getElementById("usuariooculto").valuewwwwwwww
            var desde = document.getElementById("desde").value;
            var hasta = document.getElementById("hasta").value;
            var usuarioseleccionado = document.getElementById("usuariooculto").value;
            console.log('desde', desde);
            console.log('hasta', hasta);
            if (desde == "" || hasta == "") {
                alert("Debe seleccionar un rango de fechas");
                return;
            }
            var url = "../../controllers/facturacion_medicos/cDescargarPDF.php?desde=" + desde + "&hasta=" + hasta + "&usuario=" + encodeURIComponent(usuarioseleccionado);
            window.open(url, '_blank');
        }
    </script>
    <script>
        // funciones
        function buscarUsuario() {
            var usuario = document.getElementById("usuario").value;
            if (usuario.length >= 1) {
                $.ajax({
                    type: "POST",
                    url: "../../controllers/facturacion_medicos/buscarUsuarioLibro.php",
                    data: {
                        usuario: usuario
                    },
                    success: function(response) {
                        $('#sugerenciasusuario').fadeIn();
                        $('#sugerenciasusuario').html(response);
                    }
                });
            } else {
                $('#sugerenciasusuario').fadeOut();
            }
        }

        function seleccionarUsuarioLibroContProcesadas(login, nombre) {
            document.getElementById("usuario").value = nombre;
            document.getElementById("usuariooculto").value = login;
            $('#sugerenciasusuario').fadeOut();
        }
    </script>
</head>

<body>
    <div class="contenedor2">
        <div class="form-title">Descargar PDF de facturas procesadas</div>
        <div align="center">
            <span style="color:brown;">INDICACIÓN: La descarga de archivos puede ser tardada</span>

            <div style="display: flex; gap:30px; justify-content: center; align-items: center;">
                <?php
                if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                ?>
                    <div style="display: flex; flex-direction: column; position: relative;">
                        <b>Usuario:</b>
                        <input type="text" name="usuario" id="usuario" onkeydown="buscarUsuario(this.value);">
                        <div id="sugerenciasusuario" style="position: absolute; top: 100%; left: 0; width: 70%; z-index: 10;"></div>
                    </div>
                <?php
                }
                ?>
                <input type="hidden" name="usuariooculto" id="usuariooculto" value="">
                <b>Desde:</b>
                <input type="text" name="desde" id="desde" readonly onclick="scwShow(this,event);" />
                <b>Hasta:</b>
                <input type="text" name="hasta" id="hasta" readonly onclick="scwShow(this,event);" />
            </div>
            <br>
            <input type="button" value="DESCARGAR" name="botonfiltro" id="botonfiltro" class="btn-primary" onclick="descargar2();" />
        </div>
        <br><br>
        <div id="resultados"></div>
    </div>
</body>

</html>