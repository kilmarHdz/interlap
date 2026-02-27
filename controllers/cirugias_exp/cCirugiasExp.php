<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
    require_once("./models/conexion-latin1.php");
    require_once("./models/cirugias_exp/mCirugiasExp.php");

    $obj = new CirugiasExp();

    switch ($ac_cirugias_exp) {
        case 1: //Mostrar formulario para Agregar Cx con Expediente.
            $user = $_SESSION["vsUser"];
            $rol = $_SESSION["vsRol"];

            if($rol === 1 || $rol === 2 || $rol === 9 || $rol === 10 || $rol === 11 || $rol === 12 || $rol === 15 || $rol === 16){ //Roles Gerencial y Administrador.
                require("./views/cirugias_exp/vAddFormCirugiaExp.php");
            }else if($rol === 3 || $rol === 5 || $rol === 6){ //Rol Enfermeria.
                require("./views/cirugias_exp/vAddFormCirugiaExpEnfMed.php");
            }
            break;
        case 2: //Capturar los datos del formulario de admins y guardarlos en la base de datos.
            $paciente = trim($_POST['id_pac']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $desde = trim($_POST['desde']);
            $duracion_cirugia = trim($_POST['duracion_cirugia']);
            $tipodecirugia = trim($_POST['procedimiento_con_exp']);
            $nombre_especifico = trim($_POST['nom_especifico_pro_con_exp']);
            $cirujanoprincipal_nom = trim($_POST['cirujano_principal_exp']);
            $nombre_primerayudante = trim($_POST['primerayudante']);
            $nombre_segundoayudante = trim($_POST['segundoayudante']);
            $nombre_anestesiologo = trim($_POST['anestesiologo_con_exp']);
            $nombre_enfermera = trim($_POST['enfermera']);

            $nom_circulante = trim($_POST['circulante']);
            
            $nombre_asesor = trim($_POST['asesor_cirugia']);
            $hospital = trim($_POST['hospital']);
            $quirofano = trim($_POST['quirofano']);
            $cotizacion = trim($_POST['cotizacion']);
            $pagador = trim($_POST['pagador']);
            $nom_pagador = trim($_POST['nom_pagador']);
            $tipo_paquete = trim($_POST['tipo_paquete']);
            $presupuesto = trim($_POST['presupuesto']);
            $user_login = $_SESSION["vsUser"];
            $pid = $paciente;

            $hoy = date("Y-m-d");
            $hora = date("H:i");

            function calcularHoraHasta($hora, $sumar) {
                // Obtener las horas y minutos de la hora ingresada
                list($horaBase, $minutoBase) = explode(':', $hora);

                // Convertir las horas y minutos a enteros
                $horaBase = intval($horaBase);
                $minutoBase = intval($minutoBase);

                // Convertir la fracción de hora a minutos
                $minutosSumar = $sumar * 60;

                // Calcular la hora hasta
                $horaHasta = $horaBase;
                $minutoHasta = $minutoBase + $minutosSumar;

                // Verificar si se supera los 59 minutos
                if ($minutoHasta >= 60) {
                    $horaHasta += floor($minutoHasta / 60);
                    $minutoHasta %= 60;
                }

                // Verificar si se supera las 23:59
                if ($horaHasta >= 24) {
                    $horaHasta %= 24;
                }

                // Formatear la hora hasta en el formato HH:MM
                $horaHasta = sprintf('%02d:%02d', $horaHasta, $minutoHasta);

                return $horaHasta;
            }

            $resultado_cirujano = $obj->ObtenerUser($conx, $cirujanoprincipal_nom);
            while ($datos2 = $resultado_cirujano->fetch_array()) {
                $cirujanoprincipal = $datos2['login'];
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_primerayudante != ""){
                $resultado_ayudanteuno = $obj->ObtenerUser($conx, $nombre_primerayudante);
                while ($datos4 = $resultado_ayudanteuno->fetch_array()) {
                    $primerayudante = $datos4['login'];
                }
            }else{
                $primerayudante = "";
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_segundoayudante != ""){
                $resultado_ayudantedos = $obj->ObtenerUser($conx, $nombre_segundoayudante);
                while ($datos5 = $resultado_ayudantedos->fetch_array()) {
                    $segundoayudante = $datos5['login'];
                }
            }else{
                $segundoayudante = "";
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_anestesiologo != ""){
                $resultado_anestesiologo = $obj->ObtenerUser($conx, $nombre_anestesiologo);
                while ($datos3 = $resultado_anestesiologo->fetch_array()) {
                    $anestesiologo = $datos3['login'];
                }
            }else{
                $anestesiologo = "";
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_enfermera != ""){
                $resultado_enfermera = $obj->ObtenerUser($conx, $nombre_enfermera);
                while ($datos6 = $resultado_enfermera->fetch_array()) {
                    $enfermera = $datos6['login'];
                }
            }else{
                $enfermera = "";
            }

            if($nom_circulante != ""){
                $resultado_circulante = $obj->ObtenerUser($conx, $nom_circulante);
                while ($datos6 = $resultado_circulante->fetch_array()) {
                    $circulante = $datos6['login'];
                }
            }else{
                $circulante = "";
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_asesor != ""){
                $resultado_asesor = $obj->ObtenerUserAsesor($conx, $nombre_asesor);
                while ($datos7 = $resultado_asesor->fetch_array()) {
                    $asesor = $datos7['login'];
                }
            }else{
                $asesor = "";
            }

            //------------------------------------------------------------------------------------------------

            $hasta = calcularHoraHasta($desde, $duracion_cirugia);

            $timestampdesde = $fechacirugia." ".$desde.":00";
            $timestamphasta = $fechacirugia." ".$hasta.":00";

            $resultado1 = $obj->ObtenerNombrePaciente($conx, $pid);
            while($info = $resultado1->fetch_array()){
                $event_name = "Cirugia de ".$info['nombre1']." ".$info['nombre2']." ".$info['apellido1']." ".$info['apellido2'];
                $pacientefull = $info['nombre1']." ".$info['nombre2']." ".$info['apellido1']." ".$info['apellido2'];
            }

            $detalles = $tipodecirugia." con el Dr. ".$cirujanoprincipal_nom." en Quirófano: $quirofano";

            $resultado2 = $obj->ChequearEvento($conx, $cirujanoprincipal, $timestampdesde, $timestamphasta);
            if($resultado2 < 1){
                $resultado3 = $obj->ChequearQuirofano($conx, $quirofano, $timestampdesde, $timestamphasta);
                if($resultado3 < 1){
                    $obj->InsertarEvent($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $pid, $hoy, $cirujanoprincipal, $quirofano);

                    $resultado4 = $obj->ObtUltimoIdEvent($conx);
                    while ($datos_events = $resultado4->fetch_array()) {
                        $esteidagenda = $datos_events['event_id'];
                    }

                    if($cotizacion != ""){
                        $obj->InsertarCirugia($conx, $pid, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $hoy, $hora, $esteidagenda, $asesor, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $cotizacion);

                        $obj->ActualizarCotizacion($conx, $cotizacion);

                        //Traer el ID de la cirugia programada.
                        $resultado5 = $obj->UltimaProgramada($conx);
                        while ($dat = $resultado5->fetch_array()) {
                            $id_cirugia = $dat['id'];
                        }

                        $resultado6 = $obj->TraerCotizacion($conx, $cotizacion);
                        while ($dat2 = $resultado6->fetch_array()) {
                            $id_cotizar = $dat2['id'];
                            $especialidad = $dat2['especialidad'];
                            $cirugia = $dat2['cirugia'];
                            $tipo_cirugia = $dat2['tipo_cirugia'];
                            $paquete = $dat2['paquete'];
                            $tiempo = $dat2['tiempo'];
                            $dias = $dat2['dias'];
                            $anestesia = $dat2['anestesia'];
                            $edad = $dat2['edad'];
                            $otros = $dat2['otros'];
                            $info = $dat2['info'];
                            $fecha = $dat2['fecha'];
                            $usuario = $dat2['usuario'];
                            $enfermedades = $dat2['enfermedades'];
                            $equipo_coagulacion = $dat2['equipo_coagulacion'];
                            $otro_equipo = $dat2['otro_equipo'];
                            $area_utilizar = $dat2['area_utilizar'];
                            $monto = $dat2['monto'];
                        }

                        $obj->InsertarDetallesCirugia($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $id_cirugia);

                        $resultado7 = $obj->UltimoDetalleCirugia($conx);
                        while ($dat4 = $resultado7->fetch_array()) {
                            $id_det_ciru = $dat4['id'];
                        }

                        $resultado8 = $obj->ObtenerInsumos($conx, $id_cotizar);

                        $insumos2 = $obj->CantObtenerInsumos($conx, $id_cotizar);
                        if($insumos2 != 0){
                            while ($dat3 = $resultado8->fetch_array()) {
                                $id_insumo = $dat3['id'];
                                $codigo = $dat3['codigo'];
                                $nombre = $dat3['nombre'];
                                $itemid = $dat3['itemid'];
                                $precio = $dat3['precio'];
                                $cantidad = $dat3['cantidad'];
                                $tipo = $dat3['tipo'];
                                $id_cotizar = $dat3['id_cotizar'];

                                $obj->InsertarNecesidadesCirugia($conx, $codigo, $nombre, $itemid, $precio, $cantidad, $tipo, $id_det_ciru);
                            }
                        }else{
                            $resultado9 = $obj->ObtenerPaquetePres($conx, $cirugia);
                            while($data6 = $resultado9->fetch_array()){
                                $id_paquete = $data6['id'];
                            }

                            $resultado10 = $obj->ObtenerInsumosPres($conx, $id_paquete);
                            while ($dat5 = $resultado10->fetch_array()) {
                                $id_insumo = $dat5['id'];
                                $codigo = $dat5['codigo'];
                                $nombre = $dat5['nombre'];
                                $itemid = $dat5['itemid'];
                                $cantidad = $dat5['cantidad'];
                                $tipo = $dat5['tipo'];

                                $obj->InsertarNecesidadesCirugia2($conx, $codigo, $nombre, $itemid, $cantidad, $tipo, $id_det_ciru);
                            }
                        }

                        echo "<script>"."Swal.fire({
                            icon: 'success',
                            title: 'Cirugía programada exitosamente.',
                            text: '',
                            confirmButtonText: 'Aceptar',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            stopKeydownPropagation: false,
                            showConfirmButton: false,
                            html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',
                        })"."</script>";
                    }else{
                        $obj->InsertarCirugia($conx, $pid, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $hoy, $hora, $esteidagenda, $asesor, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $cotizacion);

                        echo "<script>"."Swal.fire({
                            icon: 'success',
                            title: 'Cirugía programada exitosamente.',
                            text: '',
                            confirmButtonText: 'Aceptar',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            stopKeydownPropagation: false,
                            showConfirmButton: false,
                            html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',
                        })"."</script>";
                    }
                }else{
                    echo "<div class='mensajeerror'><b>Ya existe un procedimiento programado para este Quirófano en este período</b></div>";
                    exit();
                }
            }else{
                echo "<div class='mensajeerror'><b>Este especialista ya tiene una cita o cirugía asignada en este período</b></div>";
                exit();
            }
            break;
        case 3: //Capturar los datos del formulario de médicos y enfermeros y guardarlos en la base de datos.
            $paciente = trim($_POST['id_pac']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $desde = trim($_POST['desde']);
            $duracion_cirugia = trim($_POST['duracion_cirugia']);
            $tipodecirugia = trim($_POST['procedimiento_con_exp']);
            $nombre_especifico = trim($_POST['nom_especifico_pro_con_exp']);
            $cirujanoprincipal_nom = trim($_POST['cirujano_principal_exp']);
            $nombre_primerayudante = trim($_POST['primerayudante']);
            $nombre_segundoayudante = trim($_POST['segundoayudante']);
            $nombre_anestesiologo = trim($_POST['anestesiologo_con_exp']);
            $nombre_enfermera = trim($_POST['enfermera']);

            $nom_circulante = trim($_POST['circulante']);

            $nombre_asesor = trim($_POST['asesor_cirugia']);
            $hospital = trim($_POST['hospital']);
            $quirofano = trim($_POST['quirofano']);
            $cotizacion = "";
            $pagador = "";
            $nom_pagador = "";
            $tipo_paquete = "";
            $presupuesto = "";
            $user_login = $_SESSION["vsUser"];
            $pid = $paciente;

            $hoy = date("Y-m-d");
            $hora = date("H:i");

            function calcularHoraHasta($hora, $sumar) {
                // Obtener las horas y minutos de la hora ingresada
                list($horaBase, $minutoBase) = explode(':', $hora);

                // Convertir las horas y minutos a enteros
                $horaBase = intval($horaBase);
                $minutoBase = intval($minutoBase);

                // Convertir la fracción de hora a minutos
                $minutosSumar = $sumar * 60;

                // Calcular la hora hasta
                $horaHasta = $horaBase;
                $minutoHasta = $minutoBase + $minutosSumar;

                // Verificar si se supera los 59 minutos
                if ($minutoHasta >= 60) {
                    $horaHasta += floor($minutoHasta / 60);
                    $minutoHasta %= 60;
                }

                // Verificar si se supera las 23:59
                if ($horaHasta >= 24) {
                    $horaHasta %= 24;
                }

                // Formatear la hora hasta en el formato HH:MM
                $horaHasta = sprintf('%02d:%02d', $horaHasta, $minutoHasta);

                return $horaHasta;
            }

            $resultado_cirujano = $obj->ObtenerUser($conx, $cirujanoprincipal_nom);
            while ($datos2 = $resultado_cirujano->fetch_array()) {
                $cirujanoprincipal = $datos2['login'];
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_primerayudante != ""){
                $resultado_ayudanteuno = $obj->ObtenerUser($conx, $nombre_primerayudante);
                while ($datos4 = $resultado_ayudanteuno->fetch_array()) {
                    $primerayudante = $datos4['login'];
                }
            }else{
                $primerayudante = "";
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_segundoayudante != ""){
                $resultado_ayudantedos = $obj->ObtenerUser($conx, $nombre_segundoayudante);
                while ($datos5 = $resultado_ayudantedos->fetch_array()) {
                    $segundoayudante = $datos5['login'];
                }
            }else{
                $segundoayudante = "";
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_anestesiologo != ""){
                $resultado_anestesiologo = $obj->ObtenerUser($conx, $nombre_anestesiologo);
                while ($datos3 = $resultado_anestesiologo->fetch_array()) {
                    $anestesiologo = $datos3['login'];
                }
            }else{
                $anestesiologo = "";
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_enfermera != ""){
                $resultado_enfermera = $obj->ObtenerUser($conx, $nombre_enfermera);
                while ($datos6 = $resultado_enfermera->fetch_array()) {
                    $enfermera = $datos6['login'];
                }
            }else{
                $enfermera = "";
            }

            if($nom_circulante != ""){
                $resultado_circulante = $obj->ObtenerUser($conx, $nom_circulante);
                while ($datos6 = $resultado_circulante->fetch_array()) {
                    $circulante = $datos6['login'];
                }
            }else{
                $circulante = "";
            }

            //------------------------------------------------------------------------------------------------

            if($nombre_asesor != ""){
                $resultado_asesor = $obj->ObtenerUserAsesor($conx, $nombre_asesor);
                while ($datos7 = $resultado_asesor->fetch_array()) {
                    $asesor = $datos7['login'];
                }
            }else{
                $asesor = "";
            }

            //------------------------------------------------------------------------------------------------

            $hasta = calcularHoraHasta($desde, $duracion_cirugia);

            $timestampdesde = $fechacirugia." ".$desde.":00";
            $timestamphasta = $fechacirugia." ".$hasta.":00";

            $resultado1 = $obj->ObtenerNombrePaciente($conx, $pid);
            while($info = $resultado1->fetch_array()){
                $event_name = "Cirugia de ".$info['nombre1']." ".$info['nombre2']." ".$info['apellido1']." ".$info['apellido2'];
                $pacientefull = $info['nombre1']." ".$info['nombre2']." ".$info['apellido1']." ".$info['apellido2'];
            }

            $detalles = $tipodecirugia." con el Dr. ".$cirujanoprincipal_nom." en Quirófano: $quirofano";

            $resultado2 = $obj->ChequearEvento($conx, $cirujanoprincipal, $timestampdesde, $timestamphasta);
            if($resultado2 < 1){
                $resultado3 = $obj->ChequearQuirofano($conx, $quirofano, $timestampdesde, $timestamphasta);
                if($resultado3 < 1){
                    $obj->InsertarEvent($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $pid, $hoy, $cirujanoprincipal, $quirofano);

                    $resultado4 = $obj->ObtUltimoIdEvent($conx);
                    while ($datos_events = $resultado4->fetch_array()) {
                        $esteidagenda = $datos_events['event_id'];
                    }

                    if($cotizacion != ""){
                        $obj->InsertarCirugia($conx, $pid, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $hoy, $hora, $esteidagenda, $asesor, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $cotizacion);

                        $obj->ActualizarCotizacion($conx, $cotizacion);

                        //Traer el ID de la cirugia programada.
                        $resultado5 = $obj->UltimaProgramada($conx);
                        while ($dat = $resultado5->fetch_array()) {
                            $id_cirugia = $dat['id'];
                        }

                        $resultado6 = $obj->TraerCotizacion($conx, $cotizacion);
                        while ($dat2 = $resultado6->fetch_array()) {
                            $id_cotizar = $dat2['id'];
                            $especialidad = $dat2['especialidad'];
                            $cirugia = $dat2['cirugia'];
                            $tipo_cirugia = $dat2['tipo_cirugia'];
                            $paquete = $dat2['paquete'];
                            $tiempo = $dat2['tiempo'];
                            $dias = $dat2['dias'];
                            $anestesia = $dat2['anestesia'];
                            $edad = $dat2['edad'];
                            $otros = $dat2['otros'];
                            $info = $dat2['info'];
                            $fecha = $dat2['fecha'];
                            $usuario = $dat2['usuario'];
                            $enfermedades = $dat2['enfermedades'];
                            $equipo_coagulacion = $dat2['equipo_coagulacion'];
                            $otro_equipo = $dat2['otro_equipo'];
                            $area_utilizar = $dat2['area_utilizar'];
                            $monto = $dat2['monto'];
                        }

                        $obj->InsertarDetallesCirugia($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $id_cirugia);

                        $resultado7 = $obj->UltimoDetalleCirugia($conx);
                        while ($dat4 = $resultado7->fetch_array()) {
                            $id_det_ciru = $dat4['id'];
                        }

                        $resultado8 = $obj->ObtenerInsumos($conx, $id_cotizar);

                        $insumos2 = $obj->CantObtenerInsumos($conx, $id_cotizar);
                        if($insumos2 != 0){
                            while ($dat3 = $resultado8->fetch_array()) {
                                $id_insumo = $dat3['id'];
                                $codigo = $dat3['codigo'];
                                $nombre = $dat3['nombre'];
                                $itemid = $dat3['itemid'];
                                $precio = $dat3['precio'];
                                $cantidad = $dat3['cantidad'];
                                $tipo = $dat3['tipo'];
                                $id_cotizar = $dat3['id_cotizar'];

                                $obj->InsertarNecesidadesCirugia($conx, $codigo, $nombre, $itemid, $precio, $cantidad, $tipo, $id_det_ciru);
                            }
                        }else{
                            $resultado9 = $obj->ObtenerPaquetePres($conx, $cirugia);
                            while($data6 = $resultado9->fetch_array()){
                                $id_paquete = $data6['id'];
                            }

                            $resultado10 = $obj->ObtenerInsumosPres($conx, $id_paquete);
                            while ($dat5 = $resultado10->fetch_array()) {
                                $id_insumo = $dat5['id'];
                                $codigo = $dat5['codigo'];
                                $nombre = $dat5['nombre'];
                                $itemid = $dat5['itemid'];
                                $cantidad = $dat5['cantidad'];
                                $tipo = $dat5['tipo'];

                                $obj->InsertarNecesidadesCirugia2($conx, $codigo, $nombre, $itemid, $cantidad, $tipo, $id_det_ciru);
                            }
                        }

                        echo "<script>"."Swal.fire({
                            icon: 'success',
                            title: 'Cirugía programada exitosamente.',
                            text: '',
                            confirmButtonText: 'Aceptar',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            stopKeydownPropagation: false,
                            showConfirmButton: false,
                            html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',
                        })"."</script>";
                    }else{
                        $obj->InsertarCirugia($conx, $pid, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $hoy, $hora, $esteidagenda, $asesor, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $cotizacion);

                        echo "<script>"."Swal.fire({
                            icon: 'success',
                            title: 'Cirugía programada exitosamente.',
                            text: '',
                            confirmButtonText: 'Aceptar',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            stopKeydownPropagation: false,
                            showConfirmButton: false,
                            html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',
                        })"."</script>";
                    }
                }else{
                    echo "<div class='mensajeerror'><b>Ya existe un procedimiento programado para este Quirófano en este período</b></div>";
                    exit();
                }
            }else{
                echo "<div class='mensajeerror'><b>Este especialista ya tiene una cita o cirugía asignada en este período</b></div>";
                exit();
            }
            break;
        case 4: //Mostrar formulario para Modificar Cx con Expediente.
            $user = $_SESSION["vsUser"];
            $rol = $_SESSION["vsRol"];

            $resultado1 = $obj->ObtenerCirugiaID($conx, $id);
            while($datos = $resultado1->fetch_array()){
                $fechacirugia = $datos['fechacirugia'];
                $desde = $datos['desde'];
                $hasta = $datos['hasta'];
                $duracion_cirugia = $datos['duracion_cirugia'];
                $pid = $datos['pid'];
                $tipodecirugia = $datos['tipodecirugia'];
                $nombre_especifico = $datos['nombre_especifico'];
                $cirujanoprincipal = $datos['cirujanoprincipal'];
                $primerayudante = $datos['primerayudante'];
                $segundoayudante = $datos['segundoayudante'];
                $anestesiologo = $datos['anestesiologo'];
                $enfermera = $datos['enfermera'];
                $circulante = $datos['circulante'];
                $hospital = $datos['hospital'];
                $asesor = $datos['asesor'];
                $quirofano = $datos['quirofano'];
                $pagador = $datos['pagador'];
                $nombre_pagador = $datos['nombre_pagador'];
                $tipo_paquete = $datos['tipo_paquete'];
                $presupuesto = $datos['presupuesto'];
                $modificado_por = $datos['modificado_por'];
            }

            $resultado2 = $obj->NombreCirujano($conx, $cirujanoprincipal);
            while ($datos2 = $resultado2->fetch_array()) {
                $nombre_cirujano = $datos2['nombre'];
            }

            if($anestesiologo != ""){
                $resultado3 = $obj->NombreAnestesiologo($conx, $anestesiologo);
                while ($datos3 = $resultado3->fetch_array()) {
                    $nombre_anestesiologo = $datos3['nombre'];
                }
            }else{
                $nombre_anestesiologo = "";
            }

            if($primerayudante != ""){
                $resultado4 = $obj->NombrePrimerAyudante($conx, $primerayudante);
                while ($datos4 = $resultado4->fetch_array()) {
                    $nombre_primerayudante = $datos4['nombre'];
                }
            }else{
                $nombre_primerayudante = "";
            }

            if($segundoayudante != ""){
                $resultado5 = $obj->NombreSegundoAyudante($conx, $segundoayudante);
                while ($datos5 = $resultado5->fetch_array()) {
                    $nombre_segundoayudante = $datos5['nombre'];
                }
            }else{
                $nombre_segundoayudante = "";
            }

            if($enfermera != ""){
                $resultado6 = $obj->NombreEnfermera($conx, $enfermera);
                while ($datos6 = $resultado6->fetch_array()) {
                    $nombre_enfermera = $datos6['nombre'];
                }
            }else{
                $nombre_enfermera = "";
            }

            if($circulante != ""){
                $resultado8 = $obj->NombreEnfermera($conx, $circulante);
                while ($datos8 = $resultado8->fetch_array()) {
                    $nombre_circulante = $datos8['nombre'];
                }
            }else{
                $nombre_circulante = "";
            }

            if($asesor != ""){
                $resultado7 = $obj->NombreAsesor($conx, $asesor);
                while ($datos7 = $resultado7->fetch_array()) {
                    $nombre_asesor = $datos7['nombre'];
                }
            }else{
                $nombre_asesor = "";
            }

            $cotizacion = mysqli_query($conx, "select * from detalles_cirugia where id_cirugia = '$id'");
            $cotizacion2 = mysqli_num_rows($cotizacion);

            while ($cotizacion3 = mysqli_fetch_array($cotizacion)) {
                $id_det_cotizacion = $cotizacion3['id'];
                $nom_cotizacion = $cotizacion3['cirugia'];
            }

            function calcularHoras($horaInicial, $horaFinal) {
                $inicio = strtotime($horaInicial);
                $fin = strtotime($horaFinal);

                $diferencia = $fin - $inicio;            

                // Convertir la diferencia en horas
                $horas = floor($diferencia / (60 * 60));

                return $horas;
            }

            if($duracion_cirugia == ""){
                $duracion_cirugia = calcularHoras($desde, $hasta);
            }

            $opcionesduracion = ["", "0.5", "1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14"];

            if($rol === 1 || $rol === 2 || $rol === 9 || $rol === 10 || $rol === 11 || $rol === 15 || $rol === 16){ //Roles Gerencial y Administrador.
                require("./views/cirugias_exp/vModFormCirugiaExp.php");
            }else if($rol === 3 || $rol === 5){ //Rol Enfermeria.
                require("./views/cirugias_exp/vModFormCirugiaExpEnfMed.php");
            }
            break;
        case 5: //Guardar la información actualizada del formulario para Admins en la base de datos.
            $user = $_SESSION["vsUser"];
            $paciente = trim($_POST['id_pac']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $desde = trim($_POST['desde']);
            $duracion_cirugia = trim($_POST['duracion_cirugia']);
            $tipodecirugia = trim($_POST['procedimiento_con_exp']);
            $nombre_especifico = trim($_POST['nom_especifico_pro_con_exp']);
            $cirujanoprincipal_nom = trim($_POST['cirujano_principal_exp']);
            $nombre_primerayudante = trim($_POST['primerayudante']);
            $nombre_segundoayudante = trim($_POST['segundoayudante']);
            $nombre_anestesiologo = trim($_POST['anestesiologo_con_exp']);
            $nombre_enfermera = trim($_POST['enfermera']);
            $nombre_circulante = trim($_POST['circulante']);
            $nombre_asesor = trim($_POST['asesor_cirugia']);
            $hospital = trim($_POST['hospital']);
            $quirofano = trim($_POST['quirofano']);
            $cirugiaid = trim($_POST['cirugiaid']);
            $idcotizacion = trim($_POST['cotizacion']);
            $pagador = trim($_POST['pagador']);
            $nom_pagador = trim($_POST['nom_pagador']);
            $tipo_paquete = trim($_POST['tipo_paquete']);
            $presupuesto = trim($_POST['presupuesto']);
            $user_login = $_SESSION["vsUser"];
            $pid = $paciente;

            $hoy = date("Y-m-d");
            $hora = date("H:i");

            $modificado_por = trim($_POST['modificado_por']);
            date_default_timezone_set('America/El_Salvador');
            $hora_mod = date("H:i:s");
            $fecha_mod = date("d-m-Y");

            $update_user = $obj->ObtenerQuienModifico($conx, $user);
            while ($data_update = $update_user->fetch_array()) {
                $nombre_quien = $data_update['nombre'];
                $apellido_quien = $data_update['apellido'];
            }
            $nombre_completo_quien = $nombre_quien." ".$apellido_quien;

            if($modificado_por == "" || $modificado_por == NULL){
                $mod_por = "(".$nombre_completo_quien." - ".$fecha_mod." ".$hora_mod.")";
            }else{
                $mod_por = $modificado_por.", (".$nombre_completo_quien." - ".$fecha_mod." ".$hora_mod.")";
            }


            function calcularHoraHasta($hora, $sumar) {
                // Obtener las horas y minutos de la hora ingresada
                list($horaBase, $minutoBase) = explode(':', $hora);

                // Convertir las horas y minutos a enteros
                $horaBase = intval($horaBase);
                $minutoBase = intval($minutoBase);

                // Convertir la fracción de hora a minutos
                $minutosSumar = $sumar * 60;

                // Calcular la hora hasta
                $horaHasta = $horaBase;
                $minutoHasta = $minutoBase + $minutosSumar;

                // Verificar si se supera los 59 minutos
                if ($minutoHasta >= 60) {
                    $horaHasta += floor($minutoHasta / 60);
                    $minutoHasta %= 60;
                }

                // Verificar si se supera las 23:59
                if ($horaHasta >= 24) {
                    $horaHasta %= 24;
                }

                // Formatear la hora hasta en el formato HH:MM
                $horaHasta = sprintf('%02d:%02d', $horaHasta, $minutoHasta);

                return $horaHasta;
            }

            $hasta = calcularHoraHasta($desde, $duracion_cirugia);

            $resultado_cirujano = $obj->ObtenerUser($conx, $cirujanoprincipal_nom);
            while ($datos2 = $resultado_cirujano->fetch_array()) {
                $cirujanoprincipal = $datos2['login'];
            }

            //------------------------------------------------------------------------------------------------
            if($nombre_primerayudante != ""){
                $resultado_ayudanteuno = $obj->ObtenerUser($conx, $nombre_primerayudante);
                while ($datos4 = $resultado_ayudanteuno->fetch_array()) {
                    $primerayudante = $datos4['login'];
                }
            }else{
                $primerayudante = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_segundoayudante != ""){
                $resultado_ayudantedos = $obj->ObtenerUser($conx, $nombre_segundoayudante);
                while ($datos5 = $resultado_ayudantedos->fetch_array()) {
                    $segundoayudante = $datos5['login'];
                }
            }else{
                $segundoayudante = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_anestesiologo != ""){
                $resultado_anestesiologo = $obj->ObtenerUser($conx, $nombre_anestesiologo);
                while ($datos3 = $resultado_anestesiologo->fetch_array()) {
                    $anestesiologo = $datos3['login'];
                }
            }else{
                $anestesiologo = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_enfermera != ""){
                $resultado_enfermera = $obj->ObtenerUser($conx, $nombre_enfermera);
                while ($datos6 = $resultado_enfermera->fetch_array()) {
                    $enfermera = $datos6['login'];
                }
            }else{
                $enfermera = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_circulante != ""){
                $resultado_circulante = $obj->ObtenerUser($conx, $nombre_circulante);
                while ($datos8 = $resultado_circulante->fetch_array()) {
                    $circulante = $datos8['login'];
                }
            }else{
                $circulante = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_asesor != ""){
                $resultado_asesor = $obj->ObtenerUserAsesor($conx, $nombre_asesor);
                while ($datos7 = $resultado_asesor->fetch_array()) {
                    $asesor = $datos7['login'];
                }
            }else{
                $asesor = "";
            }
            //------------------------------------------------------------------------------------------------

            $timestampdesde = $fechacirugia." ".$desde.":00";
            $timestamphasta = $fechacirugia." ".$hasta.":00";

            //------------------------------------------------------------------------------------------------------------------------------------------------------

            $resultado1 = $obj->ObtenerNombrePaciente($conx, $pid);
            while($info = $resultado1->fetch_array()){
                $event_name = "Cirugia de ".$info['nombre1']." ".$info['nombre2']." ".$info['apellido1']." ".$info['apellido2'];
            }

            $detalles = $tipodecirugia." con el Dr. ".$cirujanoprincipal_nom." en Quirófano: $quirofano";

            $resultado2 = $obj->ObtenerIdEvent($conx, $cirugiaid);
            while ($datos2 = $resultado2->fetch_array()) {
                $esteidagenda = $datos2['event_id'];
            }

            //Actualizar la información en la tabla "events".
            $obj->ActualizarEvents($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $pid, $cirujanoprincipal, $quirofano, $esteidagenda);

            $resultado3 = $obj->VerificarInstrumentista($conx, $paciente, $fechacirugia);

            $verificar = $obj->VerificarCantInstrumentista($conx, $paciente, $fechacirugia);
            if($verificar != 0){
                while ($datos3 = $resultado3->fetch_array()){
                    $instrumentista = $datos3['instrumentista'];
                }
            }else{
                $instrumentista = "";
            }

            if($idcotizacion != ""){
                $resultado4 = $obj->TraerCotizacion($conx, $idcotizacion);
                while ($dat2 = $resultado4->fetch_array()) {
                    $id_cotizar = $dat2['id'];
                    $especialidad = $dat2['especialidad'];
                    $cirugia = $dat2['cirugia'];
                    $tipo_cirugia = $dat2['tipo_cirugia'];
                    $paquete = $dat2['paquete'];
                    $tiempo = $dat2['tiempo'];
                    $dias = $dat2['dias'];
                    $anestesia = $dat2['anestesia'];
                    $edad = $dat2['edad'];
                    $otros = $dat2['otros'];
                    $info = $dat2['info'];
                    $fecha = $dat2['fecha'];
                    $usuario = $dat2['usuario'];
                    $enfermedades = $dat2['enfermedades'];
                    $equipo_coagulacion = $dat2['equipo_coagulacion'];
                    $otro_equipo = $dat2['otro_equipo'];
                    $area_utilizar = $dat2['area_utilizar'];
                    $monto = $dat2['monto'];
                }

                $obj->InsertarDetallesCirugia($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $cirugiaid);

                $resultado5 = $obj->UltimoDetalleCirugia($conx);
                while ($dat4 = $resultado5->fetch_array()) {
                    $id_det_ciru = $dat4['id'];
                }

                $resultado6 = $obj->ObtenerInsumos($conx, $id_cotizar);

                $insumos2 = $obj->CantObtenerInsumos($conx, $id_cotizar);
                if($insumos2 != 0){
                    while ($dat3 = $resultado6->fetch_array()) {
                        $id_insumo = $dat3['id'];
                        $codigo = $dat3['codigo'];
                        $nombre = $dat3['nombre'];
                        $itemid = $dat3['itemid'];
                        $precio = $dat3['precio'];
                        $cantidad = $dat3['cantidad'];
                        $tipo = $dat3['tipo'];
                        $id_cotizar = $dat3['id_cotizar'];

                        $obj->InsertarNecesidadesCirugia($conx, $codigo, $nombre, $itemid, $precio, $cantidad, $tipo, $id_det_ciru);
                    }
                }else{
                    $resultado7 = $obj->ObtenerPaquetePres($conx, $cirugia);
                    while($data6 = $resultado7->fetch_array()){
                        $id_paquete = $data6['id'];
                    }

                    $resultado8 = $obj->ObtenerInsumosPres($conx, $id_paquete);
                    while ($dat5 = $resultado8->fetch_array()) {
                        $id_insumo = $dat5['id'];
                        $codigo = $dat5['codigo'];
                        $nombre = $dat5['nombre'];
                        $itemid = $dat5['itemid'];
                        $cantidad = $dat5['cantidad'];
                        $tipo = $dat5['tipo'];

                        $obj->InsertarNecesidadesCirugia2($conx, $codigo, $nombre, $itemid, $cantidad, $tipo, $id_det_ciru);
                    }
                }

                $obj->ActualizarCirugia2($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $asesor, $quirofano, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $idcotizacion, $mod_por, $cirugiaid);

                $obj->ActualizarCotizacion($conx, $idcotizacion);
            }else{
                $obj->ActualizarCirugia1($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $asesor, $quirofano, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $mod_por, $cirugiaid);
            }

            try {
                if($nombre_enfermera == $instrumentista && $nombre_enfermera != ""){
                    $obj->ActualizarOperatorio1($conx, $cirujanoprincipal_nom, $nombre_primerayudante, $nombre_segundoayudante, $nombre_anestesiologo, $nombre_enfermera, $paciente);
                }else{
                    $obj->ActualizarOperatorio2($conx, $cirujanoprincipal_nom, $nombre_primerayudante, $nombre_segundoayudante, $nombre_anestesiologo, $nombre_enfermera, $paciente, $fechacirugia);
                }

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Cirugía modificada exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',
                })"."</script>";
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al modificar Cirugía.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            //------------------------------------------------------------------------------------------------------------------------------------------------------
            break;
        case 6: //Guardar la información actualizada del formulario para usuarios Médicos y Enfermeras en la base de datos.
            $user = $_SESSION["vsUser"];
            $paciente = trim($_POST['id_pac']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $desde = trim($_POST['desde']);
            $duracion_cirugia = trim($_POST['duracion_cirugia']);
            $tipodecirugia = trim($_POST['procedimiento_con_exp']);
            $nombre_especifico = trim($_POST['nom_especifico_pro_con_exp']);
            $cirujanoprincipal_nom = trim($_POST['cirujano_principal_exp']);
            $nombre_primerayudante = trim($_POST['primerayudante']);
            $nombre_segundoayudante = trim($_POST['segundoayudante']);
            $nombre_anestesiologo = trim($_POST['anestesiologo_con_exp']);
            $nombre_enfermera = trim($_POST['enfermera']);
            $nombre_circulante = trim($_POST['circulante']);
            $nombre_asesor = trim($_POST['asesor_cirugia']);
            $hospital = trim($_POST['hospital']);
            $quirofano = trim($_POST['quirofano']);
            $cirugiaid = trim($_POST['cirugiaid']);
            //$idcotizacion = trim($_POST['cotizacion']);
            $user_login = $_SESSION["vsUser"];
            $pid = $paciente;

            $hoy = date("Y-m-d");
            $hora = date("H:i");

            $modificado_por = trim($_POST['modificado_por']);
            date_default_timezone_set('America/El_Salvador');
            $hora_mod = date("H:i:s");
            $fecha_mod = date("d-m-Y");

            $update_user = $obj->ObtenerQuienModifico($conx, $user);
            while ($data_update = $update_user->fetch_array()) {
                $nombre_quien = $data_update['nombre'];
                $apellido_quien = $data_update['apellido'];
            }
            $nombre_completo_quien = $nombre_quien." ".$apellido_quien;

            if($modificado_por == "" || $modificado_por == NULL){
                $mod_por = "(".$nombre_completo_quien." - ".$fecha_mod." ".$hora_mod.")";
            }else{
                $mod_por = $modificado_por.", (".$nombre_completo_quien." - ".$fecha_mod." ".$hora_mod.")";
            }

            function calcularHoraHasta($hora, $sumar) {
                // Obtener las horas y minutos de la hora ingresada
                list($horaBase, $minutoBase) = explode(':', $hora);

                // Convertir las horas y minutos a enteros
                $horaBase = intval($horaBase);
                $minutoBase = intval($minutoBase);

                // Convertir la fracción de hora a minutos
                $minutosSumar = $sumar * 60;

                // Calcular la hora hasta
                $horaHasta = $horaBase;
                $minutoHasta = $minutoBase + $minutosSumar;

                // Verificar si se supera los 59 minutos
                if ($minutoHasta >= 60) {
                    $horaHasta += floor($minutoHasta / 60);
                    $minutoHasta %= 60;
                }

                // Verificar si se supera las 23:59
                if ($horaHasta >= 24) {
                    $horaHasta %= 24;
                }

                // Formatear la hora hasta en el formato HH:MM
                $horaHasta = sprintf('%02d:%02d', $horaHasta, $minutoHasta);

                return $horaHasta;
            }

            $hasta = calcularHoraHasta($desde, $duracion_cirugia);

            $resultado_cirujano = $obj->ObtenerUser($conx, $cirujanoprincipal_nom);
            while ($datos2 = $resultado_cirujano->fetch_array()) {
                $cirujanoprincipal = $datos2['login'];
            }

            //------------------------------------------------------------------------------------------------
            if($nombre_primerayudante != ""){
                $resultado_ayudanteuno = $obj->ObtenerUser($conx, $nombre_primerayudante);
                while ($datos4 = $resultado_ayudanteuno->fetch_array()) {
                    $primerayudante = $datos4['login'];
                }
            }else{
                $primerayudante = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_segundoayudante != ""){
                $resultado_ayudantedos = $obj->ObtenerUser($conx, $nombre_segundoayudante);
                while ($datos5 = $resultado_ayudantedos->fetch_array()) {
                    $segundoayudante = $datos5['login'];
                }
            }else{
                $segundoayudante = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_anestesiologo != ""){
                $resultado_anestesiologo = $obj->ObtenerUser($conx, $nombre_anestesiologo);
                while ($datos3 = $resultado_anestesiologo->fetch_array()) {
                    $anestesiologo = $datos3['login'];
                }
            }else{
                $anestesiologo = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_enfermera != ""){
                $resultado_enfermera = $obj->ObtenerUser($conx, $nombre_enfermera);
                while ($datos6 = $resultado_enfermera->fetch_array()) {
                    $enfermera = $datos6['login'];
                }
            }else{
                $enfermera = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_circulante != ""){
                $resultado_circulante = $obj->ObtenerUser($conx, $nombre_circulante);
                while ($datos8 = $resultado_circulante->fetch_array()) {
                    $circulante = $datos8['login'];
                }
            }else{
                $circulante = "";
            }
            //------------------------------------------------------------------------------------------------
            if($nombre_asesor != ""){
                $resultado_asesor = $obj->ObtenerUserAsesor($conx, $nombre_asesor);
                while ($datos7 = $resultado_asesor->fetch_array()) {
                    $asesor = $datos7['login'];
                }
            }else{
                $asesor = "";
            }
            //------------------------------------------------------------------------------------------------

            $timestampdesde = $fechacirugia." ".$desde.":00";
            $timestamphasta = $fechacirugia." ".$hasta.":00";

            //------------------------------------------------------------------------------------------------------------------------------------------------------

            $resultado1 = $obj->ObtenerNombrePaciente($conx, $pid);
            while($info = $resultado1->fetch_array()){
                $event_name = "Cirugia de ".$info['nombre1']." ".$info['nombre2']." ".$info['apellido1']." ".$info['apellido2'];
            }

            $detalles = $tipodecirugia." con el Dr. ".$cirujanoprincipal_nom." en Quirófano: $quirofano";

            $resultado2 = $obj->ObtenerIdEvent($conx, $cirugiaid);
            while ($datos2 = $resultado2->fetch_array()) {
                $esteidagenda = $datos2['event_id'];
            }

            //Actualizar la información en la tabla "events".
            $obj->ActualizarEvents($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $pid, $cirujanoprincipal, $quirofano, $esteidagenda);

            $resultado3 = $obj->VerificarInstrumentista($conx, $paciente, $fechacirugia);

            $verificar = $obj->VerificarCantInstrumentista($conx, $paciente, $fechacirugia);
            if($verificar != 0){
                while ($datos3 = $resultado3->fetch_array()){
                    $instrumentista = $datos3['instrumentista'];
                }
            }else{
                $instrumentista = "";
            }

            try {
                $obj->ActualizarCirugia3($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $asesor, $quirofano, $mod_por, $cirugiaid);

                if($nombre_enfermera == $instrumentista && $nombre_enfermera != ""){
                    $obj->ActualizarOperatorio1($conx, $cirujanoprincipal_nom, $nombre_primerayudante, $nombre_segundoayudante, $nombre_anestesiologo, $nombre_enfermera, $paciente);
                }else{
                    $obj->ActualizarOperatorio2($conx, $cirujanoprincipal_nom, $nombre_primerayudante, $nombre_segundoayudante, $nombre_anestesiologo, $nombre_enfermera, $paciente, $fechacirugia);
                }

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Cirugía modificada exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',
                })"."</script>";
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al modificar Cirugía.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            //------------------------------------------------------------------------------------------------------------------------------------------------------
            break;
        case 7: //Eliminar Detalles de Cirugía.

            //-------------------------------Eliminar Detalles de Cirugía e Insumos-------------------------------------------------

            $obj->EliminarNecesidadesCirugia($conx, $id);

            $obj->EliminarDetallesCirugia($conx, $idcir);

            //----------------------------------------------------------------------------------------------------------------------



            //-------------------------------Modificar Tabla Cirugias y Tabla Cotizar-------------------------------------------------

            $resultado1 = $obj->ObtenerCirugiaID($conx, $idcir);

            while ($det = $resultado1->fetch_array()) {

                $id_cot = $det['id_cotizacion'];

            }

            $obj->ActualizarCotizacion2($conx, $id_cot);

            $obj->ActualizarCotizacionCirugia($conx, $idcir);

            //----------------------------------------------------------------------------------------------------------------------

            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vModCirugiaConExp&id=$idcir";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        case 8: //Formulario para agregar Detalles de Cirugía.

            $id_cirugia = $idcir;

            $rol = $_SESSION["vsRol"];

            if($rol === 1 || $rol === 2 || $rol === 9 || $rol === 10 || $rol === 11 || $rol === 15 || $rol === 16){ //Roles Gerencial y Administrador.

                require("./views/cirugias_exp/vFormAddDetallesExp.php");

            }else if($rol === 3 || $rol === 5){ //Rol Enfermeria o médico.

                require("./views/cirugias_exp/vFormAddDetallesExpME.php");

            }

            break;

        case 9: //Guardar la información de los Detalles de Cirugía.

            $cirugia = trim($_POST['cirugia_exp']);

            $tipo_cirugia = trim($_POST['tipo_cirugia_exp']);

            $paquete = trim($_POST['paquete_exp']);

            $tiempo = trim($_POST['tiempo_exp']);

            $dias = trim($_POST['dias_exp']);

            $anestesia = trim($_POST['anestesia_exp']);

            $edad = trim($_POST['edad_exp']);

            

            $info = trim($_POST['info_exp']);

            

            $id_cirugia = trim($_POST['id_cirugia_exp']);



            $e1a = isset($_POST['e1']) ? $_POST['e1'] : '';

            $e2a = isset($_POST['e2']) ? $_POST['e2'] : '';

            $e3a = isset($_POST['e3']) ? $_POST['e3'] : '';

            $e4a = isset($_POST['e4']) ? $_POST['e4'] : '';

            $e5a = isset($_POST['e5']) ? $_POST['e5'] : '';

            $e6a = isset($_POST['e6']) ? $_POST['e6'] : '';

            $e7a = isset($_POST['e7']) ? $_POST['e7'] : '';



            $c1a = isset($_POST['c1']) ? $_POST['c1'] : '';

            $c2a = isset($_POST['c2']) ? $_POST['c2'] : '';

            $c3a = isset($_POST['c3']) ? $_POST['c3'] : '';

            $c4a = isset($_POST['c4']) ? $_POST['c4'] : '';



            $d1a = isset($_POST['d1']) ? $_POST['d1'] : '';

            $d2a = isset($_POST['d2']) ? $_POST['d2'] : '';

            $d3a = isset($_POST['d3']) ? $_POST['d3'] : '';

            $d4a = isset($_POST['d4']) ? $_POST['d4'] : '';

            $d5a = isset($_POST['d5']) ? $_POST['d5'] : '';

            

            $area = trim($_POST['area_exp']);



            $enfermedades = "$e1a - $e2a - $e3a - $e4a - $e5a - $e6a - $e7a";

            $equipo_coagulacion = "$c1a - $c2a - $c3a - $c4a";

            $otro_equipo = "$d1a - $d2a - $d3a - $d4a - $d5a";

            $cirugiafinal = $cirugia;



            $hoy = date("Y-m-d");

            $hora = date("H:i");



            $esteusuario = $_SESSION['vsUser'];



            $obj->AgregarDetallesCirugia($conx, $cirugiafinal, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $info, $hoy, $esteusuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area, $id_cirugia);



            $resultado1 = $obj->UltimoDetalleCirugia($conx);

            while ($datos = $resultado1->fetch_array()) {

                $insumos3 = $datos['id'];

                $tipo2 = $datos['tipo_cirugia'];

                $paquete2 = $datos['paquete'];

                $tiempo2 = $datos['tiempo'];

                $dias2 = $datos['dias'];

                $anestesia2 = $datos['anestesia'];

                $edad2 = $datos['edad'];

                $area2 = $datos['area_utilizar'];

            }



            $obj->ActualizarNecesidadesCirugia($conx, $insumos3);



            $resultado2 = $obj->ObtenerNecesidadesCirugia($conx, $insumos3);



            $buscar3 = "";

            while ($datos1 = $resultado2->fetch_array()) {

                $buscar3 = $buscar3.$datos1['nombre']." - ";

            }



            $obj->ActualizarNecesidadesCirugia2($conx, $buscar3, $insumos3);



            //---------------------------------------------------------------------------------------------------------------------------------



            //REALIZAR OPERACIONES PARA OBTENER EL RANGO DE PRECIO DE LA OPERACIÓN.



            //SI SE SELECCIONA EL PAQUETE ECONOMICO

            $suma1 = 0;

            $suma4 = 0;

            $suma7 = 0;

            if($paquete2 == "Economico"){

                //-----------------------------------------Tiempo en Sala---------------------------------------------

                $resultado3 = $obj->TiempoEnSalaEconomico($conx);

                while ($cotizar_tiempo1a = $resultado3->fetch_array()) {

                    $t_eco_nom = $cotizar_tiempo1a['tiempo'];

                    $t_eco = $cotizar_tiempo1a['economico'];



                    if($tiempo2 == $t_eco_nom){

                        $suma1 = $suma1 + (double)$t_eco;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Días de Estancia--------------------------------------------

                $resultado4 = $obj->DiasDeEstanciaEconomico($conx);

                while ($cotizar_dias1a = $resultado4->fetch_array()) {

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

                $resultado5 = $obj->EquipoCoagulacion($conx);

                while ($cotizar_coagulacion1a = $resultado5->fetch_array()) {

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

                $resultado6 = $obj->OtroEquipo($conx);

                while ($cotizar_otroequipo1a = $resultado6->fetch_array()) {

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

                $resultado7 = $obj->TipoDeAnestesia($conx);

                while ($cotizar_anestesia1a = $resultado7->fetch_array()) {

                    $a_anes_nom = $cotizar_anestesia1a['anestesia'];

                    $a_anes = $cotizar_anestesia1a['monto'];



                    $multi1 = 0;

                    if($anestesia2 == $a_anes_nom){

                        $multi1 = $suma1 * (double)$a_anes;

                        $suma4 = $suma4 + $multi1;

                    }

                }

                //------------------------------------------Tipo de Cirugía--------------------------------------------

                $resultado8 = $obj->TipoDeCirugia($conx);

                while ($cotizar_cirugia1a = $resultado8->fetch_array()) {

                    $c_ciru_nom = $cotizar_cirugia1a['tipo'];

                    $c_ciru = $cotizar_cirugia1a['monto'];



                    if($tipo2 == $c_ciru_nom){

                        $suma4 = $suma4 + $c_ciru;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Edad del Paciente-------------------------------------------

                $resultado9 = $obj->EdadDelPaciente($conx, 1);

                while ($cotizar_edad1a = $resultado9->fetch_array()) {

                    $e_edad_nom = $cotizar_edad1a['edad'];

                    $e_edad = $cotizar_edad1a['monto'];



                    $multi_edad = 0;

                    if($edad2 <= $e_edad_nom){

                        $multi_edad = $suma4 * $e_edad;

                        $suma4 = $suma4 + $multi_edad;

                    }

                }



                $resultado10 = $obj->EdadDelPaciente($conx, 2);

                while ($cotizar_edad2a = $resultado10->fetch_array()) {

                    $e_edad_nom2 = $cotizar_edad2a['edad'];

                    $e_edad2 = $cotizar_edad2a['monto'];



                    $multi_edad2 = 0;

                    if($edad2 >= 61 && $edad2 <= $e_edad_nom2){

                        $multi_edad2 = $suma4 * $e_edad2;

                        $suma4 = $suma4 + $multi_edad2;

                    }

                }



                $resultado11 = $obj->EdadDelPaciente($conx, 3);

                while ($cotizar_edad3a = $resultado11->fetch_array()) {

                    $e_edad_nom3 = $cotizar_edad3a['edad'];

                    $e_edad3 = $cotizar_edad3a['monto'];



                    $multi_edad3 = 0;

                    if($edad2 >= 71 && $edad2 <= $e_edad_nom3){

                        $multi_edad3 = $suma4 * $e_edad3;

                        $suma4 = $suma4 + $multi_edad3;

                    }

                }



                $resultado12 = $obj->EdadDelPaciente($conx, 4);

                while ($cotizar_edad4a = $resultado12->fetch_array()) {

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

                $resultado13 = $obj->Enfermedades($conx);

                while ($cotizar_enfermedad1a = $resultado13->fetch_array()) {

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

                $resultado14 = $obj->AreaUtilizar($conx);

                while ($cotizar_area1a = $resultado14->fetch_array()) {

                    $c_area_nom = $cotizar_area1a['area'];

                    $c_area = $cotizar_area1a['monto'];



                    $multi_area = 0;

                    if($area2 == $c_area_nom){

                        $multi_area = $suma4 * $c_area;

                        $suma7 = $suma7 + $multi_area;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                $resultado15 = $obj->ObtenerNecesidadesCirugia($conx, $insumos3);

                $total_insumos = 0;

                while ($datos_table = $resultado15->fetch_array()) {             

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

                try {

                    $obj->ActualizarNecesidadesCirugiaMonto($conx, $monto2, $insumos3);

        

                    echo "<script>"."Swal.fire({

                        icon: 'success',

                        title: 'Detalles de Cirugía agregados exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',

                    })"."</script>";

                } catch (Exception $e) {

                    echo "<script>"."Swal.fire({

                        icon: 'error',

                        title: 'Error al agregar Detalles de Cirugía.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',

                    })"."</script>";

    

                    $e->getMessage();

                }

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

                $resultado3 = $obj->TiempoEnSalaEstandar($conx);

                while ($cotizar_tiempo1a = $resultado3->fetch_array()) {

                    $t_eco_nom = $cotizar_tiempo1a['tiempo'];

                    $t_eco = $cotizar_tiempo1a['estandar'];



                    if($tiempo2 == $t_eco_nom){

                        $suma2 = $suma2 + (double)$t_eco;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Días de Estancia--------------------------------------------

                $resultado4 = $obj->DiasDeEstanciaEstandar($conx);

                while ($cotizar_dias1a = $resultado4->fetch_array()) {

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

                $resultado5 = $obj->EquipoCoagulacion($conx);

                while ($cotizar_coagulacion1a = $resultado5->fetch_array()) {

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

                $resultado6 = $obj->OtroEquipo($conx);

                while ($cotizar_otroequipo1a = $resultado6->fetch_array()) {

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

                $resultado7 = $obj->TipoDeAnestesia($conx);

                while ($cotizar_anestesia1a = $resultado7->fetch_array()) {

                    $a_anes_nom = $cotizar_anestesia1a['anestesia'];

                    $a_anes = $cotizar_anestesia1a['monto'];



                    $multi1 = 0;

                    if($anestesia2 == $a_anes_nom){

                        $multi1 = $suma2 * (double)$a_anes;

                        $suma5 = $suma5 + $multi1;

                    }

                }

                //------------------------------------------Tipo de Cirugía--------------------------------------------

                $resultado8 = $obj->TipoDeCirugia($conx);

                while ($cotizar_cirugia1a = $resultado8->fetch_array()) {

                    $c_ciru_nom = $cotizar_cirugia1a['tipo'];

                    $c_ciru = $cotizar_cirugia1a['monto'];



                    if($tipo2 == $c_ciru_nom){

                        $suma5 = $suma5 + $c_ciru;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Edad del Paciente-------------------------------------------

                $resultado9 = $obj->EdadDelPaciente($conx, 1);

                while ($cotizar_edad1a = $resultado9->fetch_array()) {

                    $e_edad_nom = $cotizar_edad1a['edad'];

                    $e_edad = $cotizar_edad1a['monto'];



                    $multi_edad = 0;

                    if($edad2 <= $e_edad_nom){

                        $multi_edad = $suma5 * $e_edad;

                        $suma5 = $suma5 + $multi_edad;

                    }

                }



                $resultado10 = $obj->EdadDelPaciente($conx, 2);

                while ($cotizar_edad2a = $resultado10->fetch_array()) {

                    $e_edad_nom2 = $cotizar_edad2a['edad'];

                    $e_edad2 = $cotizar_edad2a['monto'];



                    $multi_edad2 = 0;

                    if($edad2 >= 61 && $edad2 <= $e_edad_nom2){

                        $multi_edad2 = $suma5 * $e_edad2;

                        $suma5 = $suma5 + $multi_edad2;

                    }

                }



                $resultado11 = $obj->EdadDelPaciente($conx, 3);

                while ($cotizar_edad3a = $resultado11->fetch_array()) {

                    $e_edad_nom3 = $cotizar_edad3a['edad'];

                    $e_edad3 = $cotizar_edad3a['monto'];



                    $multi_edad3 = 0;

                    if($edad2 >= 71 && $edad2 <= $e_edad_nom3){

                        $multi_edad3 = ($suma5 * $e_edad3);

                        $suma5 = $suma5 + $multi_edad3;

                    }

                }



                $resultado12 = $obj->EdadDelPaciente($conx, 4);

                while ($cotizar_edad4a = $resultado12->fetch_array()) {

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

                $resultado13 = $obj->Enfermedades($conx);

                while ($cotizar_enfermedad1a = $resultado13->fetch_array()) {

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

                $resultado14 = $obj->AreaUtilizar($conx);

                while ($cotizar_area1a = $resultado14->fetch_array()) {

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

                $resultado15 = $obj->ObtenerNecesidadesCirugia($conx, $insumos3);

                $total_insumos = 0;

                while ($datos_table = $resultado15->fetch_array()) {             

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

                try {

                    $obj->ActualizarNecesidadesCirugiaMonto($conx, $monto2, $insumos3);

        

                    echo "<script>"."Swal.fire({

                        icon: 'success',

                        title: 'Detalles de Cirugía agregados exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',

                    })"."</script>";

                } catch (Exception $e) {

                    echo "<script>"."Swal.fire({

                        icon: 'error',

                        title: 'Error al agregar Detalles de Cirugía.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',

                    })"."</script>";

    

                    $e->getMessage();

                }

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

                $resultado3 = $obj->TiempoEnSalaVip($conx);

                while ($cotizar_tiempo1a = $resultado3->fetch_array()) {

                    $t_eco_nom = $cotizar_tiempo1a['tiempo'];

                    $t_eco = $cotizar_tiempo1a['premium'];



                    if($tiempo2 == $t_eco_nom){

                        $suma3 = $suma3 + (double)$t_eco;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Días de Estancia--------------------------------------------

                $resultado4 = $obj->DiasDeEstanciaVip($conx);

                while ($cotizar_dias1a = $resultado4->fetch_array()) {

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

                $resultado5 = $obj->EquipoCoagulacion($conx);

                while ($cotizar_coagulacion1a = $resultado5->fetch_array()) {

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

                $resultado6 = $obj->OtroEquipo($conx);

                while ($cotizar_otroequipo1a = $resultado6->fetch_array()) {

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

                $resultado7 = $obj->TipoDeAnestesia($conx);

                while ($cotizar_anestesia1a = $resultado7->fetch_array()) {

                    $a_anes_nom = $cotizar_anestesia1a['anestesia'];

                    $a_anes = $cotizar_anestesia1a['monto'];



                    $multi1 = 0;

                    if($anestesia2 == $a_anes_nom){

                        $multi1 = $suma3 * (double)$a_anes;

                        $suma6 = $suma6 + $multi1;

                    }

                }

                //------------------------------------------Tipo de Cirugía--------------------------------------------

                $resultado8 = $obj->TipoDeCirugia($conx);

                while ($cotizar_cirugia1a = $resultado8->fetch_array()) {

                    $c_ciru_nom = $cotizar_cirugia1a['tipo'];

                    $c_ciru = $cotizar_cirugia1a['monto'];



                    if($tipo2 == $c_ciru_nom){

                        $suma6 = $suma6 + $c_ciru;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Edad del Paciente-------------------------------------------

                $resultado9 = $obj->EdadDelPaciente($conx, 1);

                while ($cotizar_edad1a = $resultado9->fetch_array()) {

                    $e_edad_nom = $cotizar_edad1a['edad'];

                    $e_edad = $cotizar_edad1a['monto'];



                    $multi_edad = 0;

                    if($edad2 <= $e_edad_nom){

                        $multi_edad = $suma6 * $e_edad;

                        $suma6 = $suma6 + $multi_edad;

                    }

                }



                $resultado10 = $obj->EdadDelPaciente($conx, 2);

                while ($cotizar_edad2a = $resultado10->fetch_array()) {

                    $e_edad_nom2 = $cotizar_edad2a['edad'];

                    $e_edad2 = $cotizar_edad2a['monto'];



                    $multi_edad2 = 0;

                    if($edad2 >= 61 && $edad2 <= $e_edad_nom2){

                        $multi_edad2 = $suma6 * $e_edad2;

                        $suma6 = $suma6 + $multi_edad2;

                    }

                }



                $resultado11 = $obj->EdadDelPaciente($conx, 3);

                while ($cotizar_edad3a = $resultado11->fetch_array()) {

                    $e_edad_nom3 = $cotizar_edad3a['edad'];

                    $e_edad3 = $cotizar_edad3a['monto'];



                    $multi_edad3 = 0;

                    if($edad2 >= 71 && $edad2 <= $e_edad_nom3){

                        $multi_edad3 = $suma6 * $e_edad3;

                        $suma6 = $suma6 + $multi_edad3;

                    }

                }



                $resultado12 = $obj->EdadDelPaciente($conx, 4);

                while ($cotizar_edad4a = $resultado12->fetch_array()) {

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

                $resultado13 = $obj->Enfermedades($conx);

                while ($cotizar_enfermedad1a = $resultado13->fetch_array()) {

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

                $resultado14 = $obj->AreaUtilizar($conx);

                while ($cotizar_area1a = $resultado14->fetch_array()) {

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

                $resultado15 = $obj->ObtenerNecesidadesCirugia($conx, $insumos3);

                $total_insumos = 0;

                while ($datos_table = $resultado15->fetch_array()) {             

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

                try {

                    $obj->ActualizarNecesidadesCirugiaMonto($conx, $monto2, $insumos3);

        

                    echo "<script>"."Swal.fire({

                        icon: 'success',

                        title: 'Detalles de Cirugía agregados exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',

                    })"."</script>";

                } catch (Exception $e) {

                    echo "<script>"."Swal.fire({

                        icon: 'error',

                        title: 'Error al agregar Detalles de Cirugía.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCirugias'+'>ACEPTAR</a>',

                    })"."</script>";

    

                    $e->getMessage();

                }

                //-----------------------------------------------------------------------------------------------------

            }

            //FIN DEL PAQUETE PREMIUM



            //---------------------------------------------------------------------------------------------------------------------------------

            break;

        case 10: //Mostrar formulario para modificar Detalles de Cirugía.

            $id_cirugia = $idcir;

            $id = $id_det_cotizacion;

            $rol = $_SESSION["vsRol"];

            

            $estaesp = array();

            $estaesp[0] = "Cirugia General";

            $estaesp[1] = "Ginecologia";

            $estaesp[2] = "Cirugia Bariatrica";

            $estaesp[3] = "Coloproctologia";

            $estaesp[4] = "Urologia";

            $estaesp[5] = "Ortopedia";

            $estaesp[6] = "Neurocirugia";

            $estaesp[7] = "Cirugia Plastica";

            $estaesp[8] = "ORL";

            $estaesp[9] = "Otra Especialidad";



            $time = array();

            $time[0] = "";

            $time[1] = "30 min";

            $time[2] = "1 hora";

            $time[3] = "1 hora 30 min";

            $time[4] = "2 horas";

            $time[5] = "3 horas";

            $time[6] = "4 horas";

            $time[7] = "5 horas";

            $time[8] = "6 horas";

            $time[9] = "7 horas";

            $time[10] = "8 horas";



            $est = array();

            $est[0] = "";

            $est[1] = "Ambulatorio";

            $est[2] = "1 dia";

            $est[3] = "2 dias";

            $est[4] = "3 dias";

            $est[5] = "4 dias";

            $est[6] = "5 dias";

            $est[7] = "6 dias";

            $est[8] = "7 dias";



            $anes = array();

            $anes[0] = "";

            $anes[1] = "Anestesia local";

            $anes[2] = "Raquidea";

            $anes[3] = "Epidural";

            $anes[4] = "General intravenosa";

            $anes[5] = "General con gas";

            $anes[6] = "Otro tipo";



            $abor = array();

            $abor[0] = "";

            $abor[1] = "Abierta";

            $abor[2] = "Laparoscopica Basica";

            $abor[3] = "Laparoscopica Avanzada";

            $abor[4] = "Artroscopia";

            $abor[5] = "Endoscopica Urologia/ORL";



            $area = array();

            $area[0] = "";

            $area[1] = "Quirofano";

            $area[2] = "Pequena Cirugia";



            $resultado1 = $obj->DetalleCirugiaID($conx, $id);

            while($data1 = $resultado1->fetch_array()){

                $especialidad = $data1['especialidad'];

                $cirugia = $data1['cirugia'];

                $abordaje = $data1['tipo_cirugia'];

                $tiempo = $data1['tiempo'];

                $dias = $data1['dias'];

                $anestesia = $data1['anestesia'];

                $edad = $data1['edad'];

                $condiciones = $data1['info'];

                $area_utilizar = $data1['area_utilizar'];

                $enfermedades = $data1['enfermedades'];

                $electrocirugia = $data1['equipo_coagulacion'];

                $otro_equipo = $data1['otro_equipo'];

            }



            require("./views/cirugias_exp/vFormModDetallesExp.php");

            break;

        case 11: //Actualizar Detalles de Cirugía.

            $id = trim($_POST['id_detalles_cirugia']);

            $especialidad = trim($_POST['especialidad']);

            $cirugia = trim($_POST['cirugia']);

            $tiempo = trim($_POST['tiempo']);

            $dias = trim($_POST['dias']);

            $anestesia = trim($_POST['anestesia']);

            $tipo_cirugia = trim($_POST['tipo_cirugia']);

            $condiciones = trim($_POST['condiciones']);

            $area = trim($_POST['area']);

            $edad = trim($_POST['edad']);

            $id_ciru = trim($_POST['id_ciru']);



            $e1a = isset($_POST['e1']) ? $_POST['e1'] : '';

            $e2a = isset($_POST['e2']) ? $_POST['e2'] : '';

            $e3a = isset($_POST['e3']) ? $_POST['e3'] : '';

            $e4a = isset($_POST['e4']) ? $_POST['e4'] : '';

            $e5a = isset($_POST['e5']) ? $_POST['e5'] : '';

            $e6a = isset($_POST['e6']) ? $_POST['e6'] : '';

            $e7a = isset($_POST['e7']) ? $_POST['e7'] : '';



            $c1a = isset($_POST['c1']) ? $_POST['c1'] : '';

            $c2a = isset($_POST['c2']) ? $_POST['c2'] : '';

            $c3a = isset($_POST['c3']) ? $_POST['c3'] : '';

            $c4a = isset($_POST['c4']) ? $_POST['c4'] : '';



            $d1a = isset($_POST['d1']) ? $_POST['d1'] : '';

            $d2a = isset($_POST['d2']) ? $_POST['d2'] : '';

            $d3a = isset($_POST['d3']) ? $_POST['d3'] : '';

            $d4a = isset($_POST['d4']) ? $_POST['d4'] : '';

            $d5a = isset($_POST['d5']) ? $_POST['d5'] : '';



            $enfermedades = "$e1a - $e2a - $e3a - $e4a - $e5a - $e6a - $e7a";

            $equipo_coagulacion = "$c1a - $c2a - $c3a - $c4a";

            $otro_equipo = "$d1a - $d2a - $d3a - $d4a - $d5a";

            $cirugiafinal = $cirugia;



            $hoy = date("Y-m-d");

            $hora = date("H:i");



            $esteusuario = $_SESSION["vsUser"];



            $resultado1 = $obj->NombreUsuario($conx, $esteusuario);

            while ($dat = $resultado1->fetch_array()) {

                $nom = $dat['nombre'];

                $ape = $dat['apellido'];

            }



            $user_nom = $nom." ".$ape;



            $resultado2 = $obj->DetalleCirugiaID($conx, $id);

            while ($dat2 = $resultado2->fetch_array()) {

                $especialidad2 = $dat2['especialidad'];

                $cirugia2 = $dat2['cirugia'];

                $tipo_cirugia2 = $dat2['tipo_cirugia'];

                $paquete2 = $dat2['paquete'];

                $tiempo2 = $dat2['tiempo'];

                $dias2 = $dat2['dias'];

                $anestesia2 = $dat2['anestesia'];

                $edad2 = $dat2['edad'];

                $info2 = $dat2['info'];

                $area_utilizar2 = $dat2['area_utilizar'];

                $idcirugia = $dat2['id_cirugia'];

            }



            $resultado3 = $obj->ObtenerCirugiaID($conx, $idcirugia);

            while ($dat3 = $resultado3->fetch_array()) {

                $nom_cirugia = $dat3['tipodecirugia'];

                $nom_medico = $dat3['cirujanoprincipal'];

                $fecha_cirugia = $dat3['fechacirugia'];

                $fecha_ciru = date("d-m-Y", strtotime($fecha_cirugia));

            }



            $resultado4 = $obj->ObtenerCirugiaID($conx, $id_ciru);

            while ($dat4 = $resultado4->fetch_array()) {

                $id_cotizacion = $dat4['id_cotizacion'];

            }



            $arreglo1 = array();

            $arreglo2 = array();

            $cant = array();

            $news = array();

            $news_cants = array();

            $i = 0; $j = 0; $l = 0;



            $resultado5 = $obj->ObtenerInsumos($conx, $id_cotizacion);

            while ($cotizacion2 = $resultado5->fetch_array()) {

                $arreglo1[$i] = $cotizacion2['nombre'];

                $i++;

            }



            $resultado6 = $obj->ObtenerNecesidadesCirugia($conx, $id);

            while ($necesidades2 = $resultado6->fetch_array()) {

                $arreglo2[$j] = $necesidades2['nombre'];

                $cant[$j] = $necesidades2['cantidad'];

                $j++;

            }



            // Recorremos el primer arreglo y comparamos cada elemento con el segundo arreglo

            foreach ($arreglo1 as $elemento) {

                if (!in_array($elemento, $arreglo2)) {

                    // Si el elemento no se encuentra en el segundo arreglo, lo agregamos al tercer arreglo

                    $news[] = $elemento;

                }

            }



            // Recorremos el segundo arreglo y comparamos cada elemento con el primer arreglo

            foreach ($arreglo2 as $elemento) {

                if (!in_array($elemento, $arreglo1)) {

                    // Si el elemento no se encuentra en el primer arreglo, lo agregamos al tercer arreglo

                    $news[] = $elemento;

                }

            }



            //Comparar.

            for ($i = 0; $i < count($arreglo2); $i++) {

                $elemento = $arreglo2[$i];

                if (in_array($elemento, $news)) {

                    $news_cants[$l] = $cant[$i];

                    $l++;

                }

            }



            //Enviar correo de la actualización.

            $mensaje = <<<MEN

            <font face='arial'>

                Atención: <br /><br />

                    El personal de enfermeria $user_nom($esteusuario) ha editado los datos de la cirugía $nom_cirugia del Dr $nom_medico programada para el día $fecha_ciru, cambiando los siguientes parámetros.<br /><br />

            MEN;



            if($cirugia != $cirugia2){

            $mensaje = $mensaje.<<<MEN

                Nombre de la Cirugía.<br />

                Parámetro anteriormente programado: $cirugia2.<br />

                Parámetro actual: $cirugia.<br /><br />

            MEN;

            }



            if($tiempo != $tiempo2){

            $mensaje = $mensaje.<<<MEN

                Duración de Procedimiento.<br />

                Parámetro anteriormente programado: $tiempo2.<br />

                Parámetro actual: $tiempo.<br /><br />

            MEN;

            }



            if($dias != $dias2){

            $mensaje = $mensaje.<<<MEN

                Días de estancia hospitalaria.<br />

                Parámetro anteriormente programado: $dias2.<br />

                Parámetro actual: $dias.<br /><br />

            MEN;

            }



            if($anestesia != $anestesia2){

            $mensaje = $mensaje.<<<MEN

                Tipo de Anestesia.<br />

                Parámetro anteriormente programado: $anestesia2.<br />

                Parámetro actual: $anestesia.<br /><br />

            MEN;

            }



            if($tipo_cirugia != $tipo_cirugia2){

            $mensaje = $mensaje.<<<MEN

                Abordaje.<br />

                Parámetro anteriormente programado: $tipo_cirugia2.<br />

                Parámetro actual: $tipo_cirugia.<br /><br />

            MEN;

            }



            if($edad != $edad2){

            $mensaje = $mensaje.<<<MEN

                Edad del Paciente.<br />

                Parámetro anteriormente programado: $edad2.<br />

                Parámetro actual: $edad.<br /><br />

            MEN;

            }



            if($area != $area_utilizar2){

            $mensaje = $mensaje.<<<MEN

                Area a Utilizar.<br />

                Parámetro anteriormente programado: $area_utilizar2.<br />

                Parámetro actual: $area.<br /><br />

            MEN;

            }



            if($condiciones != $info2){

            $mensaje = $mensaje.<<<MEN

                Agregar Información.<br />

                Parámetro anteriormente programado: $info2.<br />

                Parámetro actual: $condiciones.<br /><br />

            MEN;

            }



            //Combinando dos arreglos.

            $combinado = array_combine($news, $news_cants);



            if(empty($news)){



            }else{

            $mensaje = $mensaje.<<<MEN

                Medicamentos, Insumos especiales, Equipo, Servicios o Exámenes.<br />

                Parámetros agregados:<br />

            MEN;

            foreach ($combinado as $clave => $valor) {

                $mensaje = $mensaje.<<<MEN

                    $clave. | Cantidad: $valor.<br />

                MEN;

            }

            $mensaje = $mensaje.<<<MEN

                <br />

            MEN;

            }



            $mensaje = $mensaje.<<<MEN

                    <p>Se recomiendo contactar al responsable de la cuenta hospitalaria para actualizar cotización de servicios.</p><br />

            </font>

            MEN;



            /*$to = "gerencia@intercirugia.com";

            $cc = "admin1@intercirugia.com";

            $subject = "Modificación Datos de Cirugía.";

            $from = "Interlap <webmaster@intercirugia.com>";

            $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");*/

            //-----------------------------------------------------------------------------------------------------------------------------------------------------------------



            try {

                $obj->ActualizarNecesidadesCirugiaAll($conx, $especialidad, $cirugia, $tipo_cirugia, $tiempo, $dias, $anestesia, $edad, $condiciones, $area, $enfermedades, $equipo_coagulacion, $otro_equipo, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Detalles de Cirugía modificados exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vModCirugiaConExp&id=$id_ciru'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Detalles de Cirugía.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vModCirugiaConExp&id=$id_ciru'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 12: //Mostrar formulario de Envio de Evaluación.

            $resultado1 = $obj->ObtenerPID($conx, $id);

            $resultado2 = $obj->CantObtenerPID($conx, $id);

            require("./views/cirugias_exp/vFormSendEvaluacion.php");

            break;

        default:

            # code...

            break;

    }

?>