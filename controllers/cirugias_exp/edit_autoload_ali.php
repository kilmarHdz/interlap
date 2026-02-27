<?php

require_once(__DIR__ . "/../../models/conexion-latin1.php");



$id_upd = trim($_POST['id_detalles_cirugia']);

if (array_key_exists('id', $_POST)) {
    echo "<table class='esta_tabla_detalles_cir'>";

    echo "<tr>";

    echo "<th class='este_th_detalles_cir' colspan='6'>";

    echo  "<label>Alimentos Incluidos</label>";

    echo "</th>";

    echo "</tr>";

    echo "<tr>";

    echo "<td class='este_td2_detalles_cir' style='width: 50px;'>Cant</td>";

    echo "<td class='este_td2_detalles_cir' style='width: 60px;'>Código</td>";

    echo "<td class='este_td2_detalles_cir' style='width: 400px;'>Nombre</td>";

    echo "</tr>";

    $total = 0;

    $prueba = mysqli_query($conx, "select * from necesidades_cirugia where id_det_cirugia='$id_upd' and tipo in ('alimento')");



    while ($datos_table = mysqli_fetch_array($prueba)) {

        echo "<form name='formdel' style='margin:0;'>";

        echo "<tr>";

        $id_insumo = $datos_table['id'];



        echo "<td class='este_td_detalles_cir'>" . $datos_table['cantidad'] . "</td>";

        echo "<td class='este_td_detalles_cir'>" . $datos_table['codigo'] . "</td>";

        echo "<td class='este_td_detalles_cir'>" . $datos_table['nombre'] . "</td>";

        echo "<td class='este_td_detalles_cir'><input type='button' name='delbutton' id='delbutton' value='Borrar' onclick=borrar_alimentos_exp('" . $id_insumo . "');></td>";

        echo "</tr>";
    }

    echo "</form>";

    echo "</table>";
}else{
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}
?>
