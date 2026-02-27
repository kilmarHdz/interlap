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
    <title>INTERLAP | Agregar Tipo de Cirugia</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Agregar Nuevo Tipo de Cirugía</div>
        </div>
        <div class="contenedorbajo">
            <form name='add_tipo_cirugia_abordaje' id='add_tipo_cirugia_abordaje' action='index.php?acc=insert_tipo_cirugia_abordaje' method='POST'>





                <label class="form-label">Nombre:</label>

                <input type="text" name="nombre_tipo_abordaje" id="nombre_tipo_abordaje" value="" class="form-input">





                <label class="form-label">Monto:</label>

                <label class="texto2"></label><input type="text" name="monto_tipo_abordaje" id="monto_tipo_abordaje" value="" class="form-input">



                <input type="submit" name="btnEnviar" id="btnEnviar" value="Agregar" class="submit-button">

            </form>
        </div>
    </div>
</body>

</html>