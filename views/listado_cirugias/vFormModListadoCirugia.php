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
    <title>INTERLAP | Modificar Listado Cirugia</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($data = $resultado->fetch_array()) {
                $nombre = $data['nombre'];
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">Modificar Cirugía/Procedimiento</div>
                    <div class="action-buttons">
                        <a href='index.php?acc=vListadoGeneralCirugias' class="btn-primary">Listado General de Cirugías</a>
                    </div>
                </div>
                <div class="contenidoabajo">
                    <form name='mod_cirugia_lista' id='mod_cirugia_lista' action='index.php?acc=update_cirugia_lista' method='POST' class="formulario_listadocirugia">
                        <label class="form-label">Nombre de Cirugía/Procedimiento</label>
                        <input type="text" name="nombre_cirugia" id="nombre_cirugia" size="60" value="<?php echo $nombre; ?>" class="form-input">
                        <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="modificado_por" id="modificado_por" value="<?php echo $user; ?>">
                        <div class="action-buttons">
                            <input type="submit" value="Modificar Cirugía" name="modboton" id="modboton" class="submit-button">
                            <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="submit-button">
                        </div>
                        <div id="cirugiadiv"></div>
                    </form>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>