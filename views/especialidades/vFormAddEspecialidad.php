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
    <title>INTERLAP | Agregar Especialidad</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">
                Agregar Especialidad
            </div>
            <div class="action-buttons">
                <a href='index.php?acc=vEspecialidades' class="btn-primary">Listado de Especialidades</a>
            </div>
            <form name='add_especialidad' id='add_especialidad' action='index.php?acc=insert_especialidad' method='POST' class="formulario_listadocirugia">
                <label class="form-label">Nombre de la Especialidad</label>
                <input type="text" name="nombre_especialidad" id="nombre_especialidad" size="55" class="form-input">
                <div class="action-buttons">
                    <input type="submit" value="Agregar Especialidad" name="addboton" id="addboton" class="submit-button">
                    <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                </div>
            </form>
        </div>
        <div id="especialidaddiv"></div>
    </div>
    <script type="text/javascript" src="./assets/js/especialidades/validar_addEspecialidad.js"></script>
</body>

</html>