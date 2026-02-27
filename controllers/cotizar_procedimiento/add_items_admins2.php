<?php
    session_start();
    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(array_key_exists('codigo', $_POST) && array_key_exists('tipo', $_POST)){

        $codigo = trim($_POST['codigo']);

        $tipo = trim($_POST['tipo']);

        $cantidadd = trim($_POST['cantidadd']);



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
        $usuarioconectado = $_SESSION['vsUser'];
        if(!isset($_SESSION['id_cotizar'])){
            $_SESSION['id_cotizar'] = time().rand(1000, 9999);
        }
        $id_cotizar2 = $_SESSION['id_cotizar'];
        $insenticketact = "INSERT INTO cotizar_insumos (codigo, nombre, itemid, precio, cantidad, tipo, id_cotizar, login, identificador_usuario) 
        VALUES ('$codigo','$nombre','$itemid','$precio','$cantidadd','$tipo','0','$usuarioconectado','$id_cotizar2')";

        $insenticketact2 = mysqli_query($conx,$insenticketact);

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>