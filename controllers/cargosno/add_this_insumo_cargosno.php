<?php
    session_start();
    require_once(__DIR__."/../../models/conexion-latin1.php");
    require(__DIR__."/../../models/cargosno/mCargosNo.php");
    $obj = new CargosNo();

    $usuario = $_SESSION['vsUser'];
    date_default_timezone_set('America/El_Salvador');
    $fecha = date("Y-m-d");
    $hora = date("H:i");

    if(array_key_exists('codigo', $_POST) && array_key_exists('tipo', $_POST)){
        $codigo = trim($_POST['codigo']);
        $tipo = trim($_POST['tipo']);
        $cuenta = trim($_POST['cuenta']);
        $cantidad = trim($_POST['cantidad']);
        $user = trim($_POST['user']);

        if($tipo == "medicamento"){
            $resultado1 = $obj->ObtenerMedicamentoCOD($conx, $codigo);
            while($data = $resultado1->fetch_array()){
                $nombre_generico = $data['nombre'];
                $nombre_comercial = $data['nombre_comercial'];
                $concentracion = $data['concentracion'];
                $itemid = $data['id'];
                $precio = $data['precio'];
                $existencia = $data['cantidad'];
            } // del while

            $nombre = $nombre_comercial." ".$nombre_generico." ".$concentracion;

            $nuevacantidad = $existencia - $cantidad;

            //Actualizar la cantidad del medicamento en el inventario
            $obj->UpdateCantidadMedicamentoCOD($conx, $nuevacantidad, $codigo);

            //Realizar el insert del medicamento en los item de la cuenta
            $ultimo_registro_item = $obj->InsertItemCargosMedsIns($conx, $cuenta, $codigo, $tipo, $nombre, $itemid, $precio, $fecha, $hora, $user, $cantidad);

            //Descargar de los lotes del medicamento la cantidad a cargar en la cuenta
            $resultado2 = $obj->descargarUnidadesMedicamento($conx, $itemid, $cantidad);

            if (is_array($resultado2)) {
                $lotes_modificados = $resultado2['lotes_modificados'];
                
                foreach ($lotes_modificados as $lote_descargado) {
                    $id_lote = $lote_descargado['id_lote'];
                    $cantidad_tomada = $lote_descargado['tomado'];
                    $cantidad_restante = $lote_descargado['quedan'];
                    
                    $obj->GuardarRegistroLotesCuenta($conx, $ultimo_registro_item, $cuenta, $id_lote, $itemid, $codigo, $cantidad_tomada, $tipo, $usuario);
                }
                
                echo $resultado2['mensaje']; 
            } else {
                echo "Fallo en la descarga: " . $resultado2;
            }
        } else {
            if($tipo == "insumo"){
                $resultado1 = $obj->ObtenerInsumoCOD($conx, $codigo);
                while($data = $resultado1->fetch_array()){
                    $nombre = $data['nombre'];
                    $itemid = $data['id'];
                    $precio = $data['precio'];
                    $existencia = $data['cantidad'];
                } // del while

                $nuevacantidad = $existencia - $cantidad;

                //Actualizar la cantidad del insumo en el inventario
                $obj->UpdateCantidadInsumoCOD($conx, $nuevacantidad, $codigo);

                //Realizar el insert del insumo en los item de la cuenta
                $ultimo_registro_item = $obj->InsertItemCargosMedsIns($conx, $cuenta, $codigo, $tipo, $nombre, $itemid, $precio, $fecha, $hora, $user, $cantidad);

                //Descargar de los lotes del medicamento la cantidad a cargar en la cuenta
                $resultado2 = $obj->descargarUnidadesInsumo($conx, $itemid, $cantidad);

                if (is_array($resultado2)) {
                    $lotes_modificados = $resultado2['lotes_modificados'];
                    
                    foreach ($lotes_modificados as $lote_descargado) {
                        $id_lote = $lote_descargado['id_lote'];
                        $cantidad_tomada = $lote_descargado['tomado'];
                        $cantidad_restante = $lote_descargado['quedan'];
                        
                        $obj->GuardarRegistroLotesCuenta($conx, $ultimo_registro_item, $cuenta, $id_lote, $itemid, $codigo, $cantidad_tomada, $tipo, $usuario);
                    }
                    
                    echo $resultado2['mensaje'];  
                } else {
                    echo "Fallo en la descarga: " . $resultado2;
                }
            } else {
                if($tipo == "alimento"){
                    $resultado1 = $obj->ObtenerAlimentoCOD($conx, $codigo);
                    while($data = $resultado1->fetch_array()){
                        $nombre = $data['nombre'];
                        $itemid = $data['id'];
                        $precio = $data['precio'];
                        $existencia = $data['cantidad'];
                    } // del while

                    $nuevacantidad = $existencia - $cantidad;

                    $obj->UpdateCantidadAlimentoCOD($conx, $nuevacantidad, $codigo);

                    //Realizar el insert del alimento en los item de la cuenta
                    $obj->InsertItemCargos($conx, $cuenta, $codigo, $tipo, $nombre, $itemid, $precio, $fecha, $hora, $user, $cantidad);
                }
            }
        }
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>