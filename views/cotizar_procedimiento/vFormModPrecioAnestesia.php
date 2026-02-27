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
    <title>INTERLAP | Modificar tipo anestesia</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Modificar Tipo de Anestesia</div>
        </div>
        <div class="contenedorbajo">
            <form name='mod_tipo_anestesia' id='mod_tipo_anestesia' action='index.php?acc=update_tipo_anestesia' method='POST'>

                <label class="form-label">Nombre:</label>

                <input type="text" name="nombre_tipo_anestesia" id="nombre_tipo_anestesia" value="<?php echo $anestesia; ?>" class="form-input">




                <label class="form-label">Monto:</label>

                <input type="text" name="monto_anestesia" id="monto_anestesia" value="<?php echo $monto; ?>" class="form-input">




                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">

                <input type="submit" name="btnEnviar" id="btnEnviar" value="Modificar" class="submit-button">

            </form>
        </div>
    </div>
</body>

</html>