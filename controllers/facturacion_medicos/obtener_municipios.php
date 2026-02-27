<?php
//controlador para traer municipios segun departamento
if (isset($_GET['departamento'])) {
    $departamento = $_GET['departamento'];
    require_once('../../models/conexion-latin1.php');
    require_once("../../models/facturacion_medicos/mFacturacionMedicos.php");
    $obj = new mFacturacionMedicos();

    $municipios = $obj->seleccionarMunicipiosPorDepartamento($conx, $departamento);
    if ($municipios) {
        echo '<label for="municipio" class="form-label">Municipio: <span style="color:red">*</span></label>';
        echo '<select name="municipio" id="municipio" class="form-select small" required>';
        echo '<option value="">Seleccione un municipio</option>';
        foreach ($municipios as $municipio) {
            echo '<option value="' . htmlspecialchars($municipio['codigo']) . '">' . htmlspecialchars($municipio['nombre']) . '</option>';
        }
        echo '</select>';
    }
} else {
    echo 'Error al cargar municipios';
}
