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
    <title>INTERLAP | Configuracion</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/configuracion/newconfig.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">Configuraciones</div>
            </div>
            <div align='center'>
                <a href='index.php?acc=vListadoUsuarios'>
                    <img src='./assets/images/manejarusuarios.png' />
                </a>
                <a href='index.php?acc=vFormAddUsuario'><img src='./assets/images/agregarusuario.png' />
                </a>
            </div>
        </div>
    </div>
</body>

</html>