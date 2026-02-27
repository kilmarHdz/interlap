<?php
require_once(__DIR__ . "/../../models/conexion-latin1.php");
$id_upd = trim($_POST['id']);
if (array_key_exists('id', $_POST)) {
    echo "<div class='scroll'>";
    echo "<table class='crud'>";
    echo "<tr>";
    echo "<th colspan='6'>";
    echo  "<label>Servicios Incluidos</label>";
    echo "</th>";
    echo "</tr>";
    echo "<tr>";
    echo "<td width='50px'>Cant</td>";
    echo "<td width='70px'>Código</td>";
    echo "<td width='380px'>Nombre</td>";
    echo "</tr>";
    $total = 0;
    $prueba = mysqli_query($conx, "select * from med_ins_preestablecidos where id_cirugia='$id_upd' and tipo in ('servicio')");
    while ($datos_table = mysqli_fetch_array($prueba)) {
        echo "<form name='formdel' style='margin:0;'>";
        echo "<tr>";
        $id_insumo = $datos_table['id'];
        echo "<td>" . $datos_table['cantidad'] . "</td>";
        echo "<td>" . $datos_table['codigo'] . "</td>";
        echo "<td>" . $datos_table['nombre'] . "</td>";
        echo "<td><input type='button' name='delbutton' id='delbutton' class='delete-btn' value='Borrar' onclick=borrar_servicios_paquete_pre_mod('" . $id_insumo . "');></td>";
        echo "</tr>";
    }
    echo "</form>";
    echo "</table>";
    echo "</div>";
} else {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}
?>
<style>
    .crud {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 1rem;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        min-width: 600px;
        border-collapse: collapse;
        margin: 0;
        font-size: 14px;
        background: white;
    }

    .crud th {
        background-color: #0176b5;
        color: white;
        padding: 12px 8px;
        text-align: center;
        border: 1px solid #e0e0e0;
        font-weight: bold;
    }

    .crud td {
        padding: 10px 8px;
        text-align: center;
        border: 1px solid #e0e0e0;
        background-color: white;
    }
</style>