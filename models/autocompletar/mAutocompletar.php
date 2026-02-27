<?php
    class Autocompletar{
        public function ObtenerCategoria($conx){
            $query = "SELECT DISTINCT categoria FROM hallazgos ORDER BY categoria ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCat = $consulta->get_result();
            return $datosCat;
        }

        public function ObtenerHallazgos($conx, $creado_por){
            $query = "SELECT a.id AS id_hallazgo, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por FROM hallazgos AS a INNER JOIN especialidades AS b ON a.categoria = b.id WHERE a.creado_por = ? ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $creado_por);
            $consulta->execute();
            $datosHallazgos = $consulta->get_result();
            return $datosHallazgos;
        }

        public function ObtenerHallazgosGenerales($conx){
            $query = "SELECT a.id AS id_hallazgo, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM hallazgos AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE a.categoria = '' AND (a.rol = 1 OR a.rol = 2 OR a.rol = 9 OR a.rol = 11) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosHallazgos = $consulta->get_result();
            return $datosHallazgos;
        }

        public function ObtenerHallazgosGeneralesCat($conx, $categoria){
            $query = "SELECT a.id AS id_hallazgo, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por FROM hallazgos AS a INNER JOIN especialidades AS b ON a.categoria = b.id WHERE a.categoria = ? AND (a.rol = 1 OR a.rol = 2 OR a.rol = 9 OR a.rol = 11) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $categoria);
            $consulta->execute();
            $datosHallazgos = $consulta->get_result();
            return $datosHallazgos;
        }

        public function ObtenerMedicoID($conx, $user){
            $query = "SELECT * FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $user);
            $consulta->execute();
            $datosMedico = $consulta->get_result();
            return $datosMedico;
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

        public function ObtenerEspecialidadesGeneral($conx){
            $query = "SELECT * FROM especialidades";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEsp = $consulta->get_result();
            return $datosEsp;
        }

        public function ObtenerHallazgosID($conx, $id){
            $query = "SELECT * FROM hallazgos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosHallazgos = $consulta->get_result();
            return $datosHallazgos;
        }

        public function ObtenerHallazgosMedicos($conx){
            $query = "SELECT a.id AS id_hallazgo, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por FROM hallazgos AS a INNER JOIN especialidades AS b ON a.categoria = b.id WHERE (a.rol = 5 OR a.rol = 6) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosHallazgos = $consulta->get_result();
            return $datosHallazgos;
        }

        public function ObtenerHallazgosAdmins($conx){
            $query = "SELECT a.id AS id_hallazgo, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM hallazgos AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE (a.rol != 5 OR a.rol != 6) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosHallazgos = $consulta->get_result();
            return $datosHallazgos;
        }

        public function ObtenerCantHallazgosID($conx, $id){
            $query = "SELECT * FROM hallazgos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosHallazgos = $consulta->get_result();
            $cantidadRegistros = $datosHallazgos->num_rows;
            return $cantidadRegistros;
        }

        public function ModificarCatHallazgo($conx, $categoria, $id){
            $sql = "UPDATE hallazgos SET categoria = '$categoria' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IngresarHallazgo($conx, $nombre, $detalle, $categoria, $creado_por, $rol){
            $sql = "INSERT INTO hallazgos (nombre, detalle, categoria, creado_por, rol) VALUES ('$nombre','$detalle','$categoria','$creado_por','$rol')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ModificarHallazgo($conx, $nombre, $detalle, $id){
            $sql = "UPDATE hallazgos SET nombre = '$nombre', detalle = '$detalle' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarHallazgo($conx, $id){
            $query = "DELETE FROM hallazgos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosHallazgos = $consulta->get_result();
            return $datosHallazgos;
        }

        //---------------------------------------------------TECNICAS QUIRURGICAS---------------------------------------------------------

        public function ObtenerCatTecnicas($conx){
            $query = "SELECT DISTINCT categoria FROM tecnicas ORDER BY categoria ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCat = $consulta->get_result();
            return $datosCat;
        }

        public function ObtenerTecnicasMedicos($conx){
            $query = "SELECT a.id AS id_tecnicas, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM tecnicas AS a INNER JOIN especialidades AS b ON a.categoria = b.id WHERE (rol = '5' OR rol = '6') ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTecnicas = $consulta->get_result();
            return $datosTecnicas;
        }

        public function ObtenerTecnicasAdmins($conx){
            $query = "SELECT a.id AS id_tecnicas, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM tecnicas AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE (rol != 5 OR rol != 6) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTecnicas = $consulta->get_result();
            return $datosTecnicas;
        }

        public function ObtenerTecnicasGenerales($conx){
            $query = "SELECT a.id AS id_tecnicas, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM tecnicas AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE categoria = '' AND (rol = 1 OR rol = 2) ORDER BY nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTecnicas = $consulta->get_result();
            return $datosTecnicas;
        }

        public function ObtenerTecnicasGeneralesCat($conx, $categoria){
            $query = "SELECT a.id AS id_tecnicas, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM tecnicas AS a INNER JOIN especialidades AS b ON a.categoria = b.id WHERE a.categoria = ? AND (a.rol = 1 OR a.rol = 2 OR a.rol = 9 OR a.rol = 11) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $categoria);
            $consulta->execute();
            $datostecnicas = $consulta->get_result();
            return $datostecnicas;
        }

        public function ObtenerTecnicas($conx, $creado_por){
            $query = "SELECT a.id AS id_tecnicas, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM tecnicas AS a INNER JOIN especialidades AS b ON a.categoria = b.id WHERE a.creado_por = ? ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $creado_por);
            $consulta->execute();
            $datosTecnicas = $consulta->get_result();
            return $datosTecnicas;
        }

        public function ObtenerTecnicasID($conx, $id){
            $query = "SELECT * FROM tecnicas WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosTecnicas = $consulta->get_result();
            return $datosTecnicas;
        }

        public function ObtenerCantTecnicasID($conx, $id){
            $query = "SELECT * FROM tecnicas WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosTecnicas = $consulta->get_result();
            $cantidadRegistros = $datosTecnicas->num_rows;
            return $cantidadRegistros;
        }

        public function ModificarCatTecnica($conx, $categoria, $id){
            $sql = "UPDATE tecnicas SET categoria = '$categoria' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function IngresarTecnica($conx, $nombre, $detalle, $categoria, $creado_por, $rol){
            $sql = "INSERT INTO tecnicas (nombre, detalle, categoria, creado_por, rol) VALUES ('$nombre','$detalle','$categoria','$creado_por','$rol')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ModificarTecnica($conx, $nombre, $detalle, $id){
            $sql = "UPDATE tecnicas SET nombre = '$nombre', detalle = '$detalle' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarTecnica($conx, $id){
            $query = "DELETE FROM tecnicas WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosTecnicas = $consulta->get_result();
            return $datosTecnicas;
        }

        //---------------------------------------------------RECETAS RÁPIDAS---------------------------------------------------------

        public function ObtenerRecetasMedicos($conx){
            $query = "SELECT a.id AS id_receta, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM recetasrapidas AS a INNER JOIN especialidades AS b ON a.categoria = b.id WHERE (rol = 5 OR rol = 6) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ObtenerRecetasAdmins($conx){
            $query = "SELECT a.id AS id_receta, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM recetasrapidas AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE (rol != 5 OR rol != 6) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function IngresarReceta($conx, $nombre, $detalle, $categoria, $creado_por, $rol){
            $sql = "INSERT INTO recetasrapidas (nombre, detalle, categoria, creado_por, rol) VALUES ('$nombre','$detalle','$categoria','$creado_por','$rol')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerRecetasID($conx, $id){
            $query = "SELECT * FROM recetasrapidas WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ModificarReceta($conx, $nombre, $detalle, $id){
            $sql = "UPDATE recetasrapidas SET nombre = '$nombre', detalle = '$detalle' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerCantRecetasID($conx, $id){
            $query = "SELECT * FROM recetasrapidas WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            $cantidadRegistros = $datosRecetas->num_rows;
            return $cantidadRegistros;
        }

        public function ModificarCatReceta($conx, $categoria, $id){
            $sql = "UPDATE recetasrapidas SET categoria = '$categoria' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarReceta($conx, $id){
            $query = "DELETE FROM recetasrapidas WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ObtenerRecetas($conx, $creado_por){
            $query = "SELECT a.id AS id_receta, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM recetasrapidas AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE a.creado_por = ? ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $creado_por);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ObtenerRecetasGeneralesCat($conx, $categoria){
            $query = "SELECT a.id AS id_receta, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM recetasrapidas AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE a.categoria = ? AND (a.rol = 1 OR a.rol = 2 OR a.rol = 9 OR a.rol = 11) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $categoria);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ObtenerRecetasGenerales($conx){
            $query = "SELECT a.id AS id_receta, a.nombre AS nombre, a.detalle AS detalle, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.categoria AS categoria FROM recetasrapidas AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE a.categoria = '' AND (a.rol = 1 OR a.rol = 2 OR a.rol = 9 OR a.rol = 11) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        //---------------------------------------------------CONSENTIMIENTOS---------------------------------------------------------

        public function ObtenerConsentimientosMedicos($conx){
            $query = "SELECT a.id AS id_consentimiento, a.nombre AS nombre, a.consisteen AS consisteen, a.complicacion AS complicacion, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.especialidad AS especialidad FROM consentimientos_auto AS a INNER JOIN especialidades AS b ON a.especialidad = b.id WHERE (a.rol = 5 OR a.rol = 6) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosConsiste = $consulta->get_result();
            return $datosConsiste;
        }

        public function ObtenerConsentimientosAdmins($conx){
            $query = "SELECT a.id AS id_consentimiento, a.nombre AS nombre, a.consisteen AS consisteen, a.complicacion AS complicacion, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.especialidad AS especialidad FROM consentimientos_auto AS a LEFT JOIN especialidades AS b ON a.especialidad = b.id WHERE (a.rol != 5 OR a.rol != 6) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosConsiste = $consulta->get_result();
            return $datosConsiste;
        }

        public function IngresarConsentimiento($conx, $nombre, $consisteen, $complicacion, $categoria, $creado_por, $rol){
            $sql = "INSERT INTO consentimientos_auto (nombre, consisteen, complicacion, especialidad, creado_por, rol) VALUES ('$nombre','$consisteen','$complicacion','$categoria','$creado_por','$rol')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerconsentimientoID($conx, $id){
            $query = "SELECT * FROM consentimientos_auto WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosConsiste = $consulta->get_result();
            return $datosConsiste;
        }

        public function ObtenerCantConsentimientoID($conx, $id){
            $query = "SELECT * FROM consentimientos_auto WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosConsentimiento = $consulta->get_result();
            $cantidadRegistros = $datosConsentimiento->num_rows;
            return $cantidadRegistros;
        }

        public function ModificarConsentimiento($conx, $nombre, $consisteen, $complicacion, $id){
            $sql = "UPDATE consentimientos_auto SET nombre = '$nombre', consisteen = '$consisteen', complicacion = '$complicacion' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarConsentimiento($conx, $id){
            $query = "DELETE FROM consentimientos_auto WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosConsiste = $consulta->get_result();
            return $datosConsiste;
        }

        public function ModificarCatConsentimiento($conx, $categoria, $id){
            $sql = "UPDATE consentimientos_auto SET especialidad = '$categoria' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerConsentimientos($conx, $creado_por){
            $query = "SELECT a.id AS id_consentimiento, a.nombre AS nombre, a.consisteen AS consisteen, a.complicacion AS complicacion, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.especialidad AS especialidad FROM consentimientos_auto AS a INNER JOIN especialidades AS b ON a.especialidad = b.id WHERE a.creado_por = ? ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $creado_por);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ObtenerConsentimientosGeneralesCat($conx, $categoria){
            $query = "SELECT a.id AS id_consentimiento, a.nombre AS nombre, a.consisteen AS consisteen, a.complicacion AS complicacion, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.especialidad AS especialidad FROM consentimientos_auto AS a LEFT JOIN especialidades AS b ON a.especialidad = b.id WHERE a.especialidad = ? AND (a.rol = 1 OR a.rol = 2 OR a.rol = 9 OR a.rol = 11) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $categoria);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ObtenerConsentimientosGenerales($conx){
            $query = "SELECT a.id AS id_consentimiento, a.nombre AS nombre, a.consisteen AS consisteen, a.complicacion AS complicacion, b.nom_especialidad AS nom_especialidad, a.creado_por AS creado_por, a.especialidad AS especialidad FROM consentimientos_auto AS a LEFT JOIN especialidades AS b ON a.especialidad = b.id WHERE a.especialidad = '' AND (a.rol = 1 OR a.rol = 2 OR a.rol = 9 OR a.rol = 11) ORDER BY b.nom_especialidad ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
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