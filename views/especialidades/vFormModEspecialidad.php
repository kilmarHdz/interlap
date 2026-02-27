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
    <title>INTERLAP | Modificar Especialidad</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
    
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($data = $resultado->fetch_array()) {
                $nombre = $data['nom_especialidad'];
            ?>
                <div class="form-title">
                    Modificar Especialidad
                </div>
                <div class="action-buttons">
                    <a href='index.php?acc=vEspecialidades' class="btn-primary">Listado de Especialidades</a>
                </div>
                <form name='mod_especialidad' id='mod_especialidad' action='index.php?acc=update_especialidad' method='POST' class="formulario_listadocirugia">
                    <label class="form-label">Nombre de la Especialidad</label>
                    <input type="text" name="nombre_especialidad" id="nombre_especialidad" size="55" value="<?php echo $nombre; ?>" class="form-input">
                    <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">
                    <div class="action-buttons">
                        <input type="submit" value="Modificar Especialidad" name="modboton" id="modboton" class="submit-button">
                        <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                    </div>
                    <div id="especialidaddiv"></div>
                </form>
            <?php
            }
            ?>
        </div>
    </div>
</body>
<script type="text/javascript" src="./assets/js/especialidades/validar_modEspecialidad.js"></script>

</html>