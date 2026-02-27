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
    <title>INTERLAP | Ver detalle Recetas</title>
    <link rel="stylesheet" href="./assets/css/autocompletar/vernew.css">
</head>
<body>
    <div class="contenido">
        <div class="contenido2">
            <?php
            if ($resdatos < 1){
                echo "<div class='form-title'>No existe esta Receta Rápida</div>";
            }else{
                while($data2 = $resultado->fetch_array()){

                    $nombre = $data2['nombre'];
    
                    $categoria = $data2['categoria'];
    
                    $detalle = $data2['detalle'];
    
                }
                ?>
                <div class="contenidoarriba">
                    <div class="form-title">
                        <span>Información de la Receta Rápida</span>
                    </div>
                    <div class="form-label">
                        <span>Nombre: <?php echo $nombre; ?></span>
                    </div>
                </div>
                <div class="cuadrodetalle">
                    <?php echo $detalle; ?>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</body>
</html>