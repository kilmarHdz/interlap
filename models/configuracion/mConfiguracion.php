<?php
    class Configuracion{
        public function ObtenerUsuarios($conx){
            $query = "SELECT * FROM usuarios WHERE login != 'admin' AND login != 'drarias' AND admin != 'm' AND admin != 'e' AND admin != 'c' AND (id_rol = '1' OR id_rol = '2' OR id_rol = '9' OR id_rol = '10' OR id_rol = '11' OR id_rol = '12' OR id_rol = '16') AND (estado = '' OR estado = 's') ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosUsuarios = $consulta->get_result();
            return $datosUsuarios;
        }

        public function CantObtenerUsuarios($conx){
            $query = "SELECT * FROM usuarios WHERE login != 'admin' AND login != 'drarias' AND admin != 'm' AND admin != 'e' AND admin != 'c' AND (id_rol = '1' OR id_rol = '2' OR id_rol = '9' OR id_rol = '10' OR id_rol = '11' OR id_rol = '12' OR id_rol = '16') AND (estado = '' OR estado = 's') ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerUsuariosMedicos($conx){
            $query = "SELECT * FROM usuarios WHERE (id_rol = '5' OR id_rol = '6') AND (estado = '' OR estado = 's') ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosMedicos = $consulta->get_result();
            return $datosMedicos;
        }

        public function CantObtenerUsuariosMedicos($conx){
            $query = "SELECT * FROM usuarios WHERE (id_rol = '5' OR id_rol = '6') AND (estado = '' OR estado = 's') ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerUsuariosTecnicos($conx){
            $query = "SELECT * FROM usuarios WHERE (id_rol = '3' OR id_rol = '4' OR id_rol = '7' OR id_rol = '14' OR id_rol = '15') AND (estado = '' OR estado = 's') ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTecnicos = $consulta->get_result();
            return $datosTecnicos;
        }

        public function CantObtenerUsuariosTecnicos($conx){
            $query = "SELECT * FROM usuarios WHERE (id_rol = '3' OR id_rol = '4' OR id_rol = '7' OR id_rol = '14' OR id_rol = '15') AND (estado = '' OR estado = 's') ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerRoles($conx){
            $query = "SELECT * FROM roles";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosRoles = $consulta->get_result();
            return $datosRoles;
        }

        public function ObtenerUsuarioID($conx, $id){
            $query = "SELECT * FROM usuarios WHERE id = '$id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosUsuarios = $consulta->get_result();
            return $datosUsuarios;
        }

        public function EliminarUsuario($conx, $id) {
            $query = "DELETE FROM usuarios WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function ObtenerUsuarioMedico($conx, $id){
            $query = "SELECT * FROM medicos WHERE id = ? ";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosLogin = $consulta->get_result();
            return $datosLogin;
        }

        public function ObtenerUsuariosPersonal($conx){
            $query = "SELECT * FROM usuarios WHERE login != 'admin' AND login != 'drarias' AND admin != 'm' AND admin != 'e' AND admin != 'c' AND id_rol = '13' AND (estado = '' OR estado = 's') ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosUsuarios = $consulta->get_result();
            return $datosUsuarios;
        }

        public function CantObtenerUsuariosPersonal($conx){
            $query = "SELECT * FROM usuarios WHERE login != 'admin' AND login != 'drarias' AND admin != 'm' AND admin != 'e' AND admin != 'c' AND id_rol = '13' AND (estado = '' OR estado = 's') ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function UsuarioInactivo($conx, $id){
            $estado = 'n';

            $query = "UPDATE usuarios SET estado = ? WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("si", $estado, $id);
            $consulta->execute();
            $datosUser = $consulta->get_result();
            return $datosUser;
        }

        public function UsuarioActivo($conx, $id){
            $estado = 's';

            $query = "UPDATE usuarios SET estado = ? WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("si", $estado, $id);
            $consulta->execute();
            $datosUser = $consulta->get_result();
            return $datosUser;
        }

        public function ObtenerUsuariosInactivos($conx){
            $query = "SELECT * FROM usuarios WHERE login != 'admin' AND login != 'drarias' AND admin != 'm' AND admin != 'e' AND admin != 'c' AND (id_rol = '1' OR id_rol = '2' OR id_rol = '9' OR id_rol = '10' OR id_rol = '11' OR id_rol = '12' OR id_rol = '16') AND estado = 'n' ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosUsuarios = $consulta->get_result();
            return $datosUsuarios;
        }

        public function CantObtenerUsuariosInactivos($conx){
            $query = "SELECT * FROM usuarios WHERE login != 'admin' AND login != 'drarias' AND admin != 'm' AND admin != 'e' AND admin != 'c' AND (id_rol = '1' OR id_rol = '2' OR id_rol = '9' OR id_rol = '10' OR id_rol = '11' OR id_rol = '12' OR id_rol = '16') AND estado = 'n' ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerUsuariosMedicosInactivos($conx){
            $query = "SELECT * FROM usuarios WHERE (id_rol = '5' OR id_rol = '6') AND estado = 'n' ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosMedicos = $consulta->get_result();
            return $datosMedicos;
        }

        public function CantObtenerUsuariosMedicosInactivos($conx){
            $query = "SELECT * FROM usuarios WHERE (id_rol = '5' OR id_rol = '6') AND estado = 'n' ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerUsuariosTecnicosInactivos($conx){
            $query = "SELECT * FROM usuarios WHERE (id_rol = '3' OR id_rol = '4' OR id_rol = '7' OR id_rol = '14' OR id_rol = '15') AND estado = 'n' ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTecnicos = $consulta->get_result();
            return $datosTecnicos;
        }

        public function CantObtenerUsuariosTecnicosInactivos($conx){
            $query = "SELECT * FROM usuarios WHERE (id_rol = '3' OR id_rol = '4' OR id_rol = '7' OR id_rol = '14' OR id_rol = '15') AND estado = 'n' ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerUsuariosPersonalInactivos($conx){
            $query = "SELECT * FROM usuarios WHERE login != 'admin' AND login != 'drarias' AND admin != 'm' AND admin != 'e' AND admin != 'c' AND id_rol = '13' AND estado = 'n' ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosUsuarios = $consulta->get_result();
            return $datosUsuarios;
        }

        public function CantObtenerUsuariosPersonalInactivos($conx){
            $query = "SELECT * FROM usuarios WHERE login != 'admin' AND login != 'drarias' AND admin != 'm' AND admin != 'e' AND admin != 'c' AND id_rol = '13' AND estado = 'n' ORDER BY login ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }
    }
?>