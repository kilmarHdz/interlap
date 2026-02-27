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
    <title>INTERLAP | Modificar Consentimiento</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/autocompletar/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($data = $resultado->fetch_array()) {

                $nombre = $data['nombre'];

                $consisteen = $data['consisteen'];

                $complicaciones = $data['complicacion'];



                $content = <<<CONTENT
    
                    <div class="form-title">Modificar <b>$nombre</b> de Consentimientos Informados</div>
    
                    <div class="action-buttons"><a href='index.php?acc=vConsentimiento' class='btn-primary'>Lista de Complicaciones</a></div>
    
    
    
                    <div class='contenedorform2'>
                        <form name="mod_cosentimiento" id="mod_cosentimiento" action="index.php?acc=update_consentimiento" method="POST">
        
                            <label class='form-label'>Nombre del Consentimiento</label>
        
                            <input type="text" name="nombre" id="nombre" size="55" value="$nombre" class='form-input'>
        
                            <label class='form-label'>Consiste En</label>
        
                            <textarea name="consisteen" id="consisteen" class='form-input'>$consisteen</textarea>
        
                            <label class='form-label'>Complicaciones</label>
        
                            <textarea name="complicacion" id="complicacion" class='form-input'>$complicaciones</textarea>
        
                            <input type="hidden" name="id" id="id" value="$id">
        
                            <input type="submit" value="Modificar" name="modboton" id="modboton" class="submit-button"> 
        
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