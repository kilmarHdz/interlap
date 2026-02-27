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
    <title>INTERLAP | Agregar Precio otro equipos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Agregar Nuevo Otro Equipo Requerido</div>
        </div>
        <div class="contenedorbajo">
            <form name='add_otro_equipo_requerido' id='add_otro_equipo_requerido' action='index.php?acc=insert_otro_equipo_requerido' method='POST'>





                <label class="form-label">Nombre:</label>

                <input type="text" name="nombre_otro_equipo_requerido" id="nombre_otro_equipo_requerido" value="" class="form-input">





                <label class="form-label">Economico:</label>

                <input type="text" name="economico" id="economico" value="" placeholder="US$" class="form-input">





                <label class="form-label">Estandar:</label>

                <input type="text" name="estandar" id="estandar" value="" placeholder="US$" class="form-input">





                <label class="form-label">VIP:</label>

                <input type="text" name="premium" id="premium" value="" placeholder="US$" class="form-input">


                <input type="submit" name="btnEnviar" id="btnEnviar" value="Agregar" class="submit-button">

            </form>
        </div>
    </div>
</body>

</html>