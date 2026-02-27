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
    <title>INTERLAP | Modificar edad del paciente</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Modificar Edad de paciente</div>
        </div>
        <div class="contenedorbajo">
            <form name='mod_edad_del_paciente' id='mod_edad_del_paciente' action='index.php?acc=update_edad_paciente' method='POST'>

                <label class="form-label">Nombre:</label>
                <input type="text" name="nombre_edad_paciente" id="nombre_edad_paciente" value="<?php echo $nombre; ?>" class="form-input">


                <label class="form-label">Edad:</label>
                <label class="texto2"></label>
                <input type="text" name="edad_paciente" id="edad_paciente" value="<?php echo $edad; ?>" class="form-input">


                <label class="form-label">Factor:</label>
                <label class="texto2"></label>
                <input type="text" name="factor_edad_paciente" id="factor_edad_paciente" value="<?php echo $factor; ?>" class="form-input">

                <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
                <input type="submit" name="btnEnviar" id="btnEnviar" value="Modificar" class="submit-button">

            </form>
        </div>
    </div>
<script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_modPrecioEdadPaciente.js"></script></body>

</html>