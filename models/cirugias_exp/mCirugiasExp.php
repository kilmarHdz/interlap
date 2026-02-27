<?php
    class CirugiasExp{
        public function ObtenerNombrePaciente($conx, $pid){
            $query = "SELECT nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid= ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }

        public function ChequearEvento($conx, $cirujanoprincipal, $timestampdesde, $timestamphasta){
            $query = "SELECT event_id FROM events WHERE medico = ? AND ((tipo='Cita' AND modo='Presencial') OR tipo='Cirugia') AND ((start_date <= ? AND end_date >= ?) OR (start_date <= ? AND end_date > ?) OR (start_date < ? AND end_date >= ?) OR (start_date > ? AND end_date < ?))";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("sssssssss", $cirujanoprincipal, $timestampdesde, $timestamphasta, $timestampdesde, $timestampdesde, $timestamphasta, $timestamphasta, $timestampdesde, $timestamphasta);
            $consulta->execute();
            $datosCirugias = $consulta->get_result();
            $cantidadRegistros = $datosCirugias->num_rows;
            return $cantidadRegistros;
        }

        public function ChequearQuirofano($conx, $quirofano, $timestampdesde, $timestamphasta){
            $query = "SELECT event_id FROM events WHERE quirofano = ? AND (tipo='Cirugia') AND ((start_date <= ? AND end_date >= ?) OR (start_date <= ? AND end_date > ?) OR (start_date < ? AND end_date >= ?) OR (start_date > ? AND end_date < ?))";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("sssssssss", $quirofano, $timestampdesde, $timestamphasta, $timestampdesde, $timestampdesde, $timestamphasta, $timestamphasta, $timestampdesde, $timestamphasta);
            $consulta->execute();
            $datosCirugias = $consulta->get_result();
            $cantidadRegistros = $datosCirugias->num_rows;
            return $cantidadRegistros;
        }

        public function InsertarEvent($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $pid, $hoy, $cirujanoprincipal, $quirofano){
            $sql = "insert into events (event_name,start_date,end_date,details,pid,realizada,fecha,medico,tipo,quirofano) values ('$event_name','$timestampdesde','$timestamphasta','$detalles','$pid','','$hoy','$cirujanoprincipal','Cirugia','$quirofano')";
            $consulta=mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ObtUltimoIdEvent($conx){
            $query = "SELECT max(event_id) as event_id FROM events";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEvent = $consulta->get_result();
            return $datosEvent;
        }

        public function InsertarCirugia($conx, $pid, $fechacirugia, $desde, $hasta, $duracion_cirugia, $procedimiento, $nom_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $hoy, $hora, $esteidagenda, $asesor, $quirofano, $user_login, $pagador, $nom_pagador, $tipo_paquete, $presupuesto, $cotizacion){
            $sql = "INSERT INTO cirugias (pid, fechacirugia, desde, hasta, duracion_cirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante, hospital, fecha, hora, event_id, asesor, quirofano, quienagrego, pagador, nombre_pagador, tipo_paquete, presupuesto, id_cotizacion) VALUES ('$pid','$fechacirugia','$desde','$hasta','$duracion_cirugia','$procedimiento','$nom_especifico','$cirujanoprincipal','$primerayudante','$segundoayudante','$anestesiologo','$enfermera','$circulante','$hospital','$hoy','$hora','$esteidagenda', '$asesor','$quirofano','$user_login','$pagador','$nom_pagador','$tipo_paquete','$presupuesto','$cotizacion')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ActualizarCotizacion($conx, $cotizacion){
            $query = "UPDATE cotizar SET programada = 'Si' WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $cotizacion);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function UltimaProgramada($conx){
            $query = "SELECT * FROM cirugias WHERE id = (SELECT MAX(id) FROM cirugias)";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosProg = $consulta->get_result();
            return $datosProg;
        }

        public function TraerCotizacion($conx, $cotizacion){
            $query = "SELECT * FROM cotizar WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $cotizacion);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function InsertarDetallesCirugia($conx, $especialidad, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $otros, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $monto, $id_cirugia){
            $sql = "INSERT INTO detalles_cirugia(especialidad, cirugia, tipo_cirugia, paquete, tiempo, dias, anestesia, edad, otros, info, fecha, usuario, enfermedades, equipo_coagulacion, otro_equipo, area_utilizar, monto, id_cirugia) 
            VALUES('$especialidad','$cirugia','$tipo_cirugia','$paquete','$tiempo','$dias','$anestesia','$edad','$otros','$info','$fecha','$usuario','$enfermedades','$equipo_coagulacion','$otro_equipo','$area_utilizar','$monto','$id_cirugia')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function UltimoDetalleCirugia($conx){
            $query = "SELECT * FROM detalles_cirugia WHERE id = (SELECT MAX(id) FROM detalles_cirugia)";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosDet = $consulta->get_result();
            return $datosDet;
        }

        public function ObtenerInsumos($conx, $id_cotizar){
            $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id_cotizar);
            $consulta->execute();
            $datosInsumos = $consulta->get_result();
            return $datosInsumos;
        }

        public function CantObtenerInsumos($conx, $id_cotizar){
            $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id_cotizar);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function InsertarNecesidadesCirugia($conx, $codigo, $nombre, $itemid, $precio, $cantidad, $tipo, $id_det_ciru){
            $sql = "INSERT INTO necesidades_cirugia(codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) 
            VALUES('$codigo','$nombre','$itemid','$precio','$cantidad','$tipo','$id_det_ciru')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ObtenerPaquetePres($conx, $cirugia){
            $query = "SELECT * FROM paquetes_preestablecidos WHERE cirugia = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $cirugia);
            $consulta->execute();
            $datosPaq = $consulta->get_result();
            return $datosPaq;
        }

        public function ObtenerInsumosPres($conx, $id_paquete){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id_paquete);
            $consulta->execute();
            $datosIns = $consulta->get_result();
            return $datosIns;
        }

        public function InsertarNecesidadesCirugia2($conx, $codigo, $nombre, $itemid, $cantidad, $tipo, $id_det_ciru){
            $sql = "INSERT INTO necesidades_cirugia(codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) 
            VALUES('$codigo','$nombre','$itemid','','$cantidad','$tipo','$id_det_ciru')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ObtenerCirugiaID($conx, $id){
            $query = "SELECT * FROM cirugias WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $id);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function NombreCirujano($conx, $login){
            $query = "SELECT nombre FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosCirujano = $consulta->get_result();
            return $datosCirujano;
        }

        public function NombreAnestesiologo($conx, $login){
            $query = "SELECT nombre FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosAnes = $consulta->get_result();
            return $datosAnes;
        }

        public function NombrePrimerAyudante($conx, $login){
            $query = "SELECT nombre FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosPrimer = $consulta->get_result();
            return $datosPrimer;
        }

        public function NombreSegundoAyudante($conx, $login){
            $query = "SELECT nombre FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosSegundo = $consulta->get_result();
            return $datosSegundo;
        }

        public function NombreEnfermera($conx, $login){
            $query = "SELECT nombre FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosEnfermera = $consulta->get_result();
            return $datosEnfermera;
        }

        public function NombreAsesor($conx, $login){
            $query = "SELECT nombre FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosAsesor = $consulta->get_result();
            return $datosAsesor;
        }

        public function ObtenerUser($conx, $login){
            $query = "SELECT login FROM medicos WHERE nombre = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosCirujano = $consulta->get_result();
            return $datosCirujano;
        }

        public function ObtenerUserAsesor($conx, $login){
            $query = "SELECT login FROM usuarios WHERE nombre = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosAsesor = $consulta->get_result();
            return $datosAsesor;
        }

        public function ObtenerIdEvent($conx, $id){
            $query = "SELECT event_id FROM cirugias WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEvent = $consulta->get_result();
            return $datosEvent;
        }

        public function ActualizarEvents($conx, $event_name, $timestampdesde, $timestamphasta, $detalles, $pid, $cirujanoprincipal, $quirofano, $esteidagenda){
            $query = "UPDATE events SET event_name='$event_name',start_date='$timestampdesde',end_date='$timestamphasta',details='$detalles',pid='$pid',medico='$cirujanoprincipal',quirofano='$quirofano' WHERE event_id='$esteidagenda'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEvents = $consulta->get_result();
            return $datosEvents;
        }

        public function ActualizarCirugia1($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $asesor, $quirofano, $pagador, $nombre_pagador, $tipo_paquete, $presupuesto, $modificado_por, $cirugiaid){
            $query = "UPDATE cirugias SET pid='$paciente',fechacirugia='$fechacirugia',desde='$desde',hasta='$hasta',duracion_cirugia='$duracion_cirugia',tipodecirugia='$tipodecirugia',nombre_especifico='$nombre_especifico',cirujanoprincipal='$cirujanoprincipal',primerayudante='$primerayudante',segundoayudante='$segundoayudante',anestesiologo='$anestesiologo',enfermera='$enfermera',circulante='$circulante',hospital='$hospital',asesor='$asesor',quirofano='$quirofano',pagador='$pagador',nombre_pagador='$nombre_pagador',tipo_paquete='$tipo_paquete',presupuesto='$presupuesto',modificado_por='$modificado_por' WHERE id='$cirugiaid'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function ActualizarCirugia2($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $asesor, $quirofano, $pagador, $nombre_pagador, $tipo_paquete, $presupuesto, $idcotizacion, $modificado_por, $cirugiaid){
            $query = "update cirugias set pid='$paciente',fechacirugia='$fechacirugia',desde='$desde',hasta='$hasta',duracion_cirugia='$duracion_cirugia',tipodecirugia='$tipodecirugia',nombre_especifico='$nombre_especifico',cirujanoprincipal='$cirujanoprincipal',primerayudante='$primerayudante',segundoayudante='$segundoayudante',anestesiologo='$anestesiologo',enfermera='$enfermera',circulante='$circulante',hospital='$hospital',asesor='$asesor',quirofano='$quirofano',pagador='$pagador',nombre_pagador='$nombre_pagador',tipo_paquete='$tipo_paquete',presupuesto='$presupuesto',id_cotizacion='$idcotizacion',modificado_por='$modificado_por' where id='$cirugiaid'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function VerificarInstrumentista($conx, $paciente, $fechacirugia){
            $query = "SELECT instrumentista FROM operatorio WHERE pid = ? and fecha >= ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ss", $paciente, $fechacirugia);
            $consulta->execute();
            $datosIns = $consulta->get_result();
            return $datosIns;
        }

        public function VerificarCantInstrumentista($conx, $paciente, $fechacirugia){
            $query = "SELECT instrumentista FROM operatorio WHERE pid = ? and fecha >= ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ss", $paciente, $fechacirugia);
            $consulta->execute();
            $datosIns = $consulta->get_result();
            $cantidadRegistros = $datosIns->num_rows;
            return $cantidadRegistros;
        }

        public function ActualizarOperatorio1($conx, $nom_cirujano, $nom_primer_ayudante, $nom_segundo_ayudante, $nom_anestesiologo, $nom_enfermera, $paciente){
            $query = "UPDATE operatorio SET cirujano='$nom_cirujano',primer_ayudante='$nom_primer_ayudante',segundo_ayudante='$nom_segundo_ayudante',anestesiologo='$nom_anestesiologo',instrumentista='$nom_enfermera' WHERE pid='$paciente' AND instrumentista='$nom_enfermera'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosOperatorio = $consulta->get_result();
            return $datosOperatorio;
        }

        public function ActualizarOperatorio2($conx, $nom_cirujano, $nom_primer_ayudante, $nom_segundo_ayudante, $nom_anestesiologo, $nom_enfermera, $paciente, $fechacirugia){
            $query = "UPDATE operatorio SET cirujano='$nom_cirujano',primer_ayudante='$nom_primer_ayudante',segundo_ayudante='$nom_segundo_ayudante',anestesiologo='$nom_anestesiologo',instrumentista='$nom_enfermera' WHERE pid='$paciente' AND fecha>='$fechacirugia'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosOperatorio = $consulta->get_result();
            return $datosOperatorio;
        }

        public function EliminarNecesidadesCirugia($conx, $id) {
            $query = "DELETE FROM necesidades_cirugia WHERE id_det_cirugia = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarDetallesCirugia($conx, $id) {
            $query = "DELETE FROM detalles_cirugia WHERE id_cirugia = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function ActualizarCotizacion2($conx, $id){
            $query = "UPDATE cotizar SET programada = '' WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function ActualizarCotizacionCirugia($conx, $id){
            $query = "UPDATE cirugias SET id_cotizacion = '0' WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function ActualizarCirugia3($conx, $paciente, $fechacirugia, $desde, $hasta, $duracion_cirugia, $tipodecirugia, $nombre_especifico, $cirujanoprincipal, $primerayudante, $segundoayudante, $anestesiologo, $enfermera, $circulante, $hospital, $asesor, $quirofano, $modificado_por, $cirugiaid){
            $query = "UPDATE cirugias SET pid='$paciente',fechacirugia='$fechacirugia',desde='$desde',hasta='$hasta',duracion_cirugia='$duracion_cirugia',tipodecirugia='$tipodecirugia',nombre_especifico='$nombre_especifico',cirujanoprincipal='$cirujanoprincipal',primerayudante='$primerayudante',segundoayudante='$segundoayudante',anestesiologo='$anestesiologo',enfermera='$enfermera',circulante='$circulante',hospital='$hospital',asesor='$asesor',quirofano='$quirofano',modificado_por='$modificado_por' WHERE id='$cirugiaid'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function ObtenerMedicamento($conx, $id){
            $query = "SELECT nombre, id, precio FROM medicamentos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosMedicamento = $consulta->get_result();
            return $datosMedicamento;
        }

        public function ObtenerInsumo($conx, $id){
            $query = "SELECT nombre, id, precio FROM productos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosInsumo = $consulta->get_result();
            return $datosInsumo;
        }

        public function ObtenerAlimento($conx, $id){
            $query = "SELECT nombre, id, precio FROM alimentos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAlimento = $consulta->get_result();
            return $datosAlimento;
        }

        public function ObtenerEquipos($conx, $id){
            $query = "SELECT nombre, id, precio FROM equipos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEquipo = $consulta->get_result();
            return $datosEquipo;
        }

        public function ObtenerServicio($conx, $id){
            $query = "SELECT nombre, id, precio FROM servicios WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosServicio = $consulta->get_result();
            return $datosServicio;
        }

        public function ObtenerExamen($conx, $id){
            $query = "SELECT nombre, id, precio FROM examenes WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosExamen = $consulta->get_result();
            return $datosExamen;
        }

        public function AgregarDetallesCirugia($conx, $cirugia, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $info, $fecha, $usuario, $enfermedades, $equipo_coagulacion, $otro_equipo, $area_utilizar, $id_cirugia){
            $sql = "INSERT INTO detalles_cirugia(cirugia, tipo_cirugia, paquete, tiempo, dias, anestesia, edad, info, fecha, usuario, enfermedades, equipo_coagulacion, otro_equipo, area_utilizar, id_cirugia) 
            VALUES('$cirugia','$tipo_cirugia','$paquete','$tiempo','$dias','$anestesia','$edad','$info','$fecha','$usuario','$enfermedades','$equipo_coagulacion','$otro_equipo','$area_utilizar','$id_cirugia')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ActualizarNecesidadesCirugia($conx, $insumos3){
            $query = "UPDATE necesidades_cirugia SET id_det_cirugia='$insumos3' WHERE id_det_cirugia='0'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function ObtenerNecesidadesCirugia($conx, $insumos3){
            $query = "SELECT * FROM necesidades_cirugia WHERE id_det_cirugia = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $insumos3);
            $consulta->execute();
            $datosNecesidades = $consulta->get_result();
            return $datosNecesidades;
        }

        public function ActualizarNecesidadesCirugia2($conx, $buscar3, $insumos3){
            $query = "UPDATE detalles_cirugia SET otros = '$buscar3' WHERE id = '$insumos3'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function TiempoEnSalaEconomico($conx){
            $query = "SELECT tiempo, economico FROM cotizar_tiempo";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTiempo = $consulta->get_result();
            return $datosTiempo;
        }

        public function DiasDeEstanciaEconomico($conx){
            $query = "SELECT estancia, economico FROM cotizar_dias";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosDias = $consulta->get_result();
            return $datosDias;
        }

        public function EquipoCoagulacion($conx){
            $query = "SELECT * FROM cotizar_coagulacion";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCoagulacion = $consulta->get_result();
            return $datosCoagulacion;
        }

        public function OtroEquipo($conx){
            $query = "SELECT * FROM cotizar_otroequipo";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosOtro = $consulta->get_result();
            return $datosOtro;
        }

        public function TipoDeAnestesia($conx){
            $query = "SELECT * FROM cotizar_anestesia";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAnestesia = $consulta->get_result();
            return $datosAnestesia;
        }

        public function TipoDeCirugia($conx){
            $query = "SELECT * FROM cotizar_cirugia";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugiaTipo = $consulta->get_result();
            return $datosCirugiaTipo;
        }

        public function EdadDelPaciente($conx, $id){
            $query = "SELECT * FROM cotizar_edad WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEdad = $consulta->get_result();
            return $datosEdad;
        }

        public function Enfermedades($conx){
            $query = "SELECT * FROM cotizar_enfermedades";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEnfermedades = $consulta->get_result();
            return $datosEnfermedades;
        }

        public function AreaUtilizar($conx){
            $query = "SELECT * FROM cotizar_area";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosArea = $consulta->get_result();
            return $datosArea;
        }

        public function ActualizarNecesidadesCirugiaMonto($conx, $monto2, $insumos3){
            $query = "UPDATE detalles_cirugia SET monto='$monto2' WHERE id='$insumos3'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function TiempoEnSalaEstandar($conx){
            $query = "SELECT tiempo, estandar FROM cotizar_tiempo";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTiempo = $consulta->get_result();
            return $datosTiempo;
        }

        public function DiasDeEstanciaEstandar($conx){
            $query = "SELECT estancia, estandar FROM cotizar_dias";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosDias = $consulta->get_result();
            return $datosDias;
        }

        public function TiempoEnSalaVip($conx){
            $query = "SELECT tiempo, premium FROM cotizar_tiempo";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTiempo = $consulta->get_result();
            return $datosTiempo;
        }

        public function DiasDeEstanciaVip($conx){
            $query = "SELECT estancia, premium FROM cotizar_dias";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosDias = $consulta->get_result();
            return $datosDias;
        }

        public function DetalleCirugiaID($conx, $id){
            $query = "SELECT * FROM detalles_cirugia WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosDet = $consulta->get_result();
            return $datosDet;
        }

        public function NombreUsuario($conx, $login){
            $query = "SELECT * FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $login);
            $consulta->execute();
            $datosNom = $consulta->get_result();
            return $datosNom;
        }

        public function ActualizarNecesidadesCirugiaAll($conx, $especialidad, $cirugia, $tipo_cirugia, $tiempo, $dias, $anestesia, $edad, $condiciones, $area, $enfermedades, $equipo_coagulacion, $otro_equipo, $id){
            $query = "UPDATE detalles_cirugia SET especialidad='$especialidad', cirugia='$cirugia', tipo_cirugia='$tipo_cirugia', tiempo='$tiempo', dias='$dias', anestesia='$anestesia', edad='$edad', info='$condiciones', area_utilizar='$area', enfermedades='$enfermedades', equipo_coagulacion='$equipo_coagulacion', otro_equipo='$otro_equipo' WHERE id='$id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function ObtenerPID($conx, $id){
            $query = "SELECT pid FROM cirugias WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPID = $consulta->get_result();
            return $datosPID;
        }

        public function CantObtenerPID($conx, $id){
            $query = "SELECT pid FROM cirugias WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPID = $consulta->get_result();
            $cantidadPID = $datosPID->num_rows;
            return $cantidadPID;
        }

        public function ObtenerEmailPaciente($conx, $pid){
            $query = "SELECT email FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }
        
        public function ObtenerNombrePaciente2($conx, $id){
            $query = "SELECT paciente FROM programacion WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }

        public function ObtenerQuienModifico($conx, $login){
            $query = "SELECT * FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosQuien = $consulta->get_result();
            return $datosQuien;
        }
    }
?>