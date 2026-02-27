<?php

class Ingreso_Egreso
{

    public function ObtenerIngresosEgresos($conx, $pid)
    {

        $sql = "SELECT * FROM ingresoegreso WHERE pid = ? ORDER BY fecha desc";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("i", $pid);

        $consulta->execute();

        $datosIngresosEgresos = $consulta->get_result();

        return $datosIngresosEgresos;
    }



    public function CantidadIngresosEgresos($conx, $pid)
    {

        $sql = "SELECT * FROM ingresoegreso WHERE pid = ? ORDER BY fecha desc";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("i", $pid);

        $consulta->execute();

        $datosIngresosEgresos = $consulta->get_result();

        return $datosIngresosEgresos->num_rows;
    }



    public function ExistenciaPacientes($conx, $pid)
    {

        $sql = "SELECT nombre1,nombre2,apellido1,apellido2 FROM pacientes WHERE pid = ?";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("i", $pid);

        $consulta->execute();

        $datosExistenciaPacientes = $consulta->get_result();

        return $datosExistenciaPacientes;
    }



    public function CantidadExistencias($conx, $pid)
    {

        $sql = "SELECT nombre1,nombre2,apellido1,apellido2 FROM pacientes WHERE pid = ?";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("i", $pid);

        $consulta->execute();

        $datosCantidadExistencia = $consulta->get_result();

        return $datosCantidadExistencia->num_rows;
    }



    //Obtener medico a cargo

    public function ObtenerNomMedico($conx, $medico)
    {

        $sql = "SELECT concat(nombre, ' ', apellido) FROM usuarios WHERE login = ?";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("s", $medico);

        $consulta->execute();

        $datosNomMedico = $consulta->get_result();

        return $datosNomMedico;
    }



    //Obtener medico egreso

    public function ObtenerMedicoEgreso($conx, $medicoegreso)
    {

        $sql = "SELECT concat(nombre, ' ', apellido) FROM usuarios WHERE login = ?";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("s", $medicoegreso);

        $consulta->execute();

        $datosNomMedico = $consulta->get_result();

        return $datosNomMedico;
    }



    //Obtener anestesiologo

    public function ObtenerAnestesiologo($conx, $anestesiologo)
    {

        $sql = "SELECT concat(nombre, ' ', apellido) FROM usuarios WHERE login = ?";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("s", $anestesiologo);

        $consulta->execute();

        $datosAnestesiologo = $consulta->get_result();

        return $datosAnestesiologo;
    }
    public function ObtenerAnestesiologo2($conx, $anestesiologo)
    {

        $sql = "SELECT nombre FROM medicos WHERE login = ?";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("s", $anestesiologo);

        $consulta->execute();

        $datosAnestesiologo = $consulta->get_result();

        return $datosAnestesiologo;
    }



    //Obtener enfermera responsable

    public function ObtenerEnfermera($conx, $enfermeraEgreso)
    {

        $sql = "SELECT concat(nombre, ' ', apellido) FROM usuarios WHERE login = ?";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("s", $enfermeraEgreso);

        $consulta->execute();

        $datosEnfermera = $consulta->get_result();

        return $datosEnfermera;
    }



    //Obtener cantidad de honorarios médicos

    public function CantidadHonorarios($conx, $idHoja)
    {

        $sql = "SELECT id FROM hono_medicos_ingresoegreso WHERE hojaid = ?";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("i", $idHoja);

        $consulta->execute();

        $datosCantidadHonorarios = $consulta->get_result();

        return $datosCantidadHonorarios->num_rows;
    }



    public function ObtenerHabitacionesDisponibles($conx)
    {

        $query = "SELECT * FROM habitaciones WHERE estado = 'Disponible'";

        $consulta = $conx->prepare($query);

        $consulta->execute();

        $datosHabitaciones = $consulta->get_result();

        return $datosHabitaciones;
    }



    public function ObtenerAseguradoras($conx)
    {

        $query = "SELECT * FROM aseguradoras";

        $consulta = $conx->prepare($query);

        $consulta->execute();

        $datosAseguradoras = $consulta->get_result();

        return $datosAseguradoras;
    }



    public function IngresarIngresoPaciente($conx, $pid, $fecha_ingreso, $hora_ingreso, $estafechahasta, $habitacion, $familiar, $medico_user, $medico_name, $tipodeservicio, $tieneseguro, $seguro, $poliza, $diagnostico, $cirugiaprogramada, $cirugia_programada, $anestesiologo_user, $anestesiologo, $user)
    {

        $sql = "INSERT INTO ingresoegreso (pid, familiar, medico, medico_nombre, tipodeservicio, tieneseguro,seguro, poliza, diagnostico, cirugiaprogramada, 
            tipodecirugia, anestesiologo, anestesiologo_nombre, fecha, hora, fechaegreso, habitacion, usuario) 
            VALUES ('$pid','$familiar','$medico_user','$medico_name','$tipodeservicio','$tieneseguro','$seguro','$poliza',
            '$diagnostico','$cirugiaprogramada','$cirugia_programada','$anestesiologo_user','$anestesiologo',
            '$fecha_ingreso','$hora_ingreso','$estafechahasta','$habitacion','$user')";

        $consulta = mysqli_query($conx, $sql);

        return $consulta;
    }



    public function ObtenerNombreAseguradora($conx, $id)
    {

        $query = "SELECT * FROM aseguradoras WHERE id = ?";

        $consulta = $conx->prepare($query);

        $consulta->bind_param("i", $id);

        $consulta->execute();

        $datosAseguradora = $consulta->get_result();

        return $datosAseguradora;
    }



    public function ObtenerNombreHabitacion($conx, $id)
    {

        $query = "SELECT * FROM habitaciones WHERE id = ?";

        $consulta = $conx->prepare($query);

        $consulta->bind_param("i", $id);

        $consulta->execute();

        $datosHabitacion = $consulta->get_result();

        return $datosHabitacion;
    }



    public function CambiarEstadoHabitacion($conx, $id)
    {

        $sql = "UPDATE habitaciones SET estado = 'Ocupado' WHERE id = '$id'";

        $consulta = mysqli_query($conx, $sql);

        return $consulta;
    }



    public function CambiarEstadoHabitacion2($conx, $id)
    {

        $sql = "UPDATE habitaciones SET estado = 'Disponible' WHERE id = '$id'";

        $consulta = mysqli_query($conx, $sql);

        return $consulta;
    }



    public function ObtenerHojaIngresoEgreso($conx, $id)
    {

        $query = "SELECT * FROM ingresoegreso WHERE id = ?";

        $consulta = $conx->prepare($query);

        $consulta->bind_param("i", $id);

        $consulta->execute();

        $datosHoja = $consulta->get_result();

        return $datosHoja;
    }



    public function ObtenerCantHojaIngresoEgreso($conx, $pid)
    {

        $sql = "SELECT * FROM ingresoegreso WHERE id = ?";

        $consulta = $conx->prepare($sql);

        $consulta->bind_param("i", $pid);

        $consulta->execute();

        $datosHoja = $consulta->get_result();

        return $datosHoja->num_rows;
    }



    public function ObtenerDatosPacienteID($conx, $id)
    {

        $query = "SELECT * FROM pacientes WHERE pid = ?";

        $consulta = $conx->prepare($query);

        $consulta->bind_param("i", $id);

        $consulta->execute();

        $datosPte = $consulta->get_result();

        return $datosPte;
    }



    public function ObtenerHabitacionesAll($conx)
    {

        $query = "SELECT * FROM habitaciones WHERE estado = 'Disponible'";

        $consulta = $conx->prepare($query);

        $consulta->execute();

        $datosHabitaciones = $consulta->get_result();

        return $datosHabitaciones;
    }



    public function ObtenerHabitacion($conx, $id)
    {

        $query = "SELECT * FROM habitaciones WHERE id = ?";

        $consulta = $conx->prepare($query);

        $consulta->bind_param("i", $id);

        $consulta->execute();

        $datosHabitaciones = $consulta->get_result();

        return $datosHabitaciones;
    }



    public function ModificarIngresoEgresoPaciente($conx, $pid, $fecha_ingreso, $hora_ingreso, $habitacion, $familiar, $medico_user, $medico_name, $tipodeservicio, $seguro, $poliza, $diagnostico, $cirugiaprogramada, $cirugia_programada, $anestesiologo_user, $anestesiologo, $fecha_egreso, $hora_egreso, $diagnostico_egreso, $codigo_egreso, $tuvocirugia, $cirugia_egreso, $condicionegreso, $observacionesegreso, $medico_egreso_name, $medico_egreso_user, $enfermeria_name, $enfermeria_user, $tieneseguro, $id)
    {
        if ($tieneseguro == 'n') {
            $seguro = '';
            $poliza = '';
        }
        $sql = "UPDATE ingresoegreso SET pid = '$pid', familiar = '$familiar', medico = '$medico_user', medico_nombre = '$medico_name', tipodeservicio = '$tipodeservicio', seguro = '$seguro', poliza = '$poliza', diagnostico = '$diagnostico', cirugiaprogramada = '$cirugiaprogramada', tipodecirugia = '$cirugia_programada', anestesiologo = '$anestesiologo_user', anestesiologo_nombre = '$anestesiologo', fecha = '$fecha_ingreso', hora = '$hora_ingreso', habitacion = '$habitacion', fechaegreso = '$fecha_egreso', horaegreso = '$hora_egreso', diagnosticoegreso = '$diagnostico_egreso', codigoegreso = '$codigo_egreso', tuvocirugia = '$tuvocirugia', cirugiaegreso = '$cirugia_egreso', condicionegreso = '$condicionegreso', observacionesegreso = '$observacionesegreso', medicoegreso = '$medico_egreso_user', medicoegreso_nombre = '$medico_egreso_name', enfermeraegreso = '$enfermeria_user' , enfermeraegreso_nombre = '$enfermeria_name', tieneseguro = '$tieneseguro' WHERE id = '$id'";

        $consulta = mysqli_query($conx, $sql);

        return $consulta;
    }



    public function EliminarIngresoEgreso($conx, $id)
    {

        $query = "DELETE FROM ingresoegreso WHERE id = ?";

        $consulta = $conx->prepare($query);

        $consulta->bind_param("i", $id);

        $consulta->execute();

        $datosIngresoEgreso = $consulta->get_result();

        return $datosIngresoEgreso;
    }



    public function EliminarHonorarioMedico($conx, $id)
    {

        $query = "DELETE FROM medicosyhonorarios WHERE hojaid = ?";

        $consulta = $conx->prepare($query);

        $consulta->bind_param("i", $id);

        $consulta->execute();

        $datosHonorarioMedico = $consulta->get_result();

        return $datosHonorarioMedico;
    }



    public function DarAltaPaciente($conx, $id)
    {

        $sql = "UPDATE ingresoegreso SET alta = 's' WHERE id = '$id'";

        $consulta = mysqli_query($conx, $sql);

        return $consulta;
    }



    public function agregarGrupoSignos($conx, $pid, $tipoCirugia, $habitacion, $fechaCirugia, $fecha, $hora, $usuario)
    {

        $sql = "INSERT INTO signosindex (pid, tipodecirugia, habitacion, fechacirugia, fecha, hora, usuario) VALUES ('$pid', '$tipoCirugia', '$habitacion', '$fechaCirugia', '$fecha', '$hora', '$usuario')";

        $consulta = mysqli_query($conx, $sql);

        return $consulta;
    }



    public function ObtenerPesoAltura($conx, $pid)
    {

        $query = "SELECT * FROM peso_altura WHERE pid = ? ORDER BY fecha DESC, id DESC LIMIT 1";

        $consulta = $conx->prepare($query);

        $consulta->bind_param("i", $pid);

        $consulta->execute();

        $datosPesoAltura = $consulta->get_result();

        return $datosPesoAltura;
    }



    public function ObtenerCantPesoAltura($conx, $pid)
    {

        $query = "SELECT * FROM peso_altura WHERE pid = ? ORDER BY fecha DESC, id DESC LIMIT 1";

        $consulta = $conx->prepare($query);

        $consulta->bind_param("i", $pid);

        $consulta->execute();

        $datosPesoAltura = $consulta->get_result();

        $cantidadRegistros = $datosPesoAltura->num_rows;

        return $cantidadRegistros;
    }
    public function obtenerHabitacionTipo($conx, $tiposervicio)
    {
        $sql = "SELECT * FROM habitaciones WHERE tipo = ? AND estado = 'Disponible'";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("s", $tiposervicio);
        $stmt->execute();
        $result = $stmt->get_result();
        $resultados = [];
        if ($result->num_rows > 0) {
            while ($fila = $result->fetch_assoc()) {
                $resultados[] = $fila;
            }
        }
        return $resultados;
    }
    public function habitacionesOcupadas($conx, $fechaegreso, $fechaingreso, $tiposervicio)
    {
        $sql = "SELECT * FROM ingresoegreso WHERE fecha < ? AND fechaegreso > ? AND tipodeservicio = ? AND alta = 'n'";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("sss", $fechaegreso, $fechaingreso, $tiposervicio);
        $stmt->execute();
        $result = $stmt->get_result();
        $resultados = [];
        if ($result->num_rows > 0) {
            while ($fila = $result->fetch_assoc()) {
                $resultados[] = $fila;
            }
        }
        return $resultados;
    }
    public function habitacionesReservadas($conx, $fechaegreso, $fechaingreso, $tiposervicio)
    {
        $sql = "SELECT * FROM reservacion_habitaciones WHERE fecha_desde < ? AND fecha_hasta > ? AND tipo_servicio = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("sss", $fechaegreso, $fechaingreso, $tiposervicio);
        $stmt->execute();
        $result = $stmt->get_result();
        $resultados = [];
        if ($result->num_rows > 0) {
            while ($fila = $result->fetch_assoc()) {
                $resultados[] = $fila;
            }
        }
        return $resultados;
    }
    public function ocupadasIngresoEgreso($conx, $id, $servicio, $hasta, $desde)
    {
        $sql = "SELECT COUNT(*) AS ocupadas FROM ingresoegreso WHERE id != ? AND tipodeservicio = ? AND alta = 'n' AND fecha < ? AND fechaegreso > ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("isss", $id, $servicio, $hasta, $desde);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['ocupadas'];
    }
    public function ocupadasReservaciones($conx, $servicio, $hasta, $desde)
    {
        $sql = "SELECT COUNT(*) AS ocupadas FROM reservacion_habitaciones WHERE tipo_servicio = ? AND fecha_desde < ? AND fecha_hasta > ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("sss", $servicio, $hasta, $desde);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['ocupadas'];
    }
}
