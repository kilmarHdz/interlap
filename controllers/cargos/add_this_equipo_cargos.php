
<?php
    // session_start();
    // if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    //     // header("Location: index.php?acc=vlogin");
    //     echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    //     exit;
    // }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(array_key_exists('codigo', $_POST) && array_key_exists('tipo', $_POST)){

        $codigo = trim($_POST['codigo']);

        $tipo = trim($_POST['tipo']);

        $cuenta = trim($_POST['cuenta']);

        $cantidadd = trim($_POST['cantidadd']);

        $user = trim($_POST['user']);



        if($tipo == "equipo"){

            $datos = mysqli_query($conx,"select nombre,id,precio from equipos where codigo='$codigo'");

            while($data = mysqli_fetch_array($datos)){

                $nombre = $data['nombre'];

                $itemid = $data['id'];

                $precio = $data['precio'];

            } // del while

        }else{

            if($tipo == "servicio"){

                $datos = mysqli_query($conx,"select nombre,id,precio from servicios where codigo='$codigo'");

                while($data = mysqli_fetch_array($datos)){

                    $nombre = $data['nombre'];

                    $itemid = $data['id'];

                    $precio = $data['precio'];

                } // del while

            }else{

                if($tipo == "examen"){

                    $datos = mysqli_query($conx,"select nombre,id,precio from examenes where codigo='$codigo'");

                    while($data = mysqli_fetch_array($datos)){

                        $nombre = $data['nombre'];

                        $itemid = $data['id'];

                        $precio = $data['precio'];

                    } // del while

                }

            }

        }





        date_default_timezone_set('America/El_Salvador');

        $fecha = date("Y-m-d");

        $hora = date("H:i");



        $nombre = ($nombre);



        $insenticketact = "insert into cargos2 (cuenta,codigo,tipo,nombre,itemid,precio,fecha,hora,usuario,cantidad) values ('$cuenta','$codigo','$tipo','$nombre','$itemid','$precio','$fecha','$hora','$user','$cantidadd')";

        $insenticketact2 = mysqli_query($conx,$insenticketact);

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>