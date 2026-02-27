<?php
    class PerfilUsuario{
        public function ObtenerPerfil($conx, $login){
            $query = "SELECT * FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param('s', $login);
            $consulta->execute();
            $datosPerfil = $consulta->get_result();
            return $datosPerfil;
        }

        public function ModificarUsuarioID1($conx, $nombres, $apellidos, $email, $fechanac, $telefono, $direccion, $numdoc, $id){
            $sql = "UPDATE usuarios SET nombre = '$nombres', apellido = '$apellidos', email = '$email', fechanac = '$fechanac', telefono = '$telefono', direccion = '$direccion', numdoc = '$numdoc' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ModificarUsuarioID2($conx, $nombres, $apellidos, $nueva, $email, $fechanac, $telefono, $direccion, $numdoc, $id){
            $sql = "UPDATE usuarios SET nombre = '$nombres', apellido = '$apellidos', pwd = '$nueva', email = '$email', fechanac = '$fechanac', telefono = '$telefono', direccion = '$direccion', numdoc = '$numdoc' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }
        //consulta de la ruta de la imagen del perfil
        public function getImagen($conx, $login){
            $sql = "SELECT ruta_imagen FROM usuarios WHERE login = ?";
            $stmt = $conx->prepare($sql);
            $stmt->bind_param('s', $login);
            $stmt->execute();
            $res = $stmt->get_result();
            $ruta = '';
            if($res->num_rows>0){
                $fila = $res->fetch_assoc();
                $ruta = $fila['ruta_imagen'];
            }
            return $ruta;
        }
    }
?>