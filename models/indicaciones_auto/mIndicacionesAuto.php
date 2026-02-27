<?php
    class IndicacionesAuto{
        public function IngresarGrupoIndicaciones($conx, $nombre, $fecha, $user, $categoria, $rol){
            $sql = "INSERT INTO combos (nombre, fecha, usuario, categoria, rol) VALUES ('$nombre','$fecha','$user','$categoria','$rol')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerEspecialidadesGeneral($conx){
            $query = "SELECT * FROM especialidades";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEsp = $consulta->get_result();
            return $datosEsp;
        }

        public function ObtenerEspecialidadesMedico($conx, $id){
            $query = "SELECT * FROM medico_especialidad WHERE id_medico = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEsp = $consulta->get_result();
            return $datosEsp;
        }

        public function ObtenerEspecialidadesID($conx, $id){
            $query = "SELECT * FROM especialidades WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEsp = $consulta->get_result();
            return $datosEsp;
        }

        public function ObtenerIndicacionesAdmins($conx){
            $query = "SELECT a.id AS id_indicacion, a.nombre AS nombre, b.nom_especialidad AS nom_especialidad, a.usuario AS creado_por, a.categoria AS categoria FROM combos AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE a.rol != 5 ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function ObtenerIndicacionesMedicos($conx){
            $query = "SELECT a.id AS id_indicacion, a.nombre AS nombre, b.nom_especialidad AS nom_especialidad, a.usuario AS creado_por, a.categoria AS categoria FROM combos AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE (a.rol = 5 OR a.rol = 6) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function EliminarIndicacionesConjuntas($conx, $id){
            $query = "DELETE FROM combos2 WHERE comboid = '$id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function EliminarGrupoIndicacionesConjuntas($conx, $id){
            $query = "DELETE FROM combos WHERE id = '$id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosGrupoIndicaciones = $consulta->get_result();
            return $datosGrupoIndicaciones;
        }

        public function ObtenerGrupoIndicacionesID($conx, $id){
            $query = "SELECT * FROM combos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosGrupo = $consulta->get_result();
            return $datosGrupo;
        }

        public function ObtenerCantGrupoIndicacionesID($conx, $id){
            $query = "SELECT * FROM combos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosGrupo = $consulta->get_result();
            $cantidadRegistros = $datosGrupo->num_rows;
            return $cantidadRegistros;
        }

        public function ModificarGrupoIndicaciones($conx, $nombre, $id){
            $sql = "UPDATE combos SET nombre = '$nombre' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerIndicacionesGrupoID($conx, $id){
            $query = "SELECT * FROM combos2 WHERE comboid = ? ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function ObtenerCantIndicacionesGrupoID($conx, $id) {
            $query = "SELECT * FROM combos2 WHERE comboid = ? ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            $cantidadRegistros = $datosIndicaciones->num_rows;
            return $cantidadRegistros;
        }

        public function IngresarIndicaciones($conx, $comboid, $nombre, $tipo){
            $sql = "INSERT INTO combos2 (comboid, nombre, tipo_indicacion) VALUES ('$comboid','$nombre','$tipo')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerIndicacionesGrupoTipo($conx, $id, $tipo){
            $query = "SELECT * FROM combos2 WHERE comboid = ? AND tipo_indicacion = ? ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("is", $id, $tipo);
            $consulta->execute();
            $datosIndicaciones = $consulta->get_result();
            return $datosIndicaciones;
        }

        public function EliminarIndicacionGrupo($conx, $id){
            $query = "DELETE FROM combos2 WHERE id = '$id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosIndicacion = $consulta->get_result();
            return $datosIndicacion;
        }

        public function ObtenerIndicacionID($conx, $id){
            $query = "SELECT * FROM combos2 WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosIndicacion = $consulta->get_result();
            return $datosIndicacion;
        }

        public function ModificarIndicacionConjunta($conx, $nombre, $id){
            $sql = "UPDATE combos2 SET nombre = '$nombre' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ModificarCatGrupoIndicaciones($conx, $categoria, $id){
            $sql = "UPDATE combos SET categoria = '$categoria' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerGruposIndicacionesMeds($conx, $creado_por){
            $query = "SELECT a.id AS id_indicacion, a.nombre AS nombre, b.nom_especialidad AS nom_especialidad, a.usuario AS creado_por FROM combos AS a INNER JOIN especialidades AS b ON a.categoria = b.id WHERE a.usuario = ? ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $creado_por);
            $consulta->execute();
            $datosGruposInds = $consulta->get_result();
            return $datosGruposInds;
        }

        public function ObtenerMedicoID($conx, $user){
            $query = "SELECT * FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $user);
            $consulta->execute();
            $datosMedico = $consulta->get_result();
            return $datosMedico;
        }

        public function ObtenerGruposIndicacionesCat($conx, $categoria){
            $query = "SELECT a.id AS id_indicacion, a.nombre AS nombre, b.nom_especialidad AS nom_especialidad, a.usuario AS creado_por FROM combos AS a INNER JOIN especialidades AS b ON a.categoria = b.id WHERE a.categoria = ? AND (a.rol = 1 OR a.rol = 2) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $categoria);
            $consulta->execute();
            $datosGrupos = $consulta->get_result();
            return $datosGrupos;
        }

        public function ObtenerGruposIndicacionesGenerales($conx){
            $query = "SELECT a.id AS id_indicacion, a.nombre AS nombre, b.nom_especialidad AS nom_especialidad, a.usuario AS creado_por, a.categoria AS categoria FROM combos AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE a.categoria = '' AND (a.rol = 1 OR a.rol = 2) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosGruposIndi = $consulta->get_result();
            return $datosGruposIndi;
        }

        public function ObtenerUsuarioMedico($conx, $id){
            $query = "SELECT login FROM medicos WHERE id = ? ";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosLogin = $consulta->get_result();
            return $datosLogin;
        }
        
        public function obtenerusuarios($conx, $login){
            $query = "SELECT * FROM usuarios WHERE login = ? ";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosLogin = $consulta->get_result();
            return $datosLogin;
        }
    }
?>