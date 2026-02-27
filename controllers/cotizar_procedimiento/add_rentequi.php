<?php
    require_once("../../models/conexion-latin1.php");
    require_once("../../models/cotizar_procedimiento/mCotizacion.php");
    $obj = new Cotizacion();

    if(array_key_exists('codigo', $_POST) && array_key_exists('tipo', $_POST)){
        $codigo = trim($_POST['codigo']);
        $tipo = trim($_POST['tipo']);
        $cantidadd = trim($_POST['cantidadd']);
        $id_cotizacion = trim($_POST['id_cotizacion']);

        if($tipo == "equipo"){
            $resultado1 = $obj->ObtenerEquiposModCoti($conx, $codigo);
            while($data = $resultado1->fetch_array()){
                $nombre = $data['nombre'];
                $itemid = $data['id'];
                $precio = $data['precio'];
            }
        }else{
            if($tipo == "servicio"){
                $resultado2 = $obj->ObtenerServiciosModCoti($conx, $codigo);
                while($data = $resultado2->fetch_array()){
                    $nombre = $data['nombre'];
                    $itemid = $data['id'];
                    $precio = $data['precio'];
                }
            }else{
                if($tipo == "examen"){
                    $resultado3 = $obj->ObtenerExamenesModCoti($conx, $codigo);
                    while($data = $resultado3->fetch_array()){
                        $nombre = $data['nombre'];
                        $itemid = $data['id'];
                        $precio = $data['precio'];
                    }
                }
            }
        }

        $obj->IngresarMedsInsCotizacion($conx, $codigo, $nombre, $itemid, $precio, $cantidadd, $tipo, $id_cotizacion);
    }
?>