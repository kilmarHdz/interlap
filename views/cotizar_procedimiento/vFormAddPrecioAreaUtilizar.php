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
    <title>INTERLAP | Agregar Area a utilizar</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Agregar Nueva Área a utilizar</div>
        </div>
        <div class="contenedorbajo">
            <form name='add_area_utilizar' id='add_area_utilizar' action='index.php?acc=insert_area_utilizar' method='POST'>


                <label class="form-label">Nombre:</label>

                <input type="text" name="nombre_area_utilizar" id="nombre_area_utilizar" value="" class="form-input">

                <label class="form-label">Factor:</label>

                <label class="texto2"></label><input type="text" name="factor_area_utilizar" id="factor_area_utilizar" value="" class="form-input">

                <input type="submit" name="btnEnviar" id="btnEnviar" value="Agregar" class="submit-button">

            </form>
        </div>
    </div>
</body>
<script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_addPrecioAreaUtilizar.js"></script>

</html>