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
    <title>INTERLAP | Modificar Recetas</title>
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
        
                        <div class="form-title">Modificar la Receta Rápida <b>$nombre</b></div>
        
                        <div class="action-buttons"><a href='index.php?acc=vRecetas' class='btn-primary'>Lista de Recetas Rápidas</a></div> 
        
        
        
                        <div class='contenedorform2'>
                            <form name="mod_receta" id="mod_receta" action="index.php?acc=update_receta" method="POST">
        
                            <label class='form-label'>Nombre de la Receta Rápida</label>
        
                            <input type="text" name="nombre" id="nombre" size="55" value="$nombre" class='form-input'>
        
                            <label class='form-label'>Detalle</label>
        
                            <textarea name="detalle" id="detalle"  class='form-input'>$detalle</textarea>
        
                            <input type="hidden" name="id" id="id" value="$id">
        
                            <input type="submit" value="Modificar Receta" name="modboton" id="modboton" class="submit-button"> 
        
                            </form>
                        </div>
        
                        <div id="moddiv"></div> 
        
                    CONTENT;
        
                echo $content;
            }
            ?>
        </div>
    </div>
</body>
</html>