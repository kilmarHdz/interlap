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
    <title>INTERLAP | Agregar Listado Cirugia</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
    <script type="text/javascript" src="./assets/js/listado_cirugias/validar_addListadoCirugia.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="partearriba">
                <div class="form-title">Agregar Cirugía/Procedimiento</div>
                <div class="action-buttons">
                    <a href='index.php?acc=vListadoGeneralCirugias' class="btn-primary">Listado General de Cirugías</a>
                </div>
            </div>
            <div class="partebaja">
                <form name='add_cirugia_lista' id='add_cirugia_lista' action='index.php?acc=insert_cirugia_lista' method='POST' class="formulario_listadocirugia">
                    <label class="form-label">Nombre de Cirugía/Procedimiento</label>
                    <input type="text" name="nombre_cirugia" id="nombre_cirugia" size="60" class="form-input">
                    <input type="hidden" name="creado_por" id="creado_por" value="<?php echo $user ?>">
                    <div class="action-buttons">
                        <input type="submit" value="Agregar Cirugía" name="addboton" id="addboton" class="submit-button">
                        <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                    </div>
                    <div id="cirugiadiv"></div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>