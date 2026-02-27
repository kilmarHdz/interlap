<?php
    class ListadoCirugias{
        public function ObtenerListadoCirugias($conx){
            $query = "SELECT * FROM listadocirugias ORDER BY nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugias = $consulta->get_result();
            return $datosCirugias;
        }

        public function IngresarListadoCirugia($conx, $nombre_cirugia, $creado_por){
            $sql = "INSERT INTO listadocirugias (nombre, creado_por) VALUES ('$nombre_cirugia','$creado_por')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerCirugiaListado($conx, $id){
            $query = "SELECT * FROM listadocirugias WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function ModificarListadoCirugia($conx, $nombre_cirugia, $modificado_por, $id){
            $sql = "UPDATE listadocirugias SET nombre = '$nombre_cirugia', modificado_por = '$modificado_por' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarCirugiaListado($conx, $id){
            $query = "DELETE FROM listadocirugias WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }
    }
?>