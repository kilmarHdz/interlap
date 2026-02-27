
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

    require_once("./models/cirugias/mCirugias.php");



    $obj = new Cirugias();

    switch ($ac_cirugias) {

        case 1: //Ver las Cirugías.
            $rol = $_SESSION["vsRol"];
            $medico_asoc = $_SESSION["vsIdMedico"];

            if($rol === 1 || $rol === 2 || $rol === 9 || $rol === 10 || $rol === 12 || $rol === 15){ //Roles Gerencial y Administrador.
                require("./views/cirugias/vCirugias.php");
            }else if($rol === 3){ //Rol Enfermeria.
                require("./views/cirugias/vCirugias_Enf.php");
            }else if($rol === 5 || $rol === 6){ //Rol Medico.
                $user = $_SESSION["vsUser"];
                require("./views/cirugias/vCirugias_Med.php");
            }else if(($rol == 11 && ($medico_asoc == 0 || $medico_asoc == "")) || ($rol == 16)){
                require("./views/cirugias/vCirugiasSecretarial1.php");
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
                while ($data = $resultado9->fetch_array()) {
                    $user = $data['login'];
                }

                require("./views/cirugias/vCirugiasSecretarial2.php");
            }
            break;
        case 2: //Ver el formulario Add Cirugía sin Exp.
            $user = $_SESSION["vsUser"];
            $rol = $_SESSION["vsRol"];
            $medico_asoc = $_SESSION["vsIdMedico"];

            if(empty($_GET['id'])){
                $id_cotizacion = "0";
            }else{
                $id_cotizacion = $_GET['id'];
                $id_cotizacion = (int)($id_cotizacion);
            }

            if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 10  || $rol == 11 || $rol == 12 || $rol == 15 || $rol == 16){ //Roles Gerencial y Administrador.
                require("./views/cirugias/vAddCirugiaSinExpediente.php");
            }else if($rol === 3 || $rol == 5 || $rol === 6){ //Rol Enfermeria.
                require("./views/cirugias/vAddCirugiaSinExpedienteEnfMed.php");
            }
            break;
        case 3: //Agregar Datos del Form a la BD.
            $paciente = trim($_POST['paciente']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $desde = trim($_POST['desde']);
            $duracion_cirugia = trim($_POST['duracion_cirugia']);
            $procedimiento = $_POST['procedimiento_pro_sin_exp'];
            $nom_especifico = $_POST['nom_especifico'];
            $nom_cirujano = trim($_POST['cirujano_sin_exp']);

            $payudante_sin_exp = trim($_POST['payudante_sin_exp']);
            $sayudante_sin_exp = trim($_POST['sayudante_sin_exp']);
            $instrumentista_sin_exp = trim($_POST['instrumentista_sin_exp']);
            $circulante_sin_exp = trim($_POST['circulante_sin_exp']);

            $nom_anestesiologo = trim($_POST['anestesiologo_sin_exp']);
            $quirofano = trim($_POST['quirofano']);
            $id_cotizacion = trim($_POST['id_cotizacion']);
            $cotizacion = trim($_POST['cotizacion']);
            $pagador = trim($_POST['pagador']);
            $nom_pagador = trim($_POST['nom_pagador']);
            $tipo_paquete = trim($_POST['tipo_paquete']);
            $presupuesto = trim($_POST['presupuesto']);
            $user_login = trim($_POST['user_login']);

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

            $resultado_cirujano = $obj->LoginMedico($conx, $nom_cirujano);
            while ($datos2 = $resultado_cirujano->fetch_array()) {
                $cirujanoprincipal = $datos2['login'];
            }

            //Obtener usuario del primer ayudante
            $payudante = ($payudante_sin_exp != "") ? ($obj->LoginMedico($conx, $payudante_sin_exp)->fetch_array()['login'] ?? "") : "";

            //Obtener usuario del segundo ayudante
            $sayudante = ($sayudante_sin_exp != "") ? ($obj->LoginMedico($conx, $sayudante_sin_exp)->fetch_array()['login'] ?? "") : "";

            //Obtener usuario del enfermero/a instrumentista
            $instrumentista = ($instrumentista_sin_exp != "") ? ($obj->LoginMedico($conx, $instrumentista_sin_exp)->fetch_array()['login'] ?? "") : "";

            //Obtener usuario del enfermero/a circulante
            $circulante = ($circulante_sin_exp != "") ? ($obj->LoginMedico($conx, $circulante_sin_exp)->fetch_array()['login'] ?? "") : "";

            if($nom_anestesiologo != ""){
                $resultado_anestesiologo = $obj->LoginMedico($conx, $nom_anestesiologo);

                while ($datos3 = $resultado_anestesiologo->fetch_array()) {
                    $anestesiologo = $datos3['login'];
                }
            }else{
                $anestesiologo = "";
            }

            $hasta = calcularHoraHasta($desde, $duracion_cirugia);

            $timestampdesde = $fechacirugia." ".$desde.":00";
            $timestamphasta = $fechacirugia." ".$hasta.":00";

            $event_name = "Cirugia de $paciente";

            $detalles = $procedimiento." con el Dr. ".$nom_cirujano." en Quirófano: $quirofano";

            $obj->InsertarEvent($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $hoy, $cirujanoprincipal, $quirofano);

            $resultado1 = $obj->ObtUltimoIdEvent($conx);
            while ($datos_events = $resultado1->fetch_array()) {
                $esteidagenda = $datos_events['event_id'];
            }

            if($id_cotizacion != 0 && $id_cotizacion != ""){
                $obj->InsertarProgramacion2($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $payudante, $sayudante, $anestesiologo, $instrumentista, $circulante, $hoy, $hora, $esteidagenda, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $id_cotizacion);

                $obj->ActualizarCotizacion($conx, $id_cotizacion);

                //Traer el ID de la cirugia programada.
                $resultado9 = $obj->UltimaProgramada($conx);
                while ($dat = $resultado9->fetch_array()) {
                    $id_programacion = $dat['id'];
                }

                $resultado10 = $obj->TraerCotizacion($conx, $id_cotizacion);
                while ($dat2 = $resultado10->fetch_array()) {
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

                $obj->InsertarDetallesCirugia($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $id_programacion);

                $resultado11 = $obj->UltimoDetalleCirugia($conx);
                while ($dat4 = $resultado11->fetch_array()) {
                    $id_det_ciru = $dat4['id'];
                }

                $resultado12 = $obj->ObtenerInsumos($conx, $id_cotizar);

                $insumos2 = $obj->CantObtenerInsumos($conx, $id_cotizar);

                if($insumos2 != 0){
                    while ($dat3 = $resultado12->fetch_array()) {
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
                    $resultado13 = $obj->ObtenerPaquetePres($conx, $cirugia);
                    while($data6 = $resultado13->fetch_array()){
                        $id_paquete = $data6['id'];
                    }

                    $resultado14 = $obj->ObtenerInsumosPres($conx, $id_paquete);
                    while ($dat5 = $resultado14->fetch_array()) {
                        $id_insumo = $dat5['id'];
                        $codigo = $dat5['codigo'];
                        $nombre = $dat5['nombre'];
                        $itemid = $dat5['itemid'];
                        //$precio = $dat5['precio'];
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
            }else if($cotizacion != 0 && $cotizacion != ""){
                $obj->InsertarProgramacion2($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $payudante, $sayudante, $anestesiologo, $instrumentista, $circulante, $hoy, $hora, $esteidagenda, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $cotizacion);

                $obj->ActualizarCotizacion($conx, $cotizacion);

                //Traer el ID de la cirugia programada.
                $resultado2 = $obj->UltimaProgramada($conx);
                while ($dat = $resultado2->fetch_array()) {
                    $id_programacion = $dat['id'];
                }

                $resultado3 = $obj->TraerCotizacion($conx, $cotizacion);
                while ($dat2 = $resultado3->fetch_array()) {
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

                $obj->InsertarDetallesCirugia($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $id_programacion);

                $resultado4 = $obj->UltimoDetalleCirugia($conx);
                while ($dat4 = $resultado4->fetch_array()) {
                    $id_det_ciru = $dat4['id'];
                }

                $resultado4 = $obj->ObtenerInsumos($conx, $id_cotizar);

                $resultado5 = $obj->CantObtenerInsumos($conx, $id_cotizar);
                if($resultado5 != 0){
                    while ($dat3 = $resultado4->fetch_array()) {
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
                    $resultado6 = $obj->ObtenerPaquetePres($conx, $cirugia);
                    while($data6 = $resultado6->fetch_array()){
                        $id_paquete = $data6['id'];
                    }

                    $resultado7 = $obj->ObtenerInsumosPres($conx, $id_paquete);
                    while ($dat5 = $resultado7->fetch_array()) {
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
                $obj->InsertarProgramacion($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $payudante, $sayudante, $anestesiologo, $instrumentista, $circulante, $hoy, $hora, $esteidagenda, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto);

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
            break;
        case 4:
            //Vacio
            break;
        case 5:
            //Vacio
            break;
        case 6:
            $rol = $_SESSION["vsRol"];

            $resultado = $obj->ObtenerDetallesCirugia($conx, $id);

            $resultado2 = $obj->ObtenerCantDetallesCirugia($conx, $id);

            $resultado9 = $obj->DetallesExtraCirugia($conx, $id);

            $resultado10 = $obj->DetallesExtraCirugiaCant($conx, $id);

            require("./views/cirugias/vVer.php");
            break;
        case 7:
            $rol = $_SESSION["vsRol"];

            $resultado = $obj->ObtenerDetallesProgramacion($conx, $id);

            $resultado2 = $obj->ObtenerCantDetallesProgramada($conx, $id);

            $resultado9 = $obj->DetallesExtraProgramacion($conx, $id);

            $resultado10 = $obj->DetallesExtraProgramacionCant($conx, $id);

            require("./views/cirugias/vVer2.php");
            break;
        case 8:

            $resultado = $obj->ObtenerIdEvent($conx, $id);

            while ($event = $resultado->fetch_array()) {

                $idagenda = $event['event_id'];

            }



            //-------------------------------Eliminar Cirugía-----------------------------------------------------

            $obj->EliminarEvento($conx, $idagenda);

            $obj->EliminarCirugia($conx, $id);

            //----------------------------------------------------------------------------------------------------



            //-------------------------------Eliminar Detalles de Cirugía e Insumos-------------------------------------------------

            $resultado2 = $obj->ObtenerIdDetallesCir($conx, $id);

            while ($det = $resultado2->fetch_array()) {

                $id_det = $det['id'];

            }



            if(isset($id_det)){

                $obj->EliminarNecesidadesCir($conx, $id_det);

                $obj->EliminarDetallesCir($conx, $id);

            }

            echo '<script>'.'window.location.replace("index.php?acc=vCirugias");'.'</script>';

            //----------------------------------------------------------------------------------------------------------------------

            break;

        case 9: //Borrar cirugía sin expediente.

            $resultado = $obj->VerificarExistencia($conx, $id);

            while ($exis = $resultado->fetch_array()) {

                $checkexistencia = $exis['tablacirugias'];

            }



            if($checkexistencia == ""){

                $resultado2 = $obj->ObtenerIdEvent2($conx, $id);

                while ($event = $resultado2->fetch_array()) {

                    $idagenda = $event['event_id'];

                }

                $obj->EliminarEvento($conx, $idagenda);

                $obj->EliminarProgramacion($conx, $id);



                //-------------------------------Eliminar Detalles de Cirugía e Insumos-------------------------------------------------

                $resultado3 = $obj->ObtenerIdDetallesCir2($conx, $id);

                while ($det = $resultado3->fetch_array()) {

                    $id_det = $det['id'];

                }



                if(isset($id_det)){

                    $obj->EliminarNecesidadesCir($conx, $id_det);

                    $obj->EliminarDetallesCir2($conx, $id);

                }

                //----------------------------------------------------------------------------------------------------------------------

            }else{

                $resultado2 = $obj->ObtenerIdEvent2($conx, $id);

                while ($event = $resultado2->fetch_array()) {

                    $idagenda = $event['event_id'];

                }

                $obj->EliminarEvento($conx, $idagenda);

                $obj->EliminarProgramacion($conx, $id);

                $obj->EliminarCirugia($conx, $checkexistencia);



                //-------------------------------Eliminar Detalles de Cirugía e Insumos-------------------------------------------------

                $resultado3 = $obj->ObtenerIdDetallesCir2($conx, $id);

                while ($det = $resultado3->fetch_array()) {

                    $id_det = $det['id'];

                }

                $obj->EliminarNecesidadesCir($conx, $id_det);

                $obj->EliminarDetallesCir2($conx, $id);

                //----------------------------------------------------------------------------------------------------------------------

            }

            echo '<script>'.'window.location.replace("index.php?acc=vCirugias");'.'</script>';

            break;

            case 10: //Formulario modificar cirugía sin expediente.
                $user = $_SESSION["vsUser"];
                $rol = $_SESSION["vsRol"];

                $resultado1 = $obj->ObtenerDetallesProgramacion($conx, $id);
                while($datos = $resultado1->fetch_array()){
                    $paciente = $datos['paciente'];
                    $fechacirugia = $datos['fechacirugia'];
                    $desde = $datos['desde'];
                    $hasta = $datos['hasta'];
                    $duracion_cirugia = $datos['duracion_cirugia'];
                    $tipodecirugia = $datos['tipodecirugia'];
                    $nombre_especifico = $datos['nombre_especifico'];
                    $cirujanoprincipal = $datos['cirujanoprincipal'];

                    $primerayudante = $datos['primerayudante'];
                    $segundoayudante = $datos['segundoayudante'];
                    $enfermera = $datos['enfermera'];
                    $circulante = $datos['circulante'];

                    $anestesiologo = $datos['anestesiologo'];
                    $quirofano = $datos['quirofano'];
                    $pagador = $datos['pagador'];
                    $nombre_pagador = $datos['nombre_pagador'];
                    $tipo_paquete = $datos['tipo_paquete'];
                    $presupuesto = $datos['presupuesto'];
                    $modificado_por = $datos['modificado_por'];
                }

                $resultado2 = $obj->NombreCirujano($conx, $cirujanoprincipal);

                $resultado3 = $obj->NombreAnestesiologo($conx, $anestesiologo);
                while ($datos2 = $resultado2->fetch_array()) {
                    $nombre_cirujano = $datos2['nombre'];
                }

                //Obtener nombre del primer ayudante
                $payudante = ($primerayudante != "") ? ($obj->NombreTecnicos($conx, $primerayudante)->fetch_array()['nombre'] ?? "") : "";

                //Obtener nombre del segundo ayudante
                $sayudante = ($segundoayudante != "") ? ($obj->NombreTecnicos($conx, $segundoayudante)->fetch_array()['nombre'] ?? "") : "";

                //Obtener nombre del enfermero/a instrumentista
                $instrumentista = ($enfermera != "") ? ($obj->NombreTecnicos($conx, $enfermera)->fetch_array()['nombre'] ?? "") : "";

                //Obtener nombre del enfermero/a circulante
                $circulante = ($circulante != "") ? ($obj->NombreTecnicos($conx, $circulante)->fetch_array()['nombre'] ?? "") : "";

                if($anestesiologo != ""){
                    while ($datos3 = $resultado3->fetch_array()) {
                        $nombre_anestesiologo = $datos3['nombre'];
                    }
                }else{
                    $nombre_anestesiologo = "";
                }

                $resultado4 = $obj->DetallesExtraProgramacion($conx, $id);

                $cotizacion2 = $obj->DetallesExtraProgramacionCant($conx, $id);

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

                if($rol === 1 || $rol === 2 || $rol === 9 || $rol === 10 || $rol === 11 || $rol === 15 || $rol === 16){
                    require("./views/cirugias/vModProgramacion.php");
                }else if($rol === 3 || $rol === 5){
                    require("./views/cirugias/vModProgramacionEnfMed.php");
                }
                break;
            case 11: //Actualizar cirugía sin expediente para admins.
                $user = $_SESSION["vsUser"];
                $paciente = trim($_POST['paciente']);
                $fechacirugia = trim($_POST['fechacirugia']);
                $desde = trim($_POST['desde']);
                $duracion_cirugia = trim($_POST['duracion_cirugia']);
                $tipodecirugia = trim($_POST['procedimiento_pro_sin_exp']);
                $nombre_especifico = $_POST['nom_especifico'];
                $nombre_cirujano = trim($_POST['cirujano_sin_exp']);

                $payudante_sin_exp = trim($_POST['payudante_sin_exp']);
                $sayudante_sin_exp = trim($_POST['sayudante_sin_exp']);
                $instrumentista_sin_exp = trim($_POST['instrumentista_sin_exp']);
                $circulante_sin_exp = trim($_POST['circulante_sin_exp']);

                $nombre_anestesiologo = trim($_POST['anestesiologo_sin_exp']);
                $quirofano = trim($_POST['quirofano']);
                $cirugiaid = trim($_POST['cirugiaid']);
                $idcotizacion = trim($_POST['cotizacion']);
                $pagador = trim($_POST['pagador']);
                $nombre_pagador = trim($_POST['nom_pagador']);
                $tipo_paquete = trim($_POST['tipo_paquete']);
                $presupuesto = trim($_POST['presupuesto']);
                $user_login = trim($_POST['user_login']);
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

                if($pagador != "Otro" && $nombre_pagador != ""){
                    $nombre_pagador = "";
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

                $timestampdesde = $fechacirugia." ".$desde.":00";
                $timestamphasta = $fechacirugia." ".$hasta.":00";

                $event_name = "Cirugia de $paciente";

                $detalles = $tipodecirugia." con el Dr. ".$nombre_cirujano." en Quirófano $quirofano";

                $resultado1 = $obj->ObtenerIdEvent2($conx, $cirugiaid);
                while ($datos1 = $resultado1->fetch_array()) {
                    $esteidagenda = $datos1['event_id'];
                }

                $resultado2 = $obj->LoginMedico($conx, $nombre_cirujano);
                while ($datos2 = $resultado2->fetch_array()) {
                    $cirujanoprincipal = $datos2['login'];
                }

                //Obtener usuario del primer ayudante
                $payudante = ($payudante_sin_exp != "") ? ($obj->LoginMedico($conx, $payudante_sin_exp)->fetch_array()['login'] ?? "") : "";

                //Obtener usuario del segundo ayudante
                $sayudante = ($sayudante_sin_exp != "") ? ($obj->LoginMedico($conx, $sayudante_sin_exp)->fetch_array()['login'] ?? "") : "";

                //Obtener usuario del enfermero/a instrumentista
                $instrumentista = ($instrumentista_sin_exp != "") ? ($obj->LoginMedico($conx, $instrumentista_sin_exp)->fetch_array()['login'] ?? "") : "";

                //Obtener usuario del enfermero/a circulante
                $circulante = ($circulante_sin_exp != "") ? ($obj->LoginMedico($conx, $circulante_sin_exp)->fetch_array()['login'] ?? "") : "";

                if($nombre_anestesiologo != ""){
                    $resultado3 = $obj->LoginMedico($conx, $nombre_anestesiologo);
                    while ($datos3 = $resultado3->fetch_array()) {
                        $anestesiologo = $datos3['login'];
                    }
                }else{
                    $anestesiologo = "";
                }

                //Actualizar la información en la tabla "events".
                $obj->ActualizarEvents($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $cirujanoprincipal, $quirofano, $esteidagenda);

                if($idcotizacion != ""){
                    $resultado4 = $obj->TraerCotizacion($conx, $idcotizacion);
                    while ($datos4 = $resultado4->fetch_array()) {
                        $id_cotizar = $datos4['id'];
                        $especialidad = $datos4['especialidad'];
                        $cirugia = $datos4['cirugia'];
                        $tipo_cirugia = $datos4['tipo_cirugia'];
                        $paquete = $datos4['paquete'];
                        $tiempo = $datos4['tiempo'];
                        $dias = $datos4['dias'];
                        $anestesia = $datos4['anestesia'];
                        $edad = $datos4['edad'];
                        $otros = $datos4['otros'];
                        $info = $datos4['info'];
                        $fecha = $datos4['fecha'];
                        $usuario = $datos4['usuario'];
                        $enfermedades = $datos4['enfermedades'];
                        $equipo_coagulacion = $datos4['equipo_coagulacion'];
                        $otro_equipo = $datos4['otro_equipo'];
                        $area_utilizar = $datos4['area_utilizar'];
                        $monto = $datos4['monto'];
                    }

                    $obj->InsertarDetallesCirugiaSinExp($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $cirugiaid);

                    $resultado5 = $obj->UltimoDetalleCirugia($conx);
                    while ($datos5 = $resultado5->fetch_array()) {
                        $id_det_ciru = $datos5['id'];
                    }

                    $resultado6 = $obj->ObtenerInsumos($conx, $id_cotizar);

                    $insumos2 = $obj->CantObtenerInsumos($conx, $id_cotizar);
                    if($insumos2 != 0){
                        while ($datos6 = $resultado6->fetch_array()) {
                            $id_insumo = $datos6['id'];
                            $codigo = $datos6['codigo'];
                            $nombre = $datos6['nombre'];
                            $itemid = $datos6['itemid'];
                            $precio = $datos6['precio'];
                            $cantidad = $datos6['cantidad'];
                            $tipo = $datos6['tipo'];
                            $id_cotizar = $datos6['id_cotizar'];

                            $obj->InsertarNecesidadesCirugia($conx, $codigo, $nombre, $itemid, $precio, $cantidad, $tipo, $id_det_ciru);
                        }
                    }else{
                        $resultado7 = $obj->ObtenerPaquetePres($conx, $cirugia);
                        while($datos7 = $resultado7->fetch_array()){
                            $id_paquete = $datos7['id'];
                        }

                        $resultado8 = $obj->ObtenerInsumosPres($conx, $id_paquete);
                        while ($datos8 = $resultado8->fetch_array()) {
                            $id_insumo = $datos8['id'];
                            $codigo = $datos8['codigo'];
                            $nombre = $datos8['nombre'];
                            $itemid = $datos8['itemid'];
                            $cantidad = $datos8['cantidad'];
                            $tipo = $datos8['tipo'];

                            $obj->InsertarNecesidadesCirugia2($conx, $codigo, $nombre, $itemid, $cantidad, $tipo, $id_det_ciru);
                        }
                    }

                    try {
                        $obj->ActualizarProgramacion1($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $payudante, $sayudante, $anestesiologo, $instrumentista, $circulante, $quirofano, $pagador, $nombre_pagador, $tipo_paquete, $presupuesto, $idcotizacion, $mod_por, $cirugiaid);

                        $obj->ActualizarCotizacion($conx, $idcotizacion);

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
                }else{
                    try {
                        $obj->ActualizarProgramacion2($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $payudante, $sayudante, $anestesiologo, $instrumentista, $circulante, $quirofano, $pagador, $nombre_pagador, $tipo_paquete, $presupuesto, $mod_por, $cirugiaid);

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
                }
                break;
            case 12: //Mostrar formulario para asignar un expediente a la cirugía.
                require("./views/cirugias/vAsignarExpediente.php");
                break;
            case 13: //Asignar expediente a cirugía.
                $paciente = trim($_POST['id_pac']);
                $estacita = trim($_POST['estacita']);

                $resultado1 = $obj->ObtenerDetallesProgramacion($conx, $estacita);
                while ($datos = $resultado1->fetch_array()) {
                    $id_programacion = $datos['id'];
                    $fechacirugia = $datos['fechacirugia'];
                    $desde = $datos['desde'];
                    $hasta = $datos['hasta'];
                    $duracion_cirugia = $datos['duracion_cirugia'];
                    $tipodecirugia = $datos['tipodecirugia'];
                    $nombre_especifico = $datos['nombre_especifico'];
                    $cirujanoprincipal = $datos['cirujanoprincipal'];

                    $primerayudante = $datos['primerayudante'];
                    $segundoayudante = $datos['segundoayudante'];
                    $enfermera = $datos['enfermera'];
                    $circulante = $datos['circulante'];

                    $anestesiologo = $datos['anestesiologo'];
                    $quirofano = $datos['quirofano'];
                    $event_id = $datos['event_id'];
                    $id_cotizacion = $datos['id_cotizacion'];
                    $pagador = $datos['pagador'];
                    $nombre_pagador = $datos['nombre_pagador'];
                    $tipo_paquete = $datos['tipo_paquete'];
                    $presupuesto = $datos['presupuesto'];

                    $agregado_por = $datos['quienagrego'];
                    $fecha_agregado = $datos['fecha'];
                    $hora_agregado = $datos['hora'];
                    $modificado_por = $datos['modificado_por'];
                } //del while

                //$esteusuario = $_SESSION["vsUser"];
                //$hoy = date("Y-m-d");
                //$hora = date("H:i");

                $resultado2 = $obj->DatosPaciente($conx, $paciente);
                while ($info = $resultado2->fetch_array()) {
                    $event_name = "Cirugia de " . $info['nombre1'] . " " . $info['nombre2'] . " " . $info['apellido1'] . " " . $info['apellido2'];
                    $pacientefull = $info['nombre1'] . " " . $info['nombre2'] . " " . $info['apellido1'] . " " . $info['apellido2'];
                }

                //Actualizar datos en agenda
                $obj->ActualizarAgenda($conx, $event_name, $paciente, $fecha_agregado, $event_id);

                //Insertar en Cx con Expediente.
                $obj->InsertarCirugia($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $fecha_agregado, $hora_agregado, $event_id, $quirofano, $agregado_por, $pagador, $nombre_pagador, $tipo_paquete, $presupuesto, $id_cotizacion, $modificado_por);

                $resultado3 = $obj->ObtenerUltimaCirugia($conx);
                while ($dat = $resultado3->fetch_array()) {
                    $id_cirugia = $dat['id'];
                }

                $obj->ActualizarDetallesCirugia($conx, $id_cirugia, $id_programacion);

                //Borrar de Cx sin Expediente.
                $obj->EliminarProgramacion($conx, $estacita);

                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vCirugias";
                    </script>
                REDIRECT;

                echo $redirect;
                break;
            case 14: //Eliminar detalles de cirugia.

                //-------------------------------Eliminar Detalles de Cirugía e Insumos-------------------------------------------------

                mysqli_query($conx, "delete from necesidades_cirugia where id_det_cirugia='$id'");

                mysqli_query($conx, "delete from detalles_cirugia where id_programacion='$idcir'");

                //----------------------------------------------------------------------------------------------------------------------



                //-------------------------------Modificar Tabla Programacion y Tabla Cotizar-------------------------------------------------

                $detalles = mysqli_query($conx, "select * from programacion where id='$idcir'");

                while ($det = mysqli_fetch_array($detalles)) {

                    $id_cot = $det['id_cotizacion'];

                }

                mysqli_query($conx, "update cotizar set programada = '' where id='$id_cot'");

                mysqli_query($conx, "update programacion set id_cotizacion = '0' where id = '$idcir'");

                //----------------------------------------------------------------------------------------------------------------------

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vModProgramacion&id=$idcir";

                    </script>

                REDIRECT;

                echo $redirect;

                break;

            case 15: //Mostrar formulario para Agregar Detalles de Cirugía.

                $id_cirugia = $idcir;

                $rol = $_SESSION["vsRol"];

                if($rol === 1 || $rol === 2 || $rol === 9 || $rol === 10 || $rol === 11 || $rol === 15 || $rol === 16){ //Roles Gerencial y Administrador.

                    require("./views/cirugias/vFormAddDetalles.php");

                }else if($rol === 3 || $rol === 5){ //Rol Enfermeria o médico.

                    require("./views/cirugias/vFormAddDetallesEnf.php");

                }

                break;

            case 16: //Insertar los Detalles de Cirugía en la BD.

                $cirugia = trim($_POST['cirugia']);

                $tipo_cirugia = trim($_POST['tipo_cirugia']);

                $paquete = trim($_POST['paquete']);

                $tiempo = trim($_POST['tiempo']);

                $dias = trim($_POST['dias']);

                $anestesia = trim($_POST['anestesia']);

                $edad = trim($_POST['edad']);

                

                $info = trim($_POST['info']);

                

                $id_cirugia = trim($_POST['id_cirugia']);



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

                

                $area = trim($_POST['area']);



                $enfermedades = "$e1a - $e2a - $e3a - $e4a - $e5a - $e6a - $e7a";

                $equipo_coagulacion = "$c1a - $c2a - $c3a - $c4a";

                $otro_equipo = "$d1a - $d2a - $d3a - $d4a - $d5a";

                $cirugiafinal = $cirugia;



                $hoy = date("Y-m-d");

                $hora = date("H:i");



                $esteusuario = $_SESSION['vsUser'];



                $agregar = "insert into detalles_cirugia (cirugia,tipo_cirugia,paquete,tiempo,dias,anestesia,edad,otros,info,fecha,usuario,enfermedades,equipo_coagulacion,otro_equipo,area_utilizar,monto,id_cirugia,id_programacion) 

                values ('$cirugiafinal','$tipo_cirugia','$paquete','$tiempo','$dias','$anestesia','$edad','','$info','$hoy','$esteusuario','$enfermedades','$equipo_coagulacion','$otro_equipo','$area','','','$id_cirugia')";

                mysqli_query($conx,$agregar) or die ("No se pudo");



                $insumos = "select * from detalles_cirugia where id = (select MAX(id) from detalles_cirugia)";

                $insumos2 = mysqli_query($conx,$insumos);

                while ($datos = mysqli_fetch_array($insumos2)) {

                    $insumos3 = $datos['id'];

                    $tipo2 = $datos['tipo_cirugia'];

                    $paquete2 = $datos['paquete'];

                    $tiempo2 = $datos['tiempo'];

                    $dias2 = $datos['dias'];

                    $anestesia2 = $datos['anestesia'];

                    $edad2 = $datos['edad'];

                    $area2 = $datos['area_utilizar'];

                }



                $agregar2 = "update necesidades_cirugia set id_det_cirugia='$insumos3' where id_det_cirugia='0'";

                mysqli_query($conx,$agregar2) or die ("No se pudo");



                $buscar = "select * from necesidades_cirugia where id_det_cirugia='$insumos3'";

                $buscar2 = mysqli_query($conx,$buscar);

                $buscar3 = "";

                while ($datos1 = mysqli_fetch_array($buscar2)) {

                    $buscar3 = $buscar3.$datos1['nombre']." - ";

                }



                $agregar3 = "update detalles_cirugia set otros='$buscar3' where id='$insumos3'";

                mysqli_query($conx,$agregar3);



                //---------------------------------------------------------------------------------------------------------------------------------



                //REALIZAR OPERACIONES PARA OBTENER EL RANGO DE PRECIO DE LA OPERACIÓN.



                //SI SE SELECCIONA EL PAQUETE ECONOMICO

                $suma1 = 0;

                $suma4 = 0;

                $suma7 = 0;

                if($paquete2 == "Economico"){

                    //-----------------------------------------Tiempo en Sala---------------------------------------------

                    $cotizar_tiempo1 = mysqli_query($conx,"select tiempo, economico from cotizar_tiempo");

                    while ($cotizar_tiempo1a = mysqli_fetch_array($cotizar_tiempo1)) {

                        $t_eco_nom = $cotizar_tiempo1a['tiempo'];

                        $t_eco = $cotizar_tiempo1a['economico'];



                        if($tiempo2 == $t_eco_nom){

                            $suma1 = $suma1 + (double)$t_eco;

                        }

                    }

                    //-----------------------------------------------------------------------------------------------------

                    //-----------------------------------------Días de Estancia--------------------------------------------

                    $cotizar_dias1 = mysqli_query($conx,"select estancia, economico from cotizar_dias");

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

                        if($anestesia2 == $a_anes_nom){

                            $multi1 = $suma1 * (double)$a_anes;

                            $suma4 = $suma4 + $multi1;

                        }

                    }

                    //------------------------------------------Tipo de Cirugía--------------------------------------------

                    $cotizar_cirugia1 = mysqli_query($conx,"select * from cotizar_cirugia");

                    while ($cotizar_cirugia1a = mysqli_fetch_array($cotizar_cirugia1)) {

                        $c_ciru_nom = $cotizar_cirugia1a['tipo'];

                        $c_ciru = $cotizar_cirugia1a['monto'];



                        if($tipo2 == $c_ciru_nom){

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

                        if($edad2 <= $e_edad_nom){

                            $multi_edad = $suma4 * $e_edad;

                            $suma4 = $suma4 + $multi_edad;

                        }

                    }



                    $cotizar_edad2 = mysqli_query($conx,"select * from cotizar_edad where id='2'");

                    while ($cotizar_edad2a = mysqli_fetch_array($cotizar_edad2)) {

                        $e_edad_nom2 = $cotizar_edad2a['edad'];

                        $e_edad2 = $cotizar_edad2a['monto'];



                        $multi_edad2 = 0;

                        if($edad2 >= 61 && $edad2 <= $e_edad_nom2){

                            $multi_edad2 = $suma4 * $e_edad2;

                            $suma4 = $suma4 + $multi_edad2;

                        }

                    }



                    $cotizar_edad3 = mysqli_query($conx,"select * from cotizar_edad where id='3'");

                    while ($cotizar_edad3a = mysqli_fetch_array($cotizar_edad3)) {

                        $e_edad_nom3 = $cotizar_edad3a['edad'];

                        $e_edad3 = $cotizar_edad3a['monto'];



                        $multi_edad3 = 0;

                        if($edad2 >= 71 && $edad2 <= $e_edad_nom3){

                            $multi_edad3 = $suma4 * $e_edad3;

                            $suma4 = $suma4 + $multi_edad3;

                        }

                    }



                    $cotizar_edad4 = mysqli_query($conx,"select * from cotizar_edad where id='4'");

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

                        if($area2 == $c_area_nom){

                            $multi_area = $suma4 * $c_area;

                            $suma7 = $suma7 + $multi_area;

                        }

                    }

                    //-----------------------------------------------------------------------------------------------------

                    $prueba2 = mysqli_query($conx,"select * from necesidades_cirugia where id_det_cirugia='$insumos3'");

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

                    try {

                        mysqli_query($conx,"update detalles_cirugia set monto='$monto2' where id='$insumos3'");

            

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

                    $cotizar_tiempo1 = mysqli_query($conx,"select tiempo, estandar from cotizar_tiempo");

                    while ($cotizar_tiempo1a = mysqli_fetch_array($cotizar_tiempo1)) {

                        $t_eco_nom = $cotizar_tiempo1a['tiempo'];

                        $t_eco = $cotizar_tiempo1a['estandar'];



                        if($tiempo2 == $t_eco_nom){

                            $suma2 = $suma2 + (double)$t_eco;

                        }

                    }

                    //-----------------------------------------------------------------------------------------------------

                    //-----------------------------------------Días de Estancia--------------------------------------------

                    $cotizar_dias1 = mysqli_query($conx,"select estancia, estandar from cotizar_dias");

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

                        if($anestesia2 == $a_anes_nom){

                            $multi1 = $suma2 * (double)$a_anes;

                            $suma5 = $suma5 + $multi1;

                        }

                    }

                    //------------------------------------------Tipo de Cirugía--------------------------------------------

                    $cotizar_cirugia1 = mysqli_query($conx,"select * from cotizar_cirugia");

                    while ($cotizar_cirugia1a = mysqli_fetch_array($cotizar_cirugia1)) {

                        $c_ciru_nom = $cotizar_cirugia1a['tipo'];

                        $c_ciru = $cotizar_cirugia1a['monto'];



                        if($tipo2 == $c_ciru_nom){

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

                        if($edad2 <= $e_edad_nom){

                            $multi_edad = $suma5 * $e_edad;

                            $suma5 = $suma5 + $multi_edad;

                        }

                    }



                    $cotizar_edad2 = mysqli_query($conx,"select * from cotizar_edad where id='2'");

                    while ($cotizar_edad2a = mysqli_fetch_array($cotizar_edad2)) {

                        $e_edad_nom2 = $cotizar_edad2a['edad'];

                        $e_edad2 = $cotizar_edad2a['monto'];



                        $multi_edad2 = 0;

                        if($edad2 >= 61 && $edad2 <= $e_edad_nom2){

                            $multi_edad2 = $suma5 * $e_edad2;

                            $suma5 = $suma5 + $multi_edad2;

                        }

                    }



                    $cotizar_edad3 = mysqli_query($conx,"select * from cotizar_edad where id='3'");

                    while ($cotizar_edad3a = mysqli_fetch_array($cotizar_edad3)) {

                        $e_edad_nom3 = $cotizar_edad3a['edad'];

                        $e_edad3 = $cotizar_edad3a['monto'];



                        $multi_edad3 = 0;

                        if($edad2 >= 71 && $edad2 <= $e_edad_nom3){

                            $multi_edad3 = ($suma5 * $e_edad3);

                            $suma5 = $suma5 + $multi_edad3;

                        }

                    }



                    $cotizar_edad4 = mysqli_query($conx,"select * from cotizar_edad where id='4'");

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

                        if($area2 == $c_area_nom){

                            $multi_area = $suma5 * $c_area;

                            $suma8 = $suma8 + $multi_area;

                        }

                    }

                    //-----------------------------------------------------------------------------------------------------

                    //-----------------------------------------------------------------------------------------------------

                    $prueba2 = mysqli_query($conx,"select * from necesidades_cirugia where id_det_cirugia='$insumos3'");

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

                    try {

                        mysqli_query($conx,"update detalles_cirugia set monto='$monto2' where id='$insumos3'");

            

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

                    $cotizar_tiempo1 = mysqli_query($conx,"select tiempo, premium from cotizar_tiempo");

                    while ($cotizar_tiempo1a = mysqli_fetch_array($cotizar_tiempo1)) {

                        $t_eco_nom = $cotizar_tiempo1a['tiempo'];

                        $t_eco = $cotizar_tiempo1a['premium'];



                        if($tiempo2 == $t_eco_nom){

                            $suma3 = $suma3 + (double)$t_eco;

                        }

                    }

                    //-----------------------------------------------------------------------------------------------------

                    //-----------------------------------------Días de Estancia--------------------------------------------

                    $cotizar_dias1 = mysqli_query($conx,"select estancia, premium from cotizar_dias");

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

                        if($anestesia2 == $a_anes_nom){

                            $multi1 = $suma3 * (double)$a_anes;

                            $suma6 = $suma6 + $multi1;

                        }

                    }

                    //------------------------------------------Tipo de Cirugía--------------------------------------------

                    $cotizar_cirugia1 = mysqli_query($conx,"select * from cotizar_cirugia");

                    while ($cotizar_cirugia1a = mysqli_fetch_array($cotizar_cirugia1)) {

                        $c_ciru_nom = $cotizar_cirugia1a['tipo'];

                        $c_ciru = $cotizar_cirugia1a['monto'];



                        if($tipo2 == $c_ciru_nom){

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

                        if($edad2 <= $e_edad_nom){

                            $multi_edad = $suma6 * $e_edad;

                            $suma6 = $suma6 + $multi_edad;

                        }

                    }



                    $cotizar_edad2 = mysqli_query($conx,"select * from cotizar_edad where id='2'");

                    while ($cotizar_edad2a = mysqli_fetch_array($cotizar_edad2)) {

                        $e_edad_nom2 = $cotizar_edad2a['edad'];

                        $e_edad2 = $cotizar_edad2a['monto'];



                        $multi_edad2 = 0;

                        if($edad2 >= 61 && $edad2 <= $e_edad_nom2){

                            $multi_edad2 = $suma6 * $e_edad2;

                            $suma6 = $suma6 + $multi_edad2;

                        }

                    }



                    $cotizar_edad3 = mysqli_query($conx,"select * from cotizar_edad where id='3'");

                    while ($cotizar_edad3a = mysqli_fetch_array($cotizar_edad3)) {

                        $e_edad_nom3 = $cotizar_edad3a['edad'];

                        $e_edad3 = $cotizar_edad3a['monto'];



                        $multi_edad3 = 0;

                        if($edad2 >= 71 && $edad2 <= $e_edad_nom3){

                            $multi_edad3 = $suma6 * $e_edad3;

                            $suma6 = $suma6 + $multi_edad3;

                        }

                    }



                    $cotizar_edad4 = mysqli_query($conx,"select * from cotizar_edad where id='4'");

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

                        if($area2 == $c_area_nom){

                            $multi_area = $suma6 * $c_area;

                            $suma9 = $suma9 + $multi_area;

                        }

                    }

                    //-----------------------------------------------------------------------------------------------------

                    //-----------------------------------------------------------------------------------------------------

                    $prueba2 = mysqli_query($conx,"select * from necesidades_cirugia where id_det_cirugia='$insumos3'");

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

                    try {

                        mysqli_query($conx,"update detalles_cirugia set monto='$monto2' where id='$insumos3'");

            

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

            case 17: //Mostrar formulario para modificar Detalles de Cirugía.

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



                if($rol === 1 || $rol === 2 || $rol === 9 || $rol === 10 || $rol === 11 || $rol === 15 || $rol === 16){ //Roles Gerencial y Administrador.

                    require("./views/cirugias/vFormModDetalles.php");

                }else if($rol === 3 || $rol === 5){ //Rol Enfermeria o médico.

                    require("./views/cirugias/vFormAddDetallesEnf.php");

                }

                break;

            case 18: //Agregar cirugia por usuarios enfermeria y medico.
                $paciente = trim($_POST['paciente']);
                $fechacirugia = trim($_POST['fechacirugia']);
                $desde = trim($_POST['desde']);
                $duracion_cirugia = trim($_POST['duracion_cirugia']);
                $procedimiento = $_POST['procedimiento_pro_sin_exp'];
                $nom_especifico = $_POST['nom_especifico'];
                $nom_cirujano = trim($_POST['cirujano_sin_expp']);

                $payudante_sin_exp = trim($_POST['payudante_sin_exp']);
                $sayudante_sin_exp = trim($_POST['sayudante_sin_exp']);
                $instrumentista_sin_exp = trim($_POST['instrumentista_sin_exp']);
                $circulante_sin_exp = trim($_POST['circulante_sin_exp']);

                $nom_anestesiologo = trim($_POST['anestesiologo_sin_exp']);
                $quirofano = trim($_POST['quirofano']);
                $id_cotizacion = trim($_POST['id_cotizacion']);
                $cotizacion = trim($_POST['cotizacion']);
                $user_login = trim($_POST['user_login']);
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

                $resultado2 = $obj->LoginMedico($conx, $nom_cirujano);
                while ($datos2 = $resultado2->fetch_array()) {
                    $cirujanoprincipal = $datos2['login'];
                }

                //Obtener usuario del primer ayudante
                $payudante = ($payudante_sin_exp != "") ? ($obj->LoginMedico($conx, $payudante_sin_exp)->fetch_array()['login'] ?? "") : "";

                //Obtener usuario del segundo ayudante
                $sayudante = ($sayudante_sin_exp != "") ? ($obj->LoginMedico($conx, $sayudante_sin_exp)->fetch_array()['login'] ?? "") : "";

                //Obtener usuario del enfermero/a instrumentista
                $instrumentista = ($instrumentista_sin_exp != "") ? ($obj->LoginMedico($conx, $instrumentista_sin_exp)->fetch_array()['login'] ?? "") : "";

                //Obtener usuario del enfermero/a circulante
                $circulante = ($circulante_sin_exp != "") ? ($obj->LoginMedico($conx, $circulante_sin_exp)->fetch_array()['login'] ?? "") : "";

                if($nom_anestesiologo != ""){
                    $resultado3 = $obj->LoginMedico($conx, $nom_anestesiologo);
                    while ($datos3 = $resultado3->fetch_array()) {
                        $anestesiologo = $datos3['login'];
                    }
                }else{
                    $anestesiologo = "";
                }

                $hasta = calcularHoraHasta($desde, $duracion_cirugia);

                $timestampdesde = $fechacirugia." ".$desde.":00";
                $timestamphasta = $fechacirugia." ".$hasta.":00";

                $event_name = "Cirugia de $paciente";

                $detalles = $procedimiento." con el Dr. ".$nom_cirujano." en Quirófano: $quirofano";

                $obj->InsertarEvent($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $hoy, $cirujanoprincipal, $quirofano);

                $resultado1 = $obj->ObtUltimoIdEvent($conx);
                while ($datos_events = $resultado1->fetch_array()) {
                    $esteidagenda = $datos_events['event_id'];
                }

                if($id_cotizacion != 0 && $id_cotizacion != ""){
                    $insertar = "insert into programacion (paciente,fechacirugia,desde,hasta,duracion_cirugia,tipodecirugia,nombre_especifico,cirujanoprincipal,primerayudante, segundoayudante,anestesiologo,enfermera,circulante,fecha,hora,event_id,quirofano,quienagrego,id_cotizacion) values ('$paciente','$fechacirugia','$desde','$hasta','$duracion_cirugia','$procedimiento','$nom_especifico','$cirujanoprincipal','$payudante','$sayudante','$anestesiologo','$instrumentista','$circulante','$hoy','$hora','$esteidagenda','$quirofano','$user_login','$id_cotizacion')";

                    mysqli_query($conx,$insertar) or die ("No se pudo");

                    $update_cotizacion = "update cotizar set programada = 'Si' where id = '$id_cotizacion'";
                    mysqli_query($conx,$update_cotizacion) or die ("No se pudo");

                    //Traer el ID de la cirugia programada.
                    $programacion = mysqli_query($conx, "select * from programacion where id = (select MAX(id) from programacion)");
                    while ($dat = mysqli_fetch_array($programacion)) {
                        $id_programacion = $dat['id'];
                    }

                    $cotizacion = mysqli_query($conx, "select * from cotizar where id = '$id_cotizacion'");
                    while ($dat2 = mysqli_fetch_array($cotizacion)) {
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

                    $detalles_ciru = "insert into detalles_cirugia(especialidad, cirugia, tipo_cirugia, paquete, tiempo, dias, anestesia, edad, otros, info, fecha, usuario, enfermedades, equipo_coagulacion, otro_equipo, area_utilizar, monto, id_cirugia, id_programacion) 

                    values('$especialidad','$cirugia','$tipo_cirugia','$paquete','$tiempo','$dias','$anestesia','$edad','$otros','$info','$fecha','$usuario','$enfermedades','$equipo_coagulacion','$otro_equipo','$area_utilizar','$monto','','$id_programacion')";

                    $detalles_ciru2 = mysqli_query($conx, $detalles_ciru);

                    $det_cirugia = mysqli_query($conx, "select * from detalles_cirugia where id = (select MAX(id) from detalles_cirugia)");
                    while ($dat4 = mysqli_fetch_array($det_cirugia)) {
                        $id_det_ciru = $dat4['id'];
                    }

                    $insumos = mysqli_query($conx, "select * from cotizar_insumos where id_cotizar = '$id_cotizar'");
                    $insumos2 = mysqli_num_rows($insumos);

                    if($insumos2 != 0){
                        while ($dat3 = mysqli_fetch_array($insumos)) {
                            $id_insumo = $dat3['id'];
                            $codigo = $dat3['codigo'];
                            $nombre = $dat3['nombre'];
                            $itemid = $dat3['itemid'];
                            $precio = $dat3['precio'];
                            $cantidad = $dat3['cantidad'];
                            $tipo = $dat3['tipo'];
                            $id_cotizar = $dat3['id_cotizar'];

                            $insumos_add = "insert into necesidades_cirugia(codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) 

                            values('$codigo','$nombre','$itemid','$precio','$cantidad','$tipo','$id_det_ciru')";

                            $insumos_add2 = mysqli_query($conx, $insumos_add);
                        }
                    }else{
                        $paq = "select * from paquetes_preestablecidos where cirugia='$cirugia'";
                        $paq2 = mysqli_query($conx,$paq);

                        while($data6 = mysqli_fetch_array($paq2)){
                            $id_paquete = $data6['id'];
                        }

                        $insumos4 = mysqli_query($conx, "select * from med_ins_preestablecidos where id_cirugia = '$id_paquete'");
                        while ($dat5 = mysqli_fetch_array($insumos4)) {
                            $id_insumo = $dat5['id'];
                            $codigo = $dat5['codigo'];
                            $nombre = $dat5['nombre'];
                            $itemid = $dat5['itemid'];
                            //$precio = $dat5['precio'];
                            $cantidad = $dat5['cantidad'];
                            $tipo = $dat5['tipo'];

                            $insumos_add3 = "insert into necesidades_cirugia(codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) 

                            values('$codigo','$nombre','$itemid','','$cantidad','$tipo','$id_det_ciru')";

                            $insumos_add4 = mysqli_query($conx, $insumos_add3);
                        }
                    }
                }else if($cotizacion != 0 && $cotizacion != ""){
                    $obj->InsertarProgramacion4($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $payudante, $sayudante, $anestesiologo, $instrumentista, $circulante, $hoy, $hora, $esteidagenda, $quirofano, $user_login, $cotizacion);

                    $obj->ActualizarCotizacion($conx, $cotizacion);

                    //Traer el ID de la cirugia programada.
                    $resultado2 = $obj->UltimaProgramada($conx);
                    while ($dat = $resultado2->fetch_array()) {
                        $id_programacion = $dat['id'];
                    }

                    $resultado3 = $obj->TraerCotizacion($conx, $cotizacion);
                    while ($dat2 = $resultado3->fetch_array()) {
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

                    $obj->InsertarDetallesCirugia($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $id_programacion);

                    $resultado4 = $obj->UltimoDetalleCirugia($conx);
                    while ($dat4 = $resultado4->fetch_array()) {
                        $id_det_ciru = $dat4['id'];
                    }

                    $resultado4 = $obj->ObtenerInsumos($conx, $id_cotizar);

                    $resultado5 = $obj->CantObtenerInsumos($conx, $id_cotizar);
                    if($resultado5 != 0){
                        while ($dat3 = $resultado4->fetch_array()) {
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
                        $resultado6 = $obj->ObtenerPaquetePres($conx, $cirugia);
                        while($data6 = $resultado6->fetch_array()){
                            $id_paquete = $data6['id'];
                        }

                        $resultado7 = $obj->ObtenerInsumosPres($conx, $id_paquete);
                        while ($dat5 = $resultado7->fetch_array()) {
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
                    $obj->InsertarProgramacion3($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $payudante, $sayudante, $anestesiologo, $instrumentista, $circulante, $hoy, $hora, $esteidagenda, $quirofano, $user_login);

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
                break;
            case 19: //Actualizar Detalles de Cirugía.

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

                $nom_user = mysqli_query($conx, "select * from usuarios where login = '$esteusuario'");

                while ($dat = mysqli_fetch_array($nom_user)) {

                    $nom = $dat['nombre'];

                    $ape = $dat['apellido'];

                }



                $user_nom = $nom." ".$ape;



                $datos = mysqli_query($conx, "select * from detalles_cirugia where id = '$id'");

                while ($dat2 = mysqli_fetch_array($datos)) {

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

                    $id_programacion = $dat2['id_programacion'];

                }



                $datos2 = mysqli_query($conx, "select * from programacion where id = '$id_programacion'");

                while ($dat3 = mysqli_fetch_array($datos2)) {

                    $nom_cirugia = $dat3['tipodecirugia'];

                    $nom_medico = $dat3['cirujanoprincipal'];

                    $fecha_cirugia = $dat3['fechacirugia'];

                    $fecha_ciru = date("d-m-Y", strtotime($fecha_cirugia));

                }



                $programacion = mysqli_query($conx, "select * from programacion where id = '$id_ciru'");

                while ($dat4 = mysqli_fetch_array($programacion)) {

                    $id_cotizacion = $dat4['id_cotizacion'];

                }



                $cotizacion = mysqli_query($conx, "select * from cotizar_insumos where id_cotizar = '$id_cotizacion'");

                $necesidades = mysqli_query($conx, "select * from necesidades_cirugia where id_det_cirugia = '$id'");



                $arreglo1 = array();

                $arreglo2 = array();

                $cant = array();

                $news = array();

                $news_cants = array();

                $i = 0; $j = 0; $l = 0;



                while ($cotizacion2 = mysqli_fetch_array($cotizacion)) {

                    $arreglo1[$i] = $cotizacion2['nombre'];

                    $i++;

                }

                while ($necesidades2 = mysqli_fetch_array($necesidades)) {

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

                    $actualizar = "update detalles_cirugia set especialidad='$especialidad', cirugia='$cirugia', tipo_cirugia='$tipo_cirugia', tiempo='$tiempo', dias='$dias', anestesia='$anestesia', edad='$edad', info='$condiciones', area_utilizar='$area', enfermedades='$enfermedades', equipo_coagulacion='$equipo_coagulacion', otro_equipo='$otro_equipo' where id='$id'";

                    mysqli_query($conx,$actualizar) or die ("No se pudo");

        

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

                        html: '<br><a href='+'index.php?acc=vModProgramacion&id=$id_ciru'+'>ACEPTAR</a>',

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

                        html: '<br><a href='+'index.php?acc=vModProgramacion&id=$id_ciru'+'>ACEPTAR</a>',

                    })"."</script>";

    

                    $e->getMessage();

                }

                break;

            case 20: //Actualizar la información
                $user = $_SESSION["vsUser"];
                $paciente = trim($_POST['paciente']);
                $fechacirugia = trim($_POST['fechacirugia']);
                $desde = trim($_POST['desde']);
                $duracion_cirugia = trim($_POST['duracion_cirugia']);
                $tipodecirugia = trim($_POST['procedimiento_pro_sin_exp']);
                $nombre_especifico = $_POST['nom_especifico'];
                $nombre_cirujano = trim($_POST['cirujano_sin_expp']);

                $payudante_sin_exp = trim($_POST['payudante_sin_exp']);
                $sayudante_sin_exp = trim($_POST['sayudante_sin_exp']);
                $instrumentista_sin_exp = trim($_POST['instrumentista_sin_exp']);
                $circulante_sin_exp = trim($_POST['circulante_sin_exp']);

                $nombre_anestesiologo = trim($_POST['anestesiologo_sin_exp']);
                $quirofano = trim($_POST['quirofano']);
                $cirugiaid = trim($_POST['cirugiaid']);
                $user_login = trim($_POST['user_login']);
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

                $timestampdesde = $fechacirugia." ".$desde.":00";
                $timestamphasta = $fechacirugia." ".$hasta.":00";

                $event_name = "Cirugia de $paciente";

                $detalles = $tipodecirugia." con el Dr. ".$nombre_cirujano." en Quirófano $quirofano";

                $resultado1 = $obj->ObtenerIdEvent2($conx, $cirugiaid);
                while ($datos1 = $resultado1->fetch_array()) {
                    $esteidagenda = $datos1['event_id'];
                }

                $resultado2 = $obj->LoginMedico($conx, $nombre_cirujano);
                while ($datos2 = $resultado2->fetch_array()) {
                    $cirujanoprincipal = $datos2['login'];
                }

                //Obtener usuario del primer ayudante
                $payudante = ($payudante_sin_exp != "") ? ($obj->LoginMedico($conx, $payudante_sin_exp)->fetch_array()['login'] ?? "") : "";

                //Obtener usuario del segundo ayudante
                $sayudante = ($sayudante_sin_exp != "") ? ($obj->LoginMedico($conx, $sayudante_sin_exp)->fetch_array()['login'] ?? "") : "";

                //Obtener usuario del enfermero/a instrumentista
                $instrumentista = ($instrumentista_sin_exp != "") ? ($obj->LoginMedico($conx, $instrumentista_sin_exp)->fetch_array()['login'] ?? "") : "";

                //Obtener usuario del enfermero/a circulante
                $circulante = ($circulante_sin_exp != "") ? ($obj->LoginMedico($conx, $circulante_sin_exp)->fetch_array()['login'] ?? "") : "";

                if($nombre_anestesiologo != ""){
                    $resultado3 = $obj->LoginMedico($conx, $nombre_anestesiologo);
                    while ($datos3 = $resultado3->fetch_array()) {
                        $anestesiologo = $datos3['login'];
                    }
                }else{
                    $anestesiologo = "";
                }

                //Actualizar la información en la tabla "events".
                $obj->ActualizarEvents($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $cirujanoprincipal, $quirofano, $esteidagenda);

                try {
                    $obj->ActualizarProgramacion4($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $payudante, $sayudante, $anestesiologo, $instrumentista, $circulante, $quirofano, $mod_por, $cirugiaid);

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
                break;
            case 21:
                $rol = $_SESSION["vsRol"];
                $medico_asoc = $_SESSION["vsIdMedico"];
                
                if ($rol === 1 || $rol === 2 || $rol === 9 || $rol === 10 || $rol === 12 || $rol === 15) { //Roles Gerencial y Administrador.

                    require("./views/cirugias/vTodasCirugias.php");
                } else if ($rol === 3) { //Rol Enfermeria.

                    require("./views/cirugias/vTodasCirugiasEnf.php");
                } else if ($rol === 5 || $rol === 6) { //Rol Medico.

                    $user = $_SESSION["vsUser"];

                    require("./views/cirugias/vTodasCirugiasMed.php");
                } else if (($rol == 11 && ($medico_asoc == 0 || $medico_asoc == "")) || ($rol == 16)) {
                    require("./views/cirugias/vTodasCirugiasSecretarial1.php");
                } else if ($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")) {
                    $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
                    while ($data = $resultado9->fetch_array()) {
                        $user = $data['login'];
                    }

                    require("./views/cirugias/vTodasCirugiasSecretarial2.php");
                }
                break;
        default:

            # code...

            break;

    }

?>