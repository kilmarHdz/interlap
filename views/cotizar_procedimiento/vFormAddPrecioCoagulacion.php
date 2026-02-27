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
    <title>INTERLAP | Agregar equipo</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Agregar Nuevo Equipo de Coagulación</div>
        </div>
        <div class="contenedorbajo">
            <form name='add_equipo_coagulacion' id='add_equipo_coagulacion' action='index.php?acc=insert_equipo_coagulacion' method='POST'>
                <label for="" class="form-label">Nombre</label>
                <input type="text" name="nombre_equipo_coagulacion" id="nombre_equipo_coagulacion" value="" class="form-input">
                <label for="" class="form-label">Economico</label>
                <input type="text" name="economico" id="economico" value="" class="form-input" placeholder="US$">
                <label for="" class="form-label">Estandar</label>
                <input type="text" name="estandar" id="estandar" value="" class="form-input" placeholder="US$">
                <label for="" class="form-label">VIP</label>
                <input type="text" name="premium" id="premium" value="" class="form-input" placeholder="US$">
                <input type="submit" name="btnEnviar" id="btnEnviar" value="Agregar" class="submit-button">
            </form>
        </div>
    </div>
</body>

</html>