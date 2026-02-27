<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    if(array_key_exists('id', $_POST)){

        $id = trim($_POST['id']);

        $id = (int)($id);



        $id = ($id);



        $verrap = mysqli_query($conx,"select detalle from recetasrapidas where id='$id'");

        $eldetalle = unresmas($verrap,0);



        echo $eldetalle;



        exit();

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>

