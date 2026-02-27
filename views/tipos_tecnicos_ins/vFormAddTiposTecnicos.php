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
    <title>INTERLAP | Agregar Tipos de Tecnicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">
                Agregar Tipo de Técnicos Institucionales
            </div>
            <div class="action-buttons">
                <a href='index.php?acc=vTiposTecnicosIns' class="btn-primary">Listado de Tipos Técnicos</a>
            </div>
            <form name='add_tipos_tecnicos' id='add_tipos_tecnicos' action='index.php?acc=insert_tipos_tecnicos' method='POST' class="formulario_listadocirugia">
                <label class="form-label">Nombre del Tipo</label>
                <input type="text" name="nom_tipo_tecnico" id="nom_tipo_tecnico" size="55" class="form-input">
                <div class="action-buttons">
                    <input type="submit" value="Agregar Tipo" name="addboton" id="addboton" class="submit-button">
                    <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/tipos_tecnicos_ins/validar_addTipoTecnicoIns.js"></script>
</body>

</html>