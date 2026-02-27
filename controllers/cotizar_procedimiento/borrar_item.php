<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(array_key_exists('itemid', $_POST)){

        $itemid = trim($_POST['itemid']);



        mysqli_query($conx,"DELETE FROM cotizar_insumos WHERE id = '$itemid'");

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>