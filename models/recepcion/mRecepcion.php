<?php
    class Recepcion{
        public function ModificarScreen4Reporducir($conx){
            $sql = "UPDATE pantalla SET valor = '1' WHERE id = '1'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ModificarScreen4Detener($conx){
            $sql = "UPDATE pantalla SET valor = '0' WHERE id = '1'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }
    }
?>