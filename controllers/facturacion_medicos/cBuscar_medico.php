<?php
//controlador para buscar medico
if (isset($_GET['nombre']) && !empty($_GET['nombre'])) {
    $nombre = $_GET['nombre'];
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $obj = new mFacturacionMedicos();
    $medicos = $obj->buscarMedico2($conx, $nombre);
    if ($medicos) {
        echo '<ul class="lista-medicos">';
        foreach ($medicos as $medico) {
            echo '<li onclick="seleccionarMedico('
                . '\'' . htmlspecialchars($medico['medico_id']) . '\', '
                . '\'' . htmlspecialchars($medico['login']) . '\', '
                . '\'' . htmlspecialchars($medico['nombre_completo']) . '\', '
                . '\'' . htmlspecialchars($medico['telefono1']) . '\', '
                . '\'' . htmlspecialchars($medico['telefono2']) . '\', '
                . '\'' . htmlspecialchars($medico['email']) . '\', '
                . '\'' . htmlspecialchars($medico['nit']) . '\', '
                . '\'' . htmlspecialchars($medico['origen']) . '\''
                . ')">'
                . htmlspecialchars($medico['nombre_completo'])
                . '</li>';
        }
        echo '</ul>';
    } else {
        echo '<div align="center" style="color:brown;">No se encontraron médicos.</div>';
    }
} else {
    echo 'Error: Nombre no proporcionado.';
}
?>
<style>
    #resultados_medico ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
        border: 1px solid #ccc;
        max-height: 150px;
        overflow-y: auto;
        background-color: #fff;
        max-width: 100%;
        width: 500px;
        z-index: 1000;
    }

    #resultados_medico li {
        padding: 8px;
        cursor: pointer;
    }

    #resultados_medico li:hover {
        background-color: #f0f0f0;
    }
</style>