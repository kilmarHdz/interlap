<?php
    class Especialidades{
        public function ObtenerEspecialidades($conx){
            $query = "SELECT * FROM especialidades ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEspecialidades = $consulta->get_result();
            return $datosEspecialidades;
        }

        public function IngresarEspecialidad($conx, $nombre_especialidad){
            $sql = "INSERT INTO especialidades (nom_especialidad) VALUES ('$nombre_especialidad')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerEspecialidadID($conx, $id){
            $query = "SELECT * FROM especialidades WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEspecialidad = $consulta->get_result();
            return $datosEspecialidad;
        }

        public function ModificarEspecialidad($conx, $nombre_especialidad, $id){
            $sql = "UPDATE especialidades SET nom_especialidad = '$nombre_especialidad' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarEspecialidad($conx, $id){
            $query = "DELETE FROM especialidades WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEsp = $consulta->get_result();
            return $datosEsp;
        }
    }
?>