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
    <title>INTERLAP | Ver detalle Consentimiento</title>
    <link rel="stylesheet" href="./assets/css/autocompletar/vernew.css">
</head>
<body>
    <div class="contenido">
        <div class="contenido2">
            <?php
            if($resdatos < 1){
                echo "<div class='form-title'>No existe este Consentimiento</div>";
            }else{
                while($data2 = $resultado->fetch_array()){

                    $nombre = $data2['nombre'];
    
                    $consisteen = $data2['consisteen'];
    
                    $complicacion = $data2['complicacion'];
    
                }
                ?>
                <div class="contenidoarriba">
                    <div class="form-title">Información del Consentimiento</div>
                    <div class="form-label" align='center'>Nombre: <?php echo $nombre; ?></div>
                </div>
                <div class="cuadrodetalle">
                    <div class="form-label">Consiste en: <?php echo $consisteen; ?></div>
                </div>
                <div class="cuadrodetalle">
                    Complicaciones:
                    <?php echo $complicacion; ?>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</body>
</html>