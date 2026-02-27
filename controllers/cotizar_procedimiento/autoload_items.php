<?php
session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<style>
    .crud {
        min-width: 600px;
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        font-size: 14px;
    }

    .crud th,
    .crud td {
        padding: 8px 5px;
        text-align: center;
        border: 1px solid #e0e0e0;
        white-space: nowrap;
    }
</style>
<?php

require_once(__DIR__ . "/../../models/conexion-latin1.php");
$usuarioconectado = $_SESSION['vsUser'];
// echo "estoy en autoloaditems2 y el usuario es: $usuarioconectado";
$id2 = mysqli_query($conx, "select * from cotizar_insumos where login = '$usuarioconectado' limit 1");
if ($id2->num_rows > 0) {
    while ($datos_id2 = mysqli_fetch_array($id2)) {
        $id_cotizar2 = $datos_id2['identificador_usuario'];
    }
} else {
    $id_cotizar2 = 0;
}
?>
<div class="table-responsive">
    <table class="crud">
        <thead>
            <tr>
                <th class="este_th_cotizacion" colspan="6">Antibióticos, Medicamentos o insumos especiales seleccionados</th>
            </tr>
            <tr>
                <th class="este_td2_cotizacion">Cant</th>
                <th class="este_td2_cotizacion">Código</th>
                <th class="este_td2_cotizacion">Nombre</th>
                <th class="este_td2_cotizacion">Precio</th>
                <th class="este_td2_cotizacion">Subtotal</th>
                <th class="este_td2_cotizacion">Accion</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            $prueba = mysqli_query($conx, "select * from cotizar_insumos where login = '$usuarioconectado' and id_cotizar='0' and identificador_usuario ='$id_cotizar2' 
                and tipo in ('insumo','medicamento')");
            while ($datos_table = mysqli_fetch_array($prueba)) {

                echo "<form name='formdel' style='margin:0;'>";

                echo "<tr>";
                $precio = $datos_table['precio'];
                $cantidad = $datos_table['cantidad'];
                $id_insumo = $datos_table['id'];
                $subtotal = $precio * $cantidad;

                echo "<td class='este_td_cotizacion'>" . $datos_table['cantidad'] . "</td>";
                echo "<td class='este_td_cotizacion'>" . $datos_table['codigo'] . "</td>";
                echo "<td class='este_td_cotizacion'>" . $datos_table['nombre'] . "</td>";
                echo "<td class='este_td_cotizacion'>$ " . $datos_table['precio'] . "</td>";
                echo "<td class='este_td_cotizacion'>$ " . $subtotal . "</td>";
                $total += $subtotal;
                echo "<td class='este_td_cotizacion'>
                        <input type='button' name='delbutton' id='delbutton' value='Borrar' onclick=borrar_items_cotizacion('" . $id_insumo . "'); class='delete-btn'>
                    </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
        <thead>
            <tr>
                <th class="este_th_cotizacion" colspan="6">Hemoderivados y Exámenes seleccionados</th>
            </tr>
            <tr>
                <th class="este_td2_cotizacion">Cant</th>
                <th class="este_td2_cotizacion">Código</th>
                <th class="este_td2_cotizacion">Nombre</th>
                <th class="este_td2_cotizacion">Precio</th>
                <th class="este_td2_cotizacion">Subtotal</th>
                <th class="este_td2_cotizacion">Accion</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total1 = 0;
            $prueba1 = mysqli_query($conx, "select * from cotizar_insumos where login = '$usuarioconectado' and id_cotizar='0' 
                and identificador_usuario = '$id_cotizar2' and tipo in ('examen','equipo','servicio')");
            while ($datos_table1 = mysqli_fetch_array($prueba1)) {

                echo "<tr>";

                $precio1 = $datos_table1['precio'];

                $cantidad1 = $datos_table1['cantidad'];

                $id_insumo1 = $datos_table1['id'];

                $subtotal1 = $precio1 * $cantidad1;



                echo "<td class='este_td_cotizacion'>" . $datos_table1['cantidad'] . "</td>";

                echo "<td class='este_td_cotizacion'>" . $datos_table1['codigo'] . "</td>";

                echo "<td class='este_td_cotizacion'>" . $datos_table1['nombre'] . "</td>";

                echo "<td class='este_td_cotizacion'>$ " . $datos_table1['precio'] . "</td>";

                echo "<td class='este_td_cotizacion'>$ " . $subtotal1 . "</td>";



                $total1 += $subtotal1;



                echo "<td class='este_td_cotizacion'><input type='button' name='delbutton' id='delbutton' value='Borrar' onclick=borrar_items_cotizacion('" . $id_insumo1 . "'); class='delete-btn'></td>";



                echo "</form>";

                echo "</tr>";
            }
            $total_final = $total + $total1;
            echo "<td colspan='5'>Total</td>";
            echo "<td>$ $total_final</td>";
            ?>
        </tbody>
    </table>
</div>