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
    <title>INTERLAP | Agregar Quirofanos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Agregar Quirófano</div>
            <div class="action-buttons">
                <a href='index.php?acc=vQuirofanos' class="btn-primary">Listado de Quirófanos</a>
            </div>
            <form name='add_quirofano' id='add_quirofano' action='index.php?acc=insert_quirofano' method='POST' class="formulario_listadocirugia">
                <label for="" class="form-label">Nombre</label>
                <input type="text" name="nombre_quirofano" id="nombre_quirofano" size="25" class="form-input">
                <div class="action-buttons">
                    <input type="submit" value="Agregar" name="addboton" id="addboton" class="submit-button">

                    <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                </div>
                <div id="quirofanodiv"></div>
            </form>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/quirofanos/validar_addQuirofano.js"></script>
</body>

</html>