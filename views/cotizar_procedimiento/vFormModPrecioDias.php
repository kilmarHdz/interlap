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
        <div class="contenedorarriba">
            <div class="form-title">Modificar Días de Estancia</div>
        </div>
        <div class="contenedorbajo">
            <form name='mod_dias_estancia' id='mod_dias_estancia' action='index.php?acc=update_dias_estancia' method='POST'>
                <label for="" class="form-label">Días</label>
                <input type="text" name="dias_estancia" id="dias_estancia" value="<?php echo $estancia; ?>" class="form-input">
                <label for="" class="form-label">Economico</label>
                <input type="text" name="economico" id="economico" value="<?php echo $economico; ?>" class="form-input">
                <label for="" class="form-label">Estandar</label>
                <input type="text" name="estandar" id="estandar" value="<?php echo $estandar; ?>" class="form-input">
                <label for="" class="form-label">VIP</label>
                <input type="text" name="premium" id="premium" value="<?php echo $premium; ?>" class="form-input">
                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">

                <input type="submit" name="btnEnviar" id="btnEnviar" value="Modificar" class="submit-button">
            </form>
        </div>
    </div>
</body>

</html>