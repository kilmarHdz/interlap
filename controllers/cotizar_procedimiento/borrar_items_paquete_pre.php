<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(array_key_exists('itemid', $_POST)){

        $itemid = trim($_POST['itemid']);



        mysqli_query($conx,"delete from med_ins_preestablecidos where id='$itemid'");

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>