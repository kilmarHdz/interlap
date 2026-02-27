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
    <title>INTERLAP | Modificar precio equipos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Modificar Equipo de Coagulación</div>
        </div>
        <div class="contenedorbajo">
            <form name='mod_equipo_coagulacion' id='mod_equipo_coagulacion' action='index.php?acc=update_equipo_coagulacion' method='POST'>
                <label for="" class="form-label">Nombre</label>
                <input type="text" name="nombre_equipo_coagulacion" id="nombre_equipo_coagulacion" value="<?php echo $nombre; ?>" class="form-input">

                <label for="" class="form-label">Economico</label>
                <input type="text" name="economico" id="economico" value="<?php echo $economico; ?>" class="form-input" placeholder="US$">

                <label for="" class="form-label">Estandar</label>
                <input type="text" name="estandar" id="estandar" value="<?php echo $estandar; ?>" class="form-input" placeholder="US$">

                <label for="" class="form-label">VIP</label>
                <input type="text" name="premium" id="premium" value="<?php echo $premium; ?>" class="form-input" placeholder="US$">
                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">

                <input type="submit" name="btnEnviar" id="btnEnviar" value="Modificar" class="submit-button">
            </form>
        </div>
    </div>
</body>

</html>