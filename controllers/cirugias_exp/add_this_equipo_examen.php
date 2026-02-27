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

    require_once(__DIR__."/../../models/cirugias_exp/mCirugiasExp.php");



    $obj = new CirugiasExp();



    $codigo = trim($_POST['codigo']);

    $tipo = trim($_POST['tipo']);

    $cantidadd_exp = trim($_POST['cantidadd_exp']);



    if($tipo == "equipo"){

        $resultado1 = $obj->ObtenerEquipos($conx, $codigo);

        while($data1 = $resultado1->fetch_array()){

            $nombre = $data1['nombre'];

            $itemid = $data1['id'];

            $precio = $data1['precio'];

        } // del while

    }else{

        if($tipo == "servicio"){

            $resultado2 = $obj->ObtenerServicio($conx, $codigo);

            while($data2 = $resultado2->fetch_array()){

                $nombre = $data2['nombre'];

                $itemid = $data2['id'];

                $precio = $data2['precio'];

            } // del while

        }else{

            if($tipo == "examen"){

                $resultado3 = $obj->ObtenerExamen($conx, $codigo);

                while($data3 = $resultado3->fetch_array()){

                    $nombre = $data3['nombre'];

                    $itemid = $data3['id'];

                    $precio = $data3['precio'];

                } // del while

            }

        }

    }



    $insenticketact = "INSERT INTO necesidades_cirugia (codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) VALUES ('$codigo','$nombre','$itemid','$precio','$cantidadd_exp','$tipo','0')";

    $insenticketact2 = mysqli_query($conx, $insenticketact);

?>