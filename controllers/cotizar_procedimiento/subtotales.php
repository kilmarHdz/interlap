<?php
    if(array_key_exists('tipo_cirugia', $_POST)){ 
        require_once("../../models/conexion-latin1.php");

        $tipo_cirugia = trim($_POST['tipo_cirugia']);
        $paquete = trim($_POST['paquete']);
        $tiempo = trim($_POST['tiempo']);
        $dias = trim($_POST['dias']);
        $anestesia = trim($_POST['anestesia']);
        $edad = trim($_POST['edad']);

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

        $enfermedades = "$e1a - $e2a - $e3a - $e4a - $e5a - $e6a - $e7a";

        $equipo_coagulacion = "$c1a - $c2a - $c3a - $c4a";

        $otro_equipo = "$d1a - $d2a - $d3a - $d4a - $d5a";

        //--------------------------------------------------------------------------------------------------------------------------------
        //--------------------------------------------------------------------------------------------------------------------------------
        //--------------------------------------------------------------------------------------------------------------------------------

        //SI SE SELECCIONA EL PAQUETE ECONOMICO
        $suma1 = 0;
        $suma4 = 0;
        $suma7 = 0;
        if($paquete == "Economico"){
            //-----------------------------------------Tiempo en Sala---------------------------------------------
            $cotizar_tiempo1 = mysqli_query($conx,"select tiempo, economico from cotizar_tiempo");
            while ($cotizar_tiempo1a = mysqli_fetch_array($cotizar_tiempo1)) {
                $t_eco_nom = $cotizar_tiempo1a['tiempo'];
                $t_eco = $cotizar_tiempo1a['economico'];

                if($tiempo == $t_eco_nom){
                    $suma1 = $suma1 + (double)$t_eco;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Días de Estancia--------------------------------------------
            $cotizar_dias1 = mysqli_query($conx,"select estancia, economico from cotizar_dias");
            while ($cotizar_dias1a = mysqli_fetch_array($cotizar_dias1)) {
                $d_dias_nom = $cotizar_dias1a['estancia'];
                $d_dias = $cotizar_dias1a['economico'];

                if($dias == $d_dias_nom){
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
            $cotizar_coagulacion1 = mysqli_query($conx,"select * from cotizar_coagulacion");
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
            $cotizar_otroequipo1 = mysqli_query($conx,"select * from cotizar_otroequipo");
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
            $cotizar_anestesia1 = mysqli_query($conx,"select * from cotizar_anestesia");
            while ($cotizar_anestesia1a = mysqli_fetch_array($cotizar_anestesia1)) {
                $a_anes_nom = $cotizar_anestesia1a['anestesia'];
                $a_anes = $cotizar_anestesia1a['monto'];

                $multi1 = 0;
                if($anestesia == $a_anes_nom){
                    $multi1 = $suma1 * (double)$a_anes;
                    $suma4 = $suma4 + $multi1;
                }
            }
            //------------------------------------------Tipo de Cirugía--------------------------------------------
            $cotizar_cirugia1 = mysqli_query($conx,"select * from cotizar_cirugia");
            while ($cotizar_cirugia1a = mysqli_fetch_array($cotizar_cirugia1)) {
                $c_ciru_nom = $cotizar_cirugia1a['tipo'];
                $c_ciru = $cotizar_cirugia1a['monto'];

                if($tipo_cirugia == $c_ciru_nom){
                    $suma4 = $suma4 + $c_ciru;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Edad del Paciente-------------------------------------------
            $cotizar_edad1 = mysqli_query($conx,"select * from cotizar_edad where id='1'");
            while ($cotizar_edad1a = mysqli_fetch_array($cotizar_edad1)) {
                $e_edad_nom = $cotizar_edad1a['edad'];
                $e_edad = $cotizar_edad1a['monto'];

                $multi_edad = 0;
                if($edad <= $e_edad_nom){
                    $multi_edad = $suma4 * $e_edad;
                    $suma4 = $suma4 + $multi_edad;
                }
            }

            $cotizar_edad2 = mysqli_query($conx,"select * from cotizar_edad where id='2'");
            while ($cotizar_edad2a = mysqli_fetch_array($cotizar_edad2)) {
                $e_edad_nom2 = $cotizar_edad2a['edad'];
                $e_edad2 = $cotizar_edad2a['monto'];

                $multi_edad2 = 0;
                if($edad >= 61 && $edad <= $e_edad_nom2){
                    $multi_edad2 = $suma4 * $e_edad2;
                    $suma4 = $suma4 + $multi_edad2;
                }
            }

            $cotizar_edad3 = mysqli_query($conx,"select * from cotizar_edad where id='3'");
            while ($cotizar_edad3a = mysqli_fetch_array($cotizar_edad3)) {
                $e_edad_nom3 = $cotizar_edad3a['edad'];
                $e_edad3 = $cotizar_edad3a['monto'];

                $multi_edad3 = 0;
                if($edad >= 71 && $edad <= $e_edad_nom3){
                    $multi_edad3 = $suma4 * $e_edad3;
                    $suma4 = $suma4 + $multi_edad3;
                }
            }

            $cotizar_edad4 = mysqli_query($conx,"select * from cotizar_edad where id='4'");
            while ($cotizar_edad4a = mysqli_fetch_array($cotizar_edad4)) {
                $e_edad_nom4 = $cotizar_edad4a['edad'];
                $e_edad4 = $cotizar_edad4a['monto'];

                $multi_edad4 = 0;
                if($edad >= $e_edad_nom4){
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
            $cotizar_enfermedad1 = mysqli_query($conx,"select * from cotizar_enfermedades");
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
            $cotizar_area1 = mysqli_query($conx,"select * from cotizar_area");
            while ($cotizar_area1a = mysqli_fetch_array($cotizar_area1)) {
                $c_area_nom = $cotizar_area1a['area'];
                $c_area = $cotizar_area1a['monto'];

                $multi_area = 0;
                if($area == $c_area_nom){
                    $multi_area = $suma4 * $c_area;
                    $suma7 = $suma7 + $multi_area;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            $suma7a = number_format($suma7,2,'.','');
            
            echo "<div id='div_cal1' align='center'>US$ $suma7a</div>";
        }
        //FIN DEL PAQUETE ECONOMICO

        //---------------------------------------------------------------------------------------------------------------------------------

        //SI SE SELECCIONA EL PAQUETE ESTANDAR
        $suma2 = 0;
        $suma5 = 0;
        $suma8 = 0;
        if($paquete == "Estandar"){
            //-----------------------------------------Tiempo en Sala---------------------------------------------
            $cotizar_tiempo1 = mysqli_query($conx,"select tiempo, estandar from cotizar_tiempo");
            while ($cotizar_tiempo1a = mysqli_fetch_array($cotizar_tiempo1)) {
                $t_eco_nom = $cotizar_tiempo1a['tiempo'];
                $t_eco = $cotizar_tiempo1a['estandar'];

                if($tiempo == $t_eco_nom){
                    $suma2 = $suma2 + (double)$t_eco;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Días de Estancia--------------------------------------------
            $cotizar_dias1 = mysqli_query($conx,"select estancia, estandar from cotizar_dias");
            while ($cotizar_dias1a = mysqli_fetch_array($cotizar_dias1)) {
                $d_dias_nom = $cotizar_dias1a['estancia'];
                $d_dias = $cotizar_dias1a['estandar'];

                if($dias == $d_dias_nom){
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
            $cotizar_coagulacion1 = mysqli_query($conx,"select * from cotizar_coagulacion");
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
            $cotizar_otroequipo1 = mysqli_query($conx,"select * from cotizar_otroequipo");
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
            $cotizar_anestesia1 = mysqli_query($conx,"select * from cotizar_anestesia");
            while ($cotizar_anestesia1a = mysqli_fetch_array($cotizar_anestesia1)) {
                $a_anes_nom = $cotizar_anestesia1a['anestesia'];
                $a_anes = $cotizar_anestesia1a['monto'];

                $multi1 = 0;
                if($anestesia == $a_anes_nom){
                    $multi1 = $suma2 * $a_anes;
                    $suma5 = $suma5 + $multi1;
                }
            }
            //------------------------------------------Tipo de Cirugía--------------------------------------------
            $cotizar_cirugia1 = mysqli_query($conx,"select * from cotizar_cirugia");
            while ($cotizar_cirugia1a = mysqli_fetch_array($cotizar_cirugia1)) {
                $c_ciru_nom = $cotizar_cirugia1a['tipo'];
                $c_ciru = $cotizar_cirugia1a['monto'];

                if($tipo_cirugia == $c_ciru_nom){
                    $suma5 = $suma5 + $c_ciru;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Edad del Paciente-------------------------------------------
            $cotizar_edad1 = mysqli_query($conx,"select * from cotizar_edad where id='1'");
            while ($cotizar_edad1a = mysqli_fetch_array($cotizar_edad1)) {
                $e_edad_nom = $cotizar_edad1a['edad'];
                $e_edad = $cotizar_edad1a['monto'];

                $multi_edad = 0;
                if($edad <= $e_edad_nom){
                    $multi_edad = $suma5 * $e_edad;
                    $suma5 = $suma5 + $multi_edad;
                }
            }

            $cotizar_edad2 = mysqli_query($conx,"select * from cotizar_edad where id='2'");
            while ($cotizar_edad2a = mysqli_fetch_array($cotizar_edad2)) {
                $e_edad_nom2 = $cotizar_edad2a['edad'];
                $e_edad2 = $cotizar_edad2a['monto'];

                $multi_edad2 = 0;
                if($edad >= 61 && $edad <= $e_edad_nom2){
                    $multi_edad2 = $suma5 * $e_edad2;
                    $suma5 = $suma5 + $multi_edad2;
                }
            }

            $cotizar_edad3 = mysqli_query($conx,"select * from cotizar_edad where id='3'");
            while ($cotizar_edad3a = mysqli_fetch_array($cotizar_edad3)) {
                $e_edad_nom3 = $cotizar_edad3a['edad'];
                $e_edad3 = $cotizar_edad3a['monto'];

                $multi_edad3 = 0;
                if($edad >= 71 && $edad <= $e_edad_nom3){
                    $multi_edad3 = ($suma5 * $e_edad3);
                    $suma5 = $suma5 + $multi_edad3;
                }
            }

            $cotizar_edad4 = mysqli_query($conx,"select * from cotizar_edad where id='4'");
            while ($cotizar_edad4a = mysqli_fetch_array($cotizar_edad4)) {
                $e_edad_nom4 = $cotizar_edad4a['edad'];
                $e_edad4 = $cotizar_edad4a['monto'];

                $multi_edad4 = 0;
                if($edad >= $e_edad_nom4){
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
            $cotizar_enfermedad1 = mysqli_query($conx,"select * from cotizar_enfermedades");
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
            $cotizar_area1 = mysqli_query($conx,"select * from cotizar_area");
            while ($cotizar_area1a = mysqli_fetch_array($cotizar_area1)) {
                $c_area_nom = $cotizar_area1a['area'];
                $c_area = $cotizar_area1a['monto'];

                $multi_area = 0;
                if($area == $c_area_nom){
                    $multi_area = $suma5 * $c_area;
                    $suma8 = $suma8 + $multi_area;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            $suma8a = number_format($suma8,2,'.','');
            
            echo "<div id='div_cal1' align='center'>US$ $suma8a</div>";
            //-----------------------------------------------------------------------------------------------------
        }
        //FIN DEL PAQUETE ESTANDAR

        //---------------------------------------------------------------------------------------------------------------------------------

        //SI SE SELECCIONA EL PAQUETE PREMIUM
        $suma3 = 0;
        $suma6 = 0;
        $suma9 = 0;
        if($paquete == "Premium"){
            //-----------------------------------------Tiempo en Sala---------------------------------------------
            $cotizar_tiempo1 = mysqli_query($conx,"select tiempo, premium from cotizar_tiempo");
            while ($cotizar_tiempo1a = mysqli_fetch_array($cotizar_tiempo1)) {
                $t_eco_nom = $cotizar_tiempo1a['tiempo'];
                $t_eco = $cotizar_tiempo1a['premium'];

                if($tiempo == $t_eco_nom){
                    $suma3 = $suma3 + (double)$t_eco;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Días de Estancia--------------------------------------------
            $cotizar_dias1 = mysqli_query($conx,"select estancia, premium from cotizar_dias");
            while ($cotizar_dias1a = mysqli_fetch_array($cotizar_dias1)) {
                $d_dias_nom = $cotizar_dias1a['estancia'];
                $d_dias = $cotizar_dias1a['premium'];

                if($dias == $d_dias_nom){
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
            $cotizar_coagulacion1 = mysqli_query($conx,"select * from cotizar_coagulacion");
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
            $cotizar_otroequipo1 = mysqli_query($conx,"select * from cotizar_otroequipo");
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
            $cotizar_anestesia1 = mysqli_query($conx,"select * from cotizar_anestesia");
            while ($cotizar_anestesia1a = mysqli_fetch_array($cotizar_anestesia1)) {
                $a_anes_nom = $cotizar_anestesia1a['anestesia'];
                $a_anes = $cotizar_anestesia1a['monto'];

                $multi1 = 0;
                if($anestesia == $a_anes_nom){
                    $multi1 = $suma3 * $a_anes;
                    $suma6 = $suma6 + $multi1;
                }
            }
            //------------------------------------------Tipo de Cirugía--------------------------------------------
            $cotizar_cirugia1 = mysqli_query($conx,"select * from cotizar_cirugia");
            while ($cotizar_cirugia1a = mysqli_fetch_array($cotizar_cirugia1)) {
                $c_ciru_nom = $cotizar_cirugia1a['tipo'];
                $c_ciru = $cotizar_cirugia1a['monto'];

                if($tipo_cirugia == $c_ciru_nom){
                    $suma6 = $suma6 + $c_ciru;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------Edad del Paciente-------------------------------------------
            $cotizar_edad1 = mysqli_query($conx,"select * from cotizar_edad where id='1'");
            while ($cotizar_edad1a = mysqli_fetch_array($cotizar_edad1)) {
                $e_edad_nom = $cotizar_edad1a['edad'];
                $e_edad = $cotizar_edad1a['monto'];

                $multi_edad = 0;
                if($edad <= $e_edad_nom){
                    $multi_edad = $suma6 * $e_edad;
                    $suma6 = $suma6 + $multi_edad;
                }
            }

            $cotizar_edad2 = mysqli_query($conx,"select * from cotizar_edad where id='2'");
            while ($cotizar_edad2a = mysqli_fetch_array($cotizar_edad2)) {
                $e_edad_nom2 = $cotizar_edad2a['edad'];
                $e_edad2 = $cotizar_edad2a['monto'];

                $multi_edad2 = 0;
                if($edad >= 61 && $edad <= $e_edad_nom2){
                    $multi_edad2 = $suma6 * $e_edad2;
                    $suma6 = $suma6 + $multi_edad2;
                }
            }

            $cotizar_edad3 = mysqli_query($conx,"select * from cotizar_edad where id='3'");
            while ($cotizar_edad3a = mysqli_fetch_array($cotizar_edad3)) {
                $e_edad_nom3 = $cotizar_edad3a['edad'];
                $e_edad3 = $cotizar_edad3a['monto'];

                $multi_edad3 = 0;
                if($edad >= 71 && $edad <= $e_edad_nom3){
                    $multi_edad3 = $suma6 * $e_edad3;
                    $suma6 = $suma6 + $multi_edad3;
                }
            }

            $cotizar_edad4 = mysqli_query($conx,"select * from cotizar_edad where id='4'");
            while ($cotizar_edad4a = mysqli_fetch_array($cotizar_edad4)) {
                $e_edad_nom4 = $cotizar_edad4a['edad'];
                $e_edad4 = $cotizar_edad4a['monto'];

                $multi_edad4 = 0;
                if($edad >= $e_edad_nom4){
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
            $cotizar_enfermedad1 = mysqli_query($conx,"select * from cotizar_enfermedades");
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
            $cotizar_area1 = mysqli_query($conx,"select * from cotizar_area");
            while ($cotizar_area1a = mysqli_fetch_array($cotizar_area1)) {
                $c_area_nom = $cotizar_area1a['area'];
                $c_area = $cotizar_area1a['monto'];

                $multi_area = 0;
                if($area == $c_area_nom){
                    $multi_area = $suma6 * $c_area;
                    $suma9 = $suma9 + $multi_area;
                }
            }
            //-----------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------
            $suma9a = number_format($suma9,2,'.','');

            echo "<div id='div_cal1' align='center'>US$ $suma9a</div>";
            //-----------------------------------------------------------------------------------------------------
        }
        //FIN DEL PAQUETE PREMIUM
    }
?>