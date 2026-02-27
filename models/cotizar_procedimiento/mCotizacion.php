<?php
    class Cotizacion{
        public function TiempoEnSala($conx){
            $query = "SELECT * FROM cotizar_tiempo";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTiempo = $consulta->get_result();
            return $datosTiempo;
        }

        public function DiasDeEstancia($conx){
            $query = "SELECT * FROM cotizar_dias";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosDias = $consulta->get_result();
            return $datosDias;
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

        public function ObtenerInsumosIDCero($conx){
            $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = '0'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCero = $consulta->get_result();
            return $datosCero;
        }

        public function ObtenerDatosMedico($conx, $nombre){
            $query = "SELECT * FROM medicos WHERE nombre = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $nombre);
            $consulta->execute();
            $datosCero = $consulta->get_result();
            return $datosCero;
        }

        public function IngresarCotizacionConMedico($conx, $cirugiafinal, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $enfermedades, $equipo_coagulacion, $otro_equipo, $area, $info, $hoy, $hora, $medico, $agregado_por){
            $sql = "INSERT INTO cotizar (cirugia,tipo_cirugia,paquete,tiempo,dias,anestesia,edad,enfermedades,equipo_coagulacion,otro_equipo,area_utilizar,otros,info,fecha,hora,usuario,agregado_por) VALUES ('$cirugiafinal','$tipo_cirugia','$paquete','$tiempo','$dias','$anestesia','$edad','$enfermedades','$equipo_coagulacion','$otro_equipo','$area','','$info','$hoy','$hora','$medico','$agregado_por')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function IngresarCotizacionSinMedico($conx, $cirugiafinal, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $enfermedades, $equipo_coagulacion, $otro_equipo, $area, $info, $hoy, $hora, $esteusuario, $agregado_por){
            $sql = "INSERT INTO cotizar (cirugia,tipo_cirugia,paquete,tiempo,dias,anestesia,edad,enfermedades,equipo_coagulacion,otro_equipo,area_utilizar,otros,info,fecha,hora,usuario,agregado_por) VALUES ('$cirugiafinal','$tipo_cirugia','$paquete','$tiempo','$dias','$anestesia','$edad','$enfermedades','$equipo_coagulacion','$otro_equipo','$area','','$info','$hoy','$hora','$esteusuario','$agregado_por')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ObtenerUltimaCotizacionAgregada($conx){
            $query = "SELECT * FROM cotizar WHERE id = (SELECT MAX(id) FROM cotizar)";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function ActualizarItemsCotizacion($conx, $insumos3){
            $query = "UPDATE cotizar_insumos SET id_cotizar = ? WHERE id_cotizar = '0'";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $insumos3);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function ObtenerInsumos($conx, $id_cotizar){
            $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id_cotizar);
            $consulta->execute();
            $datosInsumos = $consulta->get_result();
            return $datosInsumos;
        }

        public function ActualizarOtrosEnCotizacion($conx, $buscar3, $insumos3){
            $query = "UPDATE cotizar SET otros = '$buscar3' where id = '$insumos3'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function ObtenerInsumosDeCotizacion($conx, $id_cotizar){
            $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id_cotizar);
            $consulta->execute();
            $datosInsumos = $consulta->get_result();
            return $datosInsumos;
        }

        public function ActualizarMontoDeCotizacion($conx, $monto2, $insumos3){
            $query = "UPDATE cotizar SET monto = '$monto2' WHERE id = '$insumos3'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function ObtenerInsumosMedicamentosCotizacion($conx, $insumos3){
            $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = ? AND tipo IN ('insumo','medicamento')";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $insumos3);
            $consulta->execute();
            $datosInsumos = $consulta->get_result();
            return $datosInsumos;
        }

        public function ObtenerExamenesCotizacion($conx, $insumos3){
            $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = ? AND tipo IN ('examen')";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $insumos3);
            $consulta->execute();
            $datosInsumos = $consulta->get_result();
            return $datosInsumos;
        }

        public function ObtenerDatosMedico2($conx, $login){
            $query = "SELECT * FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosMed = $consulta->get_result();
            return $datosMed;
        }

        public function ObtenerCotizacionesAll($conx){
            $query = "SELECT id, especialidad, cirugia, usuario, fecha, monto, programada, enviado FROM cotizar ORDER BY id DESC,fecha DESC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCero = $consulta->get_result();
            return $datosCero;
        }

        public function CantObtenerDatosMedico2($conx, $login){
            $query = "SELECT * FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerDetallesCotizacionID($conx, $id){
            $query = "SELECT * FROM cotizar WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function CantObtenerDetallesCotizacionID($conx, $id){
            $query = "SELECT * FROM cotizar WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerExamenesEquipoServicioCotizacion($conx, $id_insumos){
            $query = "SELECT * FROM cotizar_insumos WHERE id_cotizar = ? AND tipo IN ('examen','equipo','servicio')";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id_insumos);
            $consulta->execute();
            $datosInsumos = $consulta->get_result();
            return $datosInsumos;
        }

        public function ObtenerPaquetePreestablecido($conx, $cirugia){
            $query = "SELECT * FROM paquetes_preestablecidos WHERE cirugia = '$cirugia'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPaquete = $consulta->get_result();
            return $datosPaquete;
        }

        public function ObtenerInsumosMedicamentosPaquete($conx, $id_paq, $id_cotizar){
            $query = "(SELECT id, precio, cantidad, codigo, nombre FROM med_ins_preestablecidos WHERE id_cirugia = ? AND tipo IN ('insumo','medicamento')) UNION (SELECT id, precio, cantidad, codigo, nombre FROM cotizar_insumos WHERE id_cotizar = ? AND tipo IN ('insumo','medicamento'))";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ii", $id_paq, $id_cotizar); // Corregido a "ii" para dos parámetros enteros
            $consulta->execute();
            $datosInsumos = $consulta->get_result();
            return $datosInsumos;
        }

        public function ObtenerExamenesEquipoServicioPaquete($conx, $id_paq, $id_cotizar){
            $query = "(SELECT id, precio, cantidad, codigo, nombre FROM med_ins_preestablecidos WHERE id_cirugia = ? AND tipo IN ('examen','equipo','servicio','alimento')) UNION (SELECT id, precio, cantidad, codigo, nombre FROM cotizar_insumos WHERE id_cotizar = ? AND tipo IN ('examen','equipo','servicio'))";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ii", $id_paq, $id_cotizar);
            $consulta->execute();
            $datosInsumos = $consulta->get_result();
            return $datosInsumos;
        }

        public function EliminarCotizacion($conx, $id){
            $query = "DELETE FROM cotizar WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPaquete = $consulta->get_result();
            return $datosPaquete;
        }

        public function ObtenerCotizacionesAllNoAdmins($conx, $user){
            $query = "SELECT id, especialidad, cirugia, usuario, fecha, monto, programada FROM cotizar WHERE usuario = ? ORDER BY id DESC, fecha DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $user);
            $consulta->execute();
            $datosNoAdmins = $consulta->get_result();
            return $datosNoAdmins;
        }

        public function ActualizarEnvioMailMedico($conx, $id_cotizacion){
            $query = "UPDATE cotizar SET enviado = 's' WHERE id = '$id_cotizacion'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }
        
        public function ObtenerMedicamentosModCoti($conx, $id){
            $query = "SELECT nombre, id, precio, cantidad FROM medicamentos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCotizacionMod = $consulta->get_result();
            return $datosCotizacionMod;
        }

        public function ObtenerInsumosModCoti($conx, $id){
            $query = "SELECT nombre, id, precio, cantidad FROM productos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCotizacionMod = $consulta->get_result();
            return $datosCotizacionMod;
        }

        public function IngresarMedsInsCotizacion($conx, $codigo, $nombre, $itemid, $precio, $cantidad, $tipo, $id_cotizacion){
            $sql = "INSERT INTO cotizar_insumos (codigo, nombre, itemid, precio, cantidad, tipo, id_cotizar) VALUES ('$codigo','$nombre','$itemid','$precio','$cantidad','$tipo','$id_cotizacion')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ObtenerEquiposModCoti($conx, $id){
            $query = "SELECT nombre, id, precio FROM equipos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCotizacionMod = $consulta->get_result();
            return $datosCotizacionMod;
        }

        public function ObtenerServiciosModCoti($conx, $id){
            $query = "SELECT nombre, id, precio FROM servicios WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCotizacionMod = $consulta->get_result();
            return $datosCotizacionMod;
        }

        public function ObtenerExamenesModCoti($conx, $id){
            $query = "SELECT nombre, id, precio FROM examenes WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCotizacionMod = $consulta->get_result();
            return $datosCotizacionMod;
        }

        public function EliminarItemModCotizacion($conx, $id){
            $query = "DELETE FROM cotizar_insumos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosItemModCotizacion = $consulta->get_result();
            return $datosItemModCotizacion;
        }

        public function ObtenerUsuarioMedico($conx, $id){
            $query = "SELECT login FROM medicos WHERE id = ? ";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosLogin = $consulta->get_result();
            return $datosLogin;
        }
    }
?>