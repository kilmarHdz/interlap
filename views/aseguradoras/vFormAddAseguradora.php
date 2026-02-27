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
    <title>INTERLAP | Agregar Aseguradora</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Agregar Aseguradora</div>
            <div class="action-buttons">
                <a href='index.php?acc=vAseguradoras' class="btn-primary">Listado de Aseguradoras</a>
            </div>
            <form name='add_aseguradora' id='add_aseguradora' action='index.php?acc=insert_aseguradora' method='POST' class="formulario_listadocirugia">
                <div class="flex">
                    <div class="primero">
                        <label class="form-label">Nombre Aseguradora</label>
                        <input type="text" name="nombre_aseguradora" id="nombre_aseguradora" size="35" class="form-input">
                    </div>
                    <div class="primero">
                        <label class="form-label">Nombre Contacto</label>
                        <input type="text" name="nombre_contacto" id="nombre_contacto" size="35" class="form-input">
                    </div>
                </div>
                <div class="flex">
                    <div class="primero">
                        <label class="form-label">Teléfono Horas Hábiles</label>
                        <input type="text" name="tel_habiles" id="tel_habiles" size="15" class="form-input">
                    </div>
                    <div class="primero">
                        <label class="form-label">Teléfono Horas No Hábiles</label>
                        <input type="text" name="tel_nohabiles" id="tel_nohabiles" size="15" class="form-input">
                    </div>
                </div>
                <div class="flex">
                    <div class="primero">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" id="email" size="35" class="form-input">
                    </div>
                    <div class="primero">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion" id="direccion" size="35" class="form-input">
                    </div>
                </div>
                <div class="flex">
                    <div class="primero">
                        <label class="form-label">N° de Registro Fiscal</label>
                        <input type="text" name="num_reg_fiscal" id="num_reg_fiscal" size="15" class="form-input">
                    </div>
                    <div class="primero">
                        <label class="form-label">NIT</label>
                        <input type="text" name="nit" id="nit" size="15" class="form-input">
                    </div>
                </div>
                <div class="action-buttons">
                    <input type="submit" value="Agregar" name="addboton" id="addboton" class="submit-button">
                    <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                </div>
                <div id="aseguradorasdiv"></div>
            </form>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/aseguradoras/validar_addAseguradora.js"></script>
</body>
</html>