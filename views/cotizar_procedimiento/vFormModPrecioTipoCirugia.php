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
    <title>INTERLAP | Modificar Tipo de Cirugia</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Modificar Tipo de Cirugía</div>
        </div>
        <div class="contenedorbajo">
            <form name='mod_tipo_cirugia_abordaje' id='mod_tipo_cirugia_abordaje' action='index.php?acc=update_tipo_cirugia_abordaje' method='POST'>

                <label class="form-label">Tipo:</label>

                <input type="text" name="nombre_tipo_cirugia_abordaje" id="nombre_tipo_cirugia_abordaje" value="<?php echo $tipo; ?>" class="form-input">

                <label class="form-label">Monto:</label>

                <label class="texto2"></label><input type="text" name="monto_tipo_cirugia_abordaje" id="monto_tipo_cirugia_abordaje" class="form-input" value="<?php echo $monto; ?>">
                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
                <input type="submit" name="btnEnviar" id="btnEnviar" value="Modificar" class="submit-button">

            </form>
        </div>
    </div>
</body>

</html>