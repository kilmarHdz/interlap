<?php
    class Quirofanos{
        public function ObtenerQuirofanos($conx){
            $query = "SELECT * FROM quirofanos ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosQuirofanos = $consulta->get_result();
            return $datosQuirofanos;
        }

        public function IngresarQuirofano($conx, $nombre_quirofano){
            $sql = "INSERT INTO quirofanos (nombre) VALUES ('$nombre_quirofano')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerQuirofanoID($conx, $id){
            $query = "SELECT * FROM quirofanos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosQuirofano = $consulta->get_result();
            return $datosQuirofano;
        }

        public function ModificarQuirofano($conx, $nombre_quirofano, $id){
            $sql = "UPDATE quirofanos SET nombre = '$nombre_quirofano' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarQuirofano($conx, $id){
            $query = "DELETE FROM quirofanos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosQ = $consulta->get_result();
            return $datosQ;
        }
    }
?>