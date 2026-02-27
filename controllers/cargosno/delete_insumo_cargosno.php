<?php
    require_once(__DIR__ . "/../../models/conexion-latin1.php");

    $itemid = trim($_POST['itemid']);

    if (array_key_exists('itemid', $_POST)) {
        function unresmas($queryfull){
            $estaquery = $queryfull;
            while ($esteresultado = mysqli_fetch_array($estaquery)) {
                $resultado = $esteresultado[0];
            }

            return $resultado;
        }

        $info = mysqli_query($conx, "SELECT codigo, cantidad, tipo, id_area FROM cargosno2 WHERE id = '$itemid'");
        while ($data = mysqli_fetch_array($info)) {
            $estecodigo = $data['codigo'];
            $estacantidad = $data['cantidad'];
            $estetipo = $data['tipo'];
            $esteid_area = $data['id_area'];
        }

        if ($estetipo == 'medicamento') {
            $antigua = unresmas(mysqli_query($conx, "SELECT cantidad FROM medicamentos WHERE codigo = '$estecodigo'"), 0);
            $nuevacantidad = $antigua + $estacantidad;

            mysqli_query($conx, "UPDATE medicamentos SET cantidad = '$nuevacantidad' WHERE codigo = '$estecodigo'");

            //Obtener los registros de carga de lotes por el medicamento
            $registros_lotes = [];
            $query2 = mysqli_query($conx, "SELECT * FROM reg_carga_lotes_cuenta2 WHERE id_item_cuenta = '$itemid'");

            if ($query2) {
                while ($data2 = mysqli_fetch_array($query2)) {
                    $registro_actual = [
                        'id_reg_lote' => $data2['id_reg_lote'],
                        'id_item'     => $data2['id_item'],
                        'codigo_item' => $data2['codigo_item'],
                        'cantidad'    => $data2['cantidad']
                    ];
                    
                    $registros_lotes[] = $registro_actual;
                }

                mysqli_free_result($query2);
            }else{
                // Manejo de error si la consulta falla
                echo "Error en la consulta: " . mysqli_error($conx);
            }

            //Regresar a su respectivo lote las cantidades
            $query_update = "UPDATE medicamentos_lotes SET cantidad = cantidad + ? WHERE id = ?";
            $stmt_update = $conx->prepare($query_update);

            if (!$stmt_update) {
                die("Error al preparar la consulta de reversión: " . $conx->error);
            }

            foreach ($registros_lotes as $registro) {
                $id_reg_lote = $registro['id_reg_lote'];
                $cantidad = $registro['cantidad'];
                
                $stmt_update->bind_param('ii', $cantidad, $id_reg_lote);
                
                if (!$stmt_update->execute()) {
                    error_log("Fallo al revertir lote ID $id_reg_lote: " . $stmt_update->error);
                }
            }

            $stmt_update->close();

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM cargosno2 WHERE id = '$itemid'");

            //Eliminar registro de la tabla de cargo de lotes en cuenta
            mysqli_query($conx, "DELETE FROM reg_carga_lotes_cuenta2 WHERE id_item_cuenta = '$itemid'");
        }

        if ($estetipo == 'insumo') {
            $antigua = unresmas(mysqli_query($conx, "SELECT cantidad FROM productos WHERE codigo = '$estecodigo'"), 0);
            $nuevacantidad = $antigua + $estacantidad;

            mysqli_query($conx, "UPDATE productos SET cantidad = '$nuevacantidad' WHERE codigo = '$estecodigo'");

            //Obtener los registros de carga de lotes por el medicamento
            $registros_lotes = [];
            $query2 = mysqli_query($conx, "SELECT * FROM reg_carga_lotes_cuenta2 WHERE id_item_cuenta = '$itemid'");

            if ($query2) {
                while ($data2 = mysqli_fetch_array($query2)) {
                    $registro_actual = [
                        'id_reg_lote' => $data2['id_reg_lote'],
                        'id_item'     => $data2['id_item'],
                        'codigo_item' => $data2['codigo_item'],
                        'cantidad'    => $data2['cantidad']
                    ];
                    
                    $registros_lotes[] = $registro_actual;
                }

                mysqli_free_result($query2);
            }else{
                // Manejo de error si la consulta falla
                echo "Error en la consulta: " . mysqli_error($conx);
            }

            //Regresar a su respectivo lote las cantidades
            $query_update = "UPDATE insumos_lotes SET cantidad = cantidad + ? WHERE id = ?";
            $stmt_update = $conx->prepare($query_update);

            if (!$stmt_update) {
                die("Error al preparar la consulta de reversión: " . $conx->error);
            }

            foreach ($registros_lotes as $registro) {
                $id_reg_lote = $registro['id_reg_lote'];
                $cantidad = $registro['cantidad'];
                
                $stmt_update->bind_param('ii', $cantidad, $id_reg_lote);
                
                if (!$stmt_update->execute()) {
                    error_log("Fallo al revertir lote ID $id_reg_lote: " . $stmt_update->error);
                }
            }

            $stmt_update->close();

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM cargosno2 WHERE id = '$itemid'");

            //Eliminar registro de la tabla de cargo de lotes en cuenta
            mysqli_query($conx, "DELETE FROM reg_carga_lotes_cuenta2 WHERE id_item_cuenta = '$itemid'");
        }

        if ($estetipo == 'insumo_pres') {
            //-----------------------------------------------------------------------------------------------------------------
            $antigua2 = unresmas(mysqli_query($conx, "SELECT cantidad FROM productos_x_area WHERE cod_insumo_dep = '$estecodigo' AND id_area = '$esteid_area'"), 0);

            $nuevacantidad2 = $antigua2 + $estacantidad;
            mysqli_query($conx, "UPDATE productos_x_area SET cantidad = '$nuevacantidad2' WHERE cod_insumo_dep = '$estecodigo' AND id_area = '$esteid_area'");
            //-----------------------------------------------------------------------------------------------------------------

            $antigua = unresmas(mysqli_query($conx, "SELECT cantidad FROM productos WHERE codigo = '$estecodigo'"), 0);
            $nuevacantidad = $antigua + $estacantidad;

            mysqli_query($conx, "UPDATE productos SET cantidad = '$nuevacantidad' WHERE codigo = '$estecodigo'");

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM cargosno2 WHERE id = '$itemid'");
        }

        if ($estetipo == 'medicamento_pres') {
            //-----------------------------------------------------------------------------------------------------------------
            $antigua2 = unresmas(mysqli_query($conx, "SELECT cantidad FROM medicamentos_x_area WHERE cod_medicamento_dep = '$estecodigo' AND id_area = '$esteid_area'"), 0);

            $nuevacantidad2 = $antigua2 + $estacantidad;
            mysqli_query($conx, "UPDATE medicamentos_x_area SET cantidad = '$nuevacantidad2' WHERE cod_medicamento_dep = '$estecodigo' AND id_area = '$esteid_area'");
            //-----------------------------------------------------------------------------------------------------------------

            $antigua = unresmas(mysqli_query($conx, "SELECT cantidad FROM medicamentos WHERE codigo = '$estecodigo'"), 0);
            $nuevacantidad = $antigua + $estacantidad;

            mysqli_query($conx, "UPDATE medicamentos SET cantidad = '$nuevacantidad' WHERE codigo = '$estecodigo'");

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM cargosno2 WHERE id = '$itemid'");
        }

        if ($estetipo == 'alimento') {
            $antigua = unresmas(mysqli_query($conx, "SELECT cantidad FROM alimentos WHERE codigo = '$estecodigo'"), 0);
            $nuevacantidad = $antigua + $estacantidad;

            mysqli_query($conx, "UPDATE alimentos SET cantidad = '$nuevacantidad' WHERE codigo = '$estecodigo'");

            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM cargosno2 WHERE id = '$itemid'");
        }

        if($estetipo == "equipo" || $estetipo == "servicio" || $estetipo == "examen"){
            //Elimnar registro del item de la cuenta
            mysqli_query($conx, "DELETE FROM cargosno2 WHERE id = '$itemid'");
        }

        //$borrardecarrito = "DELETE FROM cargosno2 WHERE id = '$itemid'";
        //$borrardecarrito2 = mysqli_query($conx, $borrardecarrito);
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>