<?php
session_start();
require("../../models/conexion-latin1.php");
require("../../models/facturacion_medicos/mFacturacionMedicos.php");
$obj = new mFacturacionMedicos();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Libro de consumidores Invalidadas</title>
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
    <!-- <script src="../../assets/js/scw.js"></script> -->
    <!-- <script src="../../assets/js/libro-factura/buscar_new_inv.js"></script> -->
    <script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" type="text/css" media="all">
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css" media="all">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/css/bootstrap-select.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/js/bootstrap-select.js"></script>
    <script src="../../assets/js/facturacion_medicos/libro4.js"></script>
    <script>
        // funciones
        function buscarUsuarioLibroContProcesadas() {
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
        <div class="form-title">Libro de consumidores Invalidadas</div>
        <div align="center">
            <?php
            $usuario_conectado = $_SESSION['vsUser'];
            $idrol = $_SESSION['vsRol'];
            $facturacion_permiso = $obj->validarAcceso2($conx, $usuario_conectado);
            if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                if (!$facturacion_permiso) {
                    echo "<div>";
                    echo "  Usuario:";
                    echo "  <input type='text' name='usuario' id='usuario' value='' onkeyup='buscarUsuarioLibroContProcesadas();' autocomplete='off' />";
                    echo "  <div id='sugerenciasusuario' class='sugerencias'></div>";

                    echo "</div>";
                }
            }
            echo "  <input type='hidden' name='usuariooculto' id='usuariooculto' value='' />";
            $mesactual = date("m");
            echo "MES: <select name='mes' id='mes'>";
            for ($mes = 1; $mes <= 12; $mes++) {
                $valor = str_pad($mes, 2, '0', STR_PAD_LEFT);
                if ($valor == $mesactual) {
                    echo "<option value='$valor' selected>$valor</option>";
                } else {
                    echo "<option value='$valor'>$valor</option>";
                }
            }
            echo "</select> ";
            $primero = "2025";
            $actual = date("Y");
            echo "AÑO: <select name='anho' id='anho'>";
            for ($anho = $primero; $anho <= $actual; $anho++) {
                echo "<option value='$anho'>$anho</option>";
            }
            echo "</select> ";
            ?>
            <br>
            <br>
            <input type="button" value="GENERAR" name="botonfiltro" id="botonfiltro" class="btn-primary" onclick="dobuscarp();" />
        </div>
        <br><br>
        <div id="resultados"></div>
    </div>
</body>

</html>