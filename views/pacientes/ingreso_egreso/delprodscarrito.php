<?php
    if(array_key_exists('itemid', $_POST)){
        require_once(__DIR__ . '/../../../models/conexion-latin1.php');

        $itemid = trim($_POST['itemid']);

        $borrardecarrito = "DELETE FROM hono_medicos_ingresoegreso WHERE id = '$itemid'";
        $borrardecarrito2 = mysqli_query($conx,$borrardecarrito);

        exit();
    }
?>