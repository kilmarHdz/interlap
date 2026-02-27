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
    <title>INTERLAP | Modificar Tipos Tecnicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($data = $resultado->fetch_array()) {
                $nombre = $data['nom_tipo_tecnico'];
            ?>
                <div class="form-title">Modificar Tipo de Técnicos Institucionales</div>
                <div class="action-buttons">
                    <a href='index.php?acc=vTiposTecnicosIns' class="btn-primary">Listado de Tipos Técnicos</a>
                </div>
                <form name='mod_tipos_tecnicos' id='mod_tipos_tecnicos' action='index.php?acc=update_tipos_tecnicos' method='POST' class="formulario_listadocirugia">
                    <label class="form-label">Nombre del tipo</label>
                    <input type="text" name="nom_tipo_tecnico" id="nom_tipo_tecnico" size="55" value="<?php echo $nombre; ?>" class="form-input">
                    <input type="hidden" name="id" id="id" value="<?php echo$id; ?>">
                    <div class="action-buttons">
                        <input type="submit" value="Modificar Tipo" name="modboton" id="modboton" class="submit-button">
                        <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                    </div>
                </form>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>