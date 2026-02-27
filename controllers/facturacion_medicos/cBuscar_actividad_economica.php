<?php
//controlador para buscar actividad economica

if (isset($_GET['valor'])) {
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $valor = $_GET['valor'];
    $idDiv = $_GET['idDiv'];
    $obj = new mFacturacionMedicos();
    $resultado = $obj->buscarActividadEconomica($conx, $valor);
    if ($resultado && is_array($resultado)) {
        echo "<ul>";
        foreach ($resultado as $fila) {
            echo "<li onclick=\"seleccionarActividad('" . $fila['codigo'] . "', '" . $fila['valor'] . "', '" . $idDiv . "')\">" . $fila['codigo'] . " - " . $fila['valor'] . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<ul><li>No se encontraron resultados</li></ul>";
    }
}
?>
<style>
    #resultados_actividad ul,
    #resultados_actividad2 ul,
    #resultados_actividad3 ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
        border: 1px solid #ccc;
        max-height: 150px;
        overflow-y: auto;
        background-color: #fff;
        /* position: absolute; */
        width: 300px;
        z-index: 1000;
    }

    #resultados_actividad li,
    #resultados_actividad2 li,
    #resultados_actividad3 li {
        padding: 8px;
        cursor: pointer;
    }

    #resultados_actividad li:hover,
    #resultados_actividad2 li:hover,
    #resultados_actividad3 li:hover {
        background-color: #f0f0f0;
    }
</style>