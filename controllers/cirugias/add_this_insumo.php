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

    require_once(__DIR__."/../../models/cirugias/mCirugias.php");



    $obj = new Cirugias();



    $codigo = trim($_POST['codigo']);

    $tipo = trim($_POST['tipo']);

    $cantidad = trim($_POST['cantidad']);



    if($tipo == "medicamento"){

        $resultado1 = $obj->ObtenerMedicamento($conx, $codigo);

        while($data = $resultado1->fetch_array()){

            $nombre = $data['nombre'];

            $itemid = $data['id'];

            $precio = $data['precio'];

            $existencia = $data['cantidad'];

        } // del while

    }else{

        if($tipo == "insumo"){

            $resultado2 = $obj->ObtenerInsumo($conx, $codigo);

            while($data = $resultado2->fetch_array()){

                $nombre = $data['nombre'];

                $itemid = $data['id'];

                $precio = $data['precio'];

                $existencia = $data['cantidad'];

            } // del while

        }else {

            $resultado3 = $obj->ObtenerAlimento($conx, $codigo);

            while($data = $resultado3->fetch_array()){

                $nombre = $data['nombre'];

                $itemid = $data['id'];

                $precio = $data['precio'];

                $existencia = $data['cantidad'];

            } // del while

        }

    }



    $insenticketact = "INSERT INTO necesidades_cirugia (codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) VALUES ('$codigo','$nombre','$itemid','$precio','$cantidad','$tipo','0')";

    $insenticketact2 = mysqli_query($conx, $insenticketact);

?>