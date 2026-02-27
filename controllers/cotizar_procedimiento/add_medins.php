<?php
    require_once("../../models/conexion-latin1.php");
    require_once("../../models/cotizar_procedimiento/mCotizacion.php");
    $obj = new Cotizacion();

    if(array_key_exists('codigo', $_POST) && array_key_exists('tipo', $_POST)){
        $codigo = trim($_POST['codigo']);
        $tipo = trim($_POST['tipo']);
        $cantidad = trim($_POST['cantidad']);
        $id_cotizacion = trim($_POST['id_cotizacion']);

        if($tipo == "medicamento"){
            $resultado1 = $obj->ObtenerMedicamentosModCoti($conx, $codigo);
            while($data = $resultado1->fetch_array()){
                $nombre = $data['nombre'];
                $itemid = $data['id'];
                $precio = $data['precio'];
                $existencia = $data['cantidad'];
            }
        }else{
            if($tipo == "insumo"){
                $resultado2 = $obj->ObtenerInsumosModCoti($conx, $codigo);
                while($data = $resultado2->fetch_array()){
                    $nombre = $data['nombre'];
                    $itemid = $data['id'];
                    $precio = $data['precio'];
                    $existencia = $data['cantidad'];
                }
            }
        }

        $obj->IngresarMedsInsCotizacion($conx, $codigo, $nombre, $itemid, $precio, $cantidad, $tipo, $id_cotizacion);
    }
?>