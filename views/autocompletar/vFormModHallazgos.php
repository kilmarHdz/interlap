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
    <title>INTERLAP | Modificar Hallazgos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/autocompletar/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php

            while ($data = $resultado->fetch_array()) {

                $nombre = $data['nombre'];

                $detalle = $data['detalle'];



                $content = <<<CONTENT

                    <div class="form-title">Modificar el Hallazgo Operatorio <b>$nombre</b></div>

                    <div class="action-buttons"><a href='index.php?acc=vHallazgos' class="btn-primary">Lista de Hallazgos Operatorios</a></div> <br />


                    <div class='contenedorform'>
                        <form name="mod_hallazgo" id="mod_hallazgo" action="index.php?acc=update_hallazgo" method="POST">

                            Nombre del Hallazgo Operatorio:

                            <input type="text" name="nombre" id="nombre" size="55" value="$nombre" class='form-input'>

                            Detalle:

                            <textarea name="detalle" id="detalle" class='form-input'>$detalle</textarea>

                            <input type="hidden" name="id" id="id" value="$id">

                            <input type="submit" value="Modificar Hallazgo" name="modboton" id="modboton" class="submit-button"> 

                        </form>
                    </div>

                    <div id="moddiv"></div>

                CONTENT;

                echo $content;
            } // del while

            ?>
        </div>
    </div>
</body>

</html>