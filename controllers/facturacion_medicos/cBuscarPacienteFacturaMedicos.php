<?php
session_start();
$usuario_conectado = $_SESSION['vsUser'];
$idrol = $_SESSION['vsRol'];
//controlador para buscar cliente en la creacion de factura medicos
if (isset($_GET['paciente'])) {
    require("../../models/conexion-latin1.php");
    require("../../models/facturacion_medicos/mFacturacionMedicos.php");
    $obj = new mFacturacionMedicos();
    $paciente = $_GET['paciente'];
    $facturacion_permiso = $obj->validarAcceso2($conx, $usuario_conectado);
    if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
        if ($facturacion_permiso === true) {
            $resultados = $obj->buscarPacienteNoPaciente($conx, $paciente);
        }
    } else {
        $resultados = $obj->buscarPacienteFacturaMedicos($conx, $paciente);
    }
    if (count($resultados) > 0) {
        echo "<ul>";
        foreach ($resultados as $dato) {
            $id = $dato['id'];
            $nombre = $dato['nombre'];
            $tipo = $dato['tipo'];
            echo "<li onclick=\"seleccionarPaciente('$id', '$nombre','$tipo')\">$nombre ($tipo)</li>";
        }
        echo "</ul>";
    } else {
        echo "<div class='noresultado'>No se encontraron resultados</div>";
    }
}
?>
<style>
    #resultado_paciente ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
        border: 1px solid #ccc;
        max-height: 150px;
        overflow-y: auto;
        background-color: #fff;
        /* position: absolute; */
        max-width: 100%;
        width: 300px;
        z-index: 1000;
    }

    #resultado_paciente li {
        padding: 8px;
        cursor: pointer;
    }

    #resultado_paciente li:hover {
        background-color: #f0f0f0;
    }
</style>