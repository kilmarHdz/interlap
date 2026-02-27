<?php
class Citas
{
    public function ObtenerPacienteID($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPaciente = $consulta->get_result();
        return $datosPaciente;
    }

    public function ObtenerCantPacienteID($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        $cantidadRegistros = $datosPacientes->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerMedicoID($conx, $login)
    {
        $query = "SELECT * FROM medicos WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosMedico = $consulta->get_result();
        return $datosMedico;
    }

    public function ObtenerCitas($conx, $pid)
    {
        $query = "SELECT * FROM events WHERE pid = ? AND tipo = 'Cita' ORDER BY start_date DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosCitas = $consulta->get_result();
        return $datosCitas;
    }

    public function ObtenerCantCitas($conx, $pid)
    {
        $query = "SELECT * FROM events WHERE pid = ? AND tipo = 'Cita' ORDER BY start_date DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosCitas = $consulta->get_result();
        $cantidadRegistros = $datosCitas->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerCirugias($conx, $pid)
    {
        $query = "SELECT * FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        return $datosCirugias;
    }

    public function ObtenerCantCirugias($conx, $pid)
    {
        $query = "SELECT * FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $cantidadRegistros = $datosCirugias->num_rows;
        return $cantidadRegistros;
    }

    public function IngresarCita($conx, $nombre, $timestampdesde, $timestamphasta, $duracion_cita, $event_name, $pid, $fecha, $medico_user, $modo, $motivo)
    {
        $sql = "INSERT INTO events (event_name,start_date,end_date,duracion_cita,details,pid,realizada,fecha,medico,tipo,modo,motivo) VALUES ('$nombre','$timestampdesde','$timestamphasta','$duracion_cita','$event_name','$pid','n','$fecha','$medico_user','Cita','$modo','$motivo')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerUltimaCitaAgregada($conx)
    {
        $query = "SELECT * FROM events WHERE event_id = (SELECT MAX(event_id) FROM events) AND tipo = 'Cita'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCita = $consulta->get_result();
        return $datosCita;
    }

    public function IngresarHonorarioCita1($conx, $pid, $fecha, $medico_id, $nombre_medico, $especialidad, $telefono, $nombre_paciente, $monto, $user, $seguro_medico, $paciente1, $aseguradora2, $cita_id, $cod_servicio)
    {
        $sql = "INSERT INTO honoreales (pid,cuenta_id,fecha,medicoid,nombre_doctor,especialidad,tipodoctor,telefono,nombre,procedimiento,monto,saldo,formapago,tipodoc,serie_doc,numero_doc,entrega,recibe,estado_entregado,entregado_por,fecha_entrega,agregado_por,seguro_medico,porcentaje_paciente,porcentaje_aseguradora,status_remember_email,id_cita, cod_servicio) VALUES ('$pid','','$fecha','$medico_id','$nombre_medico','$especialidad','1','$telefono','$nombre_paciente','Cita','$monto','$monto','0','0','','','0','1','0','1','0000-00-00','$user','$seguro_medico','$paciente1','$aseguradora2','0','$cita_id','$cod_servicio')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function IngresarHonorarioCita2($conx, $pid, $fecha, $medico_id, $nombre_medico, $especialidad, $telefono, $nombre_paciente, $monto, $user, $seguro_medico, $aseguradora2, $nom_aseguradora, $id_aseguradora, $cita_id, $cod_servicio)
    {
        $sql = "INSERT INTO honoreales (pid, cuenta_id, fecha, medicoid, nombre_doctor, especialidad, tipodoctor, telefono, nombre, procedimiento, monto, saldo, formapago, tipodoc, serie_doc, numero_doc, entrega, recibe, estado_entregado, entregado_por, fecha_entrega, agregado_por, seguro_medico, porcentaje_aseguradora,aseguradora, id_aseguradora, status_remember_email,id_cita,cod_servicio) VALUES ('$pid','','$fecha','$medico_id','$nombre_medico','$especialidad','1','$telefono','$nombre_paciente','Cita','$monto','$monto','Seguro Medico','0','','','0','1','1','1','0000-00-00','$user','$seguro_medico','$aseguradora2','$nom_aseguradora', '$id_aseguradora','0','$cita_id','$cod_servicio')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function IngresarHonorarioCita3($conx, $pid, $fecha, $medico_id, $nombre_medico, $especialidad, $telefono, $nombre_paciente, $monto, $user, $paciente1, $cita_id, $cod_servicio)
    {
        $sql = "INSERT INTO honoreales (pid, cuenta_id, fecha, medicoid, nombre_doctor, especialidad, tipodoctor, telefono, nombre, procedimiento, monto, saldo, formapago, tipodoc, serie_doc, numero_doc, entrega, recibe, estado_entregado, entregado_por, fecha_entrega, agregado_por, seguro_medico, porcentaje_paciente, status_remember_email,id_cita,cod_servicio) VALUES ('$pid','','$fecha','$medico_id','$nombre_medico','$especialidad','1','$telefono','$nombre_paciente','Cita','$monto','$monto','0','0','','','0','1','0','1','0000-00-00','$user','No','$paciente1','0','$cita_id','$cod_servicio')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function EliminarCita($conx, $id)
    {
        $query = "DELETE FROM events where event_id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosCita = $consulta->get_result();
        return $datosCita;
    }

    public function EliminarCitaHonorario($conx, $id)
    {
        $query = "DELETE FROM honoreales WHERE id_cita = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosCitaHonorario = $consulta->get_result();
        return $datosCitaHonorario;
    }

    public function ObtenerCitaID($conx, $id)
    {
        $query = "SELECT * FROM events WHERE event_id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosCita = $consulta->get_result();
        return $datosCita;
    }

    public function ObtenerMedicoLogin($conx, $user)
    {
        $query = "SELECT nombre FROM medicos WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $user);
        $consulta->execute();
        $datosMedico = $consulta->get_result();
        return $datosMedico;
    }

    public function ModificarCita($conx, $timestampdesde, $timestamphasta, $duracion_cita, $event_name, $fecha, $medico_user, $modo, $motivo, $event_id)
    {
        $sql = "UPDATE events SET start_date = '$timestampdesde', end_date = '$timestamphasta', duracion_cita = '$duracion_cita', details = '$event_name', fecha = '$fecha', medico = '$medico_user', modo = '$modo', motivo = '$motivo' WHERE event_id = '$event_id'";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ModificarHonorarioCita($conx, $fechacita, $medico_id, $medico_nombre, $especialidad, $telefono, $event_id)
    {
        $sql = "UPDATE honoreales SET fecha = '$fechacita', medicoid = '$medico_id', nombre_doctor = '$medico_nombre', especialidad = '$especialidad', telefono = '$telefono' WHERE id_cita = '$event_id'";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerHonorarioCitaID($conx, $id_evento)
    {
        $query = "SELECT * FROM honoreales WHERE id_cita = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id_evento);
        $consulta->execute();
        $datosHonoCita = $consulta->get_result();
        return $datosHonoCita;
    }

    public function ObtenerCantHonorarioCitaID($conx, $id_evento)
    {
        $query = "SELECT * FROM honoreales WHERE id_cita = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id_evento);
        $consulta->execute();
        $datosHonoCita = $consulta->get_result();
        $cantidadRegistros = $datosHonoCita->num_rows;
        return $cantidadRegistros;
    }

    public function ModificarHonorarioCitaID($conx, $monto, $idhonorario)
    {
        $sql = "UPDATE honoreales SET monto = '$monto', saldo = '$monto' WHERE id ='$idhonorario'";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerHonorarioCitaID2($conx, $id)
    {
        $query = "SELECT * FROM honoreales WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosHonoCita = $consulta->get_result();
        return $datosHonoCita;
    }

    public function ModificarEstadoCita($conx, $event_id)
    {
        $sql = "UPDATE events SET realizada = 's' WHERE event_id = '$event_id'";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerAseguradoras($conx)
    {
        $query = "SELECT * FROM aseguradoras";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosAseguradoras = $consulta->get_result();
        return $datosAseguradoras;
    }

    public function ObtenerAseguradoraID($conx, $id)
    {
        $query = "SELECT * FROM aseguradoras WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosAseguradora = $consulta->get_result();
        return $datosAseguradora;
    }

    public function ObtenerCitas2($conx, $pid)
    {
        $query = "SELECT * FROM events WHERE pid = ? AND tipo = 'Cita' ORDER BY start_date DESC LIMIT 1";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosCitas = $consulta->get_result();
        return $datosCitas;
    }
}
