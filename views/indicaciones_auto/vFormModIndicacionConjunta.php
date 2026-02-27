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
    <title>INTERLAP | Modificar Indicaciones COnjuntas</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones_auto/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($datoss = $resultado1->fetch_array()) {

                $id_indicacion = $datoss['id'];

                $comboid = $datoss['comboid'];

                $nombre = $datoss['nombre'];
            }
            ?>
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Modificar Indicación Conjunta</span>
                </div>
                <div class="action-buttons">
                    <a href='index.php?acc=vGrupoIndicaciondesConjuntas&id=<?php echo $comboid ?>' class="btn-primary">Regresar al Grupo</a>
                </div>
            </div>
            <div class="contenedorform">
                <form name='mod_indicacion_conjunta' id='mod_indicacion_conjunta' action='index.php?acc=update_indicacion_conjunta' method='POST'>
                    <label for="" class="form-label">Indicacion</label>
                    <textarea id="indicacion" name="indicacion" class="form-input"><?php echo $nombre; ?></textarea>
                    <input type="hidden" name="id_indicacion" id="id_indicacion" value="<?php echo $id_indicacion ?>">

                    <input type="hidden" name="id_grupo" id="id_grupo" value="<?php echo $comboid ?>">

                    <input type="submit" value="Modificar" name="addboton" id="addboton" class="submit-button">
                    <div id="indicaciondiv"></div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>