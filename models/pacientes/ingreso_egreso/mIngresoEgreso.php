<?php
    class IngresoEgreso {
        public function ExistenciaPacientes($conx, $pid) {
            $sql = "SELECT nombre1,nombre2,apellido1,apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosExistenciaPacientes = $consulta->get_result();
            return $datosExistenciaPacientes;
        }

        public function CantidadExistencias($conx, $pid) {
            $sql = "SELECT nombre1,nombre2,apellido1,apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosCantidadExistencia = $consulta->get_result();
            return $datosCantidadExistencia->num_rows;
        }

        public function ObtenerIngresosEgresos($conx, $pid) {
            $sql = "SELECT * FROM ingresoegreso WHERE pid = ? ORDER BY fecha desc";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosIngresosEgresos = $consulta->get_result();
            return $datosIngresosEgresos;
        }

        public function CantidadIngresosEgresos($conx, $pid) {
            $sql = "SELECT * FROM ingresoegreso WHERE pid = ? ORDER BY fecha desc";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosIngresosEgresos = $consulta->get_result();
            return $datosIngresosEgresos->num_rows;
        }

        //Obtener medico a cargo
        public function ObtenerNomMedico($conx, $medico) {
            $sql = "SELECT concat(nombre, ' ', apellido) FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("s", $medico);
            $consulta->execute();
            $datosNomMedico = $consulta->get_result();
            return $datosNomMedico;
        }

        //Obtener medico egreso
        public function ObtenerMedicoEgreso($conx, $medicoegreso) {
            $sql = "SELECT concat(nombre, ' ', apellido) FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("s", $medicoegreso);
            $consulta->execute();
            $datosNomMedico = $consulta->get_result();
            return $datosNomMedico;
        }

        //Obtener anestesiologo
        public function ObtenerAnestesiologo($conx, $anestesiologo) {
            $sql = "SELECT concat(nombre, ' ', apellido) FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("s", $anestesiologo);
            $consulta->execute();
            $datosAnestesiologo = $consulta->get_result();
            return $datosAnestesiologo;
        }

        //Obtener enfermera responsable
        public function ObtenerEnfermera($conx, $enfermeraEgreso) {
            $sql = "SELECT concat(nombre, ' ', apellido) FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("s", $enfermeraEgreso);
            $consulta->execute();
            $datosEnfermera = $consulta->get_result();
            return $datosEnfermera;
        }

        //Obtener cantidad de honorarios médicos
        public function CantidadHonorarios($conx, $idHoja) {
            $sql = "SELECT id FROM medicosyhonorarios WHERE hojaid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idHoja);
            $consulta->execute();
            $datosCantidadHonorarios = $consulta->get_result();
            return $datosCantidadHonorarios->num_rows;
        }

        //Obtener datos de habitacion por ID
        public function obtenerHabitacionXId($conx, $idHabitacion) {
            $sql = "SELECT * FROM habitaciones WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $idHabitacion);
            $consulta->execute();
            $datosHabitacion = $consulta->get_result();
            return $datosHabitacion;
        }

        //---------------------- Funciones en agregar hoja de ingreso -------------------------
        public function ObtenerHabitacionDispo($conx, $numeroHabitacion) {
            $sql = "SELECT id FROM ingresoegreso WHERE habitacion = ? AND alta = 'n'";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $numeroHabitacion);
            $consulta->execute();
            $datosHabitacion = $consulta->get_result();
            return $datosHabitacion;
        }

        public function obtenerHabitacionesDispo($conx) {
            $sql = "SELECT * FROM habitaciones WHERE estado = 'Disponible'";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datoshabitaciones = $consulta->get_result();
            return $datoshabitaciones;
        }

        //Autocompletar de formulario de ingreso-egreso
        public function medicoAcargoAutocompletar($conx, $term) {
            $sql = "SELECT nombre, login FROM medicos WHERE login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' AND cat != 'Enfermera' AND nombre LIKE '%{$term}%' LIMIT 20";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosMedico = $consulta->get_result();
            return $datosMedico;
        }

        public function medicoEgresoAutocompletar($conx, $term) {
            $sql = "SELECT nombre, login FROM medicos WHERE login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' AND cat != 'Enfermera' AND nombre LIKE '%{$term}%' LIMIT 20";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosMedico = $consulta->get_result();
            return $datosMedico;
        }

        public function tipoCirugiaAutocompletar($conx, $term) {
            $sql = "SELECT nombre FROM listadocirugias WHERE nombre LIKE '%{$term}%' LIMIT 20";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function anestesiologoAutocompletar($conx, $term) {
            $sql = "SELECT nombre, login FROM medicos WHERE login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' AND cat = 'Anestesista' AND nombre LIKE '%{$term}%' LIMIT 20";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosAnestesiologo = $consulta->get_result();
            return $datosAnestesiologo;
        }

        public function enfermeraEgresoAutocompletar($conx, $term) {
            $sql = "SELECT nombre, login FROM medicos WHERE login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' AND cat != 'Anestesista' AND cat = 'Enfermera' AND nombre LIKE '%{$term}%' LIMIT 20";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosEnfermera = $consulta->get_result();
            return $datosEnfermera;
        }

        public function ObtenerMedicos($conx) {
            $sql = "SELECT login FROM medicos WHERE login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' AND cat != 'Enfermera' ORDER BY login ASC";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosMedicos = $consulta->get_result();
            return $datosMedicos;
        }

        public function ObtenerNomCirugias($conx) {
            $sql = "SELECT nombre FROM listadocirugias ORDER BY nombre ASC";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosNomCirugias = $consulta->get_result();
            return $datosNomCirugias;
        }

        public function ObtenerUltimaCirugia($conx, $pid) {
            $sql = "SELECT tipodecirugia FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC LIMIT 1";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosUltimaCirugia = $consulta->get_result();
            return $datosUltimaCirugia;
        }

        public function ObtenerMedicos2($conx) {
            $sql = "SELECT login FROM medicos WHERE login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' AND cat != 'Anestesista' AND cat != 'Enfermera' ORDER BY login ASC";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosMedicos2 = $consulta->get_result();
            return $datosMedicos2;
        }

        public function ObtenerUltimoAnestesiologo($conx, $pid) {
            $sql = "SELECT anestesiologo FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC LIMIT 1";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosUltimoAnestesiologo = $consulta->get_result();
            return $datosUltimoAnestesiologo;
        }

        public function ObtenerEnfermeras($conx) {
            $sql = "SELECT login FROM medicos WHERE login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' AND cat != 'Anestesista' AND cat = 'Enfermera' ORDER BY login ASC";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosMedicosEnfermera = $consulta->get_result();
            return $datosMedicosEnfermera;
        }

        public function obtenerAnestesiologoSelect($conx) {
            $sql = "SELECT login FROM medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' AND cat = 'Anestesista' AND cat !='Enfermera' ORDER BY login ASC";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosAnestesiologo = $consulta->get_result();
            return $datosAnestesiologo;
        }

        public function AgregarHojaIngresoEgreso($conx, $pid, $familiar, $medico, $tipodeservicio, $seguro, $poliza, $diagnostico, $cirugiaprogramada, $tipodecirugia, $anestesiologo, $fecha, $hora, $fechaegreso, $horaegreso, $diagnosticoegreso, $codigoegreso, $tuvocirugia, $cirugiaegreso, $condicionegreso, $observacionesegreso, $medicoegreso, $enfermeraegreso, $usuario, $habitacion) {
            $sql = "INSERT INTO ingresoegreso (pid,familiar,medico,tipodeservicio,seguro,poliza,diagnostico,cirugiaprogramada,tipodecirugia,anestesiologo,fecha,hora,fechaegreso,horaegreso,diagnosticoegreso,codigoegreso,tuvocirugia,cirugiaegreso,condicionegreso,observacionesegreso,medicoegreso,enfermeraegreso,usuario,habitacion) VALUES ('$pid','$familiar','$medico','$tipodeservicio','$seguro','$poliza','$diagnostico','$cirugiaprogramada','$tipodecirugia','$anestesiologo','$fecha','$hora','$fechaegreso','$horaegreso','$diagnosticoegreso','$codigoegreso','$tuvocirugia','$cirugiaegreso','$condicionegreso','$observacionesegreso','$medicoegreso','$enfermeraegreso','$usuario','$habitacion')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function actualizarEstadoHabitaciones($conx, $estado, $idHabitacion) {
            $sql = "UPDATE habitaciones SET estado = '$estado' WHERE id = '$idHabitacion'";
            $consulta  = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function darAltaHojaIngreso($conx, $idHoja, $alta) {
            $sql = "UPDATE ingresoegreso SET alta = '$alta' WHERE id = '$idHoja'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        //---------------------- Funciones en modificar hoja de ingreso -------------------------
        public function obtenerHojaIngresoPaciente($conx, $id) {
            $sql = "SELECT * FROM ingresoegreso WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosHojaIngreso = $consulta->get_result();
            return $datosHojaIngreso;
        }

        public function obtenerFilasHojaIngresoPaciente($conx, $id) {
            $sql = "SELECT * FROM ingresoegreso WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosHojaIngreso = $consulta->get_result();
            return $datosHojaIngreso->num_rows;
        }

        public function obtenerInfoPaciente($conx, $pid) {
            $sql = "SELECT nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }

        public function modificarHojaIngresoEgreso($conx, $fecha, $hora, $familiar, $medico, $tipodeservicio, $seguro, $poliza, $diagnostico, $cirugiaprogramada, $tipodecirugia, $anestesiologo, $fechaegreso, $horaegreso, $diagnosticoegreso, $codigoegreso, $tuvocirugia, $cirugiaegreso, $condicionegreso, $observacionesegreso, $medicoegreso, $enfermeraegreso, $habitacion, $id) {
            $sql = "UPDATE ingresoegreso SET fecha = '$fecha', hora = '$hora', familiar = '$familiar', medico = '$medico', tipodeservicio = '$tipodeservicio', seguro = '$seguro', poliza = '$poliza', diagnostico = '$diagnostico', cirugiaprogramada = '$cirugiaprogramada', tipodecirugia = '$tipodecirugia', anestesiologo = '$anestesiologo', fechaegreso = '$fechaegreso', horaegreso = '$horaegreso', diagnosticoegreso = '$diagnosticoegreso', codigoegreso = '$codigoegreso', tuvocirugia = '$tuvocirugia', cirugiaegreso = '$cirugiaegreso', condicionegreso = '$condicionegreso', observacionesegreso = '$observacionesegreso', medicoegreso = '$medicoegreso', enfermeraegreso = '$enfermeraegreso', habitacion = '$habitacion' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function obtenerPidIngresoEgreso($conx, $id) {
            $sql = "SELECT pid FROM ingresoegreso WHERE id = ?";
            $consulta = $conx->prepare($sql);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPid = $consulta->get_result();
            return $datosPid;
        }

        public function eliminarHojaIngresoEgreso($conx, $id) {
            $sql = "DELETE FROM ingresoegreso WHERE id = ?";
            $stmt = mysqli_prepare($conx, $sql);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        //Funcion para eliminar la hoja de honorarios medicos de la hoja de ingreso-egreso
        public function eliminarHojaEnHonorarios($conx, $idHoja) {
            $sql = "DELETE FROM medicosyhonorarios WHERE hojaid = ?";
            $stmt = mysqli_prepare($conx, $sql);
            mysqli_stmt_bind_param($stmt, "i", $idHoja);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }
        
        public function agregarGrupoSignos($conx, $pid, $tipoCirugia, $habitacion, $fechaCirugia, $fecha, $hora, $usuario) {
            $sql = "INSERT INTO signosindex (pid, tipodecirugia, habitacion, fechacirugia, fecha, hora, usuario) VALUES ('$pid', '$tipoCirugia', '$habitacion', '$fechaCirugia', '$fecha', '$hora', '$usuario')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }
    }
?>