<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../models/cotizar_procedimiento/mCotizacion.php");



    $obj = new Cotizacion();



    $total = 0;

    $resultado1 = $obj->ObtenerInsumosIDCero($conx);

    while ($datos_table = $resultado1->fetch_array()) { 

        $precio = $datos_table['precio'];

        $cantidad = $datos_table['cantidad'];

        $id_insumo = $datos_table['id'];

        $subtotal = $precio * $cantidad;



        $total += $subtotal;

    }



    echo "<div id='div_cal2' align='center'>US$ $total</div>";

?>