<?php
    class Evaluacion{
        public function ObtenerEvaluacionesCirugia($conx){
            $query = "SELECT id, cirugia FROM evaluacion ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEvaluaciones = $consulta->get_result();
            return $datosEvaluaciones;
        }

        public function ObtenerCantEvaluaciones($conx){
            $query = "SELECT id, cirugia FROM evaluacion ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEvaluacion = $consulta->get_result();
            $cantidadRegistros = $datosEvaluacion->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerCirugias($conx, $id_cirugia){
            $query = "SELECT pid, fechacirugia, tipodecirugia from cirugias where id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id_cirugia);
            $consulta->execute();
            $datosCirugias = $consulta->get_result();
            return $datosCirugias;
        }

        public function ObtenerPacientes($conx, $pid){
            $query = "SELECT nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }
    }
?>