<?php
    require_once("../../models/conexion-latin1.php");
    require_once("../../models/cotizar_procedimiento/mCotizacion.php");
    $obj = new Cotizacion();
    $id = $_POST['id'];

    $total = 0;
    $resultado1 = $obj->ObtenerInsumos($conx, $id);
    while ($datos_table = $resultado1->fetch_array()) { 
        $precio = $datos_table['precio'];
        $cantidad = $datos_table['cantidad'];
        $id_insumo = $datos_table['id'];
        $subtotal = $precio * $cantidad;

        $total += $subtotal;
    }

    echo "<div id='div_cal2' align='center'>US$ $total</div>";
?>