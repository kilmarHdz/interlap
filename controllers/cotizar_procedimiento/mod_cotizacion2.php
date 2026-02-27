<?php
    if(array_key_exists('edad', $_POST) && array_key_exists('cirugia', $_POST)){
        require_once("../../models/conexion-latin1.php");

        $cirugia = trim($_POST['cirugia']);
        $tipo_cirugia = trim($_POST['tipo_cirugia']);
        $paquete = trim($_POST['paquete']);
        $tiempo = trim($_POST['tiempo']);
        $dias = trim($_POST['dias']);
        $anestesia = trim($_POST['anestesia']);
        $edad = trim($_POST['edad']);
        $info = trim($_POST['info']);

        $e1a = trim($_POST['e1a']);
        $e2a = trim($_POST['e2a']);
        $e3a = trim($_POST['e3a']);
        $e4a = trim($_POST['e4a']);
        $e5a = trim($_POST['e5a']);
        $e6a = trim($_POST['e6a']);
        $e7a = trim($_POST['e7a']);

        $c1a = trim($_POST['c1a']);
        $c2a = trim($_POST['c2a']);
        $c3a = trim($_POST['c3a']);
        $c4a = trim($_POST['c4a']);

        $d1a = trim($_POST['d1a']);
        $d2a = trim($_POST['d2a']);
        $d3a = trim($_POST['d3a']);
        $d4a = trim($_POST['d4a']);
        $d5a = trim($_POST['d5a']);

        $area = trim($_POST['area']);
        $id = trim($_POST['id']);

        if($cirugia == ""){
            echo "<div class='mensajeerrorr'><b>Nombre de Cirugía es obligatorio</b></div>";
            exit();
        }

        if($tipo_cirugia == ""){
            echo "<div class='mensajeerrorr'><b>Tipo de Cirugía es obligatorio</b></div>";
            exit();
        }

        if($paquete == ""){
            echo "<div class='mensajeerrorr'><b>Tipo de Paquete es obligatorio</b></div>";
            exit();
        }

        if($tiempo == ""){
            echo "<div class='mensajeerrorr'><b>Tiempo en sala de op. es obligatorio</b></div>";
            exit();
        }

        if($dias == ""){
            echo "<div class='mensajeerrorr'><b>Días de estancia hosp. es obligatorio</b></div>";
            exit();
        }

        if($anestesia == ""){
            echo "<div class='mensajeerrorr'><b>Tipo de anestesia es obligatoria</b></div>";
            exit();
        }

        if($edad == ""){
            echo "<div class='mensajeerrorr'><b>Edad del paciente es obligatoria</b></div>";
            exit();
        }

        if($edad != ""){
            if(!is_numeric($edad)){
                echo "<div class='mensajeerrorr'><b>La edad debe ser cantidad numérica</b></div>";
                exit();
            }
        }

        $enfermedades = "$e1a - $e2a - $e3a - $e4a - $e5a - $e6a - $e7a";
        $equipo_coagulacion = "$c1a - $c2a - $c3a - $c4a";
        $otro_equipo = "$d1a - $d2a - $d3a - $d4a - $d5a";
        $cirugiafinal = $cirugia;

        $hoy = date("Y-m-d");
        $hora = date("H:i");

        $update = "UPDATE cotizar SET cirugia = '$cirugiafinal', tipo_cirugia = '$tipo_cirugia', paquete = '$paquete', tiempo = '$tiempo', dias = '$dias', anestesia = '$anestesia', edad = '$edad', enfermedades = '$enfermedades', equipo_coagulacion = '$equipo_coagulacion', otro_equipo = '$otro_equipo', area_utilizar = '$area', info = '$info' WHERE id = '$id'";
        mysqli_query($conx, $update) or die ("No se pudo");

        $insumos = "SELECT * FROM cotizar WHERE id = $id";
        $insumos2 = mysqli_query($conx, $insumos);
        while ($datos = mysqli_fetch_array($insumos2)) {
            //$insumos3 = $datos['id'];
            $tipo2 = $datos['tipo_cirugia'];
            $paquete2 = $datos['paquete'];
            $tiempo2 = $datos['tiempo'];
            $dias2 = $datos['dias'];
            $anestesia2 = $datos['anestesia'];
            $edad2 = $datos['edad'];
            $area2 = $datos['area_utilizar'];
        }

        $buscar = "SELECT * FROM cotizar_insumos WHERE id_cotizar = '$id'";
        $buscar2 = mysqli_query($conx, $buscar);
        $buscar3 = "";
        while ($datos1 = mysqli_fetch_array($buscar2)) {
            $buscar3 = $buscar3.$datos1['nombre']." - ";
        }

        $agregar3 = "UPDATE cotizar SET otros = '$buscar3' WHERE id = '$id'";
        mysqli_query($conx,$agregar3);

        //---------------------------------------------------------------------------------------------------------------------------------

        //REALIZAR OPERACIONES PARA OBTENER EL RANGO DE PRECIO DE LA OPERACIÓN.

        //SI SE SELECCIONA EL PAQUETE ECONOMICO
        $suma1 = 0;
        $suma4 = 0;
        $suma7 = 0;
        if($paquete2 == "Economico"){
            //-----------------------------------------Tiempo en Sala---------------------------------------------
            $cotizar_tiempo1 = mysqli_query($conx,"SELECT tiempo, economico FROM cotizar_tiempo");
            while ($cotizar_tiempo1a = mysqli_fetch_array($cotizar_tiempo1)) {
                $t_eco_nom = $cotizar_tiempo1a['tiempo'];
                $t_eco = $cotizar_tiempo1a['economico'];

                if($tiempo2 == $t_eco_nom){
                    $suma1 = $suma1 + (double)$t_eco;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Días de Estancia--------------------------------------------
            $cotizar_dias1 = mysqli_query($conx,"SELECT estancia, economico FROM cotizar_dias");
            while ($cotizar_dias1a = mysqli_fetch_array($cotizar_dias1)) {
                $d_dias_nom = $cotizar_dias1a['estancia'];
                $d_dias = $cotizar_dias1a['economico'];

                if($dias2 == $d_dias_nom){
                    $suma1 = $suma1 + (double)$d_dias;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //----------------------------------Equipo de Coagulación Requerido------------------------------------
            $valor_c1a = $c1a; $valor_c2a = $c2a; $valor_c3a = $c3a; $valor_c4a = $c4a;
            $coa_arreglo = array();
            $coa_arreglo[0] = $valor_c1a;
            $coa_arreglo[1] = $valor_c2a;
            $coa_arreglo[2] = $valor_c3a;
            $coa_arreglo[3] = $valor_c4a;
            $cotizar_coagulacion1 = mysqli_query($conx,"SELECT * FROM cotizar_coagulacion");
            while ($cotizar_coagulacion1a = mysqli_fetch_array($cotizar_coagulacion1)) {
                $c_coa_nom = $cotizar_coagulacion1a['nombre'];
                $c_coa = $cotizar_coagulacion1a['economico'];

                for ($i=0; $i < count($coa_arreglo); $i++) { 
                    if($c_coa_nom == $coa_arreglo[$i]){
                        $suma1 = $suma1 + $c_coa;
                    }
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //---------------------------------------Otro Equipo Requerido-----------------------------------------
            $valor_d1a = $d1a; $valor_d2a = $d2a; $valor_d3a = $d3a; $valor_d4a = $d4a; $valor_d5a = $d5a;
            $otro_arreglo = array();
            $otro_arreglo[0] = $valor_d1a;
            $otro_arreglo[1] = $valor_d2a;
            $otro_arreglo[2] = $valor_d3a;
            $otro_arreglo[3] = $valor_d4a;
            $otro_arreglo[4] = $valor_d5a;
            $cotizar_otroequipo1 = mysqli_query($conx,"SELECT * FROM cotizar_otroequipo");
            while ($cotizar_otroequipo1a = mysqli_fetch_array($cotizar_otroequipo1)) {
                $c_otro_nom = $cotizar_otroequipo1a['equipo'];
                $c_otro = $cotizar_otroequipo1a['economico'];

                for ($i=0; $i < count($otro_arreglo); $i++) { 
                    if($c_otro_nom == $otro_arreglo[$i]){
                        $suma1 = $suma1 + $c_otro;
                    }
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Tipo de Anestesia-------------------------------------------
            $cotizar_anestesia1 = mysqli_query($conx,"SELECT * FROM cotizar_anestesia");
            while ($cotizar_anestesia1a = mysqli_fetch_array($cotizar_anestesia1)) {
                $a_anes_nom = $cotizar_anestesia1a['anestesia'];
                $a_anes = $cotizar_anestesia1a['monto'];

                $multi1 = 0;
                if($anestesia2 == $a_anes_nom){
                    $multi1 = $suma1 * (double)$a_anes;
                    $suma4 = $suma4 + $multi1;
                }
            }
            //------------------------------------------Tipo de Cirugía--------------------------------------------
            $cotizar_cirugia1 = mysqli_query($conx,"SELECT * FROM cotizar_cirugia");
            while ($cotizar_cirugia1a = mysqli_fetch_array($cotizar_cirugia1)) {
                $c_ciru_nom = $cotizar_cirugia1a['tipo'];
                $c_ciru = $cotizar_cirugia1a['monto'];

                if($tipo2 == $c_ciru_nom){
                    $suma4 = $suma4 + $c_ciru;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Edad del Paciente-------------------------------------------
            $cotizar_edad1 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '1'");
            while ($cotizar_edad1a = mysqli_fetch_array($cotizar_edad1)) {
                $e_edad_nom = $cotizar_edad1a['edad'];
                $e_edad = $cotizar_edad1a['monto'];

                $multi_edad = 0;
                if($edad2 <= $e_edad_nom){
                    $multi_edad = $suma4 * $e_edad;
                    $suma4 = $suma4 + $multi_edad;
                }
            }

            $cotizar_edad2 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '2'");
            while ($cotizar_edad2a = mysqli_fetch_array($cotizar_edad2)) {
                $e_edad_nom2 = $cotizar_edad2a['edad'];
                $e_edad2 = $cotizar_edad2a['monto'];

                $multi_edad2 = 0;
                if($edad2 >= 61 && $edad2 <= $e_edad_nom2){
                    $multi_edad2 = $suma4 * $e_edad2;
                    $suma4 = $suma4 + $multi_edad2;
                }
            }

            $cotizar_edad3 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '3'");
            while ($cotizar_edad3a = mysqli_fetch_array($cotizar_edad3)) {
                $e_edad_nom3 = $cotizar_edad3a['edad'];
                $e_edad3 = $cotizar_edad3a['monto'];

                $multi_edad3 = 0;
                if($edad2 >= 71 && $edad2 <= $e_edad_nom3){
                    $multi_edad3 = $suma4 * $e_edad3;
                    $suma4 = $suma4 + $multi_edad3;
                }
            }

            $cotizar_edad4 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '4'");
            while ($cotizar_edad4a = mysqli_fetch_array($cotizar_edad4)) {
                $e_edad_nom4 = $cotizar_edad4a['edad'];
                $e_edad4 = $cotizar_edad4a['monto'];

                $multi_edad4 = 0;
                if($edad2 >= $e_edad_nom4){
                    $multi_edad4 = $suma4 * $e_edad4;
                    $suma4 = $suma4 + $multi_edad4;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //---------------------------------------------Enfermedades--------------------------------------------
            $valor_e1a = $e1a; $valor_e2a = $e2a; $valor_e3a = $e3a; $valor_e4a = $e4a; $valor_e5a = $e5a; $valor_e6a = $e6a; $valor_e7a = $e7a;
            $enfer_arreglo = array();
            $enfer_arreglo[0] = $valor_e1a;
            $enfer_arreglo[1] = $valor_e2a;
            $enfer_arreglo[2] = $valor_e3a;
            $enfer_arreglo[3] = $valor_e4a;
            $enfer_arreglo[4] = $valor_e5a;
            $enfer_arreglo[5] = $valor_e6a;
            $enfer_arreglo[6] = $valor_e7a;
            $cotizar_enfermedad1 = mysqli_query($conx,"SELECT * FROM cotizar_enfermedades");
            while ($cotizar_enfermedad1a = mysqli_fetch_array($cotizar_enfermedad1)) {
                $e_enfer_nom = $cotizar_enfermedad1a['nombre'];
                $e_enfer = $cotizar_enfermedad1a['monto'];

                $multi_enfer = 0;
                for ($i=0; $i < count($enfer_arreglo); $i++) { 
                    if($e_enfer_nom == $enfer_arreglo[$i]){
                        $multi_enfer = $suma4 * (double)$e_enfer;
                        $suma4 = $suma4 + $multi_enfer;
                    }
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Área a Utilizar---------------------------------------------
            $cotizar_area1 = mysqli_query($conx,"SELECT * FROM cotizar_area");
            while ($cotizar_area1a = mysqli_fetch_array($cotizar_area1)) {
                $c_area_nom = $cotizar_area1a['area'];
                $c_area = $cotizar_area1a['monto'];

                $multi_area = 0;
                if($area2 == $c_area_nom){
                    $multi_area = $suma4 * $c_area;
                    $suma7 = $suma7 + $multi_area;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            $prueba2 = mysqli_query($conx,"SELECT * FROM cotizar_insumos WHERE id_cotizar = '$id'");
            $total_insumos = 0;
            while ($datos_table = mysqli_fetch_array($prueba2)) {             
                $precio = $datos_table['precio'];
                $cantidad = $datos_table['cantidad'];
                $subtotal = $precio * $cantidad;
                        
                $total_insumos += $subtotal;
            }
            $suma7a = number_format($suma7,2,'.','');
            //--------------------------------------------------------------------------------------------------------
            $monto = $suma7a + $total_insumos;
            $monto_a = number_format($monto,2,'.','');
            //--------------------------------------------------------------------------------------------------------
            //Obtener el 10%
            $des10 = $monto_a * 0.1;
            //Restar el 10%
            $v1 = $monto_a - $des10;
            $v1a = number_format($v1,2,'.','');
            //--------------------------------------------------------------------------------------------------------
            //Obtener el 10%
            $sum10 = $monto_a * 0.1;
            //Sumar el 10%
            $v2 = $monto_a + $sum10;
            $v2a = number_format($v2,2,'.','');
            //--------------------------------------------------------------------------------------------------------
            if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){
                $monto2 = "Costo por Determinar"." a ".$total_insumos;
            }else{
                $monto2 = $v1a." a ".$v2a;
            }
            mysqli_query($conx,"UPDATE cotizar SET monto = '$monto2' WHERE id = '$id'");
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------
        }
        //FIN DEL PAQUETE ECONOMICO

        //---------------------------------------------------------------------------------------------------------------------------------

        //SI SE SELECCIONA EL PAQUETE ESTANDAR
        $suma2 = 0;
        $suma5 = 0;
        $suma8 = 0;
        if($paquete2 == "Estandar"){
            //-----------------------------------------Tiempo en Sala---------------------------------------------
            $cotizar_tiempo1 = mysqli_query($conx,"SELECT tiempo, estandar FROM cotizar_tiempo");
            while ($cotizar_tiempo1a = mysqli_fetch_array($cotizar_tiempo1)) {
                $t_eco_nom = $cotizar_tiempo1a['tiempo'];
                $t_eco = $cotizar_tiempo1a['estandar'];

                if($tiempo2 == $t_eco_nom){
                    $suma2 = $suma2 + (double)$t_eco;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Días de Estancia--------------------------------------------
            $cotizar_dias1 = mysqli_query($conx,"SELECT estancia, estandar FROM cotizar_dias");
            while ($cotizar_dias1a = mysqli_fetch_array($cotizar_dias1)) {
                $d_dias_nom = $cotizar_dias1a['estancia'];
                $d_dias = $cotizar_dias1a['estandar'];

                if($dias2 == $d_dias_nom){
                    $suma2 = $suma2 + (double)$d_dias;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //----------------------------------Equipo de Coagulación Requerido------------------------------------
            $valor_c1a = $c1a; $valor_c2a = $c2a; $valor_c3a = $c3a; $valor_c4a = $c4a;
            $coa_arreglo = array();
            $coa_arreglo[0] = $valor_c1a;
            $coa_arreglo[1] = $valor_c2a;
            $coa_arreglo[2] = $valor_c3a;
            $coa_arreglo[3] = $valor_c4a;
            $cotizar_coagulacion1 = mysqli_query($conx,"SELECT * FROM cotizar_coagulacion");
            while ($cotizar_coagulacion1a = mysqli_fetch_array($cotizar_coagulacion1)) {
                $c_coa_nom = $cotizar_coagulacion1a['nombre'];
                $c_coa = $cotizar_coagulacion1a['estandar'];

                for ($i=0; $i < count($coa_arreglo); $i++) { 
                    if($c_coa_nom == $coa_arreglo[$i]){
                        $suma2 = $suma2 + $c_coa;
                    }
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //---------------------------------------Otro Equipo Requerido-----------------------------------------
            $valor_d1a = $d1a; $valor_d2a = $d2a; $valor_d3a = $d3a; $valor_d4a = $d4a; $valor_d5a = $d5a;
            $otro_arreglo = array();
            $otro_arreglo[0] = $valor_d1a;
            $otro_arreglo[1] = $valor_d2a;
            $otro_arreglo[2] = $valor_d3a;
            $otro_arreglo[3] = $valor_d4a;
            $otro_arreglo[4] = $valor_d5a;
            $cotizar_otroequipo1 = mysqli_query($conx,"SELECT * FROM cotizar_otroequipo");
            while ($cotizar_otroequipo1a = mysqli_fetch_array($cotizar_otroequipo1)) {
                $c_otro_nom = $cotizar_otroequipo1a['equipo'];
                $c_otro = $cotizar_otroequipo1a['estandar'];

                for ($i=0; $i < count($otro_arreglo); $i++) { 
                    if($c_otro_nom == $otro_arreglo[$i]){
                        $suma2 = $suma2 + $c_otro;
                    }
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Tipo de Anestesia-------------------------------------------
            $cotizar_anestesia1 = mysqli_query($conx,"SELECT * FROM cotizar_anestesia");
            while ($cotizar_anestesia1a = mysqli_fetch_array($cotizar_anestesia1)) {
                $a_anes_nom = $cotizar_anestesia1a['anestesia'];
                $a_anes = $cotizar_anestesia1a['monto'];

                $multi1 = 0;
                if($anestesia2 == $a_anes_nom){
                    $multi1 = $suma2 * (double)$a_anes;
                    $suma5 = $suma5 + $multi1;
                }
            }
            //------------------------------------------Tipo de Cirugía--------------------------------------------
            $cotizar_cirugia1 = mysqli_query($conx,"SELECT * FROM cotizar_cirugia");
            while ($cotizar_cirugia1a = mysqli_fetch_array($cotizar_cirugia1)) {
                $c_ciru_nom = $cotizar_cirugia1a['tipo'];
                $c_ciru = $cotizar_cirugia1a['monto'];

                if($tipo2 == $c_ciru_nom){
                    $suma5 = $suma5 + $c_ciru;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Edad del Paciente-------------------------------------------
            $cotizar_edad1 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '1'");
            while ($cotizar_edad1a = mysqli_fetch_array($cotizar_edad1)) {
                $e_edad_nom = $cotizar_edad1a['edad'];
                $e_edad = $cotizar_edad1a['monto'];

                $multi_edad = 0;
                if($edad2 <= $e_edad_nom){
                    $multi_edad = $suma5 * $e_edad;
                    $suma5 = $suma5 + $multi_edad;
                }
            }

            $cotizar_edad2 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '2'");
            while ($cotizar_edad2a = mysqli_fetch_array($cotizar_edad2)) {
                $e_edad_nom2 = $cotizar_edad2a['edad'];
                $e_edad2 = $cotizar_edad2a['monto'];

                $multi_edad2 = 0;
                if($edad2 >= 61 && $edad2 <= $e_edad_nom2){
                    $multi_edad2 = $suma5 * $e_edad2;
                    $suma5 = $suma5 + $multi_edad2;
                }
            }

            $cotizar_edad3 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '3'");
            while ($cotizar_edad3a = mysqli_fetch_array($cotizar_edad3)) {
                $e_edad_nom3 = $cotizar_edad3a['edad'];
                $e_edad3 = $cotizar_edad3a['monto'];

                $multi_edad3 = 0;
                if($edad2 >= 71 && $edad2 <= $e_edad_nom3){
                    $multi_edad3 = ($suma5 * $e_edad3);
                    $suma5 = $suma5 + $multi_edad3;
                }
            }

            $cotizar_edad4 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '4'");
            while ($cotizar_edad4a = mysqli_fetch_array($cotizar_edad4)) {
                $e_edad_nom4 = $cotizar_edad4a['edad'];
                $e_edad4 = $cotizar_edad4a['monto'];

                $multi_edad4 = 0;
                if($edad2 >= $e_edad_nom4){
                    $multi_edad4 = $suma5 * $e_edad4;
                    $suma5 = $suma5 + $multi_edad4;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //---------------------------------------------Enfermedades--------------------------------------------
            $valor_e1a = $e1a; $valor_e2a = $e2a; $valor_e3a = $e3a; $valor_e4a = $e4a; $valor_e5a = $e5a; $valor_e6a = $e6a; $valor_e7a = $e7a;
            $enfer_arreglo = array();
            $enfer_arreglo[0] = $valor_e1a;
            $enfer_arreglo[1] = $valor_e2a;
            $enfer_arreglo[2] = $valor_e3a;
            $enfer_arreglo[3] = $valor_e4a;
            $enfer_arreglo[4] = $valor_e5a;
            $enfer_arreglo[5] = $valor_e6a;
            $enfer_arreglo[6] = $valor_e7a;
            $cotizar_enfermedad1 = mysqli_query($conx,"SELECT * FROM cotizar_enfermedades");
            while ($cotizar_enfermedad1a = mysqli_fetch_array($cotizar_enfermedad1)) {
                $e_enfer_nom = $cotizar_enfermedad1a['nombre'];
                $e_enfer = $cotizar_enfermedad1a['monto'];

                $multi_enfer = 0;
                for ($i=0; $i < count($enfer_arreglo); $i++) { 
                    if($e_enfer_nom == $enfer_arreglo[$i]){
                        $multi_enfer = $suma5 * (double)$e_enfer;
                        $suma5 = $suma5 + $multi_enfer;
                    }
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Área a Utilizar---------------------------------------------
            $cotizar_area1 = mysqli_query($conx,"SELECT * FROM cotizar_area");
            while ($cotizar_area1a = mysqli_fetch_array($cotizar_area1)) {
                $c_area_nom = $cotizar_area1a['area'];
                $c_area = $cotizar_area1a['monto'];

                $multi_area = 0;
                if($area2 == $c_area_nom){
                    $multi_area = $suma5 * $c_area;
                    $suma8 = $suma8 + $multi_area;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------
            $prueba2 = mysqli_query($conx,"SELECT * FROM cotizar_insumos WHERE id_cotizar = '$id'");
            $total_insumos = 0;
            while ($datos_table = mysqli_fetch_array($prueba2)) {             
                $precio = $datos_table['precio'];
                $cantidad = $datos_table['cantidad'];
                $subtotal = $precio * $cantidad;
                        
                $total_insumos += $subtotal;
            }
            $suma8a = number_format($suma8,2,'.','');
            //-----------------------------------------------------------------------------------------------------
            $monto = $suma8a + $total_insumos;
            $monto_b = number_format($monto,2,'.','');
            //-----------------------------------------------------------------------------------------------------
            //Obtener el 10%.
            $des10b = $monto_b * 0.1;
            //Restar el 10%
            $v3 = $monto_b - $des10b;
            $v3a = number_format($v3,2,'.','');
            //-----------------------------------------------------------------------------------------------------
            //Obtener el 10%.
            $sum10b = $monto_b * 0.1;
            //Sumar el 10%.
            $v4 = $monto_b + $sum10b;
            $v4a = number_format($v4,2,'.','');
            //-----------------------------------------------------------------------------------------------------
            if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){
                $monto2 = "Costo por Determinar"." a ".$total_insumos;
            }else{
                $monto2 = $v3a." a ".$v4a;
            }
            mysqli_query($conx,"UPDATE cotizar SET monto = '$monto2' WHERE id = '$id'");
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------
        }
        //FIN DEL PAQUETE ESTANDAR

        //---------------------------------------------------------------------------------------------------------------------------------

        //SI SE SELECCIONA EL PAQUETE PREMIUM
        $suma3 = 0;
        $suma6 = 0;
        $suma9 = 0;
        if($paquete2 == "Premium"){
            //-----------------------------------------Tiempo en Sala---------------------------------------------
            $cotizar_tiempo1 = mysqli_query($conx,"SELECT tiempo, premium FROM cotizar_tiempo");
            while ($cotizar_tiempo1a = mysqli_fetch_array($cotizar_tiempo1)) {
                $t_eco_nom = $cotizar_tiempo1a['tiempo'];
                $t_eco = $cotizar_tiempo1a['premium'];

                if($tiempo2 == $t_eco_nom){
                    $suma3 = $suma3 + (double)$t_eco;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Días de Estancia--------------------------------------------
            $cotizar_dias1 = mysqli_query($conx,"SELECT estancia, premium FROM cotizar_dias");
            while ($cotizar_dias1a = mysqli_fetch_array($cotizar_dias1)) {
                $d_dias_nom = $cotizar_dias1a['estancia'];
                $d_dias = $cotizar_dias1a['premium'];

                if($dias2 == $d_dias_nom){
                    $suma3 = $suma3 + (double)$d_dias;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //----------------------------------Equipo de Coagulación Requerido------------------------------------
            $valor_c1a = $c1a; $valor_c2a = $c2a; $valor_c3a = $c3a; $valor_c4a = $c4a;
            $coa_arreglo = array();
            $coa_arreglo[0] = $valor_c1a;
            $coa_arreglo[1] = $valor_c2a;
            $coa_arreglo[2] = $valor_c3a;
            $coa_arreglo[3] = $valor_c4a;
            $cotizar_coagulacion1 = mysqli_query($conx,"SELECT * FROM cotizar_coagulacion");
            while ($cotizar_coagulacion1a = mysqli_fetch_array($cotizar_coagulacion1)) {
                $c_coa_nom = $cotizar_coagulacion1a['nombre'];
                $c_coa = $cotizar_coagulacion1a['premium'];

                for ($i=0; $i < count($coa_arreglo); $i++) { 
                    if($c_coa_nom == $coa_arreglo[$i]){
                        $suma3 = $suma3 + $c_coa;
                    }
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //---------------------------------------Otro Equipo Requerido-----------------------------------------
            $valor_d1a = $d1a; $valor_d2a = $d2a; $valor_d3a = $d3a; $valor_d4a = $d4a; $valor_d5a = $d5a;
            $otro_arreglo = array();
            $otro_arreglo[0] = $valor_d1a;
            $otro_arreglo[1] = $valor_d2a;
            $otro_arreglo[2] = $valor_d3a;
            $otro_arreglo[3] = $valor_d4a;
            $otro_arreglo[4] = $valor_d5a;
            $cotizar_otroequipo1 = mysqli_query($conx,"SELECT * FROM cotizar_otroequipo");
            while ($cotizar_otroequipo1a = mysqli_fetch_array($cotizar_otroequipo1)) {
                $c_otro_nom = $cotizar_otroequipo1a['equipo'];
                $c_otro = $cotizar_otroequipo1a['premium'];

                for ($i=0; $i < count($otro_arreglo); $i++) { 
                    if($c_otro_nom == $otro_arreglo[$i]){
                        $suma3 = $suma3 + $c_otro;
                    }
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Tipo de Anestesia-------------------------------------------
            $cotizar_anestesia1 = mysqli_query($conx,"SELECT * FROM cotizar_anestesia");
            while ($cotizar_anestesia1a = mysqli_fetch_array($cotizar_anestesia1)) {
                $a_anes_nom = $cotizar_anestesia1a['anestesia'];
                $a_anes = $cotizar_anestesia1a['monto'];

                $multi1 = 0;
                if($anestesia2 == $a_anes_nom){
                    $multi1 = $suma3 * (double)$a_anes;
                    $suma6 = $suma6 + $multi1;
                }
            }
            //------------------------------------------Tipo de Cirugía--------------------------------------------
            $cotizar_cirugia1 = mysqli_query($conx,"SELECT * FROM cotizar_cirugia");
            while ($cotizar_cirugia1a = mysqli_fetch_array($cotizar_cirugia1)) {
                $c_ciru_nom = $cotizar_cirugia1a['tipo'];
                $c_ciru = $cotizar_cirugia1a['monto'];

                if($tipo2 == $c_ciru_nom){
                    $suma6 = $suma6 + $c_ciru;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Edad del Paciente-------------------------------------------
            $cotizar_edad1 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '1'");
            while ($cotizar_edad1a = mysqli_fetch_array($cotizar_edad1)) {
                $e_edad_nom = $cotizar_edad1a['edad'];
                $e_edad = $cotizar_edad1a['monto'];

                $multi_edad = 0;
                if($edad2 <= $e_edad_nom){
                    $multi_edad = $suma6 * $e_edad;
                    $suma6 = $suma6 + $multi_edad;
                }
            }

            $cotizar_edad2 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '2'");
            while ($cotizar_edad2a = mysqli_fetch_array($cotizar_edad2)) {
                $e_edad_nom2 = $cotizar_edad2a['edad'];
                $e_edad2 = $cotizar_edad2a['monto'];

                $multi_edad2 = 0;
                if($edad2 >= 61 && $edad2 <= $e_edad_nom2){
                    $multi_edad2 = $suma6 * $e_edad2;
                    $suma6 = $suma6 + $multi_edad2;
                }
            }

            $cotizar_edad3 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '3'");
            while ($cotizar_edad3a = mysqli_fetch_array($cotizar_edad3)) {
                $e_edad_nom3 = $cotizar_edad3a['edad'];
                $e_edad3 = $cotizar_edad3a['monto'];

                $multi_edad3 = 0;
                if($edad2 >= 71 && $edad2 <= $e_edad_nom3){
                    $multi_edad3 = $suma6 * $e_edad3;
                    $suma6 = $suma6 + $multi_edad3;
                }
            }

            $cotizar_edad4 = mysqli_query($conx,"SELECT * FROM cotizar_edad WHERE id = '4'");
            while ($cotizar_edad4a = mysqli_fetch_array($cotizar_edad4)) {
                $e_edad_nom4 = $cotizar_edad4a['edad'];
                $e_edad4 = $cotizar_edad4a['monto'];

                $multi_edad4 = 0;
                if($edad2 >= $e_edad_nom4){
                    $multi_edad4 = $suma6 * $e_edad4;
                    $suma6 = $suma6 + $multi_edad4;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //---------------------------------------------Enfermedades--------------------------------------------
            $valor_e1a = $e1a; $valor_e2a = $e2a; $valor_e3a = $e3a; $valor_e4a = $e4a; $valor_e5a = $e5a; $valor_e6a = $e6a; $valor_e7a = $e7a;
            $enfer_arreglo = array();
            $enfer_arreglo[0] = $valor_e1a;
            $enfer_arreglo[1] = $valor_e2a;
            $enfer_arreglo[2] = $valor_e3a;
            $enfer_arreglo[3] = $valor_e4a;
            $enfer_arreglo[4] = $valor_e5a;
            $enfer_arreglo[5] = $valor_e6a;
            $enfer_arreglo[6] = $valor_e7a;
            $cotizar_enfermedad1 = mysqli_query($conx,"SELECT * FROM cotizar_enfermedades");
            while ($cotizar_enfermedad1a = mysqli_fetch_array($cotizar_enfermedad1)) {
                $e_enfer_nom = $cotizar_enfermedad1a['nombre'];
                $e_enfer = $cotizar_enfermedad1a['monto'];

                $multi_enfer = 0;
                for ($i=0; $i < count($enfer_arreglo); $i++) { 
                    if($e_enfer_nom == $enfer_arreglo[$i]){
                        $multi_enfer = $suma6 * (double)$e_enfer;
                        $suma6 = $suma6 + $multi_enfer;
                    }
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Área a Utilizar---------------------------------------------
            $cotizar_area1 = mysqli_query($conx,"SELECT * FROM cotizar_area");
            while ($cotizar_area1a = mysqli_fetch_array($cotizar_area1)) {
                $c_area_nom = $cotizar_area1a['area'];
                $c_area = $cotizar_area1a['monto'];

                $multi_area = 0;
                if($area2 == $c_area_nom){
                    $multi_area = $suma6 * $c_area;
                    $suma9 = $suma9 + $multi_area;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------
            $prueba2 = mysqli_query($conx,"SELECT * FROM cotizar_insumos WHERE id_cotizar = '$id'");
            $total_insumos = 0;
            while ($datos_table = mysqli_fetch_array($prueba2)) {             
                $precio = $datos_table['precio'];
                $cantidad = $datos_table['cantidad'];
                $subtotal = $precio * $cantidad;
                        
                $total_insumos += $subtotal;
            }
            $suma9a = number_format($suma9,2,'.','');
            //-----------------------------------------------------------------------------------------------------
            $monto = $suma9a + $total_insumos;
            $monto_c = number_format($monto,2,'.','');
            //-----------------------------------------------------------------------------------------------------
            //Obtener el 10%.
            $des10c = $monto_c * 0.1;
            //Restar el 10%.
            $v5 = $monto_c - $des10c;
            $v5a = number_format($v5,2,'.','');
            //-----------------------------------------------------------------------------------------------------
            //Obtener el 10%.
            $sum10c = $monto_c * 0.1;
            //Sumar el 10%.
            $v6 = $monto_c + $sum10c;
            $v6a = number_format($v6,2,'.','');
            //-----------------------------------------------------------------------------------------------------
            if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){
                $monto2 = "Costo por Determinar"." a ".$total_insumos;
            }else{
                $monto2 = $v5a." a ".$v6a;
            }
            mysqli_query($conx,"UPDATE cotizar SET monto = '$monto2' WHERE id = '$id'");
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------
        }
        //FIN DEL PAQUETE PREMIUM

        //---------------------------------------------------------------------------------------------------------------------------------

        echo "1";

        exit();
    }else{
        $CUATRO = <<<CUATRO
            <script language="JavaScript" type="text/javascript">
                <!--
                    window.location="../index.php";
                -->
            </script>
        CUATRO;
        echo $CUATRO;
    }
?>