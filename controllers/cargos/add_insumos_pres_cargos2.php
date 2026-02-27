<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");

    if(array_key_exists('codigo', $_POST) && array_key_exists('tipo', $_POST)){
        $codigo = trim($_POST['codigo']);
        $tipo = trim($_POST['tipo']);
        $cuenta = trim($_POST['cuenta']);
        $cantidad = trim($_POST['cantidad']);
        $id_area = trim($_POST['id_area']);
        $id_item = trim($_POST['id_item']);
        $user = trim($_POST['user']);

        if($tipo == "insumo"){
            $tipo_item = "insumo_pres";

            //----------------------------------Restar la cantidad a agregar en cuenta del area del insumo--------------------------------------------------------------
            $datos2 = mysqli_query($conx, "SELECT a.id, a.cantidad, b.area FROM productos_x_area AS a INNER JOIN areas_insumos_inv AS b ON a.id_area = b.id WHERE a.id_insumo_dep = '$id_item' AND a.id_area = '$id_area'");

            while($data2 = mysqli_fetch_array($datos2)){
                $itemid2 = $data2['id'];
                $existencia2 = $data2['cantidad'];
                $nombre_area = $data2['area'];

                $nuevacantidad2 = ((double)$existencia2 - (double)$cantidad);

                mysqli_query($conx,"UPDATE productos_x_area SET cantidad = '$nuevacantidad2' WHERE id = '$itemid2'");
            } // del while
            //-----------------------------------------------------------------------------------------------------------------------------------------------------------

            //----------------------------------Restar la cantidad a agregar en cuenta del total del insumo--------------------------------------------------------------
            $datos = mysqli_query($conx,"SELECT id, nombre, precio, cantidad FROM productos WHERE codigo = '$codigo'");

            while($data = mysqli_fetch_array($datos)){
                $nombre = $data['nombre'];
                $itemid = $data['id'];
                $precio = $data['precio'];
                $existencia = $data['cantidad'];

                $nuevacantidad = ((double)$existencia - (double)$cantidad);

                mysqli_query($conx,"UPDATE productos SET cantidad = '$nuevacantidad' WHERE codigo = '$codigo'");
            } // del while
            //-----------------------------------------------------------------------------------------------------------------------------------------------------------
        }else{
            if($tipo == "medicamento"){
                $tipo_item = "medicamento_pres";

                //----------------------------------Restar la cantidad a agregar en cuenta del area del medicamento----------------------------------------------------------
                $datos2 = mysqli_query($conx, "SELECT a.id, a.cantidad, b.area FROM medicamentos_x_area AS a INNER JOIN areas_insumos_inv AS b ON a.id_area = b.id WHERE a.id_medicamento_dep = '$id_item' AND a.id_area = '$id_area'");

                while($data2 = mysqli_fetch_array($datos2)){
                    $itemid2 = $data2['id'];
                    $existencia2 = $data2['cantidad'];
                    $nombre_area = $data2['area'];

                    $nuevacantidad2 = ((double)$existencia2 - (double)$cantidad);

                    mysqli_query($conx,"UPDATE medicamentos_x_area SET cantidad = '$nuevacantidad2' WHERE id = '$itemid2'");
                } // del while
                //-----------------------------------------------------------------------------------------------------------------------------------------------------------

                //----------------------------------Restar la cantidad a agregar en cuenta del total del medicamento---------------------------------------------------------
                $datos = mysqli_query($conx,"select nombre,nombre_comercial,concentracion,id,precio,cantidad from medicamentos where codigo='$codigo'");

                while($data = mysqli_fetch_array($datos)){
                    $nombre_generico = $data['nombre'];
                    $nombre_comercial = $data['nombre_comercial'];
                    $concentracion = $data['concentracion'];
                    $itemid = $data['id'];
                    $precio = $data['precio'];
                    $existencia = $data['cantidad'];
                } // del while

                $nombre = $nombre_comercial." ".$nombre_generico." ".$concentracion;

                $nuevacantidad = $existencia - $cantidad;

                mysqli_query($conx,"update medicamentos set cantidad='$nuevacantidad' where codigo='$codigo'");
                //-----------------------------------------------------------------------------------------------------------------------------------------------------------
            }
        }

        date_default_timezone_set('America/El_Salvador');

        $fecha = date("Y-m-d");
        $hora = date("H:i");

        $nombre = ($nombre);

        $insenticketact = "INSERT INTO cargos2 (cuenta, codigo, tipo, id_area, nombre_area, nombre, itemid, precio, fecha, hora, usuario, cantidad) VALUES ('$cuenta','$codigo','$tipo_item', '$id_area', '$nombre_area','$nombre','$itemid','$precio','$fecha','$hora','$user','$cantidad')";
        $insenticketact2 = mysqli_query($conx,$insenticketact);
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>