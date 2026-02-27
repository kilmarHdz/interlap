<?php
    require_once("../../models/conexion-latin1.php");
    require_once("../../models/cotizar_procedimiento/mCotizacion.php");
    $obj = new Cotizacion();

    if(array_key_exists('itemid', $_POST)){
        $itemid = trim($_POST['itemid']);

        $obj->EliminarItemModCotizacion($conx, $itemid);

        echo "1";
    }
?>