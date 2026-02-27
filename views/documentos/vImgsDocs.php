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
    <title>INTERLAP | Imagenes y Documentos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/documentos/documentosnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($respexistencia == 0) {
                    echo "<div class='form-title'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></div>";
                } else {
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div class="contenidoarriba" align='center'>
                        <span class="form-title">Imágenes y Documentos de <?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></span>
                        <div class="action-buttons">
                            <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class='btn-primary'>VER EXPEDIENTE</a>
                        </div>
                    </div>
                    <div class="contenidotodo">
                        <div class="botones">
                            <a href="index.php?acc=vImagenes&pid=<?php echo $pid ?>">
                                <img src="./assets/images/proced_fotos.png" border="0"><br />Imágenes (<?php echo $rescantidadfotos ?>)
                            </a>
                        </div>
                        <div class="botones">
                            <a href="index.php?acc=vDocumentos&pid=<?php echo $pid ?>">
                                <img src="./assets/images/reporteop.png" border="0"><br />Documentos (<?php echo $rescantidaddocs ?>)
                            </a>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
</body>


</html>