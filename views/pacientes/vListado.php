<?php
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
    <title>INTERLAP | Pacientes </title>
    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>
    <link rel="stylesheet" href="assets/css/general.css">
    <link rel="stylesheet" href="assets/css/pacientes/vListado.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <h2 class="form-title">Vista General de Pacientes por No. de Expediente</h2>
            <div align='center' style='color:#990000;'>Mostrando <?php echo $resultado2; ?> Pacientes en el Sistema</div>
            <table class="display" style="width:100%; text-align: justify;">

                <thead>

                    <tr>

                        <th>Exp.#</th>

                        <th>Paciente</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    while ($listado = $resultado->fetch_array()) {

                        $pid = $listado['pid'];

                        $nombre1 = $listado['nombre1'];

                        $nombre2 = $listado['nombre2'];

                        $apellido1 = $listado['apellido1'];

                        $apellido2 = $listado['apellido2'];



                        echo "<tr>";

                        echo "<td>" . $pid . "</td>";

                        echo "<td>";

                        echo "<a href='./index.php?acc=exp&pid=$pid' style='text-decoration: none;'>$apellido1 $apellido2 $nombre1 $nombre2</a>";

                        echo "</td>";

                        echo "</tr>";
                    }

                    ?>

                </tbody>
            </table>
        </div>
    </div>
</body>

</html>