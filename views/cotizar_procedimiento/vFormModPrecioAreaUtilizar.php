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
    <title>INTERLAP | Modificar area a utilizar</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Modificar Área a utilizar</div>
        </div>
        <div class="contenedorbajo">
            <form name='mod_area_utilizar' id='mod_area_utilizar' action='index.php?acc=update_area_utilizar' method='POST'>

                <label class="form-label">Área:</label>

                <input type="text" name="nombre_area_utilizar" id="nombre_area_utilizar" value="<?php echo $area; ?>" class="form-input">

                <label class="form-label">Factor:</label>

                <label class="texto2"></label><input type="text" name="factor_area_utilizar" id="factor_area_utilizar" value="<?php echo $factor; ?>" class="form-input">

                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">

                <input type="submit" name="btnEnviar" id="btnEnviar" value="Modificar" class="submit-button">

            </form>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_modPrecioAreaUtilizar.js"></script>
</body>

</html>