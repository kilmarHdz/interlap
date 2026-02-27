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
    <title>INTERLAP | Agregar edad del paciente</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Agregar Nueva Edad de paciente</div>
        </div>
        <div class="contenedorbajo">
            <form name='add_edad_paciente' id='add_edad_paciente' action='index.php?acc=insert_edad_paciente' method='POST'>

                <label class="form-label">Nombre:</label>
                <input type="text" name="nombre_edad_paciente" id="nombre_edad_paciente" value="" class="form-input">

                <label class="form-label">Edad:</label>
                <input type="text" name="edad_paciente" id="edad_paciente" value="" class="form-input">

                <label class="form-label">Factor:</label>
                <input type="text" name="factor_paciente" id="factor_paciente" value="" class="form-input">

                <input type="submit" name="btnEnviar" id="btnEnviar" value="Agregar" class="submit-button">
            </form>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_addPrecioEdadPaciente.js"></script>
</body>

</html>