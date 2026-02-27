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
    <title>INTERLAP | Modificar Precio Dias</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>
<body>
    <div class="contenedor">
        <div class="contenidoarriba">
            <div class="form-title">Agregar Nuevo Días de Estancia</div>
        </div>
        <div class="contenedorbajo">
            <form name='add_dias_estancia' id='add_dias_estancia' action='index.php?acc=insert_dias_estancia' method='POST'>
                <label for="" class="form-label">Días</label>
                <input type="text" name="dias_estancia" id="dias_estancia" value="" placeholder="US$" class="form-input">

                <label for="" class="form-label">Economico</label>
                <input type="text" name="economico" id="economico" value="" placeholder="US$" class="form-input">
                <label for="" class="form-label">Estandar</label>
                <input type="text" name="estandar" id="estandar" value="" placeholder="US$" class="form-input">
                <label for="" class="form-label">VIP</label>
                <input type="text" name="premium" id="premium" value="" placeholder="US$" class="form-input">
                <input type="submit" name="btnEnviar" id="btnEnviar" value="Agregar" class="submit-button">

            </form>
        </div>
    </div>
</body>
</html>