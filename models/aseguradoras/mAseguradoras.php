<?php
    class Aseguradoras{
        public function ObtenerAseguradoras($conx){
            $query = "SELECT * FROM aseguradoras ORDER BY nombre_aseguradora ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAseguradoras = $consulta->get_result();
            return $datosAseguradoras;
        }

        public function IngresarAseguradora($conx, $nombre_aseguradora, $nombre_contacto, $tel_habiles, $tel_nohabiles, $email, $direccion, $num_reg_fiscal, $nit){
            $sql = "INSERT INTO aseguradoras (nombre_aseguradora,nombre_contacto,telefono_habiles,telefono_nohabiles,email,direccion,num_reg_fiscal,nit) VALUES ('$nombre_aseguradora','$nombre_contacto','$tel_habiles','$tel_nohabiles','$email','$direccion','$num_reg_fiscal','$nit')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerAseguradoraID($conx, $id){
            $query = "SELECT * FROM aseguradoras WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAseguradoras = $consulta->get_result();
            return $datosAseguradoras;
        }

        public function ModificarAseguradora($conx, $nombre_aseguradora, $nombre_contacto, $tel_habiles, $tel_nohabiles, $email, $direccion, $num_reg_fiscal, $nit, $id){
            $sql = "UPDATE aseguradoras SET nombre_aseguradora = '$nombre_aseguradora', nombre_contacto = '$nombre_contacto', telefono_habiles = '$tel_habiles', telefono_nohabiles = '$tel_nohabiles', email = '$email', direccion = '$direccion', num_reg_fiscal = '$num_reg_fiscal', nit = '$nit' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarAseguradora($conx, $id){
            $query = "DELETE FROM aseguradoras where id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAseguradora = $consulta->get_result();
            return $datosAseguradora;
        }
    }
?>