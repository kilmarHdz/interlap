<?php

    class Interconsultas {

        public function ExistenciaIngreso($conx, $pid) {

            $sql = "SELECT * FROM ingresoegreso WHERE pid = ?";

            $consulta = $conx->prepare($sql);

            $consulta->bind_param("i", $pid);

            $consulta->execute();

            $datosIngreso = $consulta->get_result();

            return $datosIngreso->num_rows;

        }



        public function obtenerDatosIngreso($conx, $pid) {

            $sql = "SELECT * FROM ingresoegreso where pid = ? ORDER BY CONCAT(fecha, ' ', hora) DESC";

            $consulta = $conx->prepare($sql);

            $consulta->bind_param("i", $pid);

            $consulta->execute();

            $datosIngreso = $consulta->get_result();

            return $datosIngreso;

        }



        public function obtenerDiagnosticoIngreso($conx, $idIngreso) {

            $sql = "SELECT diagnostico, cirugiaprogramada, tipodecirugia FROM ingresoegreso WHERE id = ?";

            $consulta = $conx->prepare($sql);

            $consulta->bind_param("i", $idIngreso);

            $consulta->execute();

            $datosDiagnosticoIngreso = $consulta->get_result();



            if($datosDiagnosticoIngreso->num_rows > 0) {

                $row = $datosDiagnosticoIngreso->fetch_assoc();

                return $row;

            } else {

                return array("error" => "Diagnostico no encontrado para el ID proporcionado");

            }

        }



        public function agregarInterconsulta($conx, $pid, $fecha, $hora, $usuario, $evolucion, $pa, $pulso, $fr, $temp, $estatura, $peso, $complementoFisico, $diagnostico, $otros_diagnosticos, $plan, $cirugiaProgramada, $tipoCirugia, $proximaCita, $observacionesADM, $tipoControl, $idIngreso) {

            $sql = "INSERT INTO cirugia (pid, fecha, hora, usuario, evolucion, pa, pulso, fr, t, 
            estatura, pesoahorita, plan, cirugia_programada, tipo_cirugia, proximacita, observaciones, 
            complementoexamenfisico, diagnostico, otros_diagnosticos, tipo_control, id_primeraciru) VALUES 
            ('$pid', '$fecha', '$hora', '$usuario', '$evolucion', '$pa', '$pulso', '$fr', '$temp', '$estatura', 
            '$peso', '$plan', '$cirugiaProgramada', '$tipoCirugia', '$proximaCita', '$observacionesADM', '$complementoFisico', 
            '$diagnostico', '$otros_diagnosticos', '$tipoControl', '$idIngreso')";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }
        public function agregarEvolucion($conx, $pid, $fecha, $hora, $usuario, $evolucion, $pa, $pulso, $fr, $temp, $estatura, $peso, $complementoFisico, $diagnostico, $otros_diagnosticos, $plan, $cirugiaProgramada, $tipoCirugia, $proximaCita, $observacionesADM, $tipoControl, $idIngreso) {

            $sql = "INSERT INTO cirugia (pid, fecha, hora, usuario, evolucion, pa, pulso, fr, t, 
            estatura, pesoahorita, plan, cirugia_programada, tipo_cirugia, proximacita, observaciones, 
            complementoexamenfisico, diagnostico, otros_diagnosticos, tipo_control, id_primeraciru) VALUES 
            ('$pid', '$fecha', '$hora', '$usuario', '$evolucion', '$pa', '$pulso', '$fr', '$temp', '$estatura', 
            '$peso', '$plan', '$cirugiaProgramada', '$tipoCirugia', '$proximaCita', '$observacionesADM', '$complementoFisico', 
            '$diagnostico', '$otros_diagnosticos', '$tipoControl', '$idIngreso')";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }



        public function obtenerDatosIngresoxID($conx, $idIngreso) {

            $sql = "SELECT * FROM ingresoegreso WHERE id = ?";

            $consulta = $conx->prepare($sql);

            $consulta->bind_param("i", $idIngreso);

            $consulta->execute();

            $datosHojaIngreso = $consulta->get_result();

            return $datosHojaIngreso;

        }



        public function modificarInterconsulta($conx, $fecha, $hora, $usuario, $evolucion, $pa, $pulso, $fr, $temp, $estatura, $peso, $complementoFisico, $diagnostico, $otros_diagnosticos, $plan, $cirugiaProgramada, $tipoCirugia, $proximaCita, $observacionesADM, $idIngreso, $idControl) {

            $sql = "UPDATE cirugia SET fecha = '$fecha', hora = '$hora', usuario = '$usuario', evolucion = '$evolucion', pa = '$pa', pulso = '$pulso', fr = '$fr', t = '$temp', estatura = '$estatura', pesoahorita = '$peso', plan = '$plan', cirugia_programada = '$cirugiaProgramada', tipo_cirugia = '$tipoCirugia', proximacita = '$proximaCita', observaciones = '$observacionesADM', complementoexamenfisico = '$complementoFisico', diagnostico = '$diagnostico', otros_diagnosticos = '$otros_diagnosticos', id_primeraciru = '$idIngreso' WHERE id = '$idControl'";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }
        public function modificarEvolucion($conx, $fecha, $hora, $usuario, $evolucion, $pa, $pulso, $fr, $temp, $estatura, $peso, $complementoFisico, $diagnostico, $otros_diagnosticos, $plan, $cirugiaProgramada, $tipoCirugia, $proximaCita, $observacionesADM, $idIngreso, $idControl) {

            $sql = "UPDATE cirugia SET fecha = '$fecha', hora = '$hora', usuario = '$usuario', evolucion = '$evolucion', pa = '$pa', pulso = '$pulso', fr = '$fr', t = '$temp', estatura = '$estatura', pesoahorita = '$peso', plan = '$plan', cirugia_programada = '$cirugiaProgramada', tipo_cirugia = '$tipoCirugia', proximacita = '$proximaCita', observaciones = '$observacionesADM', complementoexamenfisico = '$complementoFisico', diagnostico = '$diagnostico', otros_diagnosticos = '$otros_diagnosticos', id_primeraciru = '$idIngreso' WHERE id = '$idControl'";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }
        
        public function ingresoegreso($conx, $pid){
            $sql = "SELECT id, alta FROM ingresoegreso WHERE pid = ? ORDER BY id DESC LIMIT 1";
            $stmt = $conx->prepare($sql);
            $stmt->bind_param('s', $pid);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $alta = null;
            if($resultado->num_rows>0){
                $fila = $resultado->fetch_assoc();
                $alta = $fila['alta'];
            }
            return $alta;
        }

    }

?>