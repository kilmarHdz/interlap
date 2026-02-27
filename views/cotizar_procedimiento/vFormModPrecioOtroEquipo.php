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
    <title>INTERLAP | Modificar precio otro equipo</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Modificar Otro Equipo Requerido</div>
        </div>
        <div class="contenedorbajo">
            <form name='mod_otro_equipo_requerido' id='mod_otro_equipo_requerido' action='index.php?acc=update_otro_equipo_requerido' method='POST'>
                <label class="form-label">Nombre:</label>
                <input type="text" name="nombre_otro_equipo_requerido" id="nombre_otro_equipo_requerido" value="<?php echo $equipo; ?>" class="form-input">

                <label class="form-label">Economico:</label>
                <input type="text" name="economico" id="economico" value="<?php echo $economico; ?>" placeholder="US$" class="form-input">

                <label class="form-label">Estandar:</label>
                <input type="text" name="estandar" id="estandar" value="<?php echo $estandar; ?>" placeholder="US$" class="form-input">

                <label class="form-label">VIP:</label>
                <input type="text" name="premium" id="premium" value="<?php echo $premium; ?>" placeholder="US$" class="form-input">

                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
                <input type="submit" name="btnEnviar" id="btnEnviar" value="Modificar" class="submit-button">
            </form>
        </div>
    </div>
</body>

</html>