<?php
//controlador para traer todos los departamentos de svaaa
if (isset($_GET['pais']) && !empty($_GET['pais'])) {
    $pais = $_GET['pais'];
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $obj = new mFacturacionMedicos();
    $accion = $_GET['accion'] ?? '';
    if ($accion == '1') {
        if ($pais === "SVAAA") {
            $departamentos = $obj->buscarDepartamentos($conx);
            if ($departamentos) {
                echo '<label for="departamento" class="form-label">Departamento:</label>';
                echo '<select name="departamento" id="departamento" onchange="buscarMunicipio(this.value);" class="form-select small" required>';
                echo '<option value="" selected="selected">Seleccione</option>';
                foreach ($departamentos as $departamento) {
                    echo '<option value="' . $departamento['codigo'] . '">' . $departamento['nombre'] . '</option>';
                }
                echo '</select>';
            } else {
                echo 'No se encontraron departamentos.';
            }
        }
    } else if ($accion == '2') {
        if ($pais === "SVAAA") {
            $departamentos = $obj->buscarDepartamentos($conx);
            if ($departamentos) {
                echo '<label for="departamento" class="form-label">Departamento:</label>';
                echo '<select name="departamento" id="departamento" onchange="buscarMunicipio2(this.value);" class="form-select small" required>';
                echo '<option value="" selected="selected">Seleccione</option>';
                foreach ($departamentos as $departamento) {
                    echo '<option value="' . $departamento['codigo'] . '">' . $departamento['nombre'] . '</option>';
                }
                echo '</select>';
            } else {
                echo 'No se encontraron departamentos.';
            }
        }
    }
} else {
    echo "Error";
}
