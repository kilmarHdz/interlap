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
    <title>INTERLAP | Modificar Grupo de Indicaciones</title>
    <script type="text/javascript" src="./assets/js/indicaciones_auto/validar_modGrupo.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones_auto/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title"><span>Modificar grupo de Indicaciones Conjuntas</span></div>
                <div class="action-buttons">
                    <a href='index.php?acc=vIndicacionesConjuntas' class="btn-primary">Ver Indicaciones Con.</a>
                </div>
            </div>
            <div class="contenedorform">
                <form name='mod_grupo_indicaciones_conjuntas' id='mod_grupo_indicaciones_conjuntas' action='index.php?acc=update_grupo_indicaciones_conjuntas' method='POST'>

                    <label for="" class="form-label">Nombre Grupo</label>
                    <input type="text" name="nombre_conjuntas" id="nombre_conjuntas" value="<?php echo $nombre; ?>" size="45" class="form-input">

                    <div align="center">
                        <input type="hidden" name="id_grupo" id="id_grupo" value="<?php echo $id; ?>" size="45">
                        <input type="submit" name="enviarcombo" id="enviarcombo" value="Modificar" class="submit-button">
                    </div>
                </form>
                <div id="grupodiv"></div>
            </div>
        </div>
    </div>
</body>

</html>