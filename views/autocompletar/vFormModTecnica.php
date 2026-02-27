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
    <title>INTERLAP | Modificar Tecnica</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/autocompletar/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            $id = trim($_GET['id']);
            $id = (int)($id);
            $datos = "select * from tecnicas where id='$id'";
            $datos2 = mysqli_query($conx, $datos);
            $resdatos = mysqli_num_rows($datos2);
            while ($data = mysqli_fetch_array($datos2)) {
                $nombre = $data['nombre'];
                $detalle = $data['detalle'];
                $content = <<<CONTENT
                    <div class="form-title">Modificar la Técnica Quirúrgica <b>$nombre</b></div>
                    <div class="action-buttons">
                        <a href='index.php?acc=vTecnicas' class="btn-primary">Lista de Técnicas Quirúrgicas</a>
                    </div>
                    <div class='contenedorform2'>
                        <form name="mod_tecnica" id="mod_tecnica" action="index.php?acc=update_tecnica" method="POST">
        
                            <label class='form-label'>Nombre de la Técnica Quirúrgica</label>
        
                            <input type="text" name="nombre" id="nombre" size="55" value="$nombre" class='form-input'>
        
                            <label class='form-label'>Detalle</label>
        
                            <textarea name="detalle" id="detalle" class='form-input'>$detalle</textarea>
        
                            <input type="hidden" name="id" id="id" value="$id">
        
                            <input type="submit" value="Modificar Tecnica" name="modboton" id="modboton" class="submit-button"> 
        
                        </form>
                    </div> 
                    <div id="moddiv"></div> <br />
    
                CONTENT;
                echo $content;
            }
            ?>
        </div>
    </div>
</body>

</html>