<?php
    class Tipos_Tecnicos{
        public function ObtenerTiposTecnicosIns($conx){
            $query = "SELECT * FROM tipos_tecnicos_ins ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTiposTec = $consulta->get_result();
            return $datosTiposTec;
        }

        public function IngresarTiposTecnicosIns($conx, $nom_tipo_tecnico){
            $sql = "INSERT INTO tipos_tecnicos_ins (nom_tipo_tecnico) VALUES ('$nom_tipo_tecnico')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerTiposTecnicosInsID($conx, $id){
            $query = "SELECT * FROM tipos_tecnicos_ins WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosTipoTec = $consulta->get_result();
            return $datosTipoTec;
        }

        public function ModificarTiposTecnicosIns($conx, $nom_tipo_tecnico, $id){
            $sql = "UPDATE tipos_tecnicos_ins SET nom_tipo_tecnico = '$nom_tipo_tecnico' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarTiposTecnicosIns($conx, $id){
            $query = "DELETE FROM tipos_tecnicos_ins WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosTipoTec = $consulta->get_result();
            return $datosTipoTec;
        }
    }
?>