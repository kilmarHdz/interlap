<?php
    class Paquetes{
        public function PaquetesPreestablecidosAll($conx){
            $query = "SELECT * FROM paquetes_preestablecidos";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            return $datosPaquetes;
        }

        public function IngresarPaquetePreestablecido($conx, $especialidad, $cirugiafinal, $tipo_cirugia, $tiempo, $dias, $anestesia, $total_meds, $total_insumos, $total_equipos, $total_servicios, $total_examenes, $total_alimentos, $precio_paquete, $condiciones){
            $sql = "INSERT INTO paquetes_preestablecidos (especialidad,cirugia,abordaje,tiempo,dias,anestesia,medicamentos,total_meds,insumos,total_ins,equipos,total_equi,servicios,total_ser,examenes,total_exa,alimentos,total_ali,precio,condiciones) VALUES ('$especialidad','$cirugiafinal','$tipo_cirugia','$tiempo','$dias','$anestesia','','$total_meds','','$total_insumos','','$total_equipos','','$total_servicios','','$total_examenes','','$total_alimentos','$precio_paquete','$condiciones')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function UltimoPaquetePreestablecido($conx){
            $query = "SELECT * FROM paquetes_preestablecidos WHERE id = (SELECT MAX(id) FROM paquetes_preestablecidos)";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            return $datosPaquetes;
        }

        public function ActualizarItemsPaquetePreestablecido($conx, $id_paquete){
            $query = "UPDATE med_ins_preestablecidos SET id_cirugia = '$id_paquete' WHERE id_cirugia = '0'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function ObtenerMedicamentosPaquetePreestablecido($conx, $id_paquete){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = '$id_paquete' AND tipo = 'medicamento'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            return $datosPaquetes;
        }

        public function ObtenerInsumosPaquetePreestablecido($conx, $id_paquete){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = '$id_paquete' AND tipo = 'insumo'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            return $datosPaquetes;
        }

        public function ObtenerEquiposPaquetePreestablecido($conx, $id_paquete){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = '$id_paquete' AND tipo = 'equipo'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            return $datosPaquetes;
        }

        public function ObtenerServiciosPaquetePreestablecido($conx, $id_paquete){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = '$id_paquete' AND tipo = 'servicio'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            return $datosPaquetes;
        }

        public function ObtenerExamenesPaquetePreestablecido($conx, $id_paquete){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = '$id_paquete' AND tipo = 'examen'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            return $datosPaquetes;
        }

        public function ObtenerAlimentosPaquetePreestablecido($conx, $id_paquete){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = '$id_paquete' AND tipo = 'alimento'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            return $datosPaquetes;
        }

        public function ActualizarGrupoItemsPaquetePreestablecido($conx, $buscar3, $buscar3a, $buscar3b, $buscar3c, $buscar3d, $buscar3e, $id_paquete){
            $query = "UPDATE paquetes_preestablecidos SET medicamentos='$buscar3', insumos='$buscar3a', equipos='$buscar3b', servicios='$buscar3c', examenes='$buscar3d', alimentos='$buscar3e' WHERE id='$id_paquete'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }

        public function PaquetePreestablecidoID($conx, $id){
            $query = "SELECT * FROM paquetes_preestablecidos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            return $datosPaquetes;
        }

        public function CantPaquetePreestablecidoID($conx, $id){
            $query = "SELECT * FROM paquetes_preestablecidos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPaquetes = $consulta->get_result();
            $cantidadPP = $datosPaquetes->num_rows;
            return $cantidadPP;
        }

        public function ObtenerMedicamentosPaquete($conx, $id){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = ? AND tipo IN ('medicamento')";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosMeds = $consulta->get_result();
            return $datosMeds;
        }

        public function ObtenerInsumosPaquete($conx, $id){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = ? AND tipo IN ('insumo')";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosInsumos = $consulta->get_result();
            return $datosInsumos;
        }

        public function ObtenerEquiposPaquete($conx, $id){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = ? AND tipo IN ('equipo')";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEquipos = $consulta->get_result();
            return $datosEquipos;
        }

        public function ObtenerServiciosPaquete($conx, $id){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = ? AND tipo IN ('servicio')";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosServicios = $consulta->get_result();
            return $datosServicios;
        }

        public function ObtenerExamenesPaquete($conx, $id){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = ? AND tipo IN ('examen')";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosExamenes = $consulta->get_result();
            return $datosExamenes;
        }

        public function ObtenerAlimentosPaquete($conx, $id){
            $query = "SELECT * FROM med_ins_preestablecidos WHERE id_cirugia = ? AND tipo IN ('alimento')";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAlimentos = $consulta->get_result();
            return $datosAlimentos;
        }

        public function ActualizarPaquetePreestablecidoID($conx, $especialidad, $cirugia, $tipo_cirugia, $tiempo, $dias, $anestesia, $total_meds, $total_insumos, $total_equipos, $total_servicios, $total_examenes, $total_alimentos, $precio_paquete, $condiciones, $id){
            $query = "UPDATE paquetes_preestablecidos SET especialidad='$especialidad', cirugia='$cirugia', abordaje='$tipo_cirugia', tiempo='$tiempo', dias='$dias', anestesia='$anestesia', total_meds='$total_meds', total_ins='$total_insumos', total_equi='$total_equipos', total_ser='$total_servicios', total_exa='$total_examenes', total_ali='$total_alimentos', precio='$precio_paquete', condiciones='$condiciones' WHERE id='$id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCotizacion = $consulta->get_result();
            return $datosCotizacion;
        }
    }
?>