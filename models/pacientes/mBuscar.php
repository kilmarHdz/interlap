<?php
    class SearchPaciente{
        public function ObtenerExpediente($conx, $exp){
            $query = "SELECT pid, nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $exp);
            $consulta->execute();
            $datosMedicos = $consulta->get_result();
            return $datosMedicos;
        }

        public function ObtenerPaciente($conx, $exp){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $exp);
            $consulta->execute();
            $datosMedicos = $consulta->get_result();
            return $datosMedicos;
        }

        public function ObtenerCantPaciente($conx, $exp){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $exp);
            $consulta->execute();
            $datosMedicos = $consulta->get_result();
            $cantidadDatos = $datosMedicos->num_rows;
            return $cantidadDatos;
        }
    }
?>