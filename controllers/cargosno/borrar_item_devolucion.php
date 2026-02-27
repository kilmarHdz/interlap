<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");
    require_once(__DIR__."/../../controllers/functions.php");

    if(array_key_exists('itemid', $_POST)){
        $itemid = trim($_POST['itemid']);

        $info = mysqli_query($conx,"select itemid,codigo,cantidad,tipo,id_area from devolucionesno where id='$itemid'");
        while($data = mysqli_fetch_array($info)){
            $productoid = $data['itemid'];
            $productocod = $data['codigo'];
            $estacantidad = $data['cantidad'];
            $estetipo = $data['tipo'];
            $esteidarea = $data['id_area'];
        }

        if($estetipo == 'medicamento'){
            $existencia = unresultado($conx,"cantidad","from medicamentos where id='$productoid' and codigo='$productocod'"); 

            $nuevaexistencia = $existencia - $estacantidad;
            $actualizarexistencia = mysqli_query($conx,"update medicamentos set cantidad='$nuevaexistencia' where id='$productoid' and codigo='$productocod'");

            //Obtener los registros de devolución de lotes por el medicamento
            $registros_lotes = [];
            $query2 = mysqli_query($conx, "SELECT * FROM dev_reg_carga_lotes_cuenta2 WHERE id_devolucion = '$itemid'");

            if ($query2) {
                while ($data2 = mysqli_fetch_array($query2)) {
                    $registro_actual = [
                        'id_dev_reg' => $data2['id'],
                        'id_cuenta' => $data2['id_cuenta'],
                        'id_item_cuenta' => $data2['id_item_cuenta'],
                        'id_reg_carga_lotes_cuenta' => $data2['id_reg_carga_lotes_cuenta'],
                        'id_reg_lote' => $data2['id_reg_lote'],
                        'id_item'     => $data2['id_item'],
                        'codigo_item' => $data2['codigo_item'],
                        'cantidad'    => $data2['cantidad'],
                        'tipo'        => $data2['tipo'],
                        'agregado_por'    => $data2['agregado_por']
                    ];
                    
                    $registros_lotes[] = $registro_actual;
                }

                mysqli_free_result($query2);
            }else{
                // Manejo de error si la consulta falla
                echo "Error en la consulta: " . mysqli_error($conx);
            }

            //SELECT para verificar si el registro original existe
            $query_select = "SELECT id FROM reg_carga_lotes_cuenta2 WHERE id = ?";
            $stmt_select = $conx->prepare($query_select);

            //UPDATE para sumar la cantidad
            $query_update = "UPDATE reg_carga_lotes_cuenta2 SET cantidad = cantidad + ? WHERE id = ?";
            $stmt_update = $conx->prepare($query_update);

            //INSERT para crear un nuevo registro (si el original fue eliminado debido a que se devolvio la totalidad de su cantidad de contenido)
            $query_insert = "INSERT INTO reg_carga_lotes_cuenta2 (id_cuenta, id_item_cuenta, id_reg_lote, id_item, codigo_item, cantidad, tipo, agregado_por) VALUES(?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_insert = $conx->prepare($query_insert);

            //UPDATE para restar las cantidades de su respectivo lote
            $query_update2 = "UPDATE medicamentos_lotes SET cantidad = cantidad - ? WHERE id = ?";
            $stmt_update2 = $conx->prepare($query_update2);

            //DELETE para eliminar el registro de devolución
            $query_delete_dev = "DELETE FROM dev_reg_carga_lotes_cuenta2 WHERE id = ?";
            $stmt_delete_dev = $conx->prepare($query_delete_dev);

            // Manejo de errores de preparación (simplificado)
            if (!$stmt_select || !$stmt_update || !$stmt_update2 || !$stmt_insert || !$stmt_delete_dev) {
                die("Error al preparar consultas: " . $conx->error);
            }

            //INICIO DE LA TRANSACCIÓN
            $conx->begin_transaction();

            try {
                foreach ($registros_lotes as $registro) {
                    $id_reg_destino = $registro['id_reg_carga_lotes_cuenta'];
                    $cantidad_devolver = $registro['cantidad'];
                    $id_lote = $registro['id_reg_lote'];
                    
                    //Buscar si el registro existe en la tabla de destino
                    $stmt_select->bind_param('i', $id_reg_destino);
                    $stmt_select->execute();
                    $resultado_select = $stmt_select->get_result();
                    
                    $stmt_select->reset();
                    
                    if ($resultado_select->num_rows > 0) {
                        //EL REGISTRO EXISTE: Ejecutar UPDATE
                        $stmt_update->bind_param('ii', $cantidad_devolver, $id_reg_destino);
                        if (!$stmt_update->execute()) {
                            throw new Exception("Fallo UPDATE en ID {$id_reg_destino}");
                        }
                        $stmt_update->reset();

                        $stmt_update2->bind_param('ii', $cantidad_devolver, $id_lote);
                        if (!$stmt_update2->execute()) {
                            throw new Exception("Fallo UPDATE en ID {$id_lote}");
                        }
                        $stmt_update2->reset();
                        
                    } else {
                        //EL REGISTRO NO EXISTE: Ejecutar INSERT
                        $stmt_insert->bind_param('iiiiisss', 
                            $registro['id_cuenta'],
                            $registro['id_item_cuenta'],
                            $registro['id_reg_lote'],
                            $registro['id_item'],
                            $registro['codigo_item'],
                            $registro['cantidad'],
                            $registro['tipo'],
                            $registro['agregado_por']
                        );
                        
                        if (!$stmt_insert->execute()) {
                            throw new Exception("Fallo INSERT nuevo registro");
                        }
                        $stmt_insert->reset();

                        $stmt_update2->bind_param('ii', $cantidad_devolver, $id_lote);
                        if (!$stmt_update2->execute()) {
                            throw new Exception("Fallo UPDATE en ID {$id_lote}");
                        }
                        $stmt_update2->reset();
                    }
                    
                    //LIMPIEZA: Eliminar el registro de la tabla de devolución
                    $id_registro_devolucion = $registro['id_dev_reg'];
                    $stmt_delete_dev->bind_param('i', $id_registro_devolucion);

                    if (!$stmt_delete_dev->execute()) {
                        throw new Exception("Fallo DELETE de registro de devolución");
                    }
                    $stmt_delete_dev->reset();
                }
                
                // Si todo salió bien
                $conx->commit();
                echo "Proceso de reversión de registros completado con éxito.";

            } catch (Exception $e) {
                $conx->rollback();
                echo "Fallo crítico en la reversión: " . $e->getMessage();
            } finally {
                // Cierre de sentencias al final, sin importar el resultado
                if ($stmt_select) $stmt_select->close();
                if ($stmt_update) $stmt_update->close();
                if ($stmt_insert) $stmt_insert->close();
                if ($stmt_delete_dev) $stmt_delete_dev->close();
            }

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM devolucionesno WHERE id = '$itemid'");
        }

        if($estetipo == 'insumo'){
            $existencia = unresultado($conx,"cantidad","from productos where id='$productoid' and codigo='$productocod'"); 

            $nuevaexistencia = $existencia - $estacantidad;
            $actualizarexistencia = mysqli_query($conx,"update productos set cantidad='$nuevaexistencia' where id='$productoid' and codigo='$productocod'");

            //Obtener los registros de devolución de lotes por el insumo
            $registros_lotes = [];
            $query2 = mysqli_query($conx, "SELECT * FROM dev_reg_carga_lotes_cuenta2 WHERE id_devolucion = '$itemid'");

            if ($query2) {
                while ($data2 = mysqli_fetch_array($query2)) {
                    $registro_actual = [
                        'id_dev_reg' => $data2['id'],
                        'id_cuenta' => $data2['id_cuenta'],
                        'id_item_cuenta' => $data2['id_item_cuenta'],
                        'id_reg_carga_lotes_cuenta' => $data2['id_reg_carga_lotes_cuenta'],
                        'id_reg_lote' => $data2['id_reg_lote'],
                        'id_item'     => $data2['id_item'],
                        'codigo_item' => $data2['codigo_item'],
                        'cantidad'    => $data2['cantidad'],
                        'tipo'        => $data2['tipo'],
                        'agregado_por'    => $data2['agregado_por']
                    ];
                    
                    $registros_lotes[] = $registro_actual;
                }

                mysqli_free_result($query2);
            }else{
                // Manejo de error si la consulta falla
                echo "Error en la consulta: " . mysqli_error($conx);
            }

            //SELECT para verificar si el registro original existe
            $query_select = "SELECT id FROM reg_carga_lotes_cuenta2 WHERE id = ?";
            $stmt_select = $conx->prepare($query_select);

            //UPDATE para sumar la cantidad
            $query_update = "UPDATE reg_carga_lotes_cuenta2 SET cantidad = cantidad + ? WHERE id = ?";
            $stmt_update = $conx->prepare($query_update);

            //INSERT para crear un nuevo registro (si el original fue eliminado debido a que se devolvio la totalidad de su cantidad de contenido)
            $query_insert = "INSERT INTO reg_carga_lotes_cuenta2 (id_cuenta, id_item_cuenta, id_reg_lote, id_item, codigo_item, cantidad, tipo, agregado_por) VALUES(?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_insert = $conx->prepare($query_insert);

            //UPDATE para restar las cantidades de su respectivo lote
            $query_update2 = "UPDATE insumos_lotes SET cantidad = cantidad - ? WHERE id = ?";
            $stmt_update2 = $conx->prepare($query_update2);

            //DELETE para eliminar el registro de devolución
            $query_delete_dev = "DELETE FROM dev_reg_carga_lotes_cuenta2 WHERE id = ?";
            $stmt_delete_dev = $conx->prepare($query_delete_dev);

            // Manejo de errores de preparación (simplificado)
            if (!$stmt_select || !$stmt_update || !$stmt_update2 || !$stmt_insert || !$stmt_delete_dev) {
                die("Error al preparar consultas: " . $conx->error);
            }

            //INICIO DE LA TRANSACCIÓN
            $conx->begin_transaction();

            try {
                foreach ($registros_lotes as $registro) {
                    $id_reg_destino = $registro['id_reg_carga_lotes_cuenta'];
                    $cantidad_devolver = $registro['cantidad'];
                    $id_lote = $registro['id_reg_lote'];
                    
                    //Buscar si el registro existe en la tabla de destino
                    $stmt_select->bind_param('i', $id_reg_destino);
                    $stmt_select->execute();
                    $resultado_select = $stmt_select->get_result();
                    
                    $stmt_select->reset();
                    
                    if ($resultado_select->num_rows > 0) {
                        //EL REGISTRO EXISTE: Ejecutar UPDATE
                        $stmt_update->bind_param('ii', $cantidad_devolver, $id_reg_destino);
                        if (!$stmt_update->execute()) {
                            throw new Exception("Fallo UPDATE en ID {$id_reg_destino}");
                        }
                        $stmt_update->reset();

                        $stmt_update2->bind_param('ii', $cantidad_devolver, $id_lote);
                        if (!$stmt_update2->execute()) {
                            throw new Exception("Fallo UPDATE en ID {$id_lote}");
                        }
                        $stmt_update2->reset();
                        
                    } else {
                        //EL REGISTRO NO EXISTE: Ejecutar INSERT
                        $stmt_insert->bind_param('iiiiisss', 
                            $registro['id_cuenta'],
                            $registro['id_item_cuenta'],
                            $registro['id_reg_lote'],
                            $registro['id_item'],
                            $registro['codigo_item'],
                            $registro['cantidad'],
                            $registro['tipo'],
                            $registro['agregado_por']
                        );
                        
                        if (!$stmt_insert->execute()) {
                            throw new Exception("Fallo INSERT nuevo registro");
                        }
                        $stmt_insert->reset();

                        $stmt_update2->bind_param('ii', $cantidad_devolver, $id_lote);
                        if (!$stmt_update2->execute()) {
                            throw new Exception("Fallo UPDATE en ID {$id_lote}");
                        }
                        $stmt_update2->reset();
                    }
                    
                    //LIMPIEZA: Eliminar el registro de la tabla de devolución
                    $id_registro_devolucion = $registro['id_dev_reg'];
                    $stmt_delete_dev->bind_param('i', $id_registro_devolucion);

                    if (!$stmt_delete_dev->execute()) {
                        throw new Exception("Fallo DELETE de registro de devolución");
                    }
                    $stmt_delete_dev->reset();
                }
                
                // Si todo salió bien
                $conx->commit();
                echo "Proceso de reversión de registros completado con éxito.";

            } catch (Exception $e) {
                $conx->rollback();
                echo "Fallo crítico en la reversión: " . $e->getMessage();
            } finally {
                // Cierre de sentencias al final, sin importar el resultado
                if ($stmt_select) $stmt_select->close();
                if ($stmt_update) $stmt_update->close();
                if ($stmt_insert) $stmt_insert->close();
                if ($stmt_delete_dev) $stmt_delete_dev->close();
            }

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM devolucionesno WHERE id = '$itemid'");
        }

        if($estetipo == 'insumo_pres'){
            //-----------------------------------------------------------------------------------------------------------------
            $antigua2 = unresmas(mysqli_query($conx, "SELECT cantidad FROM productos_x_area WHERE id_insumo_dep = '$productoid' AND id_area = '$esteidarea'"), 0);

            $nuevacantidad2 = $antigua2 - $estacantidad;
            mysqli_query($conx, "UPDATE productos_x_area SET cantidad = '$nuevacantidad2' WHERE id_insumo_dep = '$productoid' AND id_area = '$esteidarea'");
            //-----------------------------------------------------------------------------------------------------------------sss

            $existencia = unresultado($conx,"cantidad","from productos where id='$productoid' and codigo='$productocod'"); 

            $nuevaexistencia = $existencia - $estacantidad;
            $actualizarexistencia = mysqli_query($conx,"update productos set cantidad='$nuevaexistencia' where id='$productoid' and codigo='$productocod'");

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM devolucionesno WHERE id = '$itemid'");
        }

        if($estetipo == 'medicamento_pres'){
            //-----------------------------------------------------------------------------------------------------------------
            $antigua2 = unresmas(mysqli_query($conx, "SELECT cantidad FROM medicamentos_x_area WHERE id_medicamento_dep = '$productoid' AND id_area = '$esteidarea'"), 0);

            $nuevacantidad2 = $antigua2 - $estacantidad;
            mysqli_query($conx, "UPDATE medicamentos_x_area SET cantidad = '$nuevacantidad2' WHERE id_medicamento_dep = '$productoid' AND id_area = '$esteidarea'");
            //-----------------------------------------------------------------------------------------------------------------

            $existencia = unresultado($conx,"cantidad","from medicamentos where id='$productoid' and codigo='$productocod'"); 

            $nuevaexistencia = $existencia - $estacantidad;
            $actualizarexistencia = mysqli_query($conx,"update medicamentos set cantidad='$nuevaexistencia' where id='$productoid' and codigo='$productocod'");

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM devolucionesno WHERE id = '$itemid'");
        }

        if($estetipo == 'alimento'){
            $existencia = unresultado($conx,"cantidad","from alimentos where id='$productoid' and codigo='$productocod'"); 
            
            $nuevaexistencia = $existencia - $estacantidad;
            $actualizarexistencia = mysqli_query($conx,"update alimentos set cantidad='$nuevaexistencia' where id='$productoid' and codigo='$productocod'");

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM devolucionesno WHERE id = '$itemid'");
        }

        if($estetipo == "equipo" || $estetipo == "servicio" || $estetipo == "examen"){
            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM devolucionesno WHERE id = '$itemid'");
        }
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>