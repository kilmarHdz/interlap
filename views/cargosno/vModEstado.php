<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP - Modificar Estado</title>
    <link rel="stylesheet" type="text/css" href="../../assets/css/cargos/modestado.css" />
    <script>
        function confirmarEnvio(event) {
            event.preventDefault(); // Evita que el formulario se envíe automáticamente

            if (confirm("ADVERTENCIA: ¿Desea continuar y abrir la cuenta? Se anularán las facturas o la factura generadas.")) {
                // Si el usuario confirma, se envía el formulario
                document.getElementById("formEstado").submit();
            } else {

            }
        }
    </script>
</head>


<body>

    <?php
    if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
        require('../../controllers/functions.php');
        require('../../models/cargosno/mCargosNo.php');
        require('../../models/conexion-latin1.php');
        $obj = new CargosNo();
        $id = (int)$_GET['id'];
        $num = (int)$_GET['num'];

        $getinfo = $obj->ObtenerActivo2($conx, $id);
        $resgetinfo = mysqli_num_rows($getinfo);

        if ($resgetinfo < 1) {
            echo "No existe esta Cuenta<br /><br />";
        } else {
            while ($datos = mysqli_fetch_array($getinfo)) {
                $activo = $datos['activo'];
                $pid = $datos['pid'];
            }

            if ($activo == "s") {
                $mostraractivo = "Abierta";
            } else {
                $mostraractivo = "Cerrada";
            }

            echo "<div class='recuadrogris_cambiar_estado_exp'>";
            echo "<div class='estetextoazul' align='center'><b>Modificar Estado - Cuenta #$num</b></div>";
            echo "<div align='center' style='color:#990000;'><b>Estado: $mostraractivo</b></div>";
            echo "</div><br />";

            echo <<<IMP1
					<div align="center">
						<form id="formEstado" action="../../controllers/cargosno/modestado2.php" method="POST" onsubmit="confirmarEnvio(event)">
							Estado: <select name="activo" id="activo">
				IMP1;
            if ($activo == "s") {
                echo "<option value='s' selected>Abierta</option>";
                echo "<option value='n'>Cerrada</option>";
            } else {
                echo "<option value='s'>Abierta</option>";
                echo "<option value='n' selected>Cerrada</option>";
            }
            echo <<<IMP1
							</select> 
							<input type="hidden" id="id" name="id" value="$id">
							<input type="hidden" id="id" name="pid" value="$pid"><br>
							<input type='submit' value='Modificar Estado' name='botongen' id='botongen' class='new_btn_principal'>
						</form>
					</div>
				IMP1;
        }
    }
    ?>

</body>

</html>