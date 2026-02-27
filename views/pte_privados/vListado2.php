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
    <title>INTERLAP | Listado</title>
    <link rel="stylesheet" href="assets/css/general.css">
    <link rel="stylesheet" href="assets/css/pacientes/vListado.css">
    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">Vista General de Pacientes Privados por No. de Expediente</div>
                <div class="form-label" align='center'>Mostrando <?php echo $resultado4; ?> Pacientes en el Sistema</div>
                <div class="action-buttons">
                    <a href='index.php?acc=list_pacientes' class="btn-primary">Ver por No. de Expediente</a>
                </div>
            </div>
            <div class="contenedorbajo">
                <table class="display" style="width:100%; text-align: left;">
                    <thead>
                        <tr>
                            <th>Exp.#</th>
                            <th>Paciente</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($listado = $resultado5->fetch_array()) {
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
    </div>
    <script type='text/javascript' src='./assets/pacientes/filtrardirectorio.js'></script>
</body>

</html>