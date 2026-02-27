<?php
    class signosVitales {
        public function obtenerDatosPaciente($conx, $pid) {
            $sql = "SELECT nombre1, nombre2, apellido1, apellido2, sexo, sistemanum, estaturacm0, pesoactuallbs0, estaturapies, estaturapulgadas, pesoactuallbs, estaturacm, pesoactualkg, fechanac, causaprimeravisita, pesoideal, porcentajedegrasa FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }

        public function obtenerFilasDatosPaciente($conx, $pid) {
            $sql = "SELECT nombre1, nombre2, apellido1, apellido2, sexo, sistemanum, estaturacm0, pesoactuallbs0, estaturapies, estaturapulgadas, pesoactuallbs, estaturacm, pesoactualkg, fechanac, causaprimeravisita, pesoideal, porcentajedegrasa FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente->num_rows;
        }

        public function obtenerGruposSignos($conx, $pid) {
            //$sql = "SELECT a.id AS id, a.pid AS pid, a.tipodecirugia AS tipodecirugia, b.numero AS habitacion, a.fechacirugia AS fechacirugia FROM signosindex AS a INNER JOIN habitaciones AS b ON a.habitacion = b.id WHERE a.pid= ? ORDER BY a.fechacirugia DESC, a.id DESC";
            $sql = "SELECT * FROM signosindex WHERE pid = ? ORDER BY fechacirugia DESC, id DESC";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosGrupoSignos = $consulta->get_result();
            return $datosGrupoSignos;
        }

        public function obtenerFilasGruposSignos($conx, $pid) {
            //$sql = "SELECT a.id AS id, a.pid AS pid, a.tipodecirugia AS tipodecirugia, b.numero AS habitacion, a.fechacirugia AS fechacirugia FROM signosindex AS a INNER JOIN habitaciones AS b ON a.habitacion = b.id WHERE a.pid= ? ORDER BY a.fechacirugia DESC, a.id DESC";
            $sql = "SELECT * FROM signosindex WHERE pid = ? ORDER BY fechacirugia DESC, id DESC";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosGrupoSignos = $consulta->get_result();
            return $datosGrupoSignos->num_rows;
        }
        
        public function ObtenerNumeroHabitacion($conx, $id) {
            $sql = "SELECT * FROM habitaciones WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosHabitacion = $consulta->get_result();
            return $datosHabitacion;
        }

        public function obtenerCirugiasPaciente($conx, $pid) {
            $sql = "SELECT tipodecirugia FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC, id DESC LIMIT 1";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosCirugiaPaciente = $consulta->get_result();
            return $datosCirugiaPaciente;
        }

        public function obtenerFilasCirugiasPaciente($conx, $pid) {
            $sql = "SELECT tipodecirugia FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC, id DESC LIMIT 1";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosCirugiaPaciente = $consulta->get_result();
            return $datosCirugiaPaciente->num_rows;
        }

        public function verificarExisteGrupo($conx, $fecha, $pid) {
            $sql = "SELECT count(id) FROM signosindex WHERE fechacirugia = '$fecha' AND pid = '$pid'";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosExisteGrupo = $consulta->get_result();
            return $datosExisteGrupo;
        }

        public function agregarGrupoSignos($conx, $pid, $tipoCirugia, $habitacion, $fechaCirugia, $fecha, $hora, $usuario) {
            $sql = "INSERT INTO signosindex (pid, tipodecirugia, habitacion, fechacirugia, fecha, hora, usuario) VALUES ('$pid', '$tipoCirugia', '$habitacion', '$fechaCirugia', '$fecha', '$hora', '$usuario')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function obtenerDatosGrupoSignos($conx, $idGrupo) {
            //$sql = "SELECT a.id AS id, a.pid AS pid, a.tipodecirugia AS tipodecirugia, b.numero AS habitacion, a.fechacirugia AS fechacirugia FROM signosindex AS a INNER JOIN habitaciones AS b ON a.habitacion = b.id WHERE a.id= ?";
            $sql = "SELECT * FROM signosindex WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idGrupo);
            $consulta->execute();
            $datosGrupoSignos = $consulta->get_result();
            return $datosGrupoSignos;
        }

        public function obtenerFilaDatosGrupoSignos($conx, $idGrupo) {
            //$sql = "SELECT a.id AS id, a.pid AS pid, a.tipodecirugia AS tipodecirugia, b.numero AS habitacion, a.fechacirugia AS fechacirugia FROM signosindex AS a INNER JOIN habitaciones AS b ON a.habitacion = b.id WHERE a.id= ?";
            $sql = "SELECT * FROM signosindex WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idGrupo);
            $consulta->execute();
            $datosGrupoSignos = $consulta->get_result();
            return $datosGrupoSignos->num_rows;
        }

        public function obtenerSignosGrupo($conx, $idGrupo) {
            $sql = "SELECT * FROM signos WHERE procedimiento = ? ORDER BY fecha DESC, id DESC";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idGrupo);
            $consulta->execute();
            $datosSignos = $consulta->get_result();
            return $datosSignos;
        }

        public function obtenerFilasSignosGrupo($conx, $idGrupo) {
            $sql = "SELECT * FROM signos WHERE procedimiento = ? ORDER BY fecha DESC, id DESC";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idGrupo);
            $consulta->execute();
            $datosSignos = $consulta->get_result();
            return $datosSignos->num_rows;
        }

        public function agregarSignosVitales($conx, $idGrupo, $fecha, $hora, $pulso, $ta, $fr, $sat02, $temp, $dreno, $diuresis, $usuario, $ta2, $hgt) {
            $sql = "INSERT INTO signos (procedimiento, fecha, hora, pulso, ta, fr, sat02, temp, dreno, diuresis, usuario, ta2, hgt) VALUES ('$idGrupo', '$fecha', '$hora', '$pulso', '$ta', '$fr', '$sat02', '$temp', '$dreno', '$diuresis', '$usuario', '$ta2','$hgt')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function obtenerIDGrupoSignos($conx, $idSigno) {
            $sql = "SELECT procedimiento FROM signos WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idSigno);
            $consulta->execute();
            $datoIdGrupo = $consulta->get_result();
            return $datoIdGrupo;
        }

        public function eliminarSignosVitales($conx, $idSigno) {
            $sql = "DELETE FROM signos WHERE id = ?";
            $stmt = mysqli_prepare($conx, $sql);
            mysqli_stmt_bind_param($stmt, "i", $idSigno);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function modificarSignosVitales($conx, $tipoCirugia, $habitacion, $fechaGrupo, $fecha, $hora, $usuario, $idGrupo) {
            $sql = "UPDATE signosindex SET tipodecirugia = '$tipoCirugia', habitacion = '$habitacion', fechacirugia = '$fechaGrupo', fecha = '$fecha', hora = '$hora', usuario = '$usuario' WHERE id = '$idGrupo'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function eliminarSignosVitalesXGrupo($conx, $idGrupo) {
            $sql = "DELETE FROM signos WHERE procedimiento = ?";
            $stmt = mysqli_prepare($conx, $sql);
            mysqli_stmt_bind_param($stmt, "i", $idGrupo);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function eliminarGrupoSignos($conx, $idGrupo) {
            $sql = "DELETE FROM signosindex WHERE id = ?";
            $stmt = mysqli_prepare($conx, $sql);
            mysqli_stmt_bind_param($stmt, "i", $idGrupo);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function obtenerPidXGrupoSignos($conx, $idGrupo) {
            $sql = "SELECT pid FROM signosindex WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idGrupo);
            $consulta->execute();
            $datosPid = $consulta->get_result();
            return $datosPid;
        }

        public function ObtenerHabitacionIngresoID($conx, $pid) {
            $sql = "SELECT habitacion FROM ingresoegreso WHERE pid = ? AND alta = 'n'";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosHabIngreso = $consulta->get_result();
            return $datosHabIngreso;
        }

        public function ObtenerCantHabitacionIngresoID($conx, $pid) {
            $sql = "SELECT habitacion FROM ingresoegreso WHERE pid = ? AND alta = 'n'";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosHabIngreso = $consulta->get_result();
            return $datosHabIngreso->num_rows;
        }

        public function ObtenerNumeroHabitaciones($conx) {
            $sql = "SELECT * FROM habitaciones";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosHabitacion = $consulta->get_result();
            return $datosHabitacion;
        }
        
        public function selectMedicos($conx, $usuarioSignos){
            $sql = "SELECT * FROM medicos WHERE login = ?";
            $stmt = $conx->prepare($sql);
            $stmt->bind_param('s', $usuarioSignos);
            $stmt->execute();
            $res = $stmt->get_result();
            $resultado = [];
            if($res->num_rows>0){
                $resultado = $res->fetch_all(MYSQLI_ASSOC);
            }
            return $resultado;
        }
    }
?>