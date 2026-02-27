<?php
    class Notas{
        public function ObtenerPacienteID($conx, $pid){
            $query = "SELECT nombre1, nombre2, apellido1, apellido2, fechanac FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPte = $consulta->get_result();
            return $datosPte;
        }

        public function ObtenerCantPacienteID($conx, $pid) {
            $query = "SELECT nombre1, nombre2, apellido1, apellido2, fechanac FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPte = $consulta->get_result();
            $cantidadRegistros = $datosPte->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerNotasPacienteID($conx, $pid){
            $query = "SELECT * FROM notasindex WHERE pid = ? ORDER BY fechacirugia DESC, id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosNotasPte = $consulta->get_result();
            return $datosNotasPte;
        }

        public function ObtenerCantNotasPacienteID($conx, $pid) {
            $query = "SELECT * FROM notasindex WHERE pid = ? ORDER BY fechacirugia DESC, id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosNotasPte = $consulta->get_result();
            $cantidadRegistros = $datosNotasPte->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerTipoCirugiaPacienteID($conx, $pid){
            $query = "SELECT tipodecirugia FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC, id DESC LIMIT 1";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosCirugiaPte = $consulta->get_result();
            return $datosCirugiaPte;
        }

        public function ObtenerCantTipoCirugiaPacienteID($conx, $pid) {
            $query = "SELECT tipodecirugia FROM cirugias WHERE pid = ? ORDER BY fechacirugia DESC, id DESC LIMIT 1";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosCirugiaPte = $consulta->get_result();
            $cantidadRegistros = $datosCirugiaPte->num_rows;
            return $cantidadRegistros;
        }

        public function AgregarGrupoNotas($conx, $tipodecirugia, $habitacion, $fechacirugia, $fecha, $hora, $usuario, $pid){
            $sql = "INSERT INTO notasindex (pid,tipodecirugia,habitacion,fechacirugia,fecha,hora,usuario) VALUES ('$pid','$tipodecirugia','$habitacion','$fechacirugia','$fecha','$hora','$usuario')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerUltimoGrupo($conx){
            $query = "SELECT MAX(id) FROM notasindex";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosGrupo = $consulta->get_result();
            return $datosGrupo;
        }

        public function ObtenerNotasID($conx, $id){
            $query = "SELECT * FROM notasindex WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosNotas = $consulta->get_result();
            return $datosNotas;
        }

        public function ObtenerCantNotasID($conx, $id) {
            $query = "SELECT * FROM notasindex WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosNotas = $consulta->get_result();
            $cantidadRegistros = $datosNotas->num_rows;
            return $cantidadRegistros;
        }

        public function ModificarGrupoNotas($conx, $tipodecirugia, $habitacion, $fechacirugia, $id){
            $sql = "UPDATE notasindex SET tipodecirugia = '$tipodecirugia', habitacion = '$habitacion', fechacirugia = '$fechacirugia' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerPIDNotas($conx, $id){
            $query = "SELECT pid FROM notasindex WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosNotas = $consulta->get_result();
            return $datosNotas;
        }

        public function EliminarNotas($conx, $id) {
            $query = "DELETE FROM notas WHERE procedimiento = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarGrupoNotas($conx, $id) {
            $query = "DELETE FROM notasindex WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function ObtenerNotasProce($conx, $proced){
            $query = "SELECT * FROM notas WHERE procedimiento = ? ORDER BY fecha_manual DESC, hora_manual DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $proced);
            $consulta->execute();
            $datosNotasProce = $consulta->get_result();
            return $datosNotasProce;
        }

        public function ObtenerCantNotasProce($conx, $proced) {
            $query = "SELECT * FROM notas WHERE procedimiento = ? ORDER BY fecha_manual DESC, hora_manual DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $proced);
            $consulta->execute();
            $datosNotasProce = $consulta->get_result();
            $cantidadRegistros = $datosNotasProce->num_rows;
            return $cantidadRegistros;
        }

        public function AgregarNotas($conx, $id, $fecha_auto, $hora_auto, $fecha_manual, $hora_manual, $contenido, $user){
            $sql = "INSERT INTO notas (procedimiento, fecha_auto, hora_auto, fecha_manual, hora_manual, contenido, usuario) VALUES ('$id', '$fecha_auto', '$hora_auto', '$fecha_manual', '$hora_manual', '$contenido', '$user')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerNotasProceID($conx, $proced, $notaid){
            $query = "SELECT * FROM notas WHERE procedimiento = ? and id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ii", $proced, $notaid);
            $consulta->execute();
            $datosNotasProce = $consulta->get_result();
            return $datosNotasProce;
        }

        public function ObtenerCantNotasProceID($conx, $proced, $notaid) {
            $query = "SELECT * FROM notas WHERE procedimiento = ? and id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ii", $proced, $notaid);
            $consulta->execute();
            $datosNotasProce = $consulta->get_result();
            $cantidadRegistros = $datosNotasProce->num_rows;
            return $cantidadRegistros;
        }

        public function ModificarNota($conx, $fecha, $hora, $contenido, $esteid){
            $sql = "UPDATE notas SET fecha_manual = '$fecha', hora_manual = '$hora', contenido = '$contenido' WHERE id = '$esteid'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerProcedimientoNotas($conx, $id){
            $query = "SELECT procedimiento FROM notas WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosNotas = $consulta->get_result();
            return $datosNotas;
        }

        public function EliminarNotaID($conx, $id) {
            $query = "DELETE FROM notas WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function medicosname($conx, $esteusuario){
            $query = "SELECT nombre FROM medicos WHERE login = ?";
            $stmt = $conx->prepare($query);
            $stmt->bind_param('s',$esteusuario);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $datos = null;

            if($resultado->num_rows>0){
                $fila = $resultado->fetch_assoc();
                $datos = $fila['nombre'];
            }

            return $datos;
        }
    }
?>