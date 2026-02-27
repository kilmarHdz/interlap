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
    <title>INTERLAP | Agregar Precio enfermedades</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Agregar Nuevo Enfermedades</div>
        </div>
        <div class="contenedorbajo">
            <form name='add_enfermedad_padece' id='add_enfermedad_padece' action='index.php?acc=insert_enfermedad_padece' method='POST'>
                <label class="form-label">Nombre:</label>
                <input type="text" name="nombre_enfermedad" id="nombre_enfermedad" value="" class="form-input">


                <label class="form-label">Factor:</label>
                <label class="texto2"></label>

                <input type="text" name="factor_enfermedad" id="factor_enfermedad" value="" class="form-input">
                
                <input type="submit" name="btnEnviar" id="btnEnviar" value="Agregar" class="submit-button">
            </form>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_addPrecioEnfermedades.js"></script>
</body>
</html>