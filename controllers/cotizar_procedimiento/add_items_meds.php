<?php
    require_once(__DIR__ . "/../../models/conexion-latin1.php");

    if (array_key_exists('codigo', $_POST) && array_key_exists('tipo', $_POST)) {
        $codigo = trim($_POST['codigo']);
        $tipo = trim($_POST['tipo']);
        $cantidad = trim($_POST['cantidad']);

        if ($tipo == "medicamento") {
            $datos = mysqli_query($conx, "select nombre,nombre_comercial,concentracion,id,precio,cantidad from medicamentos where codigo='$codigo'");

            while ($data = mysqli_fetch_array($datos)) {
                $nom = $data['nombre'];
                $nombre_comercial = $data['nombre_comercial'];
                $concentracion = $data['concentracion'];
                $itemid = $data['id'];
                $precio = $data['precio'];
                $existencia = $data['cantidad'];
            }

            $nombre = $nombre_comercial." ".$nom." ".$concentracion;
        } else {
            if ($tipo == "insumo") {
                $datos = mysqli_query($conx, "select nombre,id,precio,cantidad from productos where codigo='$codigo'");

                while ($data = mysqli_fetch_array($datos)) {
                    $nombre = $data['nombre'];
                    $itemid = $data['id'];
                    $precio = $data['precio'];
                    $existencia = $data['cantidad'];
                }
            }
        }

        session_start();
        $usuarioconectado = $_SESSION['vsUser'];

        if (!isset($_SESSION['id_cotizar'])) {
            $_SESSION['id_cotizar'] = time() . rand(1000, 9999);
        }

        $id_cotizar2 = $_SESSION['id_cotizar'];

        $insenticketact = "INSERT INTO cotizar_insumos (codigo, nombre, itemid, precio, cantidad, tipo, id_cotizar, login, identificador_usuario) 
        VALUES ('$codigo','$nombre','$itemid','$precio','$cantidad','$tipo','0', '$usuarioconectado', '$id_cotizar2')";
        $insenticketact2 = mysqli_query($conx, $insenticketact);
    } else {
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>