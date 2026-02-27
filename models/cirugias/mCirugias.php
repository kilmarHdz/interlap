<?php
class Cirugias
{
    public function ObtenerAllCirugias($conx, $limitStart, $limitCount)
    {
        $query = "SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, asesor, desde, quirofano FROM cirugias UNION SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, asesor, desde, quirofano FROM programacion ORDER BY fechacirugia DESC, desde DESC LIMIT ?, ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ii", $limitStart, $limitCount);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        return $datosCirugias;
    }

    public function ObtenerCantidadCirugias($conx)
    {
        $query = "SELECT id, pid, fechacirugia, tipodecirugia, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, asesor, desde, quirofano FROM cirugias UNION SELECT id, pid, fechacirugia, tipodecirugia, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, asesor, desde, quirofano FROM programacion ORDER BY fechacirugia DESC, desde DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $cantidadRegistros = $datosCirugias->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerAllCirugiasMed($conx, $user, $limitStart, $limitCount)
    {
        $query = "SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
            FROM cirugias where cirujanoprincipal = ? or primerayudante = ? or segundoayudante = ? or anestesiologo = ? or enfermera = ?
            UNION
            SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
            FROM programacion where cirujanoprincipal = ? or primerayudante = ? or segundoayudante = ? or anestesiologo = ? or enfermera = ?
            ORDER BY fechacirugia DESC, desde DESC LIMIT ?, ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ssssssssssii", $user, $user, $user, $user, $user, $user, $user, $user, $user, $user, $limitStart, $limitCount);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        return $datosCirugias;
    }

    public function ObtenerCantidadCirugiasMed($conx, $user)
    {
        $query = "SELECT id, pid, fechacirugia, tipodecirugia, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
            FROM cirugias where cirujanoprincipal = ? or primerayudante = ? or segundoayudante = ? or anestesiologo = ? or enfermera = ? 
            UNION 
            SELECT id, pid, fechacirugia, tipodecirugia, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano 
            FROM programacion where cirujanoprincipal = ? or primerayudante = ? or segundoayudante = ? or anestesiologo = ? or enfermera = ? 
            ORDER BY fechacirugia DESC, desde DESC";

        $consulta = $conx->prepare($query);
        $consulta->bind_param("ssssssssss", $user, $user, $user, $user, $user, $user, $user, $user, $user, $user);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $cantidadRegistros = $datosCirugias->num_rows;
        return $cantidadRegistros;
    }
    public function ObtenerCantidadCirugiasMed2($conx)
    {
        $query = "SELECT id, pid, fechacirugia, tipodecirugia, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
            FROM cirugias 
            UNION 
            SELECT id, pid, fechacirugia, tipodecirugia, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano 
            FROM programacion 
            ORDER BY fechacirugia DESC, desde DESC";

        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $cantidadRegistros = $datosCirugias->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerNombrePaciente($conx, $pid)
    {
        $query = "SELECT nombre1, apellido1, pais FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPaciente = $consulta->get_result();
        return $datosPaciente;
    }

    public function ObtenerNombrePaciente2($conx, $id)
    {
        $query = "SELECT paciente FROM programacion WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosPaciente = $consulta->get_result();
        return $datosPaciente;
    }

    public function ObtenerCantEvaluada($conx, $id)
    {
        $query = "SELECT id FROM evaluacion WHERE cirugia = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosEval = $consulta->get_result();
        $cantidadRegistros = $datosEval->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerDetallesCirugia($conx, $id)
    {
        $query = "SELECT * FROM cirugias WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosCirugia = $consulta->get_result();
        return $datosCirugia;
    }

    public function ObtenerCantDetallesCirugia($conx, $id)
    {
        $query = "SELECT * FROM cirugias WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosCirugia = $consulta->get_result();
        $cantidadRegistros = $datosCirugia->num_rows;
        return $cantidadRegistros;
    }

    public function NombreCirujano($conx, $login)
    {
        $query = "SELECT nombre FROM medicos WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosCirujano = $consulta->get_result();
        return $datosCirujano;
    }

    public function Nombre1erAyudante($conx, $login)
    {
        $query = "SELECT nombre FROM medicos WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosPrimero = $consulta->get_result();
        return $datosPrimero;
    }

    public function Nombre2doAyudante($conx, $login)
    {
        $query = "SELECT nombre FROM medicos WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosSegundo = $consulta->get_result();
        return $datosSegundo;
    }

    public function NombreAnestesiologo($conx, $login)
    {
        $query = "SELECT nombre FROM medicos WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosAnes = $consulta->get_result();
        return $datosAnes;
    }

    public function NombreEnfermera($conx, $login)
    {
        $query = "SELECT nombre FROM medicos WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosEnf = $consulta->get_result();
        return $datosEnf;
    }

    public function LoginMedico($conx, $nombre)
    {
        $query = "SELECT login FROM medicos WHERE nombre = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $nombre);
        $consulta->execute();
        $datosMedico = $consulta->get_result();
        return $datosMedico;
    }

    public function DatosPaciente($conx, $pid)
    {
        $query = "SELECT nombre1, nombre2, apellido1, apellido2, email, pais FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPac = $consulta->get_result();
        return $datosPac;
    }

    public function DetallesExtraCirugia($conx, $id)
    {
        $query = "SELECT * FROM detalles_cirugia WHERE id_cirugia = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosExtra = $consulta->get_result();
        return $datosExtra;
    }

    public function DetallesExtraCirugiaCant($conx, $id)
    {
        $query = "SELECT * FROM detalles_cirugia WHERE id_cirugia = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosExtra = $consulta->get_result();
        $cantidadExtra = $datosExtra->num_rows;
        return $cantidadExtra;
    }

    public function NecesidadesCirugia1($conx, $id)
    {
        $query = "SELECT * FROM necesidades_cirugia WHERE id_det_cirugia = ? AND tipo IN ('insumo','medicamento')";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosNec1 = $consulta->get_result();
        return $datosNec1;
    }

    public function NecesidadesCirugia2($conx, $id)
    {
        $query = "SELECT * FROM necesidades_cirugia WHERE id_det_cirugia = ? AND tipo IN ('examen','equipo','servicio','alimento')";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosNec1 = $consulta->get_result();
        return $datosNec1;
    }

    public function ObtenerDetallesProgramacion($conx, $id)
    {
        $query = "SELECT * FROM programacion WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosProgramacion = $consulta->get_result();
        return $datosProgramacion;
    }

    public function ObtenerCantDetallesProgramada($conx, $id)
    {
        $query = "SELECT * FROM programacion WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosProgramacion = $consulta->get_result();
        $cantidadRegistros = $datosProgramacion->num_rows;
        return $cantidadRegistros;
    }

    public function DetallesExtraProgramacion($conx, $id)
    {
        $query = "SELECT * FROM detalles_cirugia WHERE id_programacion = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosExtra = $consulta->get_result();
        return $datosExtra;
    }

    public function DetallesExtraProgramacionCant($conx, $id)
    {
        $query = "SELECT * FROM detalles_cirugia WHERE id_programacion = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosExtra = $consulta->get_result();
        $cantidadExtra = $datosExtra->num_rows;
        return $cantidadExtra;
    }

    public function ObtenerIdEvent($conx, $id)
    {
        $query = "SELECT event_id FROM cirugias WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosEvent = $consulta->get_result();
        return $datosEvent;
    }

    public function EliminarEvento($conx, $id_event)
    {
        $query = "DELETE FROM events WHERE event_id = ?";
        $stmt = mysqli_prepare($conx, $query);
        mysqli_stmt_bind_param($stmt, "i", $id_event);
        $consulta = mysqli_stmt_execute($stmt);
        return $consulta;
    }

    public function EliminarCirugia($conx, $id)
    {
        $query = "DELETE FROM cirugias WHERE id = ?";
        $stmt = mysqli_prepare($conx, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        $consulta = mysqli_stmt_execute($stmt);
        return $consulta;
    }

    public function ObtenerIdDetallesCir($conx, $id)
    {
        $query = "SELECT * FROM detalles_cirugia WHERE id_cirugia = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosEvent = $consulta->get_result();
        return $datosEvent;
    }

    public function EliminarNecesidadesCir($conx, $id)
    {
        $query = "DELETE FROM necesidades_cirugia WHERE id_det_cirugia = ?";
        $stmt = mysqli_prepare($conx, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        $consulta = mysqli_stmt_execute($stmt);
        return $consulta;
    }

    public function EliminarDetallesCir($conx, $id)
    {
        $query = "DELETE FROM detalles_cirugia WHERE id_cirugia = ?";
        $stmt = mysqli_prepare($conx, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        $consulta = mysqli_stmt_execute($stmt);
        return $consulta;
    }

    public function VerificarExistencia($conx, $id)
    {
        $query = "SELECT tablacirugias FROM programacion WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosExistencia = $consulta->get_result();
        return $datosExistencia;
    }

    public function ObtenerIdEvent2($conx, $id)
    {
        $query = "SELECT event_id FROM programacion WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosEvent = $consulta->get_result();
        return $datosEvent;
    }

    public function EliminarProgramacion($conx, $id)
    {
        $query = "DELETE FROM programacion WHERE id = ?";
        $stmt = mysqli_prepare($conx, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        $consulta = mysqli_stmt_execute($stmt);
        return $consulta;
    }

    public function ObtenerIdDetallesCir2($conx, $id)
    {
        $query = "SELECT * FROM detalles_cirugia WHERE id_programacion = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosEvent = $consulta->get_result();
        return $datosEvent;
    }

    public function EliminarDetallesCir2($conx, $id)
    {
        $query = "DELETE FROM detalles_cirugia WHERE id_programacion = ?";
        $stmt = mysqli_prepare($conx, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        $consulta = mysqli_stmt_execute($stmt);
        return $consulta;
    }

    public function ChequearEvento($conx, $cirujanoprincipal, $timestampdesde, $timestamphasta)
    {
        $query = "SELECT event_id FROM events WHERE medico = ? AND ((tipo='Cita' AND modo='Presencial') OR tipo='Cirugia') AND ((start_date <= ? AND end_date >= ?) OR (start_date <= ? AND end_date > ?) OR (start_date < ? AND end_date >= ?) OR (start_date > ? AND end_date < ?))";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("sssssssss", $cirujanoprincipal, $timestampdesde, $timestamphasta, $timestampdesde, $timestampdesde, $timestamphasta, $timestamphasta, $timestampdesde, $timestamphasta);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $cantidadRegistros = $datosCirugias->num_rows;
        return $cantidadRegistros;
    }

    public function ChequearQuirofano($conx, $quirofano, $timestampdesde, $timestamphasta)
    {
        $query = "SELECT event_id FROM events WHERE quirofano = ? AND (tipo='Cirugia') AND ((start_date <= ? AND end_date >= ?) OR (start_date <= ? AND end_date > ?) OR (start_date < ? AND end_date >= ?) OR (start_date > ? AND end_date < ?))";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("sssssssss", $quirofano, $timestampdesde, $timestamphasta, $timestampdesde, $timestampdesde, $timestamphasta, $timestamphasta, $timestampdesde, $timestamphasta);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $cantidadRegistros = $datosCirugias->num_rows;
        return $cantidadRegistros;
    }

    public function InsertarEvent($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $hoy, $cirujanoprincipal, $quirofano)
    {
        $sql = "insert into events (event_name,start_date,end_date,details,realizada,fecha,medico,tipo,quirofano) values ('$event_name','$timestampdesde','$timestamphasta','$detalles','','$hoy','$cirujanoprincipal','Cirugia','$quirofano')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtUltimoIdEvent($conx)
    {
        $query = "SELECT max(event_id) as event_id FROM events";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosEvent = $consulta->get_result();
        return $datosEvent;
    }

    public function InsertarProgramacion($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hoy, $hora, $esteidagenda, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto)
    {
        $sql = "INSERT INTO programacion (paciente, fechacirugia, desde, hasta, duracion_cirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, fecha, hora, event_id, quirofano, quienagrego, pagador, nombre_pagador, tipo_paquete, presupuesto, id_cotizacion) VALUES ('$paciente','$fechacirugia','$desde','$hasta','$duracion_cirugia','$procedimiento','$nom_especifico','$cirujanoprincipal','$primerayudante','$segundoayudante','$anestesiologo','$enfermera','$circulante','$hoy','$hora','$esteidagenda','$quirofano','$user_login','$pagador','$nom_pagador','$tipo_paquete','$presupuesto','')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function InsertarProgramacion2($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hoy, $hora, $esteidagenda, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $cotizacion)
    {
        $sql = "INSERT INTO programacion (paciente, fechacirugia, desde, hasta, duracion_cirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, fecha, hora, event_id, quirofano, quienagrego, pagador, nombre_pagador, tipo_paquete, presupuesto, id_cotizacion) VALUES ('$paciente','$fechacirugia','$desde','$hasta','$duracion_cirugia','$procedimiento','$nom_especifico','$cirujanoprincipal', '$primerayudante', '$segundoayudante','$anestesiologo', '$enfermera', '$circulante','$hoy','$hora','$esteidagenda','$quirofano','$user_login','$pagador','$nom_pagador','$tipo_paquete','$presupuesto','$cotizacion')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function InsertarProgramacion3($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hoy, $hora, $esteidagenda, $quirofano, $user_login)
    {
        $sql = "INSERT INTO programacion (paciente, fechacirugia, desde, hasta, duracion_cirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, fecha, hora, event_id, quirofano, quienagrego, id_cotizacion) VALUES ('$paciente','$fechacirugia','$desde','$hasta','$duracion_cirugia','$procedimiento','$nom_especifico','$cirujanoprincipal','$primerayudante', '$segundoayudante','$anestesiologo','$enfermera', '$circulante','$hoy','$hora','$esteidagenda','$quirofano','$user_login','')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function InsertarProgramacion4($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hoy, $hora, $esteidagenda, $quirofano, $user_login, $cotizacion)
    {
        $sql = "INSERT INTO programacion (paciente, fechacirugia, desde, hasta, duracion_cirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, fecha, hora, event_id, quirofano, quienagrego, id_cotizacion) VALUES ('$paciente','$fechacirugia','$desde','$hasta','$duracion_cirugia','$procedimiento','$nom_especifico','$cirujanoprincipal', '$primerayudante', '$segundoayudante','$anestesiologo', '$enfermera', '$circulante','$hoy','$hora','$esteidagenda','$quirofano','$user_login','$cotizacion')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ActualizarCotizacion($conx, $cotizacion)
    {
        $query = "UPDATE cotizar SET programada = 'Si' WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $cotizacion);
        $consulta->execute();
        $datosCotizacion = $consulta->get_result();
        return $datosCotizacion;
    }

    public function UltimaProgramada($conx)
    {
        $query = "SELECT * FROM programacion WHERE id = (SELECT MAX(id) FROM programacion)";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosProg = $consulta->get_result();
        return $datosProg;
    }

    public function TraerCotizacion($conx, $cotizacion)
    {
        $query = "SELECT * FROM cotizar WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $cotizacion);
        $consulta->execute();
        $datosCotizacion = $consulta->get_result();
        return $datosCotizacion;
    }

    public function InsertarDetallesCirugia($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $id_programacion)
    {
        $sql = "INSERT INTO detalles_cirugia(especialidad, cirugia, tipo_cirugia, paquete, tiempo, dias, anestesia, edad, otros, info, fecha, usuario, enfermedades, equipo_coagulacion, otro_equipo, area_utilizar, monto, id_cirugia, id_programacion) 
            VALUES('$especialidad','$cirugia','$tipo_cirugia','$paquete','$tiempo','$dias','$anestesia','$edad','$otros','$info','$fecha','$usuario','$enfermedades','$equipo_coagulacion','$otro_equipo','$area_utilizar','$monto','','$id_programacion')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function UltimoDetalleCirugia($conx)
    {
        $query = "SELECT * FROM detalles_cirugia WHERE id = (SELECT MAX(id) FROM detalles_cirugia)";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosDet = $consulta->get_result();
        return $datosDet;
    }

    public function ObtenerInsumos($conx, $id_cotizar)
    {
        $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id_cotizar);
        $consulta->execute();
        $datosInsumos = $consulta->get_result();
        return $datosInsumos;
    }

    public function CantObtenerInsumos($conx, $id_cotizar)
    {
        $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id_cotizar);
        $consulta->execute();
        $datosExtra = $consulta->get_result();
        $cantidadExtra = $datosExtra->num_rows;
        return $cantidadExtra;
    }

    public function InsertarNecesidadesCirugia($conx, $codigo, $nombre, $itemid, $precio, $cantidad, $tipo, $id_det_ciru)
    {
        $sql = "INSERT INTO necesidades_cirugia(codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) 
            VALUES('$codigo','$nombre','$itemid','$precio','$cantidad','$tipo','$id_det_ciru')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerPaquetePres($conx, $cirugia)
    {
        $query = "SELECT * FROM paquetes_preestablecidos WHERE cirugia = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $cirugia);
        $consulta->execute();
        $datosPaq = $consulta->get_result();
        return $datosPaq;
    }

    public function ObtenerInsumosPres($conx, $id_paquete)
    {
        $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id_paquete);
        $consulta->execute();
        $datosIns = $consulta->get_result();
        return $datosIns;
    }

    public function InsertarNecesidadesCirugia2($conx, $codigo, $nombre, $itemid, $cantidad, $tipo, $id_det_ciru)
    {
        $sql = "INSERT INTO necesidades_cirugia(codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) 
            VALUES('$codigo','$nombre','$itemid','','$cantidad','$tipo','$id_det_ciru')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ActualizarEvents($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $cirujanoprincipal, $quirofano, $esteidagenda)
    {
        $query = "UPDATE events SET event_name='$event_name',start_date='$timestampdesde',end_date='$timestamphasta',details='$detalles',medico='$cirujanoprincipal',quirofano='$quirofano' WHERE event_id='$esteidagenda'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosEvents = $consulta->get_result();
        return $datosEvents;
    }

    public function InsertarDetallesCirugiaSinExp($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $id_programacion)
    {
        $sql = "INSERT INTO detalles_cirugia(especialidad, cirugia, tipo_cirugia, paquete, tiempo, dias, anestesia, edad, otros, info, fecha, usuario, enfermedades, equipo_coagulacion, otro_equipo, area_utilizar, monto, id_programacion) 
            VALUES('$especialidad','$cirugia','$tipo_cirugia','$paquete','$tiempo','$dias','$anestesia','$edad','$otros','$info','$fecha','$usuario','$enfermedades','$equipo_coagulacion','$otro_equipo','$area_utilizar','$monto','$id_programacion')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ActualizarProgramacion1($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $quirofano, $pagador, $nombre_pagador, $tipo_paquete, $presupuesto, $idcotizacion, $modificado_por, $cirugiaid)
    {
        $query = "UPDATE programacion SET paciente='$paciente',fechacirugia='$fechacirugia',desde='$desde',hasta='$hasta',duracion_cirugia='$duracion_cirugia',tipodecirugia='$tipodecirugia',nombre_especifico='$nombre_especifico',cirujanoprincipal='$cirujanoprincipal',primerayudante='$primerayudante',segundoayudante='$segundoayudante',anestesiologo='$anestesiologo',enfermera='$enfermera',circulante='$circulante',quirofano='$quirofano',pagador='$pagador',nombre_pagador='$nombre_pagador',tipo_paquete='$tipo_paquete',presupuesto='$presupuesto',id_cotizacion='$idcotizacion',modificado_por='$modificado_por' WHERE id='$cirugiaid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosEvents = $consulta->get_result();
        return $datosEvents;
    }

    public function ActualizarProgramacion2($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $quirofano, $pagador, $nombre_pagador, $tipo_paquete, $presupuesto, $modificado_por, $cirugiaid)
    {
        $query = "UPDATE programacion SET paciente='$paciente',fechacirugia='$fechacirugia',desde='$desde',hasta='$hasta',duracion_cirugia='$duracion_cirugia',tipodecirugia='$tipodecirugia',nombre_especifico='$nombre_especifico',cirujanoprincipal='$cirujanoprincipal',primerayudante='$primerayudante',segundoayudante='$segundoayudante',anestesiologo='$anestesiologo',enfermera='$enfermera',circulante='$circulante',quirofano='$quirofano',pagador='$pagador',nombre_pagador='$nombre_pagador',tipo_paquete='$tipo_paquete',presupuesto='$presupuesto',modificado_por='$modificado_por' WHERE id='$cirugiaid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosEvents = $consulta->get_result();
        return $datosEvents;
    }

    public function ActualizarProgramacion3($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $anestesiologo, $quirofano, $idcotizacion, $cirugiaid)
    {
        $query = "UPDATE programacion SET paciente='$paciente',fechacirugia='$fechacirugia',desde='$desde',hasta='$hasta',duracion_cirugia='$duracion_cirugia',tipodecirugia='$tipodecirugia',nombre_especifico='$nombre_especifico',cirujanoprincipal='$cirujanoprincipal',anestesiologo='$anestesiologo',quirofano='$quirofano',id_cotizacion='$idcotizacion' WHERE id='$cirugiaid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosEvents = $consulta->get_result();
        return $datosEvents;
    }

    public function ActualizarProgramacion4($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $quirofano, $modificado_por, $cirugiaid)
    {
        $query = "UPDATE programacion SET paciente='$paciente',fechacirugia='$fechacirugia',desde='$desde',hasta='$hasta',duracion_cirugia='$duracion_cirugia',tipodecirugia='$tipodecirugia',nombre_especifico='$nombre_especifico',cirujanoprincipal='$cirujanoprincipal',primerayudante='$primerayudante',segundoayudante='$segundoayudante',anestesiologo='$anestesiologo',enfermera='$enfermera',circulante='$circulante',quirofano='$quirofano', modificado_por='$modificado_por' WHERE id='$cirugiaid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosEvents = $consulta->get_result();
        return $datosEvents;
    }

    public function ObtenerEquipos($conx, $id)
    {
        $query = "SELECT nombre, id, precio FROM equipos WHERE codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosEquipo = $consulta->get_result();
        return $datosEquipo;
    }

    public function ObtenerServicio($conx, $id)
    {
        $query = "SELECT nombre, id, precio FROM servicios WHERE codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosServicio = $consulta->get_result();
        return $datosServicio;
    }

    public function ObtenerExamen($conx, $id)
    {
        $query = "SELECT nombre, id, precio FROM examenes WHERE codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosExamen = $consulta->get_result();
        return $datosExamen;
    }

    public function ObtenerMedicamento($conx, $id)
    {
        $query = "SELECT nombre, id, precio FROM medicamentos WHERE codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosMedicamento = $consulta->get_result();
        return $datosMedicamento;
    }

    public function ObtenerInsumo($conx, $id)
    {
        $query = "SELECT nombre, id, precio FROM productos WHERE codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosInsumo = $consulta->get_result();
        return $datosInsumo;
    }

    public function ObtenerAlimento($conx, $id)
    {
        $query = "SELECT nombre, id, precio FROM alimentos WHERE codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosAlimento = $consulta->get_result();
        return $datosAlimento;
    }

    public function ObtenerTiempoSalaEconomico($conx, $id)
    {
        $query = "SELECT tiempo, economico FROM cotizar_tiempo";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosTiempo = $consulta->get_result();
        return $datosTiempo;
    }

    public function ActualizarAgenda($conx, $event_name, $pid, $hoy, $event_id)
    {
        $query = "UPDATE events SET event_name='$event_name', pid='$pid', fecha='$hoy' WHERE event_id='$event_id'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosAgenda = $consulta->get_result();
        return $datosAgenda;
    }

    public function InsertarCirugia($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hoy, $hora, $event_id, $quirofano, $user_login, $pagador, $nombre_pagador, $tipo_paquete, $presupuesto, $id_cotizacion, $modificado_por)
    {
        $sql = "INSERT INTO cirugias (pid, fechacirugia, desde, hasta, duracion_cirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, hospital, fecha, hora, event_id, quirofano, quienagrego, pagador, nombre_pagador, tipo_paquete, presupuesto, id_cotizacion, modificado_por) VALUES ('$paciente','$fechacirugia','$desde','$hasta','$duracion_cirugia','$procedimiento','$nom_especifico','$cirujanoprincipal','$primerayudante','$segundoayudante','$anestesiologo','$enfermera','$circulante','INTERLAP','$hoy','$hora','$event_id','$quirofano','$user_login','$pagador','$nombre_pagador','$tipo_paquete','$presupuesto','$id_cotizacion','$modificado_por')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerUltimaCirugia($conx)
    {
        $query = "SELECT * FROM cirugias WHERE id = (SELECT MAX(id) FROM cirugias)";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCirugia = $consulta->get_result();
        return $datosCirugia;
    }

    public function ActualizarDetallesCirugia($conx, $id_cirugia, $id_programacion)
    {
        $query = "UPDATE detalles_cirugia SET id_cirugia = '$id_cirugia' WHERE id_programacion = '$id_programacion'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosAgenda = $consulta->get_result();
        return $datosAgenda;
    }

    public function ObtenerDetallesCirugiaCheck($conx, $id)
    {
        $query = "SELECT * FROM detalles_cirugia WHERE id_cirugia = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $cantidadRegistros = $datosCirugias->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerDetallesCirugiaCheckProgram($conx, $id)
    {
        $query = "SELECT * FROM detalles_cirugia WHERE id_programacion = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $cantidadRegistros = $datosCirugias->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerUsuarioMedico($conx, $id)
    {
        $query = "SELECT login FROM medicos WHERE id = ? ";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosLogin = $consulta->get_result();
        return $datosLogin;
    }

    public function nombreAsesor($conx, $login)
    {
        $sql = "SELECT nombre, apellido FROM usuarios WHERE login = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $login);
        $stmt->execute();
        $resultado = $stmt->get_result();
        if ($resultado->num_rows > 0) {
            return $resultado->fetch_assoc();
        }

        return null;
    }

    public function selectMedico($conx, $creadoPor)
    {
        $sql = "SELECT nombre FROM medicos WHERE login = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $creadoPor);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = null;
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $datos = $fila['nombre'];
        }
        return $datos;
    }

    public function ObtenerQuienAgrego($conx, $login){
        $query = "SELECT * FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosQuien = $consulta->get_result();
        return $datosQuien;
    }

    public function ObtenerQuienModifico($conx, $login){
        $query = "SELECT * FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosQuien = $consulta->get_result();
        return $datosQuien;
    }

    public function NombreTecnicos($conx, $login)
    {
        $query = "SELECT nombre FROM medicos WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosTecnicos = $consulta->get_result();
        return $datosTecnicos;
    }
}
