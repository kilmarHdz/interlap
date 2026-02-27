<link rel="stylesheet" type="text/css" href="../../interlap/sistema/assets/css/cotizar_procedimiento/mod_cotizacion.css" />

<?php
session_start();
require_once("../../models/conexion-latin1.php");
require_once("../../models/cotizar_procedimiento/mCotizacion.php");
$obj = new Cotizacion();

$rol = $_SESSION['vsRol'];
$id = $_POST['id'];
echo "<div class='scroll'>";
echo "<table class='crud'>";
echo "<tr>";
echo "<th colspan='6'>";
echo  "<label>Antibióticos, Medicamentos o insumos especiales seleccionados</label>";
echo "</th>";
echo "</tr>";
echo "<tr>";
echo "<td>Cant</td>";
echo "<td>Código</td>";
echo "<td>Nombre</td>";

if ($rol == 1 || $rol == 2) {
    echo "<td>Precio</td>";
    echo "<td>Subtotal</td>";
}
echo "<td></td>";
echo "</tr>";

$total = 0;
$resultado1 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $id);

while ($datos_table = $resultado1->fetch_array()) {
    echo "<form name='formdel' style='margin:0;'>";
    echo "<tr>";
    $precio = $datos_table['precio'];
    $cantidad = $datos_table['cantidad'];
    $id_insumo = $datos_table['id'];
    $subtotal = $precio * $cantidad;

    echo "<td>" . $datos_table['cantidad'] . "</td>";
    echo "<td>" . $datos_table['codigo'] . "</td>";
    echo "<td>" . $datos_table['nombre'] . "</td>";

    if ($rol == 1 || $rol == 2) {
        echo "<td>$ " . $datos_table['precio'] . "</td>";
        echo "<td>$ " . $subtotal . "</td>";
    }
    $total += $subtotal;

    echo "<td><input type='button' name='delbutton' id='delbutton' value='Borrar' class='delete-btn' onclick=borrar_mod_cotizacion('" . $id_insumo . "');></td>";
    echo "</tr>";
}

echo "<tr>";
echo "<th colspan='6'>";
echo  "<label>Hemoderivados y Exámenes seleccionados</label>";
echo "</th>";
echo "</tr>";
echo "<tr>";
echo "<td>Cant</td>";
echo "<td>Código</td>";
echo "<td>Nombre</td>";

if ($rol == 1 || $rol == 2) {
    echo "<td>Precio</td>";
    echo "<td>Subtotal</td>";
}
echo "<td></td>";
echo "</tr>";

$total1 = 0;
$resultado2 = $obj->ObtenerExamenesEquipoServicioCotizacion($conx, $id);
while ($datos_table1 = $resultado2->fetch_array()) {
    echo "<tr>";
    $precio1 = $datos_table1['precio'];
    $cantidad1 = $datos_table1['cantidad'];
    $id_insumo1 = $datos_table1['id'];
    $subtotal1 = $precio1 * $cantidad1;

    echo "<td>" . $datos_table1['cantidad'] . "</td>";
    echo "<td>" . $datos_table1['codigo'] . "</td>";
    echo "<td>" . $datos_table1['nombre'] . "</td>";

    if ($rol == 1 || $rol == 2) {
        echo "<td>$ " . $datos_table1['precio'] . "</td>";
        echo "<td>$ " . $subtotal1 . "</td>";
    }
    $total1 += $subtotal1;

    echo "<td><input type='button' name='delbutton' id='delbutton' value='Borrar' class='delete-btn' onclick=borrar_mod_cotizacion('" . $id_insumo1 . "');></td>";
    echo "</tr>";
    echo "</form>";
}

$total_final = $total + $total1;

echo "<tr>";
echo "<td></td>";
echo "<td></td>";
if ($rol == 1 || $rol == 2) {
    echo "<td></td>";
    echo "<td>Total:</td>";
    echo "<td>$ $total_final</td>";
}
echo "</tr>";
echo "</table>";
echo "</div>";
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
        text-align: left;
        border: 1px solid #e0e0e0;
        font-weight: bold;
    }

    .crud td {
        padding: 10px 8px;
        text-align: left;
        border: 1px solid #e0e0e0;
        background-color: white;
    }
</style>