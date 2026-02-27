<?php
    class Tecnicos{
        public function ObtenerTecnicos($conx){
            $query = "SELECT a.id, a.nombre, a.telefono1, a.telefono2, a.email, a.jvpm, a.login, a.nit, a.dui, a.cat, a.subcat1, a.subcat2, a.subcat3 FROM medicos AS a INNER JOIN usuarios AS b ON a.login = b.login WHERE (b.id_rol = 3 OR b.id_rol = 4 OR b.id_rol = 14 OR b.id_rol = 15) AND a.login != 'Drortiz' AND a.login != 'jumanzor' AND a.login != 'jportillo' AND (a.estado = '' OR a.estado = 's') ORDER BY a.nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTecnicos = $consulta->get_result();
            return $datosTecnicos;
        }

        public function ObtenerCantidadTecnicos($conx){
            $query = "SELECT a.id, a.nombre, a.telefono1, a.telefono2, a.email, a.jvpm, a.login, a.nit, a.dui, a.cat, a.subcat1, a.subcat2, a.subcat3 FROM medicos AS a INNER JOIN usuarios AS b ON a.login = b.login WHERE (b.id_rol = 3 OR b.id_rol = 4 OR b.id_rol = 14 OR b.id_rol = 15) AND a.login != 'Drortiz' AND a.login != 'jumanzor' AND a.login != 'jportillo' AND (a.estado = '' OR a.estado = 's') ORDER BY a.nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTecnicos = $consulta->get_result();
            $cantidadRegistros = $datosTecnicos->num_rows;
            return $cantidadRegistros;
        }

        public function DetallesTecnico($conx, $id){
            $query = "SELECT * FROM medicos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosTecnico = $consulta->get_result();
            return $datosTecnico;
        }

        public function ObtenerCategorias($conx){
            $query = "SELECT * FROM tipos_tecnicos_ins";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCat = $consulta->get_result();
            return $datosCat;
        }

        public function ObtenerCantCategorias($conx){
            $query = "SELECT * FROM tipos_tecnicos_ins";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCat = $consulta->get_result();
            $cantidadCat = $datosCat->num_rows;
            return $cantidadCat;
        }

        public function AgregarTecnico($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $usuariorandom, $contrasenarandom, $fechanac, $cat, $tipo, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta){
            $query = "INSERT INTO medicos (nombre, direccion, telefono1, telefono2, email, jvpm, login, pwd, fechanac, cat, tipo, nit, dui, banco, numero_cuenta, tipo_cuenta) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ssssssssssisssss", $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $usuariorandom, $contrasenarandom, $fechanac, $cat, $tipo, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta);
            $consulta->execute();
            $datosTec = $consulta->get_result();
            return $datosTec;
        }

        public function AgregarUsuario($conx, $nombre, $apellido, $usuariorandom, $contrasenarandommd5, $email, $cat, $fechanac, $telefono, $cel1, $direccion, $numdoc, $nit, $id_rol){
            $admin = "m";

            $query = "INSERT INTO usuarios (nombre, apellido, login, pwd, email, admin, fechanac, telefono, cel1, direccion, numdoc, nit, cat, id_rol) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("sssssssssssssi", $nombre, $apellido, $usuariorandom, $contrasenarandommd5, $email, $admin, $fechanac, $telefono, $cel1, $direccion, $numdoc, $nit, $cat, $id_rol);
            $consulta->execute();
            $datosUser = $consulta->get_result();
            return $datosUser;
        }

        public function ModificarTecnico($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $cat, $tipo, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta, $id){
            $query = "UPDATE medicos SET nombre = ?, direccion = ?, telefono1 = ?, telefono2 = ?, email = ?, jvpm = ?, fechanac = ?, cat = ?, tipo = ?, nit = ?, dui = ?, banco = ?, numero_cuenta = ?, tipo_cuenta = ? WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ssiissssisssssi", $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $cat, $tipo, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta, $id);
            $consulta->execute();
            $datosMedico = $consulta->get_result();
            return $datosMedico;
        }
    
        public function ModificarUsuario($conx, $email, $fechanac, $telefono, $celular, $direccion, $dui, $nit, $login){
            $query = "UPDATE usuarios SET email = ?, fechanac = ?, telefono = ?, cel1 = ?, direccion = ?, numdoc = ?, nit = ? WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ssssssss", $email, $fechanac, $telefono, $celular, $direccion, $dui, $nit, $login);
            $consulta->execute();
            $datosUser = $consulta->get_result();
            return $datosUser;
        }

        public function EliminarTecnico($conx, $login){
            $query = "DELETE FROM medicos WHERE login = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "s", $login);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }
    
        public function EliminarTecnico2($conx, $login){
            $query = "DELETE FROM usuarios WHERE login = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "s", $login);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function ObtenerTecnicosInactivos($conx){
            $query = "SELECT a.id, a.nombre, a.telefono1, a.telefono2, a.email, a.jvpm, a.login, a.nit, a.dui, a.cat, a.subcat1, a.subcat2, a.subcat3 FROM medicos AS a INNER JOIN usuarios AS b ON a.login = b.login WHERE (b.id_rol = 3 OR b.id_rol = 4 OR b.id_rol = 14 OR b.id_rol = 15) AND a.login != 'Drortiz' AND a.login != 'jumanzor' AND a.login != 'jportillo' AND a.estado = 'n' ORDER BY a.nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTecnicos = $consulta->get_result();
            return $datosTecnicos;
        }

        public function ObtenerCantidadTecnicosInactivos($conx){
            $query = "SELECT a.id, a.nombre, a.telefono1, a.telefono2, a.email, a.jvpm, a.login, a.nit, a.dui, a.cat, a.subcat1, a.subcat2, a.subcat3 FROM medicos AS a INNER JOIN usuarios AS b ON a.login = b.login WHERE (b.id_rol = 3 OR b.id_rol = 4 OR b.id_rol = 14 OR b.id_rol = 15) AND a.login != 'Drortiz' AND a.login != 'jumanzor' AND a.login != 'jportillo' AND a.estado = 'n' ORDER BY a.nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTecnicos = $consulta->get_result();
            $cantidadRegistros = $datosTecnicos->num_rows;
            return $cantidadRegistros;
        }

        public function TecnicosInsActivo($conx, $id){
            $estado = 's';

            $query = "UPDATE medicos SET estado = ? WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("si", $estado, $id);
            $consulta->execute();
            $datosUser = $consulta->get_result();
            return $datosUser;
        }

        public function TecnicosInsInactivo($conx, $id){
            $estado = 'n';

            $query = "UPDATE medicos SET estado = ? WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("si", $estado, $id);
            $consulta->execute();
            $datosUser = $consulta->get_result();
            return $datosUser;
        }
    }
?>