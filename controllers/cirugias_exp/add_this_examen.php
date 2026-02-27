<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../models/cirugias_exp/mCirugiasExp.php");



    $obj = new CirugiasExp();



    $codigo = trim($_POST['codigo']);

    $tipo = trim($_POST['tipo']);

    $cantidaddd_exp = trim($_POST['cantidaddd_exp']);



    if(array_key_exists('codigo',$_POST) || array_key_exists('tipo', $_POST) || array_key_exists('cantidaddd_exp', $_POST)){
        if($tipo == "examen"){

            $resultado3 = $obj->ObtenerExamen($conx, $codigo);
    
            while($data3 = $resultado3->fetch_array()){
    
                $nombre = $data3['nombre'];
    
                $itemid = $data3['id'];
    
                $precio = $data3['precio'];
    
            } // del while
    
        }
    
    
    
        $insenticketact = "INSERT INTO necesidades_cirugia (codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) VALUES ('$codigo','$nombre','$itemid','$precio','$cantidaddd_exp','$tipo','0')";
    
        $insenticketact2 = mysqli_query($conx, $insenticketact);
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>