<?php
// session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
$id_rol = $_SESSION['vsRol'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Emisor</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script src="./assets/js/facturacion_medicos/funciones4.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Agregar Emisor de Médico</div>
            <div align='center'>
                <span style="color:brown;">INDICACIÓN: Los campos marcados con (*) son obligatorios.</span> <br>
                <span style="color:green;">Al seleccionar al médico, los campos disponibles y registrados en el sistema se completarán automáticamente. Los campos restantes deben ser llenados por el digitador.
                    Si detecta que alguno de los datos está desactualizado,
                    le solicitamos amablemente ir al siguiente enlace para modificarlo:
                    <a id="enlace_modificar_medico" href='index.php?acc=vFormModMedico&id=' style="display:none;" target="_blank">Modificar Médico</a>
                </span>
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vEmisorFacturacionMedicos" class="btn-primary">Regresar</a>
            </div>
            <form action="./controllers/facturacion_medicos/cAgregarEmisor.php" method="post" class="form-principal">
                <?php
                // Mostrar el apartado solo si el rol es 1, 2 o 9 Y facturacion_permiso es false
                if (($id_rol == 1 || $id_rol == 2 || $id_rol == 9) && (empty($facturacion_permiso) || $facturacion_permiso === false)) {
                ?>
                    <div class="form-group">
                        <label for="buscar_medico" class="form-label">Buscar Médico o Personal (opcional):</label>
                        <input type="text" id="buscar_medico" class="form-input" placeholder="Buscar por nombre..." onkeyup="buscarMedicoAjax(this.value)" autocomplete="off">
                        <div id="resultados_medico" class="resultados-busqueda"></div>
                        <!-- <div id="medico_seleccionado" style="margin-top:5px;color:green;"></div> -->
                    </div>
                <?php
                }
                ?>
                <label for="nombre" class="form-label">Nombre: <span style="color:red">*</span></label>
                <input type="text" name="nombre" id="nombre" class="form-input" required>
                <div class="flex">
                    <div class="parte1">
                        <label for="nit" class="form-label">NIT: <span style="color:red">*</span></label>
                        <input type="text" name="nit" id="nit" class="form-input" required>
                    </div>
                    <div class="parte1">
                        <label for="nrc" class="form-label">NRC: <span style="color:red">*</span></label>
                        <input type="text" name="nrc" id="nrc" class="form-input" required>
                    </div>
                </div>
                <label for="codigoactividad" class="form-label">Código de actividad: <span style="color:red">*</span></label>
                <input type="text" name="codigoactividad" id="codigoactividad" class="form-input" required>
                <label for="descripcionactividad" class="form-label">Descripción de actividad: <span style="color:red">*</span></label>
                <textarea name="descripcionactividad" id="descripcionactividad" class="form-input textarea" required></textarea>
                <div class="flex">
                    <div class="parte1">
                        <label for="telefono" class="form-label">Teléfono: <span style="color:red">*</span></label>
                        <input type="text" name="telefono" id="telefono" class="form-input" required>
                    </div>
                    <div class="parte1">
                        <label for="correo" class="form-label">Correo: <span style="color:red">*</span></label>
                        <input type="email" name="correo" id="correo" class="form-input" required>
                    </div>
                </div>

                <label for="nombrecomercial" class="form-label">Nombre Comercial: <span style="color:red">*</span></label>
                <input type="text" name="nombrecomercial" id="nombrecomercial" class="form-input" required>
                <label for="tipoestablecimiento" class="form-label">Tipo de establecimiento: <span style="color:red">*</span></label>
                <select name="tipoestablecimiento" id="tipoestablecimiento" class="form-input" required>
                    <option value="">Seleccione un tipo</option>
                    <?php
                    if ($resultadoscont > 0) {
                        foreach ($tipoestablecimientos as $tipo) {
                            echo "<option value='" . htmlspecialchars($tipo['codigo']) . "'>" . htmlspecialchars($tipo['nombre']) . "</option>";
                        }
                    }
                    ?>
                </select>
                <label for="direccion" class="form-label">Direccion: <span style="color:red">*</span></label>
                <input type="text" name="direccion" id="direccion" class="form-input" required>
                <label for="departamento" class="form-label">Departamento: <span style="color:red">*</span></label>
                <select name="departamento" id="departamento" class="form-input" required onchange="cargarMunicipios(this.value);">
                    <option value="">Seleccione un departamento</option>
                    <?php
                    if ($resultadoscont2 > 0) {
                        foreach ($departamentos as $departamento) {
                            echo "<option value='" . htmlspecialchars($departamento['codigo']) . "'>" . htmlspecialchars($departamento['nombre']) . "</option>";
                        }
                    }
                    ?>
                </select>
                <div id="municipios"></div>
                <div class="flex">
                    <div class="parte1">
                        <label for="codigoestablecimientomh" class="form-label">Código establecimiento MH:</label>
                        <input type="text" name="codigoestablecimientomh" id="codigoestablecimientomh" class="form-input">
                    </div>
                    <div class="parte1">
                        <label for="codigoestablecimiento" class="form-label">Código establecimiento:</label>
                        <input type="text" name="codigoestablecimiento" id="codigoestablecimiento" class="form-input">
                    </div>
                </div>
                <div class="flex">
                    <div class="parte1">
                        <label for="codigopuntoventamh" class="form-label">Código punto de venta MH:</label>
                        <input type="text" name="codigopuntoventamh" id="codigopuntoventamh" class="form-input">
                    </div>
                    <div class="parte1">
                        <label for="codigopuntoventa" class="form-label">Código punto de venta:</label>
                        <input type="text" name="codigopuntoventa" id="codigopuntoventa" class="form-input">
                    </div>
                </div>
                <div class="parte1">
                    <input type="hidden" name="ambiente" value="0">
                </div>
                <input type="hidden" name="agregado_por" id="agregado_por" value="<?php echo htmlspecialchars($_SESSION['vsUser']); ?>">
                <input type="submit" value="Agregar Emisor" class="btn-primary" name="agregaremisor">
            </form>
        </div>
    </div>
</body>

</html>