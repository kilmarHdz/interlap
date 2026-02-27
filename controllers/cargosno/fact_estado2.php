<?php
    if(array_key_exists('id', $_POST) && array_key_exists('activo', $_POST)){
        session_start();
        $user = $_SESSION['vsUser'];
        require('../../models/conexion-latin1.php');
        require('../../models/cargosno/mCargosNo.php');
        require('../../controllers/functions.php');
        $obj = new CargosNo();
        //---------------------------------------------------------Obtener los campos del formulario a traves de POST-----------------------------------------------------
        $id = trim($_POST['id']);
        $pid = trim($_POST['pid']);
        $activo = trim($_POST['activo']);
        $seguro_medico = trim($_POST['seguro_medico']);
        $deducible = trim($_POST['deducible']);
        $tipo_factura = trim($_POST['tipofactura']);
        $nombre_cliente = trim($_POST['nombre_cliente']);
        $porcentajeaseguradora = trim($_POST['porcentajeaseguradora']);
        $fact_fraccion = trim($_POST['fact_fraccion']);
        $tipo_fraccion = trim($_POST['tipo_fraccion']);
        //----------------------------------------------------------------------------------------------------------------------------------------------------------------

        if($id == ""){
            exit();
        }

        //-------------------------Validar si es Seguro Médico para separar el nombre del cliente y su ID en la tabla de clientes-----------------------------------------
        if($seguro_medico == "Si"){
            $partes = explode(" | ", $nombre_cliente);
            $id_cliente = $partes[0];
            $nom_cliente = $partes[1];
        }
        //----------------------------------------------------------------------------------------------------------------------------------------------------------------
        // SELECCIONAMOS FACTURAS DE SERIES
        $valorfactura = $obj->selectFacturas($conx);
        
        //------------------------------------------------Validar si la o las facturas serán FRACCIONADAS y el TIPO DE FRACCIÓN-------------------------------------------
        if($fact_fraccion == "Si" && $tipo_fraccion == "Tipo de Cargo"){
            $nombre_cliente1 = trim($_POST['nombre_cliente1']);
            $nombre_cliente2 = trim($_POST['nombre_cliente2']);
            $nombre_cliente3 = trim($_POST['nombre_cliente3']);
            $nombre_cliente4 = trim($_POST['nombre_cliente4']);
            $nombre_cliente5 = trim($_POST['nombre_cliente5']);
            $nombre_cliente6 = trim($_POST['nombre_cliente6']);

            $pte_factura_cargo = trim($_POST['pte_factura_cargo']);
    
            $a1 = trim($_POST['a1']); $a2 = trim($_POST['a2']); $a3 = trim($_POST['a3']); $a4 = trim($_POST['a4']); $a5 = trim($_POST['a5']); $a6 = trim($_POST['a6']);
            $b1 = trim($_POST['b1']); $b2 = trim($_POST['b2']); $b3 = trim($_POST['b3']); $b4 = trim($_POST['b4']); $b5 = trim($_POST['b5']); $b6 = trim($_POST['b6']);
            $c1 = trim($_POST['c1']); $c2 = trim($_POST['c2']); $c3 = trim($_POST['c3']); $c4 = trim($_POST['c4']); $c5 = trim($_POST['c5']); $c6 = trim($_POST['c6']);
            $d1 = trim($_POST['d1']); $d2 = trim($_POST['d2']); $d3 = trim($_POST['d3']); $d4 = trim($_POST['d4']); $d5 = trim($_POST['d5']); $d6 = trim($_POST['d6']);
            $e1 = trim($_POST['e1']); $e2 = trim($_POST['e2']); $e3 = trim($_POST['e3']); $e4 = trim($_POST['e4']); $e5 = trim($_POST['e5']); $e6 = trim($_POST['e6']);
            $f1 = trim($_POST['f1']); $f2 = trim($_POST['f2']); $f3 = trim($_POST['f3']); $f4 = trim($_POST['f4']); $f5 = trim($_POST['f5']); $f6 = trim($_POST['f6']);
            $p1 = trim($_POST['p1']); $p2 = trim($_POST['p2']); $p3 = trim($_POST['p3']); $p4 = trim($_POST['p4']); $p5 = trim($_POST['p5']); $p6 = trim($_POST['p6']);
    
            if($pte_factura_cargo == "factura_paciente"){
                //SELECCIONAMOS TODO DE PACIENTES, Y RECORREMOS EN EL WHILE SUS NOMBRES Y LOS APELLIDOS
                $obt_paciente = $obj->ObtenerPacienteNombre($conx, $pid);
                while ($a = mysqli_fetch_array($obt_paciente)) {
                    $nombre1 = $a['nombre1'];
                    $nombre2 = $a['nombre2'];
                    $apellido1 = $a['apellido1'];
                    $apellido2 = $a['apellido2'];
                }
                $shownombrepte = "0 | ".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2;

                $clients_cargo = array($shownombrepte, $nombre_cliente1, $nombre_cliente2, $nombre_cliente3, $nombre_cliente4, $nombre_cliente5, $nombre_cliente6);
                $meds = array($p1, $a1, $b1, $c1, $d1, $e1, $f1);
                $ins = array($p2, $a2, $b2, $c2, $d2, $e2, $f2);
                $ali = array($p3, $a3, $b3, $c3, $d3, $e3, $f3);
                $rent = array($p4, $a4, $b4, $c4, $d4, $e4, $f4);
                $ser = array($p5, $a5, $b5, $c5, $d5, $e5, $f5);
                $exa = array($p6, $a6, $b6, $c6, $d6, $e6, $f6);
            }else{
                $clients_cargo = array($nombre_cliente1, $nombre_cliente2, $nombre_cliente3, $nombre_cliente4, $nombre_cliente5, $nombre_cliente6);
                $meds = array($a1, $b1, $c1, $d1, $e1, $f1);
                $ins = array($a2, $b2, $c2, $d2, $e2, $f2);
                $ali = array($a3, $b3, $c3, $d3, $e3, $f3);
                $rent = array($a4, $b4, $c4, $d4, $e4, $f4);
                $ser = array($a5, $b5, $c5, $d5, $e5, $f5);
                $exa = array($a6, $b6, $c6, $d6, $e6, $f6);
            }

            $contador1 = array_count_values($meds);
            if ($contador1["Medicamentos"] > 1) {
                echo "<div class='mensajeerrorr'><b>Medicamentos solo puede ser seleccionado una vez.</b></div>";
                exit();
            }

            if ($contador1["Medicamentos"] < 1) {
                echo "<div class='mensajeerrorr'><b>Medicamentos debe ser seleccionado.</b></div>";
                exit();
            }
    
            $contador2 = array_count_values($ins);
            if ($contador2["Insumos"] > 1) {
                echo "<div class='mensajeerrorr'><b>Insumos solo puede ser seleccionado una vez.</b></div>";
                exit();
            }

            if ($contador2["Insumos"] < 1) {
                echo "<div class='mensajeerrorr'><b>Insumos debe ser seleccionado.</b></div>";
                exit();
            }
    
            $contador3 = array_count_values($ali);
            if ($contador3["Alimentos"] > 1) {
                echo "<div class='mensajeerrorr'><b>Alimentos solo puede ser seleccionado una vez.</b></div>";
                exit();
            }

            if ($contador3["Alimentos"] < 1) {
                echo "<div class='mensajeerrorr'><b>Alimentos debe ser seleccionado.</b></div>";
                exit();
            }
    
            $contador4 = array_count_values($rent);
            if ($contador4["Renta de Equipos"] > 1) {
                echo "<div class='mensajeerrorr'><b>Renta de Equipos solo puede ser seleccionado una vez.</b></div>";
                exit();
            }

            if ($contador4["Renta de Equipos"] < 1) {
                echo "<div class='mensajeerrorr'><b>Renta de Equipos debe ser seleccionado.</b></div>";
                exit();
            }
    
            $contador5 = array_count_values($ser);
            if ($contador5["Servicios"] > 1) {
                echo "<div class='mensajeerrorr'><b>Servicios solo puede ser seleccionado una vez.</b></div>";
                exit();
            }

            if ($contador5["Servicios"] < 1) {
                echo "<div class='mensajeerrorr'><b>Servicios debe ser seleccionado.</b></div>";
                exit();
            }
    
            $contador6 = array_count_values($exa);
            if ($contador6["Examenes"] > 1) {
                echo "<div class='mensajeerrorr'><b>Exámenes solo puede ser seleccionado una vez.</b></div>";
                exit();
            }

            if ($contador6["Examenes"] < 1) {
                echo "<div class='mensajeerrorr'><b>Exámenes debe ser seleccionado.</b></div>";
                exit();
            }

            if($pte_factura_cargo == "factura_paciente"){
                $pte_cargos = array($p1, $p2, $p3, $p4, $p5, $p6);
                $pte_cargos1 = array($a1, $a2, $a3, $a4, $a5, $a6);
                $pte_cargos2 = array($b1, $b2, $b3, $b4, $b5, $b6);
                $pte_cargos3 = array($c1, $c2, $c3, $c4, $c5, $c6);
                $pte_cargos4 = array($d1, $d2, $d3, $d4, $d5, $d6);
                $pte_cargos5 = array($e1, $e2, $e3, $e4, $e5, $e6);
                $pte_cargos6 = array($e1, $e2, $e3, $e4, $e5, $e6);

                $cargos_totales = array($pte_cargos, $pte_cargos1, $pte_cargos2, $pte_cargos3, $pte_cargos4, $pte_cargos5, $pte_cargos6);
            }else{
                $pte_cargos1 = array($a1, $a2, $a3, $a4, $a5, $a6);
                $pte_cargos2 = array($b1, $b2, $b3, $b4, $b5, $b6);
                $pte_cargos3 = array($c1, $c2, $c3, $c4, $c5, $c6);
                $pte_cargos4 = array($d1, $d2, $d3, $d4, $d5, $d6);
                $pte_cargos5 = array($e1, $e2, $e3, $e4, $e5, $e6);
                $pte_cargos6 = array($e1, $e2, $e3, $e4, $e5, $e6);

                $cargos_totales = array($pte_cargos1, $pte_cargos2, $pte_cargos3, $pte_cargos4, $pte_cargos5, $pte_cargos6);
            }
        }else if($fact_fraccion == "Si" && $tipo_fraccion == "Porcentajes"){
            $nombre_cliente7 = trim($_POST['nombre_cliente7']);
            $nombre_cliente8 = trim($_POST['nombre_cliente8']);
            $nombre_cliente9 = trim($_POST['nombre_cliente9']);
            $nombre_cliente10 = trim($_POST['nombre_cliente10']);

            $por_cliente1 = trim($_POST['por_cliente1']);
            $por_cliente2 = trim($_POST['por_cliente2']);
            $por_cliente3 = trim($_POST['por_cliente3']);
            $por_cliente4 = trim($_POST['por_cliente4']);

            $pte_factura = trim($_POST['pte_factura']);
            $por_paciente = trim($_POST['por_paciente']);

            if($pte_factura == "factura_paciente"){
                $obt_paciente = $obj->ObtenerPacienteNombre($conx, $pid);
                while ($a = mysqli_fetch_array($obt_paciente)) {
                    $nombre1 = $a['nombre1'];
                    $nombre2 = $a['nombre2'];
                    $apellido1 = $a['apellido1'];
                    $apellido2 = $a['apellido2'];
                }
                $shownombrepte = "0 | ".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2;

                $nom_clientes_por = array($shownombrepte, $nombre_cliente7, $nombre_cliente8, $nombre_cliente9, $nombre_cliente10);
                $porcentajes_factura = array($por_paciente, $por_cliente1, $por_cliente2, $por_cliente3, $por_cliente4);
            }else{
                $nom_clientes_por = array($nombre_cliente7, $nombre_cliente8, $nombre_cliente9, $nombre_cliente10);
                $porcentajes_factura = array($por_cliente1, $por_cliente2, $por_cliente3, $por_cliente4);
            }

            if($por_cliente1 != ""){
                if(($nombre_cliente7 == "" && $por_cliente1 != "")){
                    echo "<div class='mensajeerrorr'><b>El campo Cliente no puede quedar vacio.</b></div>";
                    exit();
                }
            }

            if($por_cliente2 != ""){
                if(($nombre_cliente8 == "" && $por_cliente2 != "")){
                    echo "<div class='mensajeerrorr'><b>El campo Cliente no puede quedar vacio.</b></div>";
                    exit();
                }
            }

            if($por_cliente3 != ""){
                if(($nombre_cliente9 == "" && $por_cliente3 != "")){
                    echo "<div class='mensajeerrorr'><b>El campo Cliente no puede quedar vacio.</b></div>";
                    exit();
                }
            }

            if($por_cliente4 != ""){
                if(($nombre_cliente10 == "" && $por_cliente4 != "")){
                    echo "<div class='mensajeerrorr'><b>El campo Cliente no puede quedar vacio.</b></div>";
                    exit();
                }
            }

            $suma_por = 0;
            foreach ($porcentajes_factura as $porcentaje_factura) {
                if (!empty($porcentaje_factura)) {
                    $suma_por += $porcentaje_factura;
                }
            }

            if ($suma_por > 100) {
                echo "<div class='mensajeerrorr'><b>La suma de porcentajes no puede ser mayor al 100%</b></div>";
                exit();
            }

            if ($suma_por < 100) {
                echo "<div class='mensajeerrorr'><b>La suma de porcentajes no puede ser menor al 100%</b></div>";
                exit();
            }

            $clientes_y_porcentajes = array();
            foreach ($nom_clientes_por as $clave => $cliente) {
                $porcentaje = $porcentajes_factura[$clave];
                
                if (!empty($cliente) && !empty($porcentaje)) {
                        $client = explode(" | ", $cliente);
                        $id_cliente = $client[0];
                        $nom_cliente = $client[1];

                    $clientes_y_porcentajes[] = array($id_cliente, $nom_cliente, $porcentaje);
                }
            }
        }
        //----------------------------------------------------------------------------------------------------------------------------------------------------------------

        if($activo == "s"){
            echo "<div class='mensajeerrorr'><b>Debe selecionar el Estado de la Cuenta.</b></div>";
            exit();
        }

        //----------------------------------------------------------------------------------------------------------------------------------------------------------------
        $hoy = date("Y-m-d"); 
        //SELECCIONAMOS EL ACTIVO DE CARGNOS NO
        //$actual = $obj->ObtenerActivo($conx, $id);
        $resultado1 = $obj->ObtenerActivo($conx, $id);
        while ($a = $resultado1->fetch_array()) {
            $actual = $a['activo'];
        }
        // ACTUALIZAMOS EL CAMPO ACTIVO EN CARGOSNO
        $actualizar = $obj->ModificarEstadoCuenta($conx, $activo, $id);
        //VERIFICAMOS SI ACTIVO ES 'S'
        if($actual == 's'){
            //SI ACTIVO ES 'N'
            if($activo == 'n'){
                //REALIZAMOS UN UPDATE DE LA FECHACIRUGIA CON LA FECHA DE HOY.
                $actualizar = $obj->ModificarFechaCuenta($conx, $hoy, $id);
            }
        }
        //----------------------------------------------------------------------------------------------------------------------------------------------------------------

        //--------------------------------------------------------------------Guardar montos de Cuenta, cuando se cierra.----------------------------------------------------------
        if($activo == "n"){
            $consulta = $obj->selectAllCargos($conx, $id); 

            $contador = 1;
            $totaldetodo = 0;
            $medicamentos = 0; $medicamentos_des = 0; $medicamentos_dev = 0;
            $insumos = 0; $insumos_des = 0; $insumos_dev = 0;
            $alimentos = 0; $alimentos_des = 0; $alimentos_dev = 0;
            $renta_equipo = 0; $renta_equipo_des = 0; $renta_equipo_dev = 0;
            $servicios = 0; $servicios_des = 0; $servicios_dev = 0;
            $examenes = 0; $examenes_des = 0; $examenes_dev = 0;

            $estecolor = 1;
            while ($datos = mysqli_fetch_array($consulta)){
                $id = $datos['id'];
                $cliente = $datos['pid'];
                $tipocliente = $datos['tipo'];
                $tipofactura = $datos['tipofactura'];
                $tipopago = $datos['tipopago'];
                $fecha = $datos['fechacirugia'];
                $fecha2 = $fecha;
                $usuario = $datos['usuario'];
                $retencion = $datos['retencion'];
                $depositada = $datos['depositada'];
                $creditoyapagado = $datos['creditoyapagado'];
                $clienteimpresion = $datos['clienteimpresion'];
                $facturareal = $datos['facturareal'];
                $mostrarestafecha = fechanice($fecha);

                $estepid = $cliente;
                $esteid = $id;
                $estetipo = $datos['tipo'];
            }

            if($estetipo == "p"){
                $nombrepaciente = $obj->selectPacientes($conx, $estepid);

                $valorcargos = "cargos";
                $valorcargos2 = "cargos2";
                $valorcargos3 = "cargos3";
                $valordevoluciones = "devoluciones";

                $shownombrepaciente = $nombrepaciente;
                $eltipo = "Paciente";
            }else{
                $nombrepaciente = $obj->selectPacientesNo($conx, $estepid);

                $valorcargos = "cargosno";
                $valorcargos2 = "cargosno2";
                $valorcargos3 = "cargosno3";
                $valordevoluciones = "devolucionesno";

                $shownombrepaciente = $nombrepaciente;
                $eltipo = "Paciente s/Exp";
            }
            
            //-------------------MEDICAMENTOS----------------------------
            //-----------------------------------------------------------
            // $getprods = ("select cantidad,precio from $valorcargos2 where cuenta='$esteid' and tipo='medicamento' order by id asc");
            $getprods2 = $obj->selectValorCargos2 ($conx, $valorcargos2, $esteid);
            $resgetprods = mysqli_num_rows($getprods2);

            $subtotal1 = 0; $des1 = ""; $desval1 = 0; $esteporcentaje1 = 0;
            $sumar1 = 0;
            if($resgetprods > 0){
                while($res = mysqli_fetch_array($getprods2)){
                    $cantidad = $res['cantidad'];
                    $precio = $res['precio'];
                    $precio = number_format($precio,2,'.','');

                    $sub = (double)$cantidad * (double)$precio;
                    $sub = number_format($sub,2,'.','');

                    $subtotal1 = (double)$subtotal1 + (double)$sub;
                } // del while

                $subtotal1 = number_format($subtotal1,2,'.','');


                $estedes = $obj->selectValorCargos($conx, $valorcargos, $esteid);
                while($dat = mysqli_fetch_array($estedes)){
                    $des1 = $dat['des1'];
                    $desval1 = $dat['desval1'];
                    $sumar1 = $dat['sumar1'];
                }

                if($des1 != ""){
                    if($des1 == "Cantidad"){
                        if($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 < $subtotal1){
                            $subtotal1 = (double)$subtotal1 - (double)$desval1;
                            $desval1 = number_format($desval1,2,'.','');
                            $subtotal1 = number_format($subtotal1,2,'.','');
                        }
                    }

                    if($des1 == "Porcentaje"){
                        if($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 <= 100){
                            $esteporcentaje = (double)$subtotal1* (double)$desval1 / 100;

                            $subtotal1 = (double)$subtotal1 - (double)$esteporcentaje;
                            $subtotal1 = number_format($subtotal1,2,'.','');
                            $esteporcentaje1 = number_format($esteporcentaje,2,'.','');
                        }
                    }
                } // del if($des1 != "")

                if($sumar1 != "" && $sumar1 != 0 && is_numeric($sumar1)){
                    $subtotal1 = (double)$subtotal1 + (double)$sumar1;
                    $sumar1 = number_format($sumar1,2,'.','');
                    $subtotal1 = number_format($subtotal1,2,'.','');
                }
            }

            //-------------------INSUMOS----------------------------
            //-----------------------------------------------------------

            // $getprods = ("select cantidad,precio from $valorcargos2 where cuenta='$esteid' and tipo='insumo' order by id asc");
            $getprods2 = $obj->selectValorCargos2insumo ($conx, $valorcargos2, $esteid);
            $resgetprods = mysqli_num_rows($getprods2);

            $subtotal2 = 0; $desval2 = 0; $des2 = ""; $esteporcentaje2 = 0;
            $sumar2 = 0;
            if($resgetprods > 0){
                while($res = mysqli_fetch_array($getprods2)){
                    $cantidad = $res['cantidad'];
                    $precio = $res['precio'];
                    $precio = number_format($precio,2,'.','');

                    $sub = (double)$cantidad * (double)$precio;
                    $sub = number_format($sub,2,'.','');

                    $subtotal2 = (double)$subtotal2 + (double)$sub;
                }

                $subtotal2 = number_format($subtotal2,2,'.','');

                $estedes = $obj->selectValorCargosDes2($conx, $valorcargos, $esteid);
                while($dat = mysqli_fetch_array($estedes)){
                    $des2 = $dat['des2'];
                    $desval2 = $dat['desval2'];
                    $sumar2 = $dat['sumar2'];
                }

                if($des2 != ""){
                    if($des2 == "Cantidad"){
                        if($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 < $subtotal2){
                            $subtotal2 = (double)$subtotal2 - (double)$desval2;
                            $desval2 = number_format($desval2,2,'.','');
                            $subtotal2 = number_format($subtotal2,2,'.','');
                        }
                    }

                    if($des2 == "Porcentaje"){
                        if($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 <= 100){
                            $esteporcentaje = (double)$subtotal2* (double)$desval2 / 100;

                            $subtotal2 = (double)$subtotal2 - (double)$esteporcentaje;
                            $subtotal2 = number_format($subtotal2,2,'.','');
                            $esteporcentaje2 = number_format($esteporcentaje,2,'.','');
                        }
                    }
                }

                if($sumar2 != "" && $sumar2 != 0 && is_numeric($sumar2)){
                    $subtotal2 = (double)$subtotal2 + (double)$sumar2;
                    $sumar2 = number_format($sumar2,2,'.','');
                    $subtotal2 = number_format($subtotal2,2,'.','');
                }
            }

            //-------------------INSUMOS PRESTACIÓN DE SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods2 = $obj->selectValorCargos2insumoPres ($conx, $valorcargos2, $esteid);
            $resgetprods = mysqli_num_rows($getprods2);

            $subtotal7 = 0; $desval7 = 0; $des7 = ""; $esteporcentaje7 = 0;
            $sumar7 = 0;
            if($resgetprods > 0){
                while($res = mysqli_fetch_array($getprods2)){
                    $cantidad = $res['cantidad'];
                    $precio = $res['precio'];
                    $precio = number_format($precio,2,'.','');

                    $sub = (double)$cantidad * (double)$precio;
                    $sub = number_format($sub,2,'.','');

                    $subtotal7 = (double)$subtotal7 + (double)$sub;
                }

                $subtotal7 = number_format($subtotal7,2,'.','');

                $estedes = $obj->selectValorCargosDes7($conx, $valorcargos, $esteid);
                while($dat = mysqli_fetch_array($estedes)){
                    $des7 = $dat['des7'];
                    $desval7 = $dat['desval7'];
                    $sumar7 = $dat['sumar7'];
                }

                if($des7 != ""){
                    if($des7 == "Cantidad"){
                        if($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 < $subtotal7){
                            $subtotal7 = (double)$subtotal7 - (double)$desval7;
                            $desval7 = number_format($desval7,2,'.','');
                            $subtotal7 = number_format($subtotal7,2,'.','');
                        }
                    }

                    if($des7 == "Porcentaje"){
                        if($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 <= 100){
                            $esteporcentaje = (double)$subtotal7 * (double)$desval7 / 100;

                            $subtotal7 = (double)$subtotal7 - (double)$esteporcentaje;
                            $subtotal7 = number_format($subtotal7,2,'.','');
                            $esteporcentaje7 = number_format($esteporcentaje,2,'.','');
                        }
                    }
                }

                if($sumar7 != "" && $sumar7 != 0 && is_numeric($sumar7)){
                    $subtotal7 = (double)$subtotal7 + (double)$sumar7;
                    $sumar7 = number_format($sumar7,2,'.','');
                    $subtotal7 = number_format($subtotal7,2,'.','');
                }
            }

            //-------------------ALIMENTOS----------------------------
            //-----------------------------------------------------------

            // $getprods = ("select cantidad,precio from $valorcargos2 where cuenta='$esteid' and tipo='alimento' order by id asc");
            $getprods2 = $obj->selectValorCargos2alimento ($conx, $valorcargos2, $esteid);
            $resgetprods = mysqli_num_rows($getprods2);

            $subtotal3 = 0; $des3 = ""; $desval3 = 0; $esteporcentaje3 = 0;
            $sumar3 = 0;
            if($resgetprods > 0){
                while($res = mysqli_fetch_array($getprods2)){
                    $cantidad = $res['cantidad'];
                    $precio = $res['precio'];
                    $precio = number_format($precio,2,'.','');

                    $sub = (double)$cantidad * (double)$precio;
                    $sub = number_format($sub,2,'.','');

                    $subtotal3 = (double)$subtotal3 + (double)$sub;
                }

                $subtotal3 = number_format($subtotal3,2,'.','');

                $estedes = $obj->selectValorCargosDes3($conx, $valorcargos, $esteid);
                while($dat = mysqli_fetch_array($estedes)){
                    $des3 = $dat['des3'];
                    $desval3 = $dat['desval3'];
                    $sumar3 = $dat['sumar3'];
                }

                if($des3 != ""){
                    if($des3 == "Cantidad"){
                        if($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 < $subtotal3){
                            $subtotal3 = (double)$subtotal3 - (double)$desval3;
                            $desval3 = number_format($desval3,2,'.','');
                            $subtotal3 = number_format($subtotal3,2,'.','');
                        }
                    }

                    if($des3 == "Porcentaje"){
                        if($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 <= 100){
                            $esteporcentaje = (double)$subtotal3* (double)$desval3 / 100;

                            $subtotal3 = (double)$subtotal3 - (double)$esteporcentaje;
                            $subtotal3 = number_format($subtotal3,2,'.','');
                            $esteporcentaje3 = number_format($esteporcentaje,2,'.','');
                        }
                    }
                }

                if($sumar3 != "" && $sumar3 != 0 && is_numeric($sumar3)){
                    $subtotal3 = (double)$subtotal3 + (double)$sumar3;
                    $sumar3 = number_format($sumar3,2,'.','');
                    $subtotal3 = number_format($subtotal3,2,'.','');
                }
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------

            // $getprods = ("select cantidad,precio from $valorcargos2 where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = $obj->selectValorCargos2equipo ($conx, $valorcargos2, $esteid);
            $resgetprods = mysqli_num_rows($getprods2);

            $subtotal4 = 0; $des4 = ""; $desval4 = 0; $esteporcentaje4 = 0;
            $sumar4 = 0;
            if($resgetprods > 0){
                while($res = mysqli_fetch_array($getprods2)){
                    $cantidad = $res['cantidad'];
                    $precio = $res['precio'];
                    $precio = number_format($precio,2,'.','');

                    $sub = (double)$cantidad * (double)$precio;
                    $sub = number_format($sub,2,'.','');

                    $subtotal4 = (double)$subtotal4 + (double)$sub;
                } // del while

                $subtotal4 = number_format($subtotal4,2,'.','');

                $estedes = $obj->selectValorCargosDes4($conx, $valorcargos, $esteid);
                while($dat = mysqli_fetch_array($estedes)){
                    $des4 = $dat['des4'];
                    $desval4 = $dat['desval4'];
                    $sumar4 = $dat['sumar4'];
                }

                if($des4 != ""){
                    if($des4 == "Cantidad"){
                        if($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 < $subtotal4){
                            $subtotal4 = (double)$subtotal4 - (double)$desval4;
                            $desval4 = number_format($desval4,2,'.','');
                            $subtotal4 = number_format($subtotal4,2,'.','');
                        }
                    }

                    if($des4 == "Porcentaje"){
                        if($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 <= 100){
                            $esteporcentaje = (double)$subtotal4* (double)$desval4 / 100;

                            $subtotal4 = (double)$subtotal4 - (double)$esteporcentaje;
                            $subtotal4 = number_format($subtotal4,2,'.','');
                            $esteporcentaje4 = number_format($esteporcentaje,2,'.','');
                        }
                    }
                } // del if($des1 != "")

                if($sumar4 != "" && $sumar4 != 0 && is_numeric($sumar4)){
                    $subtotal4 = (double)$subtotal4 + (double)$sumar4;
                    $sumar4 = number_format($sumar4,2,'.','');
                    $subtotal4 = number_format($subtotal4,2,'.','');
                }
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------

            // $getprods = ("select cantidad,precio from $valorcargos2 where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = $obj->selectValorCargos2servicio ($conx, $valorcargos2, $esteid);
            $resgetprods = mysqli_num_rows($getprods2);

            $subtotal5 = 0; $des5 = ""; $desval5 = 0; $esteporcentaje5 = 0;
            $sumar5 = 0;
            if($resgetprods > 0){
                while($res = mysqli_fetch_array($getprods2)){
                    $cantidad = $res['cantidad'];
                    $precio = $res['precio'];
                    $precio = number_format($precio,2,'.','');

                    $sub = (double)$cantidad * (double)$precio;
                    $sub = number_format($sub,2,'.','');

                    $subtotal5 = (double)$subtotal5 + (double)$sub;
                } // del while

                $subtotal5 = number_format($subtotal5,2,'.','');

                $estedes = $obj->selectValorCargosDes5($conx, $valorcargos, $esteid);
                while($dat = mysqli_fetch_array($estedes)){
                    $des5 = $dat['des5'];
                    $desval5 = $dat['desval5'];
                    $sumar5 = $dat['sumar5'];
                }

                if($des5 != ""){
                    if($des5 == "Cantidad"){
                        if($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 < $subtotal5){
                            $subtotal5 = (double)$subtotal5 - (double)$desval5;
                            $desval5 = number_format($desval5,2,'.','');
                            $subtotal5 = number_format($subtotal5,2,'.','');
                        }
                    }

                    if($des5 == "Porcentaje"){
                        if($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 <= 100){
                            $esteporcentaje = (double)$subtotal5* (double)$desval5 / 100;

                            $subtotal5 = (double)$subtotal5 - (double)$esteporcentaje;
                            $subtotal5 = number_format($subtotal5,2,'.','');
                            $esteporcentaje5 = number_format($esteporcentaje,2,'.','');
                        }
                    }
                } // del if($des1 != "")

                if($sumar5 != "" && $sumar5 != 0 && is_numeric($sumar5)){
                    $subtotal5 = (double)$subtotal5 + (double)$sumar5;
                    $sumar5 = number_format($sumar5,2,'.','');
                    $subtotal5 = number_format($subtotal5,2,'.','');
                }
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------

            // $getprods = ("select cantidad,precio from $valorcargos2 where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = $obj->selectValorCargos2examen ($conx, $valorcargos2, $esteid);
            $resgetprods = mysqli_num_rows($getprods2);

            $subtotal6 = 0; $des6 = ""; $desval6 = 0; $esteporcentaje6 = 0;
            $sumar6 = 0;
            if($resgetprods > 0){
                while($res = mysqli_fetch_array($getprods2)){
                    $cantidad = $res['cantidad'];
                    $precio = $res['precio'];
                    $precio = number_format($precio,2,'.','');

                    $sub = (double)$cantidad * (double)$precio;
                    $sub = number_format($sub,2,'.','');

                    $subtotal6 = (double)$subtotal6 + (double)$sub;
                } // del while

                $subtotal6 = number_format($subtotal6,2,'.','');

                $estedes = $obj->selectValorCargosDes6($conx, $valorcargos, $esteid);
                while($dat = mysqli_fetch_array($estedes)){
                    $des6 = $dat['des6'];
                    $desval6 = $dat['desval6'];
                    $sumar6 = $dat['sumar6'];
                }

                if($des6 != ""){
                    if($des6 == "Cantidad"){
                        if($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 < $subtotal6){
                            $subtotal6 = (double)$subtotal6 - (double)$desval6;
                            $desval6 = number_format($desval6,2,'.','');
                            $subtotal6 = number_format($subtotal6,2,'.','');
                        }
                    }
                    if($des6 == "Porcentaje"){
                        if($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 <= 100){
                            $esteporcentaje = (double)$subtotal6* (double)$desval6 / 100;

                            $subtotal6 = (double)$subtotal6 - (double)$esteporcentaje;
                            $subtotal6 = number_format($subtotal6,2,'.','');
                            $esteporcentaje6 = number_format($esteporcentaje,2,'.','');
                        }
                    }
                } // del if($des1 != "")

                if($sumar6 != "" && $sumar6 != 0 && is_numeric($sumar6)){
                    $subtotal6 = (double)$subtotal6 + (double)$sumar6;
                    $sumar6 = number_format($sumar6,2,'.','');
                    $subtotal6 = number_format($subtotal6,2,'.','');
                }
            }

            //-------------------DEVOLUCIONES----------------------------
            //-----------------------------------------------------------

            // $getprods = ("select cantidad,precio,tipo from $valordevoluciones where cuenta='$esteid' order by nombre asc");
            $getprods2 = $obj->selectValorCargos2Devoluciones ($conx, $valordevoluciones, $esteid);
            $resgetprods = mysqli_num_rows($getprods2);

            $subtotaldev = 0;
            $meddev = 0; $insdev = 0; $inspredev = 0; $alidev = 0; $equdev = 0; $serdev = 0; $exadev = 0;
            $porcenmeddev = 0; $porceninsdev = 0; $porceninspredev = 0; $porcenalidev = 0; $porcenequdev = 0; $porcenserdev = 0; $porcenexadev = 0;

            $estevalortotal = 0;
            if($resgetprods > 0){
                while($res = mysqli_fetch_array($getprods2)){
                    $cantidad = $res['cantidad'];
                    $precio = $res['precio'];
                    $precio = number_format($precio,2,'.','');

                    $tipo = $res['tipo'];

                    $sub = (double)$cantidad * (double)$precio;
                    $sub = number_format($sub,2,'.','');

                    $estevalor = 0;

                    if($tipo == "medicamento"){
                        $meddev = (double)$meddev + (double)$sub;
                        if($des1 == "Porcentaje"){
                            if($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 <= 100){
                            $estevalor = (double)$sub* (double)$desval1 / 100;
                            $porcenmeddev = (double)$porcenmeddev + (double)$estevalor;
                            }
                        }
                    }

                    if($tipo == "insumo"){
                        $insdev = (double)$insdev + (double)$sub;
                        if($des2 == "Porcentaje"){
                            if($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 <= 100){
                            $estevalor = (double)$sub* (double)$desval2 / 100;
                            $porceninsdev = (double)$porceninsdev + (double)$estevalor;
                            }
                        }
                    }

                    if($tipo == "insumo_pres" || $tipo == "medicamento_pres"){
                        $inspredev = (double)$inspredev + (double)$sub;
                        if($des7 == "Porcentaje"){
                            if($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 <= 100){
                                $estevalor = (double)$sub * (double)$desval7 / 100;
                                $porceninspredev = (double)$porceninspredev + (double)$estevalor;
                            }
                        }
                    }

                    if($tipo == "alimento"){
                        $alidev = (double)$alidev + (double)$sub;
                        if($des3 == "Porcentaje"){
                            if($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 <= 100){
                            $estevalor = (double)$sub* (double)$desval3 / 100;
                            $porcenalidev = (double)$porcenalidev + (double)$estevalor;
                            }
                        }
                    }

                    if($tipo == "equipo"){
                        $equdev = (double)$equdev + (double)$sub;
                        if($des4 == "Porcentaje"){
                            if($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 <= 100){
                            $estevalor = (double)$sub* (double)$desval4 / 100;
                            $porcenequdev = (double)$porcenequdev + (double)$estevalor;
                            }
                        }
                    }

                    if($tipo == "servicio"){
                        $serdev = (double)$serdev + (double)$sub;
                        if($des5 == "Porcentaje"){
                            if($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 <= 100){
                            $estevalor = $sub* $desval5 / 100;
                            $porcenserdev = $porcenserdev + $estevalor;
                            }
                        }
                    }

                    if($tipo == "examen"){
                        $exadev = (double)$exadev + (double)$sub;

                        if($des6 == "Porcentaje"){
                            if($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 <= 100){
                            $estevalor = (double)$sub* (double)$desval6 / 100;
                            $porcenexadev = (double)$porcenexadev + (double)$estevalor;
                            }
                        }
                    }

                    $subtotaldev = (double)$subtotaldev + (double)$sub;
                    $estevalortotal = (double)$estevalortotal + (double)$estevalor;
                } // del while
                $subtotaldev = number_format($subtotaldev,2,'.','');
            }

            //-----------------------------------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------------------------------

            $subtotal1condev = (double)$subtotal1 - (double)$meddev + (double)$porcenmeddev;$subtotal1condev = number_format($subtotal1condev,2,'.','');
            $subtotal2condev = (double)$subtotal2 - (double)$insdev + (double)$porceninsdev;$subtotal2condev = number_format($subtotal2condev,2,'.','');
            $subtotal3condev = (double)$subtotal3 - (double)$alidev + (double)$porcenalidev;$subtotal3condev = number_format($subtotal3condev,2,'.','');
            $subtotal4condev = (double)$subtotal4 - (double)$equdev + (double)$porcenequdev;$subtotal4condev = number_format($subtotal4condev,2,'.','');
            $subtotal5condev = (double)$subtotal5 - (double)$serdev + (double)$porcenserdev;$subtotal5condev = number_format($subtotal5condev,2,'.','');
            $subtotal6condev = (double)$subtotal6 - (double)$exadev + (double)$porcenexadev;$subtotal6condev = number_format($subtotal6condev,2,'.','');
            $subtotal7condev = (double)$subtotal7 - (double)$inspredev + (double)$porceninspredev;$subtotal7condev = number_format($subtotal7condev,2,'.','');

            $total = (double)$subtotal1condev + (double)$subtotal2condev + (double)$subtotal3condev + (double)$subtotal4condev + (double)$subtotal5condev + (double)$subtotal6condev + (double)$subtotal7condev;
            $total = number_format($total,2,'.','');

            //---------------------------------------------------------------------------------------------
            //---------------------------------------------------------------------------------------------
            $sumaabonos = 0;
            $totalafterabonos = $total;
            // $getprods = ("select monto from $valorcargos3 where cuenta='$esteid' order by fechapago asc,id asc");
            $getprods2 = $obj->selectMonto ($conx, $valorcargos3, $esteid);
            $resgetabonos = mysqli_num_rows($getprods2);

            if($resgetabonos > 0){
                while($data = mysqli_fetch_array($getprods2)){
                    $montopago = $data['monto'];
                    $sumaabonos = (double)$sumaabonos + (double)$montopago;
                }
                $sumaabonos = number_format($sumaabonos,2,'.','');
                $totalafterabonos = (double)$total - (double)$sumaabonos;
                $totalafterabonos = number_format($totalafterabonos,2,'.','');
            }
            //---------------------------------------------------------------------------------------------

            $descu1 = 0;
            if($des1 != ""){
                if($des1 == "Cantidad"){
                    $descu1 = $desval1;
                }
                if($des1 == "Porcentaje"){
                    $descu1 = $esteporcentaje1;
                }
            }

            $descu2 = 0;
            if($des2 != ""){
                if($des2 == "Cantidad"){
                    $descu2 = $desval2;
                }
                if($des2 == "Porcentaje"){
                    $descu2 = $esteporcentaje2;
                }
            }

            $descu3 = 0;
            if($des3 != ""){
                if($des3 == "Cantidad"){
                    $descu3 = $desval3;
                }
                if($des2 == "Porcentaje"){
                    $descu3 = $esteporcentaje3;
                }
            }

            $descu4 = 0;
            if($des4 != ""){
                if($des4 == "Cantidad"){
                    $descu4 = $desval4;
                }
                if($des4 == "Porcentaje"){
                    $descu4 = $esteporcentaje4;
                }
            }

            $descu5 = 0;
            if($des5 != ""){
                if($des5 == "Cantidad"){
                    $descu5 = $desval5;
                }
                if($des5 == "Porcentaje"){
                    $descu5 = $esteporcentaje5;
                }
            }

            $descu6 = 0;
            if($des6 != ""){
                if($des6 == "Cantidad"){
                    $descu6 = $desval6;
                }
                if($des6 == "Porcentaje"){
                    $descu6 = $esteporcentaje6;
                }
            }

            $descu7 = 0;
            if($des7 != ""){
                if($des7 == "Cantidad"){
                    $descu7 = $desval7;
                }
                if($des7 == "Porcentaje"){
                    $descu7 = $esteporcentaje7;
                }
            }

            //----------------------------------------------------------Prueba para sumar los insumos e insumos dependientes----------------------------------------------------
            $subtotal2condev = ((double)$subtotal2condev + (double)$subtotal7condev);
            $subtotal2condev = number_format($subtotal2condev, 2, '.', '');

            $sumar2 = ((double)$sumar2 + (double)$sumar7);
            $sumar2 = number_format($sumar2, 2, '.', '');

            $descu2 = ((double)$descu2 + (double)$descu7);
            $descu2 = number_format($descu2, 2, '.', '');

            $insdev = ((double) $insdev + (double)$inspredev);
            $insdev = number_format($insdev, 2, '.', '');
            //------------------------------------------------------------------------------------------------------------------------------------------------------------------

            $contador++;
            $estecolor++;

            $existe = $obj->obtenerDesgloseVentas($conx, $id);
            $resexiste = mysqli_num_rows($existe);

            if($seguro_medico == "Si"){
                //--------------------------------------------------------Sacar el porcentaje de la aseguradora y del paciente---------------------------------------------------
                //Formula: p = porcentaje a pagar * monto / 100

                $sindeducible = $total - $deducible;
                $sindeducible = number_format($sindeducible,2,'.','');

                $porcentaje_aseguradora = ($porcentajeaseguradora * $sindeducible) / 100;
                $porcentaje_aseguradora = number_format($porcentaje_aseguradora,2,'.','');
                
                $porcentaje_paciente = $sindeducible - $porcentaje_aseguradora;
                $porcentaje_paciente = number_format($porcentaje_paciente,2,'.','');

                //Obtener el numero de porcentaje a pagar del paciente
                $porcentajepaciente = (100 - $porcentajeaseguradora);

                $allcargos = array($subtotal1condev, $subtotal2condev, $subtotal3condev, $subtotal4condev, $subtotal5condev, $subtotal6condev);
                $cargo_ase = array(); $cargo_pte = array();

                $allsumar = array($sumar1, $sumar2, $sumar3, $sumar4, $sumar5, $sumar6);
                $sumar_pte = array(); $sumar_ase = array();

                $alldesc = array($descu1, $descu2, $descu3, $descu4, $descu5, $descu6);
                $desc_pte = array(); $desc_ase = array();

                $alldevol = array($meddev, $insdev, $alidev, $equdev, $serdev, $exadev);
                $devol_pte = array(); $devol_ase = array();

                //Obtener el porcentaje de cada tipo de cargo para aseguradora y paciente
                $a = 0;
                foreach ($allcargos as $allcargo) {
                    $cargo_ase[$a] = number_format((((((double)$sindeducible * ((double)$porcentajeaseguradora) / 100)) * (double)$allcargo / (double)$total)),2,'.',''); //cargos para aseguradora
                    $cargo_pte[$a] = number_format((((((double)$sindeducible * ((double)$porcentajepaciente) / 100)) * (double)$allcargo / (double)$total)),2,'.',''); //cargos para paciente
                    $a++;
                }

                $b = 0;
                foreach ($allsumar as $allsuma) {
                    $sumar_ase[$b] = number_format((((double)$allsuma * (double)$porcentajeaseguradora) / 100),2,'.','');
                    $sumar_pte[$b] = number_format((((double)$allsuma * (double)$porcentajepaciente) / 100),2,'.','');
                    $b++;
                }

                $c = 0;
                foreach ($alldesc as $alldes) {
                    $desc_ase[$c] = number_format((((double)$alldes * (double)$porcentajeaseguradora) / 100),2,'.','');
                    $desc_pte[$c] = number_format((((double)$alldes * (double)$porcentajepaciente) / 100),2,'.','');
                    $c++;
                }

                $d = 0;
                foreach ($alldevol as $alldevo) {
                    $devol_ase[$d] = number_format((((double)$alldevo * (double)$porcentajeaseguradora) / 100),2,'.','');
                    $devol_pte[$d] = number_format((((double)$alldevo * (double)$porcentajepaciente) / 100),2,'.','');
                    $d++;
                }

                //---------------------------------------------------------------------------------------------------------------------------------------------------------------

                if($resexiste < 1){
                    $insert = $obj->insertdesglose1($conx, $pid, $id, $shownombrepaciente, $eltipo, $id_cliente, $nom_cliente, $fecha, $fecha2, $porcentajeaseguradora,
                    $deducible, $tipo_factura, $valorfactura, $user, $cargo_ase, $sumar_ase, $desc_ase, $devol_ase, $porcentaje_aseguradora, $total);

                    $insert = $obj->insertdesglose2($conx, $pid, $id, $shownombrepaciente, $eltipo, $fecha, $fecha2, $porcentajepaciente, $deducible, $tipo_factura,
                    $valorfactura, $user, $cargo_pte, $sumar_pte, $desc_pte, $devol_pte, $total, $sumaabonos, $porcentaje_paciente);
                    
                }else{
                    $anular = $obj->updateDesgloseVentas($conx, $id);
                    
                    //Si la o las facturas ya han sido pagadas pero se abrio la cuenta y se anularon las facturas anteriores, se tienen que eliminar los registro de pago de las facturas anuladas.
                    $anuladas = $obj->obtenerDesgloseVentasCuenta($conx, $id);
                    while ($data_delete = mysqli_fetch_array($anuladas)) {
                        $id_factura_anulada = $data_delete['id'];
                        $tipo_paciente = $data_delete['tipo_paciente'];
                        $pagada = $data_delete['pagada'];

                        if($pagada == "s"){
                            if($tipo_paciente == "Paciente"){
                                $del = $obj->eliminarPagadaspte($conx, $id_factura_anulada);
                            }else if($tipo_paciente == "Paciente s/Exp"){
                                $del = $obj->eliminarPagadaspteNo($conx, $id_factura_anulada);
                            }
                        }
                    }
    
                    $insert = $obj->insertdesglose3($conx, $pid, $id, $shownombrepaciente, $eltipo, $id_cliente, $nom_cliente, $fecha, $fecha2, $porcentajeaseguradora,$deducible,
                    $tipo_factura, $valorfactura, $user, $cargo_ase, $sumar_ase, $desc_ase, $devol_ase, $total, $porcentaje_aseguradora);

                    $insert = $obj->insertdesglose4($conx, $pid, $id, $shownombrepaciente, $eltipo, $fecha, $fecha2, 
                    $porcentajepaciente, $deducible, $tipo_factura, $valorfactura, $user,$cargo_pte, $sumar_pte, $desc_pte, $devol_pte, $total, $sumaabonos,$porcentaje_paciente);
                }
            }

            if($fact_fraccion == "Si" && $tipo_fraccion == "Tipo de Cargo"){
                if($resexiste < 1){
                    $k = 0;
                    for ($i = 0; $i < count($clients_cargo); $i++) {
                        if (!empty($clients_cargo[$i])) {
                            $client1 = explode(" | ", $clients_cargo[$i]);
                            $id_cliente1 = $client1[0];
                            $nom_cliente1 = $client1[1];

                            
                            $j = 0;
                            foreach ($cargos_totales as $arreglo) {
                                if (!empty($arreglo)) {
                                    $totaldecargos = 0;
                                    $prueba = "";
                                    foreach ($arreglo as $elemento) {
                                        if($elemento == "Medicamentos"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal1condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Insumos"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal2condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Alimentos"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal3condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Renta de Equipos"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal4condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Servicios"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal5condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Examenes"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal6condev;
                                            $prueba = $prueba.",".$elemento;
                                        }
                                    }
                                    $cargostotales[$j] = $totaldecargos;
                                    $prueba2[$j] = $prueba;
                                    $j++;
                                }                                
                            }
                            $insert = $obj->insertdesglose5($conx, $pid, $id, $shownombrepaciente, $eltipo, $id_cliente1, $nom_cliente1, $fecha, $fecha2, 
                            $valorfactura, $user, $prueba2, $k, $subtotal1condev, $sumar1, $descu1, 
                            $meddev, $subtotal2condev, $sumar2, $descu2, $insdev, $subtotal3condev, 
                            $sumar3, $descu3, $alidev, $subtotal4condev, $sumar4, $descu4, $equdev, 
                            $subtotal5condev, $sumar5, $descu5, $serdev, $subtotal6condev, 
                            $sumar6, $descu6, $exadev, $total, $sumaabonos, $cargostotales);

                            $k++;
                        }
                    }
                }else{
                    $anular = $obj->updateDesgloseVentas($conx, $id);
                    
                    //Si la o las facturas ya han sido pagadas pero se abrio la cuenta y se anularon las facturas anteriores, se tienen que eliminar los registro de pago de las facturas anuladas.
                    $anuladas = $obj->obtenerDesgloseVentasCuenta($conx, $id);
                    while ($data_delete = mysqli_fetch_array($anuladas)) {
                        $id_factura_anulada = $data_delete['id'];
                        $tipo_paciente = $data_delete['tipo_paciente'];
                        $pagada = $data_delete['pagada'];

                        if($pagada == "s"){
                            if($tipo_paciente == "Paciente"){
                                $del = $obj->eliminarPagadaspte($conx, $id_factura_anulada);
                            }else if($tipo_paciente == "Paciente s/Exp"){
                                $del = $obj->eliminarPagadaspteNo($conx, $id_factura_anulada);
                            }
                        }
                    }

                    $k = 0;
                    for ($i = 0; $i < count($clients_cargo); $i++) {
                        if (!empty($clients_cargo[$i])) {
                            $client1 = explode(" | ", $clients_cargo[$i]);
                            $id_cliente1 = $client1[0];
                            $nom_cliente1 = $client1[1];

                            
                            $j = 0;
                            $cargos_cliente = array();
                            foreach ($cargos_totales as $arreglo) {
                                if (!empty($arreglo)) {
                                    $totaldecargos = 0;
                                    $prueba = "";
                                    $z = 0;
                                    foreach ($arreglo as $elemento) {
                                        if($elemento == "Medicamentos"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal1condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Insumos"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal2condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Alimentos"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal3condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Renta de Equipos"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal4condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Servicios"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal5condev;
                                            $prueba = $prueba.",".$elemento;
                                        }else if($elemento == "Examenes"){
                                            $totaldecargos = $totaldecargos + (double)$subtotal6condev;
                                            $prueba = $prueba.",".$elemento;
                                        }
                                    }
                                    $cargostotales[$j] = $totaldecargos;
                                    $prueba2[$j] = $prueba;
                                    $j++;
                                }                       
                            }

                            $insert = $obj->insertdesglose6($conx, $pid, $id, $shownombrepaciente, $eltipo, $id_cliente1, $nom_cliente1, $fecha, $fecha2, 
                            $valorfactura, $user, $prueba2, $k, $subtotal1condev, $sumar1, $descu1, 
                            $meddev, $subtotal2condev, $sumar2, $descu2, $insdev, $subtotal3condev, 
                            $sumar3, $descu3, $alidev, $subtotal4condev, $sumar4, $descu4, $equdev, 
                            $subtotal5condev, $sumar5, $descu5, $serdev, $subtotal6condev, 
                            $sumar6, $descu6, $exadev, $total, $sumaabonos, $cargostotales);
                            $k++;
                        }
                    }
                }
            }else if($fact_fraccion == "Si" && $tipo_fraccion == "Porcentajes"){
                if($resexiste < 1){
                    foreach ($clientes_y_porcentajes as $cliente_y_porcentaje) {
                        $clienteid = $cliente_y_porcentaje[0];
                        $cliente = $cliente_y_porcentaje[1];
                        $porcentaje = $cliente_y_porcentaje[2];

                        $allcargos = array($subtotal1condev, $subtotal2condev, $subtotal3condev, $subtotal4condev, $subtotal5condev, $subtotal6condev);
                        $cargo_ase = array(); $cargo_pte = array();

                        $allsumar = array($sumar1, $sumar2, $sumar3, $sumar4, $sumar5, $sumar6);
                        $sumar_pte = array(); $sumar_ase = array();

                        $alldesc = array($descu1, $descu2, $descu3, $descu4, $descu5, $descu6);
                        $desc_pte = array(); $desc_ase = array();

                        $alldevol = array($meddev, $insdev, $alidev, $equdev, $serdev, $exadev);
                        $devol_pte = array(); $devol_ase = array();

                        //Obtener el porcentaje de cada tipo de cargo para aseguradora y paciente
                        $a = 0;
                        foreach ($allcargos as $allcargo) {
                            $cargo_pte[$a] = number_format((((double)$allcargo * (double)$porcentaje) / 100),2,'.','');
                            $a++;
                        }

                        $b = 0;
                        foreach ($allsumar as $allsuma) {
                            $sumar_pte[$b] = number_format((((double)$allsuma * (double)$porcentaje) / 100),2,'.','');
                            $b++;
                        }

                        $c = 0;
                        foreach ($alldesc as $alldes) {
                            $desc_pte[$c] = number_format((((double)$alldes * (double)$porcentaje) / 100),2,'.','');
                            $c++;
                        }

                        $d = 0;
                        foreach ($alldevol as $alldevo) {
                            $devol_pte[$d] = number_format((((double)$alldevo * (double)$porcentaje) / 100),2,'.','');
                            $d++;
                        }
    
                        $cant_pagar = $total * ($porcentaje / 100);
                        $cant_pagar = number_format($cant_pagar,2,'.','');
                        
                        $suma_abonos = $sumaabonos * ($porcentaje / 100);
                        $suma_abonos = number_format($suma_abonos,2,'.','');
    
                        $insert = $obj->insertdesglose7($conx, $pid, $id, $shownombrepaciente, $eltipo, $clienteid, $cliente, $fecha, $fecha2, 
                        $porcentaje, $valorfactura, $user, $cargo_pte, $sumar_pte, $desc_pte, 
                        $devol_pte, $total, $suma_abonos, $cant_pagar);
                    }
                }else{
                    $anular = $obj->updateDesgloseVentas($conx, $id);
                    
                    //Si la o las facturas ya han sido pagadas pero se abrio la cuenta y se anularon las facturas anteriores, se tienen que eliminar los registro de pago de las facturas anuladas.
                    $anuladas = $obj->obtenerDesgloseVentasCuenta($conx, $id);
                    while ($data_delete = mysqli_fetch_array($anuladas)) {
                        $id_factura_anulada = $data_delete['id'];
                        $tipo_paciente = $data_delete['tipo_paciente'];
                        $pagada = $data_delete['pagada'];

                        if($pagada == "s"){
                            if($tipo_paciente == "Paciente"){
                                $del = $obj->eliminarPagadaspte($conx, $id_factura_anulada);
                            }else if($tipo_paciente == "Paciente s/Exp"){
                                $del = $obj->eliminarPagadaspteNo($conx, $id_factura_anulada);
                            }
                        }
                    }

                    foreach ($clientes_y_porcentajes as $cliente_y_porcentaje) {
                        $clienteid = $cliente_y_porcentaje[0];
                        $cliente = $cliente_y_porcentaje[1];
                        $porcentaje = $cliente_y_porcentaje[2];

                        $allcargos = array($subtotal1condev, $subtotal2condev, $subtotal3condev, $subtotal4condev, $subtotal5condev, $subtotal6condev);
                        $cargo_ase = array(); $cargo_pte = array();

                        $allsumar = array($sumar1, $sumar2, $sumar3, $sumar4, $sumar5, $sumar6);
                        $sumar_pte = array(); $sumar_ase = array();

                        $alldesc = array($descu1, $descu2, $descu3, $descu4, $descu5, $descu6);
                        $desc_pte = array(); $desc_ase = array();

                        $alldevol = array($meddev, $insdev, $alidev, $equdev, $serdev, $exadev);
                        $devol_pte = array(); $devol_ase = array();

                        //Obtener el porcentaje de cada tipo de cargo para aseguradora y paciente
                        $a = 0;
                        foreach ($allcargos as $allcargo) {
                            $cargo_pte[$a] = number_format((((double)$allcargo * (double)$porcentaje) / 100),2,'.','');
                            $a++;
                        }

                        $b = 0;
                        foreach ($allsumar as $allsuma) {
                            $sumar_pte[$b] = number_format((((double)$allsuma * (double)$porcentaje) / 100),2,'.','');
                            $b++;
                        }

                        $c = 0;
                        foreach ($alldesc as $alldes) {
                            $desc_pte[$c] = number_format((((double)$alldes * (double)$porcentaje) / 100),2,'.','');
                            $c++;
                        }

                        $d = 0;
                        foreach ($alldevol as $alldevo) {
                            $devol_pte[$d] = number_format((((double)$alldevo * (double)$porcentaje) / 100),2,'.','');
                            $d++;
                        }
    
                        $cant_pagar = $total * ($porcentaje / 100);
                        $cant_pagar = number_format($cant_pagar,2,'.','');
                        
                        $suma_abonos = $sumaabonos * ($porcentaje / 100);
                        $suma_abonos = number_format($suma_abonos,2,'.','');
    
                        $insert = $obj->insertdesglose8($conx, $pid, $id, $shownombrepaciente, $eltipo, $clienteid, 
                        $cliente, $fecha, $fecha2, $porcentaje, $valorfactura, $user, 
                        $cargo_pte, $sumar_pte, $desc_pte, $devol_pte, 
                        $total, $suma_abonos, $cant_pagar);
                    }
                }
                
            }

            if($seguro_medico == "No" && $fact_fraccion = "No" && $tipo_fraccion == ""){
                if($resexiste < 1){
                    $insert = $obj->insertdesglose9($conx, $pid, $id, $shownombrepaciente, $eltipo, 
                    $fecha, $fecha2, $tipo_factura, $valorfactura, $user, 
                    $subtotal1condev, $sumar1, $descu1, $meddev, 
                    $subtotal2condev, $sumar2, $descu2, $insdev, 
                    $subtotal3condev, $sumar3, $descu3, $alidev, 
                    $subtotal4condev, $sumar4, $descu4, $equdev, 
                    $subtotal5condev, $sumar5, $descu5, $serdev, 
                    $subtotal6condev, $sumar6, $descu6, $exadev, 
                    $total, $sumaabonos);
                }else{
                    $anular = $obj->updateDesgloseVentas($conx, $id);
                    
                    //Si la factura ya ha sido pagada pero se abrio la cuenta y se anulo la factura anterior, se tiene que eliminar el registro de pago de la factura anulada.
                    $anuladas = $obj->obtenerDesgloseVentasCuenta($conx, $id);
                    while ($data_delete = mysqli_fetch_array($anuladas)) {
                        $id_factura_anulada = $data_delete['id'];
                        $tipo_paciente = $data_delete['tipo_paciente'];
                        $pagada = $data_delete['pagada'];

                        if($pagada == "s"){
                            if($tipo_paciente == "Paciente"){
                                $del = $obj->eliminarPagadaspte($conx, $id_factura_anulada);
                            }else if($tipo_paciente == "Paciente s/Exp"){
                                $del = $obj->eliminarPagadaspteNo($conx, $id_factura_anulada);
                            }
                        }
                    }

                    $insert = $obj->insertdesglose10($conx, $pid, $id, $shownombrepaciente, $eltipo, 
                    $fecha, $fecha2, $tipo_factura, $valorfactura, $user, 
                    $subtotal1condev, $sumar1, $descu1, $meddev, 
                    $subtotal2condev, $sumar2, $descu2, $insdev, 
                    $subtotal3condev, $sumar3, $descu3, $alidev, 
                    $subtotal4condev, $sumar4, $descu4, $equdev, 
                    $subtotal5condev, $sumar5, $descu5, $serdev, 
                    $subtotal6condev, $sumar6, $descu6, $exadev, 
                    $total, $sumaabonos);
                }
            }
        }
        //-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

        echo "1";

        // disconnectx($conx);
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>"; 
    }
?>