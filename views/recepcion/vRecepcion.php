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
    <title>INTERLAP | Recepcion</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/quirofanos/quiro1new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>PANTALLA EN RECEPCIÓN</span>
                </div>
                <div class="action-buttons">
                    <a href="index.php?acc=vVerProyector4" target="_blank" class="btn-primary">VER PROYECTOR</a>
                </div>
                <div class="form-label" align='center'>
                    <span>REPRODUCCIÓN</span>
                </div>
            </div>
            <?php
            $resestado = unresmas($estado, 0);
            if ($resestado == 1) {
            ?>
                <div class="contenidomedio">
                    <div class="form-label" align='center'>
                        <span>Estado <span style="color: #109621;">REPRODUCIENDO</span></span>
                    </div>
                    <a href='index.php?acc=modstream4&goto=stop' style='text-decoration: none;'><img src='./assets/images/stop.png' border='0'></a>
                </div>
            <?php
            } else {
            ?>
                <div class="contenidomedio">
                    <div class="form-label" align='center'>
                        <span>Estado <span style="color: #990000;">DETENIDO</span></span>
                    </div>
                    <a href='index.php?acc=modstream4&goto=play' style='text-decoration: none;'><img src='./assets/images/play.png' border='0'></a>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>