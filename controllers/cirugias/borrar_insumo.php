<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    $itemid = trim($_POST['itemid']);
    
    if(array_key_exists('itemid', $_POST)){
        mysqli_query($conx,"DELETE FROM necesidades_cirugia WHERE id='$itemid'");
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>



