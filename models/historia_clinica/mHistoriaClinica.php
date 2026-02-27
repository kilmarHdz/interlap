<?php
    class historiaClinica {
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

        public function obtenerNomPaciente($conx, $pid) {
            $sql = "SELECT nombre1, nombre2, apellido1, apellido2, sexo FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosNomPaciente = $consulta->get_result();
            return $datosNomPaciente;
        }

        public function obtenerFilaNomPaciente($conx, $pid) {
            $sql = "SELECT nombre1, nombre2, apellido1, apellido2, sexo FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosNomPaciente = $consulta->get_result();
            return $datosNomPaciente->num_rows;
        }

        public function obtenerHistoriaClinica($conx, $pid) {
            $sql = "SELECT * FROM primeraciru WHERE pid = ? ORDER BY CONCAT(fecha, ' ', hora) DESC";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosHistoriaClinica = $consulta->get_result();
            return $datosHistoriaClinica;
        }

        public function obtenerFilaHistoriaClinica($conx, $pid) {
            $sql = "SELECT * FROM primeraciru WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosHistoriaClinica = $consulta->get_result();
            return $datosHistoriaClinica->num_rows;
        }

        public function obtenerNombreUsuario($conx, $usuario) {
            $sql = "SELECT nombre, apellido FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("s", $usuario);
            $consulta->execute();
            $datosNombreUsuario = $consulta->get_result();
            return $datosNombreUsuario;
        }

        public function agregarPrimeraHistoriaClinica($conx, $pid, $fecha, $hora, $usuario) {
            $sql = "INSERT INTO primeraciru (pid, fecha, hora, usuario) VALUES ('$pid', '$fecha', '$hora', '$usuario')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function obtenerDatosHistoriaClinicaXPid ($conx, $pid) {
            $sql = "SELECT * FROM primeraciru WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosHxClinica = $consulta->get_result();
            return $datosHxClinica;
        }

        public function obtenerPidHistoriaClinica($conx, $id) {
            $sql = "SELECT pid FROM primeraciru WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPid = $consulta->get_result();
            return $datosPid;
        }

        public function obtenerDatosHistoriaClinica($conx, $idHistora) {
            $sql = "SELECT * FROM primeraciru WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idHistora);
            $consulta->execute();
            $datosHxClinica = $consulta->get_result();
            return $datosHxClinica;
        }

        public function obtenerFilaDatosHistoriaClinica($conx, $idHistora) {
            $sql = "SELECT * FROM primeraciru WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idHistora);
            $consulta->execute();
            $datosHxClinica = $consulta->get_result();
            return $datosHxClinica->num_rows;
        }

        public function modificarHistoriaClinica($conx, $consulta_por,$presentaEnfermedad, $pa1a, $pulso1a, $fr1a, $t1a, $complementoFisico, $antecedentes, $plan, $observaciones, $cirugia_programada, $tipo_cirugia, $diagnostico_principal, $complementoDiagnostico, $proximaCita, $estatura, $peso, $idHx) {
            $sql = "update primeraciru set consulta_por = '$consulta_por' ,presenteenfermedad1a='$presentaEnfermedad',pa1a='$pa1a',pulso1a='$pulso1a',fr1a='$fr1a',t1a='$t1a', estatura='$estatura', pesoahorita='$peso', complementofisico1a='$complementoFisico',antecedentes='$antecedentes',plan='$plan',observaciones='$observaciones', cirugia_programada = '$cirugia_programada', tipo_cirugia = '$tipo_cirugia', diagnostico_principal = '$diagnostico_principal', complementodiagnostico1a='$complementoDiagnostico',proximacita='$proximaCita' where id='$idHx'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function eliminarHistoriaClinica($conx, $idHx) {
            $sql = "DELETE FROM primeraciru WHERE id = ?";
            $stmt = mysqli_prepare($conx, $sql);
            mysqli_stmt_bind_param($stmt, "i", $idHx);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function tipoCirugiaAutocompletar($conx, $term) {
            $sql = "SELECT nombre FROM listadocirugias WHERE nombre LIKE '%{$term}%' LIMIT 20";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        } 

        public function agregarHistoriaClinica($conx, $pid, $fecha, $hora, $usuario, $consulta_por, $presentaEnfermedad, $pa1a, $pulso1a, $fr1a, $t1a, 
        $complementoFisico, $antecedentes, $plan, $observaciones, $cirugia_programada, $tipo_cirugia, $diagnostico_principal, 
        $complementoDiagnostico, $proximaCita, $estatura, $peso) {
            $sql = "INSERT INTO primeraciru (pid, fecha, hora, usuario, consulta_por, presenteenfermedad1a, complementofisico1a, diagnostico_principal, 
            complementodiagnostico1a, pa1a, pulso1a, fr1a, t1a, estatura, pesoahorita, antecedentes, plan, observaciones, cirugia_programada, tipo_cirugia, 
            proximacita) VALUES ('$pid', '$fecha', '$hora', '$usuario', '$consulta_por', '$presentaEnfermedad', '$complementoFisico', '$diagnostico_principal', 
            '$complementoDiagnostico', '$pa1a', '$pulso1a', '$fr1a', '$t1a', '$estatura', '$peso', '$antecedentes', '$plan', '$observaciones', 
            '$cirugia_programada', '$tipo_cirugia', '$proximaCita')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }
    }

    class evolucionInterconsulta {
        public function obtenerControles($conx, $pid) {
            $sql = "SELECT * FROM cirugia WHERE pid = ? ORDER BY id DESC";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosControles = $consulta->get_result();
            return $datosControles;
        }

        public function obtenerFilaControles($conx, $pid) {
            $sql = "SELECT * FROM cirugia WHERE pid = ? ORDER BY id DESC";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosControles = $consulta->get_result();
            return $datosControles->num_rows;
        }
        //nueva
        public function obtenerIngreso($conx, $pid){
            $sql = "SELECT alta FROM ingresoegreso WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $respuesta = $consulta->get_result();
            $result = '';
            if ($respuesta->num_rows > 0) {
                $fila = $respuesta->fetch_assoc();
                $result = $fila['alta'];
            }
            return $result;
        }

        public function obtenerControlesXIId($conx, $id) {
            $sql = "SELECT * FROM cirugia WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosControl = $consulta->get_result();
            return $datosControl;
        }

        public function obtenerFilaControlesXIId($conx, $id) {
            $sql = "SELECT * FROM cirugia WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosControl = $consulta->get_result();
            return $datosControl->num_rows;
        }

        public function obtenerNombreUsuario($conx, $usuario) {
            $sql = "SELECT nombre, apellido FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("s", $usuario);
            $consulta->execute();
            $datosNomUsuario = $consulta->get_result();
            return $datosNomUsuario;
        }

        public function obtenerDatosPaciente($conx, $pid) {
            $sql = "SELECT nombre1, nombre2, apellido1, apellido2, fechanac, sistemanum, estaturacm0, pesoactuallbs0, estaturapies, estaturapulgadas, 
            pesoactuallbs, estaturacm, pesoactualkg, pesoideal, porcentajedegrasa, nuevocuestionarioid FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }

        public function obtenerDatosHx($conx, $pid) {
            $sql = "SELECT * FROM primeraciru WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosHxClinica = $consulta->get_result();
            return $datosHxClinica;
        }

        public function obtenerFilasDatosHx($conx, $pid) {
            $sql = "SELECT * FROM primeraciru WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosHxClinica = $consulta->get_result();
            return $datosHxClinica->num_rows;
        }

        public function obtenerDatosCuestionario($conx, $id) {
            $sql = "SELECT * FROM cuestionario2 WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCuestionario = $consulta->get_result();
            return $datosCuestionario;
        }

        public function obtenerFilasDatosCuestionario($conx, $id) {
            $sql = "SELECT * FROM cuestionario2 WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCuestionario = $consulta->get_result();
            return $datosCuestionario->num_rows;
        }

        public function obtenerCirugiasPaciente($conx, $pid, $fecha) {
            $sql = "SELECT * FROM cirugias WHERE pid = ? and fechacirugia = ? ORDER BY fechacirugia desc";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("is", $pid, $fecha);
            $consulta->execute();
            $datosCirugias = $consulta->get_result();
            return $datosCirugias;
        }

        public function obtenerNombreCirujano($conx, $cirujano) {
            $sql = "SELECT nombre FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("s", $cirujano);
            $consulta->execute();
            $datosCirujano = $consulta->get_result();
            return $datosCirujano;
        }

        public function obtenerNombreMedico($conx, $usuario) {
            $sql = "SELECT nombre FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("s", $usuario);
            $consulta->execute();
            $datosNombreMedico = $consulta->get_result();
            return $datosNombreMedico;
        }

        public function obtenerPidDeControl($conx, $id) {
            $sql = "SELECT pid FROM cirugia WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datoPid = $consulta->get_result();
            return $datoPid;
        }

        public function obtenerPesoNutricion($conx, $pid, $fecha) {
            $sql = "SELECT pesoahorita FROM nutricion WHERE pid = '$pid' AND (fecha BETWEEN (date_add('$fecha', INTERVAL -15 DAY)) AND (date_add('$fecha', INTERVAL 15 DAY)))";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosPeso = $consulta->get_result();
            return $datosPeso;
        }

        public function obtenerFilaPesoNutricion($conx, $pid, $fecha) {
            $sql = "SELECT pesoahorita FROM nutricion WHERE pid = '$pid' AND (fecha BETWEEN (date_add('$fecha', INTERVAL -15 DAY)) AND (date_add('$fecha', INTERVAL 15 DAY)))";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosPeso = $consulta->get_result();
            return $datosPeso->num_rows;
        }

        public function agregarSubsecuente($conx, $pid, $fecha, $hora, $usuario, $evolucion, $pa, $pulso, $fr, $temp, $estatura, $peso, $complementoFisico, 
        $diagnostico, $otros_diagnosticos, $plan, $cirugiaProgramada, $tipoCirugia, $proximaCita, $observacionesADM, $tipoControl, $idHX) {
            $sql = "INSERT INTO cirugia (pid, fecha, hora, usuario, evolucion, pa, pulso, fr, t, estatura, pesoahorita, plan, cirugia_programada, 
            tipo_cirugia, proximacita, observaciones, complementoexamenfisico, diagnostico, otros_diagnosticos, tipo_control, id_primeraciru) 
            VALUES ('$pid', '$fecha', '$hora', '$usuario', '$evolucion', '$pa', '$pulso', '$fr', '$temp', '$estatura', '$peso', '$plan',
            '$cirugiaProgramada', '$tipoCirugia', '$proximaCita', '$observacionesADM', '$complementoFisico', '$diagnostico', '$otros_diagnosticos',
            '$tipoControl', '$idHX')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function modificarControl($conx, $fecha, $hora, $usuario, $evolucion, $pa, $pulso, $fr, $temp, $estatura, $peso, $complementoFisico, $diagnostico, $otros_diagnosticos, $plan, $cirugiaProgramada, $tipoCirugia, $proximaCita, $observacionesADM, $idHX, $idControl) {
            $sql = "UPDATE cirugia SET fecha = '$fecha', hora = '$hora', usuario = '$usuario', evolucion = '$evolucion', pa = '$pa', pulso = '$pulso', fr = '$fr', t = '$temp', estatura = '$estatura', pesoahorita = '$peso', plan = '$plan', cirugia_programada = '$cirugiaProgramada', tipo_cirugia = '$tipoCirugia', proximacita = '$proximaCita', observaciones = '$observacionesADM', complementoexamenfisico = '$complementoFisico', diagnostico = '$diagnostico', otros_diagnosticos = '$otros_diagnosticos', id_primeraciru = '$idHX' WHERE id = '$idControl'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function eliminarControl($conx, $id) {
            $sql = "DELETE FROM cirugia WHERE id = ?";
            $stmt = mysqli_prepare($conx, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function obtenerDiagnosticoHx($conx, $id) {
            $sql = "SELECT complementodiagnostico1a, diagnostico_principal, estatura, pesoahorita FROM primeraciru WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosDiagnosticoHx = $consulta->get_result();

            if($datosDiagnosticoHx->num_rows > 0) {
                $row = $datosDiagnosticoHx->fetch_assoc();
                return $row;
            } else {
                return array("error" => "Diagnóstico no encontrado para el ID proporcionado.");
            }
        }
        public function obtenerDiagnosticopesos($conx, $id) {
            $sql = "SELECT complementodiagnostico1a, diagnostico_principal, estatura, pesoahorita FROM primeraciru WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosDiagnosticoHx = $consulta->get_result();

            if($datosDiagnosticoHx->num_rows > 0) {
                $row = $datosDiagnosticoHx->fetch_assoc();
                return $row;
            } else {
                return array("error" => "Diagnóstico no encontrado para el ID proporcionado.");
            }
        }
    }
?>