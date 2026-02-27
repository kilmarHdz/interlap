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
    <title>INTERLAP | Modificar Enfermedades</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Modificar Enfermedades</div>
        </div>
        <div class="contenedorbajo">
            <form name='mod_enfermedades_padece' id='mod_enfermedades_padece' action='index.php?acc=update_enfermedades_padece' method='POST'>

                <label class="form-label">Nombre:</label>
                <input type="text" name="nombre_enfermedades" id="nombre_enfermedades" value="<?php echo $nombre; ?>" class="form-input">


                <label class="form-label">Factor:</label>
                <label class="texto2"></label>
                <input type="text" name="factor_enfermedades" id="factor_enfermedades" value="<?php echo $factor; ?>" class="form-input">
                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
                <input type="submit" name="btnEnviar" id="btnEnviar" value="Modificar" class="submit-button">

            </form>
        </div>
    </div>
</body>
<script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_modPrecioEnfermedades.js"></script>

</html>