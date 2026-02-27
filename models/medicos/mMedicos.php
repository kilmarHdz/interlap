<?php
class Medicos{
    public function ObtenerMedicos($conx){
        $query = "SELECT * FROM medicos WHERE (cat = 'Cirujano' OR cat = 'Internista' OR cat = 'Anestesista' OR cat = 'Radiologo' OR cat = 'Patologo' OR cat = 'Médico') AND login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' ORDER BY nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosMedicos = $consulta->get_result();
        return $datosMedicos;
    }

    public function ObtenerCantidadMedicos($conx){
        $query = "SELECT * FROM medicos WHERE (cat = 'Cirujano' OR cat = 'Internista' OR cat = 'Anestesista' OR cat = 'Radiologo' OR cat = 'Patologo') AND login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' ORDER BY nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosMedicos = $consulta->get_result();
        $cantidadRegistros = $datosMedicos->num_rows;
        return $cantidadRegistros;
    }

    public function DetallesMedico($conx, $id){
        $query = "SELECT * FROM medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosMedicos = $consulta->get_result();
        return $datosMedicos;
    }

    public function DetallesCategoria($conx, $id){
        $query = "SELECT a.id AS id_especialidad, b.nom_especialidad AS nombre FROM medico_especialidad AS a INNER JOIN especialidades AS b ON a.id_especialidad = b.id WHERE a.id_medico = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosEsp = $consulta->get_result();
        return $datosEsp;
    }

    public function EliminarMedico($conx, $login){
        $query = "DELETE FROM medicos WHERE login = ?";
        $stmt = mysqli_prepare($conx, $query);
        mysqli_stmt_bind_param($stmt, "s", $login);
        $consulta = mysqli_stmt_execute($stmt);
        return $consulta;
    }

    public function EliminarMedico2($conx, $login){
        $query = "DELETE FROM usuarios WHERE login = ?";
        $stmt = mysqli_prepare($conx, $query);
        mysqli_stmt_bind_param($stmt, "s", $login);
        $consulta = mysqli_stmt_execute($stmt);
        return $consulta;
    }

    public function EliminarEspecialidad($conx, $id){
        $query = "DELETE FROM medico_especialidad WHERE id = ?";
        $stmt = mysqli_prepare($conx, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        $consulta = mysqli_stmt_execute($stmt);
        return $consulta;
    }

    public function ObtenerCategorias($conx){
        $query = "SELECT * FROM especialidades WHERE nom_especialidad != 'Enfermera' AND nom_especialidad != 'Laboratorio Clinico'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCat = $consulta->get_result();
        return $datosCat;
    }

    public function AgregarMedico($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $usuariorandom, $contrasenarandom, $fechanac, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta){
        $cat = "Médico";

        $query = "INSERT INTO medicos (nombre, direccion, telefono1, telefono2, email, jvpm, login, pwd, fechanac, cat, nit, dui, banco, numero_cuenta, tipo_cuenta) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("sssssssssssssss", $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $usuariorandom, $contrasenarandom, $fechanac, $cat, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta);
        $consulta->execute();
        $datosMed = $consulta->get_result();
        return $datosMed;
    }

    public function AgregarEspecialidades($conx, $id_medico, $id_especialidad){
        $sql = "INSERT INTO medico_especialidad (id_medico, id_especialidad) VALUES ('$id_medico','$id_especialidad')";
        $consulta = mysqli_query($conx,$sql);
		return $consulta;
    }

    public function AgregarUsuario($conx, $nombre, $apellido, $usuariorandom, $contrasenarandommd5, $email, $fechanac, $telefono, $cel1, $direccion, $numdoc, $nit){
        $admin = "m";
        $cat = "Médico";
        $id_rol = 5;

        $query = "INSERT INTO usuarios (nombre, apellido, login, pwd, email, admin, fechanac, telefono, cel1, direccion, numdoc, nit, cat, id_rol) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("sssssssssssssi", $nombre, $apellido, $usuariorandom, $contrasenarandommd5, $email, $admin, $fechanac, $telefono, $cel1, $direccion, $numdoc, $nit, $cat, $id_rol);
        $consulta->execute();
        $datosUser = $consulta->get_result();
        return $datosUser;
    }

    public function ObtenerMedicoAdd($conx){
        $query = "SELECT * FROM medicos WHERE id = (SELECT MAX(id) FROM medicos)";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosMedicoAdd = $consulta->get_result();
        return $datosMedicoAdd;
    }

    public function ModificarMedico($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta, $id){
        $query = "UPDATE medicos SET nombre = ?, direccion = ?, telefono1 = ?, telefono2 = ?, email = ?, jvpm = ?, fechanac = ?, nit = ?, dui = ?, banco = ?, numero_cuenta = ?, tipo_cuenta = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ssiisissssssi", $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta, $id);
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

    public function ObtenerCantCategorias($conx){
        $query = "SELECT * FROM especialidades";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCat = $consulta->get_result();
        $cantidadCat = $datosCat->num_rows;
        return $cantidadCat;
    }
    
    public function ObtenerUnaCategoria($conx, $id){
        $query = "SELECT a.id AS id_especialidad, b.nom_especialidad AS nombre FROM medico_especialidad AS a INNER JOIN especialidades AS b ON a.id_especialidad = b.id WHERE a.id_medico = ? LIMIT 1";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosEsp = $consulta->get_result();
        return $datosEsp;
    }

    public function ModificarMedico2($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $nit, $dui, $id){
        $query = "UPDATE medicos SET nombre = ?, direccion = ?, telefono1 = ?, telefono2 = ?, email = ?, jvpm = ?, fechanac = ?, nit = ?, dui = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ssiisisssi", $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $nit, $dui, $id);
        $consulta->execute();
        $datosMedico = $consulta->get_result();
        return $datosMedico;
    }
}
?>