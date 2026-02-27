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
    <title>INTERLAP | Modificar Aseguradora</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar Aseguradora</div>
            <div class="action-buttons">
                <a href='index.php?acc=vAseguradoras' class="btn-primary">Listado de Aseguradoras</a>
            </div>
            <form name='mod_aseguradora' id='mod_aseguradora' action='index.php?acc=update_aseguradora' method='POST' class="formulario_listadocirugia">
                <div class="flex">
                    <div class="primero">
                        <label class="form-label">Nombre Aseguradora:</label>
                        <input type="text" name="nombre_aseguradora" id="nombre_aseguradora" size="35" value="<?php echo $nombre_aseguradora; ?>" class="form-input">
                    </div>
                    <div class="primero">
                        <label class="form-label">Nombre Contacto:</label>
                        <input type="text" name="nombre_contacto" id="nombre_contacto" size="35" value="<?php echo $nombre_contacto; ?>" class="form-input">
                    </div>
                </div>
                <div class="flex">
                    <div class="primero">
                        <label class="form-label">Teléfono Horas Hábiles:</label>
                        <input type="text" name="tel_habiles" id="tel_habiles" size="15" value="<?php echo $telefono_habiles; ?>" class="form-input">
                    </div>
                    <div class="primero">
                        <label class="form-label">Teléfono Horas No Hábiles:</label>
                        <input type="text" name="tel_nohabiles" id="tel_nohabiles" size="15" value="<?php echo $telefono_nohabiles; ?>" class="form-input">
                    </div>
                </div>

                <div class="flex">
                    <div class="primero">
                        <label class="form-label">Email:</label>
                        <input type="text" name="email" id="email" size="35" value="<?php echo $email; ?>" class="form-input">
                    </div>
                    <div class="primero">
                        <label class="form-label">Dirección:</label>
                        <input type="text" name="direccion" id="direccion" size="35" value="<?php echo $direccion; ?>" class="form-input">
                    </div>
                </div>

                <div class="flex">
                    <div class="primero">
                        <label class="form-label">N° de Registro Fiscal:</label>
                        <input type="text" name="num_reg_fiscal" id="num_reg_fiscal" size="15" value="<?php echo $num_reg_fiscal; ?>" class="form-input">
                    </div>
                    <div class="primero">
                        <label class="form-label">NIT:</label>
                        <input type="text" name="nit" id="nit" size="15" value="<?php echo $nit; ?>" class="form-input">
                    </div>
                </div>

                <div class="action-buttons">
                    <input type="hidden" name="id" id="id" size="15" value="<?php echo $id; ?>" class="form-input">
                    <input type="submit" value="Modificar" name="addboton" id="addboton" class="submit-button">
                    <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                </div>
                <div id="aseguradorasdiv"></div>
            </form>
        </div>
    </div>
</body>

</html>

<script type="text/javascript" src="./assets/js/aseguradoras/validar_modAseguradora.js"></script>