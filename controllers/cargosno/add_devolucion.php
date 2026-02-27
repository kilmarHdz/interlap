<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");
    require_once(__DIR__."/../../controllers/functions.php");

    if(array_key_exists('productocod', $_POST) && array_key_exists('productotipo', $_POST)){
        $itemid = trim($_POST['productoid']);
        $codigo = trim($_POST['productocod']);
        $tipo = trim($_POST['productotipo']);
        $cuenta = trim($_POST['productocombo']);
        $cantidad = trim($_POST['productocantidad']);
        $costo = trim($_POST['productocosto']);
        $user = trim($_POST['user']);
        $id_area = trim($_POST['productoidarea']);
        $restante_por_devolver = $cantidad;

        date_default_timezone_set('America/El_Salvador');
        $fecha = date("Y-m-d");
        $hora = date("H:i");
        $usuario = $user;

        if($tipo == "medicamento"){
            $datos = mysqli_query($conx,"select nombre,nombre_comercial,concentracion,cantidad from medicamentos where codigo='$codigo'");

            while($data = mysqli_fetch_array($datos)){
                $nombre_generico = $data['nombre'];
                $nombre_comercial = $data['nombre_comercial'];
                $concentracion = $data['concentracion'];
                $existencia = $data['cantidad'];
            } // del while
            $nombre = $nombre_comercial." ".$nombre_generico." ".$concentracion;

            $nuevacantidad = $existencia + $cantidad;
            mysqli_query($conx,"update medicamentos set cantidad='$nuevacantidad' where codigo='$codigo'");

            $registros_lotes = [];
            $query2 = mysqli_query($conx, "SELECT a.id AS id_reg, a.id_cuenta, a.id_item_cuenta, a.id_reg_lote, a.id_item, a.codigo_item, a.cantidad, a.tipo, a.agregado_por, b.vencimiento FROM reg_carga_lotes_cuenta2 AS a INNER JOIN medicamentos_lotes AS b ON a.id_reg_lote = b.id WHERE a.id_cuenta = '$cuenta' AND a.id_item = '$itemid' ORDER BY b.vencimiento DESC");

            if ($query2) {
                while ($data2 = mysqli_fetch_array($query2)) {
                    $registro_actual = [
                        'id_reg' => $data2['id_reg'],
                        'id_cuenta' => $data2['id_cuenta'],
                        'id_item_cuenta' => $data2['id_item_cuenta'],
                        'id_reg_lote' => $data2['id_reg_lote'],
                        'id_item'     => $data2['id_item'],
                        'codigo_item' => $data2['codigo_item'],
                        'cantidad'    => $data2['cantidad'],
                        'tipo'    => $data2['tipo'],
                        'agregado_por'    => $data2['agregado_por'],
                        'vencimiento'    => $data2['vencimiento']
                    ];
                    
                    $registros_lotes[] = $registro_actual;
                }

                mysqli_free_result($query2);
            }else{
                // Manejo de error si la consulta falla
                echo "Error en la consulta: " . mysqli_error($conx);
            }

            //Crear el registro de devolucion
            $insert_query = "INSERT INTO devolucionesno (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad, id_area, nombre_area) VALUES ('$cuenta','$codigo','$tipo','$nombre','$itemid','$costo','$fecha','$hora','$usuario','$cantidad','$id_area','$nombre_area')";

            mysqli_query($conx, $insert_query);

            //Obtener el ID de la fila recién insertada
            $id_devolucion = mysqli_insert_id($conx);

            //------------------------------------------------------------------------------------------------------------------------------------------------------

            $conx->begin_transaction();

            $query_update = "UPDATE medicamentos_lotes SET cantidad = cantidad + ? WHERE id = ?";
            $stmt_update = $conx->prepare($query_update);

            $query_insert_dev = "INSERT INTO dev_reg_carga_lotes_cuenta2 (id_cuenta, id_item_cuenta, id_devolucion, id_reg_carga_lotes_cuenta, id_reg_lote, id_item, codigo_item, cantidad, tipo, agregado_por) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_insert_dev = $conx->prepare($query_insert_dev);

            $query_delete = "DELETE FROM reg_carga_lotes_cuenta2 WHERE id = ?";
            $stmt_delete = $conx->prepare($query_delete);

            $query_update_log = "UPDATE reg_carga_lotes_cuenta2 SET cantidad = cantidad - ? WHERE id = ?";
            $stmt_update_log = $conx->prepare($query_update_log);

            // Asegúrate de manejar el error de preparación de la nueva sentencia
            if (!$stmt_update_log) {
                $conx->rollback();
                // Cierra sentencias anteriores si es necesario
                die("Error de preparación de UPDATE LOG.");
            }

            // Manejo de errores de preparación (omito los die() para resumir)
            if (!$stmt_update || !$stmt_insert_dev || !$stmt_delete) {
                $conx->rollback();
                die("Error de preparación de consultas.");
            }

            foreach ($registros_lotes as $registro) {
                if ($restante_por_devolver <= 0) {
                    break;
                }

                $id_reg = (int)$registro['id_reg'];
                $id_lote = (int)$registro['id_reg_lote'];
                $cantidad_tomada_originalmente = (int)$registro['cantidad'];
                $id_cuenta_origen = (int)$registro['id_cuenta']; // Asumiendo que agregaste 'id_cuenta' a tu SELECT
                $id_item_cuenta = (int)$registro['id_item_cuenta']; // Asumiendo que agregaste 'id_item_cuenta'
                $id_registro_a_borrar = (int)$registro['id_reg'];

                // Determinar la cantidad a revertir para este lote
                if ($restante_por_devolver >= $cantidad_tomada_originalmente) {
                    $cantidad_a_revertir = $cantidad_tomada_originalmente;
                    $borrar_registro_log = true; // Se tomó el total, se puede borrar
                } else {
                    $cantidad_a_revertir = $restante_por_devolver;
                    $borrar_registro_log = false; // Solo se devolvió una parte, NO se debe borrar
                }

                $restante_por_devolver -= $cantidad_a_revertir;

                $id_item_cast = (int)$registro['id_item'];
                
                // --- 1. INSERTAR REGISTRO DE DEVOLUCIÓN (dev_reg_carga_lotes_cuenta) ---
                // Aquí usamos los datos del registro original más el ID de la devolución
                $stmt_insert_dev->bind_param(
                    'iiiiiisiss', // Tipos de datos (ajusta según tus campos, asumo enteros y strings)
                    $id_cuenta_origen,
                    $id_item_cuenta,
                    $id_devolucion,
                    $id_reg,
                    $id_lote,
                    $id_item_cast,
                    $registro['codigo_item'],
                    $cantidad_a_revertir,
                    $registro['tipo'], // Asumiendo que 'tipo' también está en tu SELECT
                    $registro['agregado_por'] // Asumiendo que 'agregado_por' también está en tu SELECT
                );

                if (!$stmt_insert_dev->execute()) {
                    $conx->rollback();
                    die("Error al registrar la devolución.");
                }

                // --- 2. ACTUALIZAR INVENTARIO (medicamentos_lotes) ---
                $stmt_update->bind_param('ii', $cantidad_a_revertir, $id_lote);

                if (!$stmt_update->execute()) {
                    $conx->rollback();
                    die("Error al revertir inventario.");
                }
                
                if ($borrar_registro_log) {
                    // 3A. Intentar la eliminación (DELETE)
                    $stmt_delete->bind_param('i', $id_registro_a_borrar);
                    
                    if (!$stmt_delete->execute()) {
                        // 3B. Si el DELETE falla, ejecutar el UPDATE para reducir la cantidad
                        
                        // El UPDATE solo debe ejecutarse si la cantidad revertida es PARCIAL,
                        // pero dado que el DELETE falló, asumimos que debemos reducir la cantidad.
                        
                        // Reutilizar $id_registro_a_borrar y $cantidad_a_revertir
                        $stmt_update_log->bind_param('ii', $cantidad_a_revertir, $id_registro_a_borrar);
                        
                        if (!$stmt_update_log->execute()) {
                            // Si el UPDATE alternativo también falla, entonces sí es un error crítico.
                            $conx->rollback();
                            die("Error crítico: Falló DELETE y también falló el UPDATE de log alternativo.");
                        }
                        
                        // OPCIONAL: Registrar que se ejecutó el UPDATE en lugar del DELETE
                        // $lotes_actualizados[]['accion_log'] = 'UPDATE_ALTERNATIVA';
                        
                    } 
                    // Si el DELETE fue exitoso, no se hace nada más.
                    
                } else {
                    // 3C. Caso normal: Solo se devolvió una parte. Ejecutar el UPDATE para reducir la cantidad.
                    
                    // Aquí el $borrar_registro_log es FALSE, por lo que el DELETE NUNCA se intenta.
                    $stmt_update_log->bind_param('ii', $cantidad_a_revertir, $id_registro_a_borrar);
                    
                    if (!$stmt_update_log->execute()) {
                        $conx->rollback();
                        die("Error al actualizar la cantidad restante del log original.");
                    }
                }
            }

            // 4. Cierre de Transacción
            if ($restante_por_devolver > 0) {
                $conx->rollback();
                echo "Fallo: Solo se encontraron registros para revertir " . ($cantidad_a_devolver - $restante_por_devolver) . " unidades.";
            } else {
                $conx->commit(); 
                echo "Reversión completa y registrada correctamente.";
            }

            // 5. Cerrar todas las sentencias
            $stmt_update->close();
            $stmt_insert_dev->close();
            $stmt_delete->close();
        }else{
            if($tipo == "insumo"){
                $datos = mysqli_query($conx,"select nombre,cantidad from productos where codigo='$codigo'");

                while($data = mysqli_fetch_array($datos)){
                    $nombre = $data['nombre'];
                    $existencia = $data['cantidad'];

                    $nuevacantidad = $existencia + $cantidad;
                    mysqli_query($conx,"update productos set cantidad='$nuevacantidad' where codigo='$codigo'");

                    $registros_lotes = [];
                    $query2 = mysqli_query($conx, "SELECT a.id AS id_reg, a.id_cuenta, a.id_item_cuenta, a.id_reg_lote, a.id_item, a.codigo_item, a.cantidad, a.tipo, a.agregado_por, b.vencimiento FROM reg_carga_lotes_cuenta2 AS a INNER JOIN insumos_lotes AS b ON a.id_reg_lote = b.id WHERE a.id_cuenta = '$cuenta' AND a.id_item = '$itemid' ORDER BY b.vencimiento DESC");

                    if ($query2) {
                        while ($data2 = mysqli_fetch_array($query2)) {
                            $registro_actual = [
                                'id_reg' => $data2['id_reg'],
                                'id_cuenta' => $data2['id_cuenta'],
                                'id_item_cuenta' => $data2['id_item_cuenta'],
                                'id_reg_lote' => $data2['id_reg_lote'],
                                'id_item'     => $data2['id_item'],
                                'codigo_item' => $data2['codigo_item'],
                                'cantidad'    => $data2['cantidad'],
                                'tipo'    => $data2['tipo'],
                                'agregado_por'    => $data2['agregado_por'],
                                'vencimiento'    => $data2['vencimiento']
                            ];
                            
                            $registros_lotes[] = $registro_actual;
                        }

                        mysqli_free_result($query2);
                    }else{
                        // Manejo de error si la consulta falla
                        echo "Error en la consulta: " . mysqli_error($conx);
                    }

                    //Crear el registro de devolucion
                    $insert_query = "INSERT INTO devolucionesno (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad, id_area, nombre_area) VALUES ('$cuenta','$codigo','$tipo','$nombre','$itemid','$costo','$fecha','$hora','$usuario','$cantidad','$id_area','$nombre_area')";

                    mysqli_query($conx, $insert_query);

                    //Obtener el ID de la fila recién insertada
                    $id_devolucion = mysqli_insert_id($conx);

                    //------------------------------------------------------------------------------------------------------------------------------------------------------

                    $conx->begin_transaction();

                    $query_update = "UPDATE insumos_lotes SET cantidad = cantidad + ? WHERE id = ?";
                    $stmt_update = $conx->prepare($query_update);

                    $query_insert_dev = "INSERT INTO dev_reg_carga_lotes_cuenta2 (id_cuenta, id_item_cuenta, id_devolucion, id_reg_carga_lotes_cuenta, id_reg_lote, id_item, codigo_item, cantidad, tipo, agregado_por) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt_insert_dev = $conx->prepare($query_insert_dev);

                    $query_delete = "DELETE FROM reg_carga_lotes_cuenta2 WHERE id = ?";
                    $stmt_delete = $conx->prepare($query_delete);

                    $query_update_log = "UPDATE reg_carga_lotes_cuenta2 SET cantidad = cantidad - ? WHERE id = ?";
                    $stmt_update_log = $conx->prepare($query_update_log);

                    // Asegúrate de manejar el error de preparación de la nueva sentencia
                    if (!$stmt_update_log) {
                        $conx->rollback();
                        // Cierra sentencias anteriores si es necesario
                        die("Error de preparación de UPDATE LOG.");
                    }

                    // Manejo de errores de preparación (omito los die() para resumir)
                    if (!$stmt_update || !$stmt_insert_dev || !$stmt_delete) {
                        $conx->rollback();
                        die("Error de preparación de consultas.");
                    }

                    foreach ($registros_lotes as $registro) {
                        if ($restante_por_devolver <= 0) {
                            break;
                        }

                        $id_reg = (int)$registro['id_reg'];
                        $id_lote = (int)$registro['id_reg_lote'];
                        $cantidad_tomada_originalmente = (int)$registro['cantidad'];
                        $id_cuenta_origen = (int)$registro['id_cuenta']; // Asumiendo que agregaste 'id_cuenta' a tu SELECT
                        $id_item_cuenta = (int)$registro['id_item_cuenta']; // Asumiendo que agregaste 'id_item_cuenta'
                        $id_registro_a_borrar = (int)$registro['id_reg'];

                        // Determinar la cantidad a revertir para este lote
                        if ($restante_por_devolver >= $cantidad_tomada_originalmente) {
                            $cantidad_a_revertir = $cantidad_tomada_originalmente;
                            $borrar_registro_log = true; // Se tomó el total, se puede borrar
                        } else {
                            $cantidad_a_revertir = $restante_por_devolver;
                            $borrar_registro_log = false; // Solo se devolvió una parte, NO se debe borrar
                        }

                        $restante_por_devolver -= $cantidad_a_revertir;

                        $id_item_cast = (int)$registro['id_item'];
                        
                        // --- 1. INSERTAR REGISTRO DE DEVOLUCIÓN (dev_reg_carga_lotes_cuenta) ---
                        // Aquí usamos los datos del registro original más el ID de la devolución
                        $stmt_insert_dev->bind_param(
                            'iiiiiisiss', // Tipos de datos (ajusta según tus campos, asumo enteros y strings)
                            $id_cuenta_origen,
                            $id_item_cuenta,
                            $id_devolucion,
                            $id_reg,
                            $id_lote,
                            $id_item_cast,
                            $registro['codigo_item'],
                            $cantidad_a_revertir,
                            $registro['tipo'], // Asumiendo que 'tipo' también está en tu SELECT
                            $registro['agregado_por'] // Asumiendo que 'agregado_por' también está en tu SELECT
                        );

                        if (!$stmt_insert_dev->execute()) {
                            $conx->rollback();
                            die("Error al registrar la devolución.");
                        }

                        // --- 2. ACTUALIZAR INVENTARIO (medicamentos_lotes) ---
                        $stmt_update->bind_param('ii', $cantidad_a_revertir, $id_lote);

                        if (!$stmt_update->execute()) {
                            $conx->rollback();
                            die("Error al revertir inventario.");
                        }
                        
                        if ($borrar_registro_log) {
                            // 3A. Intentar la eliminación (DELETE)
                            $stmt_delete->bind_param('i', $id_registro_a_borrar);
                            
                            if (!$stmt_delete->execute()) {
                                // 3B. Si el DELETE falla, ejecutar el UPDATE para reducir la cantidad
                                
                                // El UPDATE solo debe ejecutarse si la cantidad revertida es PARCIAL,
                                // pero dado que el DELETE falló, asumimos que debemos reducir la cantidad.
                                
                                // Reutilizar $id_registro_a_borrar y $cantidad_a_revertir
                                $stmt_update_log->bind_param('ii', $cantidad_a_revertir, $id_registro_a_borrar);
                                
                                if (!$stmt_update_log->execute()) {
                                    // Si el UPDATE alternativo también falla, entonces sí es un error crítico.
                                    $conx->rollback();
                                    die("Error crítico: Falló DELETE y también falló el UPDATE de log alternativo.");
                                }
                                
                                // OPCIONAL: Registrar que se ejecutó el UPDATE en lugar del DELETE
                                // $lotes_actualizados[]['accion_log'] = 'UPDATE_ALTERNATIVA';
                                
                            } 
                            // Si el DELETE fue exitoso, no se hace nada más.
                            
                        } else {
                            // 3C. Caso normal: Solo se devolvió una parte. Ejecutar el UPDATE para reducir la cantidad.
                            
                            // Aquí el $borrar_registro_log es FALSE, por lo que el DELETE NUNCA se intenta.
                            $stmt_update_log->bind_param('ii', $cantidad_a_revertir, $id_registro_a_borrar);
                            
                            if (!$stmt_update_log->execute()) {
                                $conx->rollback();
                                die("Error al actualizar la cantidad restante del log original.");
                            }
                        }
                    }

                    // 4. Cierre de Transacción
                    if ($restante_por_devolver > 0) {
                        $conx->rollback();
                        echo "Fallo: Solo se encontraron registros para revertir " . ($cantidad_a_devolver - $restante_por_devolver) . " unidades.";
                    } else {
                        $conx->commit(); 
                        echo "Reversión completa y registrada correctamente.";
                    }

                    // 5. Cerrar todas las sentencias
                    $stmt_update->close();
                    $stmt_insert_dev->close();
                    $stmt_delete->close();
                } // del while
            }else{
                if($tipo == "insumo_pres"){
                    //-----------------------------------------------------------------------------------------------------------------
                    $antigua2 = unresmas(mysqli_query($conx, "SELECT cantidad FROM productos_x_area WHERE id_insumo_dep = '$itemid' AND id_area = '$id_area'"), 0);

                    $nuevacantidad2 = $antigua2 + $cantidad;
                    mysqli_query($conx, "UPDATE productos_x_area SET cantidad = '$nuevacantidad2' WHERE id_insumo_dep = '$itemid' AND id_area = '$id_area'");

                    $nombre_area = unresmas(mysqli_query($conx, "SELECT area FROM areas_insumos_inv WHERE id = '$id_area'"), 0);
                    //-----------------------------------------------------------------------------------------------------------------

                    $datos = mysqli_query($conx,"select nombre,cantidad from productos where codigo='$codigo'");

                    while($data = mysqli_fetch_array($datos)){
                        $nombre = $data['nombre'];
                        $existencia = $data['cantidad'];

                        $nuevacantidad = $existencia + $cantidad;
                        mysqli_query($conx,"update productos set cantidad='$nuevacantidad' where codigo='$codigo'");
                    } // del while

                    //Crear el registro de devolucion
                    $insert_query = "INSERT INTO devolucionesno (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad, id_area, nombre_area) VALUES ('$cuenta','$codigo','$tipo','$nombre','$itemid','$costo','$fecha','$hora','$usuario','$cantidad','$id_area','$nombre_area')";
                    mysqli_query($conx, $insert_query);
                }else{
                    if($tipo == "medicamento_pres"){
                        //-----------------------------------------------------------------------------------------------------------------
                        $antigua2 = unresmas(mysqli_query($conx, "SELECT cantidad FROM medicamentos_x_area WHERE id_medicamento_dep = '$itemid' AND id_area = '$id_area'"), 0);

                        $nuevacantidad2 = $antigua2 + $cantidad;
                        mysqli_query($conx, "UPDATE medicamentos_x_area SET cantidad = '$nuevacantidad2' WHERE id_medicamento_dep = '$itemid' AND id_area = '$id_area'");

                        $nombre_area = unresmas(mysqli_query($conx, "SELECT area FROM areas_insumos_inv WHERE id = '$id_area'"), 0);
                        //-----------------------------------------------------------------------------------------------------------------

                        $datos = mysqli_query($conx,"select nombre,nombre_comercial,concentracion,cantidad from medicamentos where codigo='$codigo'");

                        while($data = mysqli_fetch_array($datos)){
                            $nombre_generico = $data['nombre'];
                            $nombre_comercial = $data['nombre_comercial'];
                            $concentracion = $data['concentracion'];
                            $existencia = $data['cantidad'];
                        } // del while
                        $nombre = $nombre_comercial." ".$nombre_generico." ".$concentracion;

                        $nuevacantidad = $existencia + $cantidad;
                        mysqli_query($conx,"update medicamentos set cantidad='$nuevacantidad' where codigo='$codigo'");

                        //Crear el registro de devolucion
                        $insert_query = "INSERT INTO devolucionesno (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad, id_area, nombre_area) VALUES ('$cuenta','$codigo','$tipo','$nombre','$itemid','$costo','$fecha','$hora','$usuario','$cantidad','$id_area','$nombre_area')";
                        mysqli_query($conx, $insert_query);
                    }else{
                        if($tipo == "alimento"){
                            $datos = mysqli_query($conx,"select nombre,cantidad from alimentos where codigo='$codigo'");
        
                            while($data = mysqli_fetch_array($datos)){
                                $nombre = $data['nombre'];
                                $existencia = $data['cantidad'];
        
                                $nuevacantidad = $existencia + $cantidad;
                                mysqli_query($conx,"update alimentos set cantidad='$nuevacantidad' where codigo='$codigo'");
                            } // del while

                            //Crear el registro de devolucion
                            $insert_query = "INSERT INTO devolucionesno (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad, id_area, nombre_area) VALUES ('$cuenta','$codigo','$tipo','$nombre','$itemid','$costo','$fecha','$hora','$usuario','$cantidad','$id_area','$nombre_area')";
                            mysqli_query($conx, $insert_query);
                        }else{
                            if($tipo == "equipo"){
                                $datos = mysqli_query($conx,"select nombre from equipos where codigo='$codigo'");
        
                                while($data = mysqli_fetch_array($datos)){
                                    $nombre = $data['nombre'];
                                } // del while

                                //Crear el registro de devolucion
                                $insert_query = "INSERT INTO devolucionesno (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad, id_area, nombre_area) VALUES ('$cuenta','$codigo','$tipo','$nombre','$itemid','$costo','$fecha','$hora','$usuario','$cantidad','$id_area','$nombre_area')";
                                mysqli_query($conx, $insert_query);
                            }else{
                                if($tipo == "servicio"){
                                    $datos = mysqli_query($conx,"select nombre from servicios where codigo='$codigo'");
        
                                    while($data = mysqli_fetch_array($datos)){
                                        $nombre = $data['nombre'];
                                    } // del while

                                    //Crear el registro de devolucion
                                    $insert_query = "INSERT INTO devolucionesno (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad, id_area, nombre_area) VALUES ('$cuenta','$codigo','$tipo','$nombre','$itemid','$costo','$fecha','$hora','$usuario','$cantidad','$id_area','$nombre_area')";
                                    mysqli_query($conx, $insert_query);
                                }else{
                                    if($tipo == "examen"){
                                        $datos = mysqli_query($conx,"select nombre from examenes where codigo='$codigo'");
        
                                        while($data = mysqli_fetch_array($datos)){
                                            $nombre = $data['nombre'];
                                        } // del while

                                        //Crear el registro de devolucion
                                        $insert_query = "INSERT INTO devolucionesno (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad, id_area, nombre_area) VALUES ('$cuenta','$codigo','$tipo','$nombre','$itemid','$costo','$fecha','$hora','$usuario','$cantidad','$id_area','$nombre_area')";
                                        mysqli_query($conx, $insert_query);
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>