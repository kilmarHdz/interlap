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
    <title>INTERLAP | Ver Indicaciones Preguardadas</title>
    <link rel="stylesheet" href="./assets/css/indicaciones/vernew.css">
</head>

<body>
    <div class="contenedor">
        <?php if (array_key_exists('proced', $_GET) && $_GET['proced'] != "") { ?>
            <div class="contenidoarriba">
                <div class="form-title">ASIGNACIÓN AUTOMÁTICA DE INDICACIONES CONJUNTAS</div>
            </div>
            <div class="contenidobajo">
                <form name='asignar_indicaciones' id='asignar_indicaciones' action='index.php?acc=asignar_indicaciones_conjuntas' method='POST'>
                    <label for="" class="form-label">Indicación Conjunta</label>
                    <select name="id" id="id" class="form-select">
                        <?php
                        while ($datos = $resultado1->fetch_array()) {
                            $esteid = $datos['id'];
                            $nombre = $datos['nombre'];
                            echo "<option value='$esteid'>$nombre</option>";
                        }
                        ?>
                    </select>
                    <input type="hidden" name="proced" id="proced" value="<?php echo $proced; ?>">
                    <input type="hidden" name="pid" id="pid" value="<?php echo $pid; ?>">
                    <input type='submit' value='ASIGNAR INDICACIONES' name='botonasignar' id='botonasignar' class='submit-button'>
                </form>
                <div id="respuestadiv"></div>
            </div>
        <?php } else {
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        } ?>
    </div>
</body>

</html>