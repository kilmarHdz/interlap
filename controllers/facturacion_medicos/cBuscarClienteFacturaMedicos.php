<?php
session_start();
$usuario_conectado = $_SESSION['vsUser'];
//controlador para traer clientes para facturas medicos
if (isset($_GET['cliente'])) {
    require("../../models/conexion-latin1.php");
    require("../../models/facturacion_medicos/mFacturacionMedicos.php");
    $obj = new mFacturacionMedicos();
    $cliente = $_GET['cliente'];
    $resultados = $obj->buscarClienteFacturaMedicos($conx, $cliente, $usuario_conectado);
    if (count($resultados) > 0) {
        echo "<ul>";
        foreach ($resultados as $dato) {
            $id = $dato['id'];
            $nombre = $dato['nombre'];
            echo "<li onclick=\"seleccionarCliente('$id', '$nombre')\">$nombre</li>";
        }
        echo "</ul>";
    } else {
        echo "<div class='noresultado'>No se encontraron resultados</div>";
    }
}
?>
<style>
    #resultado_cliente ul {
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

    #resultado_cliente li {
        padding: 8px;
        cursor: pointer;
    }

    #resultado_cliente li:hover {
        background-color: #f0f0f0;
    }
</style>