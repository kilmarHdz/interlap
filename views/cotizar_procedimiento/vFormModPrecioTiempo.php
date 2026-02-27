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
    <title>INTERLAP | Modificar Precio</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenidoarriba">
            <div class="form-title">Modificar Tiempo en Sala</div>
        </div>
        <div class="contenedorbajo">
            <form name='mod_tiempo_sala' id='mod_tiempo_sala' action='index.php?acc=update_tiempo_sala' method='POST' class="formulario">

                <label class="form-label">Tiempo:</label>
                <input type="text" name="tiempo" id="tiempo" value="<?php echo $tiempo; ?>" class="form-input">

                <label class="form-label">Economico:</label>
                <input type="text" name="economico" id="economico" value="<?php echo $economico; ?>" class="form-input" placeholder="US$">

                <label class="form-label">Estandar:</label>
                <input type="text" name="estandar" id="estandar" value="<?php echo $estandar; ?>" class="form-input" placeholder="US$">

                <label class="form-label">VIP:</label>

                <input type="text" name="premium" id="premium" value="<?php echo $premium; ?>" class="form-input" placeholder="US$">

                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
                <input type="submit" name="btnEnviar" id="btnEnviar" value="Modificar" class="submit-button">
            </form>
        </div>
    </div>
</body>

</html>