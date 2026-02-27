<?php
class Listado
{
    public function ObtenerPacientes($conx)
    {
        $query = "SELECT * FROM pacientes WHERE privado = '' AND id_medico = 0 ORDER BY pid DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        return $datosPacientes;
    }

    public function ObtenerCantPacientes($conx)
    {
        $query = "SELECT * FROM pacientes WHERE privado = '' AND id_medico = 0 ORDER BY pid DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        $cantidadRegistros = $datosPacientes->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerPacientesId($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid='$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        return $datosPacientes;
    }

    public function ObtenerAvatar($conx, $pid)
    {
        $query = "SELECT name FROM avatar WHERE pid='$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosAvatar = $consulta->get_result();
        $cantidadAvatar = $datosAvatar->num_rows;
        return $cantidadAvatar;
    }

    public function ObtenerCelularEmpresa($conx, $celularr)
    {
        $query = "SELECT empresa FROM celulares WHERE '$celularr' BETWEEN desde AND hasta";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCelular = $consulta->get_result();
        return $datosCelular;
    }

    public function ObtenerCategoriaMedicos($conx, $usuario)
    {
        $query = "SELECT cat FROM medicos WHERE login = '$usuario'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCategoria = $consulta->get_result();
        return $datosCategoria;
    }

    public function ObtenerCreditos($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM cargos WHERE pid='$pid' AND creditoyapagado='y'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCredito = $consulta->get_result();
        return $datosCredito;
    }

    public function ObtenerCreditos2($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM crotativos WHERE cliente='$pid' AND creditoyapagado='n' AND tipocliente='p'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCredito2 = $consulta->get_result();
        return $datosCredito2;
    }

    public function ObtenerPesoAltura($conx, $pid)
    {
        $query = "SELECT * FROM peso_altura WHERE id = (SELECT MAX(id) FROM peso_altura WHERE pid = '$pid') AND pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPesoAltura = $consulta->get_result();
        return $datosPesoAltura;
    }

    public function RowObtenerPesoAltura($conx, $pid)
    {
        $query = "SELECT * FROM peso_altura WHERE id = (SELECT MAX(id) FROM peso_altura WHERE pid = '$pid') AND pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPesoAltura = $consulta->get_result();
        return $datosPesoAltura->num_rows;
    }

    public function ObtenerPacientesMedico($conx, $user)
    {
        $query = "SELECT * FROM pacientes AS a INNER JOIN cirugias AS b ON a.pid = b.pid WHERE (b.cirujanoprincipal = '$user' OR b.primerayudante = '$user' OR b.segundoayudante = '$user' OR b.anestesiologo = '$user') OR (a.medicoprincipal = '$user') ORDER BY a.pid DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        return $datosPacientes;
    }

    public function ObtenerCantPacientesMedico($conx, $user)
    {
        $query = "SELECT * FROM pacientes AS a INNER JOIN cirugias AS b ON a.pid = b.pid WHERE (b.cirujanoprincipal = '$user' OR b.primerayudante = '$user' OR b.segundoayudante = '$user' OR b.anestesiologo = '$user') OR (a.medicoprincipal = '$user') ORDER BY a.pid DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        $cantidadRegistros = $datosPacientes->num_rows;
        return $cantidadRegistros;
    }

    //........................CANTIDADES ICONOS EXPEDIENTES.....................................

    public function CantidadPDF($conx, $pid)
    {
        $query = " SELECT id FROM pdfs WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosPdf = $consulta->get_result();
        $cantidadPdf = $datosPdf->num_rows;
        return $cantidadPdf;
    }

    public function CantidadRecetas($conx, $pid)
    {
        $query = " SELECT id FROM recetas WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosRecetas = $consulta->get_result();
        $cantidadRecetas = $datosRecetas->num_rows;
        return $cantidadRecetas;
    }

    public function CantidadApuntes($conx, $pid)
    {
        $query = " SELECT id FROM apuntes WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosApuntes = $consulta->get_result();
        $cantidadApuntes = $datosApuntes->num_rows;
        return $cantidadApuntes;
    }

    public function CantidadIncapacidades($conx, $pid)
    {
        $query = " SELECT id FROM incapacidades WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosIncapacidades = $consulta->get_result();
        $cantidadIncapacidades = $datosIncapacidades->num_rows;
        return $cantidadIncapacidades;
    }

    public function CantidadLaboratorio($conx, $pid)
    {
        $query = " SELECT id FROM laboratorio2 WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosLab = $consulta->get_result();
        $cantidadLab = $datosLab->num_rows;
        return $cantidadLab;
    }

    public function CantidadCitas($conx, $pid)
    {
        $query = " SELECT event_id FROM events WHERE pid = '$pid' AND tipo = 'Cita'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCitas = $consulta->get_result();
        $cantidadCitas = $datosCitas->num_rows;
        return $cantidadCitas;
    }

    public function CantidadConstancias($conx, $pid)
    {
        $query = " SELECT id FROM constancias WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosConstancias = $consulta->get_result();
        $cantidadConstancias = $datosConstancias->num_rows;
        return $cantidadConstancias;
    }

    public function CantidadRayosX($conx, $pid)
    {
        $query = " SELECT id FROM rayosx2 WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosRayosX = $consulta->get_result();
        $cantidadRayosX = $datosRayosX->num_rows;
        return $cantidadRayosX;
    }

    public function CantidadNotas($conx, $pid)
    {
        $query = " SELECT count(id) FROM notasindex WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosNotas = $consulta->get_result();
        return $datosNotas;
    }

    public function CantidadSignos($conx, $pid)
    {
        $query = "SELECT count(id) FROM signosindex WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosSignos = $consulta->get_result();
        return $datosSignos;
    }

    //Existencia de pacientes
    public function ExistenciaPacientes($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosExistenciaPacientes = $consulta->get_result();
        return $datosExistenciaPacientes;
    }

    public function CantidadExitenciaPacientes($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosExistenciaPacientes = $consulta->get_result();
        $cantidadExistenciaPacientes = $datosExistenciaPacientes->num_rows;
        return $cantidadExistenciaPacientes;
    }

    //Mostrar avatar
    public function MostrarAvatar($conx, $pid)
    {
        $query = "SELECT name FROM avatar WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosAvatar = $consulta->get_result();
        return $datosAvatar;
    }

    public function CantidadAvatar($conx, $pid)
    {
        $query = "SELECT name FROM avatar WHERE pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosAvatar = $consulta->get_result();
        $cantidadDatosAvatar = $datosAvatar->num_rows;
        return $cantidadDatosAvatar;
    }

    //Ultima nota y ultimo signo
    public function UltimaNota($conx, $pid)
    {
        $query = "SELECT id FROM notasindex WHERE pid = '$pid' ORDER BY fechacirugia DESC, id DESC LIMIT 1";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosUltimaNota = $consulta->get_result();
        return $datosUltimaNota;
    }

    public function UltimoSigno($conx, $pid)
    {
        $query = "SELECT id FROM signosindex WHERE pid = '$pid' ORDER BY fechacirugia DESC, id DESC LIMIT 1";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosUltimoSigno = $consulta->get_result();
        return $datosUltimoSigno;
    }

    //Creditos asignados
    public function CreditoAsignado1($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM cargos WHERE pid = '$pid' AND creditoyapagado = 'y'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCreditoAsignado1 = $consulta->get_result();
        return $datosCreditoAsignado1;
    }

    public function RowCreditoAsignado1($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM cargos WHERE pid = '$pid' AND creditoyapagado = 'y'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCreditoAsignado1 = $consulta->get_result();
        return $datosCreditoAsignado1->num_rows;
    }

    public function CreditoAsignado2($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM crotativos WHERE cliente = '$pid' AND creditoyapagado = 'n' AND tipocliente = 'p'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCreditoAsignado2 = $consulta->get_result();
        return $datosCreditoAsignado2;
    }

    public function RowCreditoAsignado2($conx, $pid)
    {
        $query = "SELECT creditoasignado FROM crotativos WHERE cliente = '$pid' AND creditoyapagado = 'n' AND tipocliente = 'p'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCreditoAsignado2 = $consulta->get_result();
        return $datosCreditoAsignado2->num_rows;
    }

    public function ObtenerUsuarioMedico($conx, $id)
    {
        $query = "SELECT login FROM medicos WHERE id = ? ";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosLogin = $consulta->get_result();
        return $datosLogin;
    }
    //Funciones para el nuevo exp

    //Funcion para seleccionar ultimo registro de primera vez
    public function primeraVez($conx, $pid)
    {
        $sql = "SELECT * FROM primeraciru WHERE pid = ? ORDER BY id DESC LIMIT 1";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function selectMedico($conx, $creadoPor)
    {
        $sql = "SELECT nombre FROM medicos WHERE login = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $creadoPor);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = null;
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $datos = $fila['nombre'];
        }
        return $datos;
    }
    //para subsecuente
    public function obtenerControles($conx, $pid)
    {
        $sql = "SELECT * FROM cirugia WHERE pid = ? AND tipo_control='subsecuente' ORDER BY id DESC";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //para interconsulta
    public function obtenerControles2($conx, $pid)
    {
        $sql = "SELECT * FROM cirugia WHERE pid = ? AND tipo_control='interconsulta' ORDER BY id DESC LIMIT 1";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //signos vitales
    public function obtenerGruposSignos($conx, $pid)
    {
        $sql = "SELECT id FROM signosindex WHERE pid = ? ORDER BY fechacirugia DESC, id DESC LIMIT 1";
        $consulta = $conx->prepare($sql);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $result = $consulta->get_result();
        $id = null;
        if ($result->num_rows > 0) {
            $fila = $result->fetch_assoc();
            $id = $fila['id'];
        }
        return $id;
    }
    public function obtenerSignosGrupo($conx, $gruposSignos)
    {
        $sql = "SELECT * FROM signos WHERE procedimiento = ? ORDER BY fecha DESC, id DESC";
        $consulta = $conx->prepare($sql);
        $consulta->bind_param("s", $gruposSignos);
        $consulta->execute();
        $result = $consulta->get_result();
        $signos = [];
        if ($result->num_rows > 0) {
            $signos = $result->fetch_all(MYSQLI_ASSOC);
        }
        return $signos;
    }
    public function ObtenerPesoAltura3($conx, $pid)
    {
        $query = "SELECT * FROM peso_altura WHERE pid = ? ORDER BY fecha DESC, id DESC LIMIT 1";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPesoAltura = $consulta->get_result();
        return $datosPesoAltura;
    }
    public function ObtenerCantCitas1($conx, $pid, $login)
    {
        $query = "SELECT * FROM events WHERE pid = ? AND medico = ? AND tipo = 'Cita' ORDER BY event_id DESC LIMIT 4";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("is", $pid, $login);
        $consulta->execute();
        $datosCitas = $consulta->get_result();
        $eventos = [];
        if ($datosCitas->num_rows > 0) {
            $eventos = $datosCitas->fetch_all(MYSQLI_ASSOC);
        }
        return $eventos;
    }
    public function ObtenerCantCitas($conx, $pid)
    {
        $query = "SELECT * FROM events WHERE pid = ? AND tipo = 'Cita' ORDER BY event_id DESC LIMIT 4";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosCitas = $consulta->get_result();
        $eventos = [];
        if ($datosCitas->num_rows > 0) {
            $eventos = $datosCitas->fetch_all(MYSQLI_ASSOC);
        }
        return $eventos;
    }

    public function ObtenerCantCirugias($conx, $pid)
    {
        $query = "SELECT * FROM cirugias WHERE pid = ? ORDER BY id DESC LIMIT 4";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosCitas = $consulta->get_result();
        $eventos = [];
        if ($datosCitas->num_rows > 0) {
            $eventos = $datosCitas->fetch_all(MYSQLI_ASSOC);
        }
        return $eventos;
    }
    public function getCirugiasByPid($conx, $pid)
    {
        $sql = "SELECT id, fechacirugia, desde, hasta, duracion_cirugia, CASE 
            WHEN NOW() < CONCAT(fechacirugia, ' ', desde) THEN 'Pendiente'
            WHEN NOW() BETWEEN CONCAT(fechacirugia, ' ', desde) AND CONCAT(fechacirugia, ' ', hasta) THEN 'En progreso'
            ELSE 'Finalizada' END AS estado FROM cirugias WHERE pid = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function getImagen($conx, $pid)
    {
        $sql = "SELECT pid, ruta_imagen FROM pacientes WHERE pid = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function ObtenerNotasPacienteID($conx, $pid)
    {
        $query = "SELECT * FROM notasindex WHERE pid = ? ORDER BY fechacirugia DESC, fecha DESC LIMIT 1";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosNotasPte = $consulta->get_result();
        return $datosNotasPte;
    }
    public function ObtenerNotasID($conx, $id)
    {
        $query = "SELECT * FROM notasindex WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosNotas = $consulta->get_result();
        return $datosNotas;
    }
    public function ObtenerNotasPID($conx, $pid)
    {
        $query = "SELECT * FROM notasindex WHERE pid = ? ORDER BY fecha DESC LIMIT 1";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosNotas = $consulta->get_result();
        return $datosNotas;
    }
    public function ObtenerNotasProce($conx, $proced)
    {
        $query = "SELECT * FROM notas WHERE procedimiento = ? ORDER BY fecha_manual DESC, hora_manual DESC LIMIT 3";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $proced);
        $consulta->execute();
        $datosNotasProce = $consulta->get_result();
        return $datosNotasProce;
    }
    public function ObtenerNotasProceInd($conx, $id)
    {
        $query = "SELECT * FROM notas WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosNotasProce = $consulta->get_result();
        return $datosNotasProce;
    }
    public function obtenerultimoIngreso($conx, $pid)
    {
        $sql = "SELECT * FROM ingresoegreso WHERE pid = ? ORDER BY fecha DESC LIMIT 1";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $ingresos = [];
        if ($resultado->num_rows > 0) {
            $ingresos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $ingresos;
    }
    public function obtenerultimoIngreso2($conx, $pid)
    {
        $sql = "SELECT alta FROM ingresoegreso WHERE pid = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $ingresos = null;
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $ingresos = $fila['alta'];
        }
        return $ingresos;
    }
    public function indicacionesGrupo($conx, $pid)
    {
        $sql = "SELECT * FROM indicindex WHERE pid = ? ORDER BY fecha DESC LIMIT 3";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $ingresos = [];
        if ($resultado->num_rows > 0) {
            $ingresos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $ingresos;
    }
    public function indicacionesInd($conx, $proced)
    {
        $sql = "SELECT * FROM indicaciones WHERE procedimiento = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("i", $proced);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $ingresos = [];
        if ($resultado->num_rows > 0) {
            $ingresos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $ingresos;
    }
    public function indicacionesInd2($conx, $proced)
    {
        $sql = "SELECT * FROM indicaciones WHERE id = ? ORDER BY fecha DESC LIMIT 3";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("i", $proced);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $ingresos = [];
        if ($resultado->num_rows > 0) {
            $ingresos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $ingresos;
    }

    // indicaciones modal
    // medidas generales 
    public function ObtenerIndicacionesGrupoTipo($conx, $proced, $tipo)
    {
        $query = "SELECT * FROM indicaciones WHERE procedimiento = ? AND tipo = ? AND estado = 'Activo' ORDER BY id ASC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("is", $proced, $tipo);
        $consulta->execute();
        $datosIndicaciones = $consulta->get_result();
        return $datosIndicaciones;
    }

    //nuevo validacion para btn editar de pacientes
    public function obtenerIDmedico($conx, $login){
        $sql = "SELECT id FROM medicos WHERE login = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $login);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $id = null;
        if($resultado->num_rows>0){
            $fila = $resultado->fetch_assoc();
            $id = $fila['id'];
        }
        return $id;
    }

    //para redireccionar a primera vezd desde exp medico
    public function obtenerHistoriaClinica($conx, $pid) {
        $sql = "SELECT id FROM primeraciru WHERE pid = ? ORDER BY CONCAT(fecha, ' ', hora) DESC";
        $consulta = $conx->prepare($sql);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $res1 = $consulta->get_result();
        $id = null;
        if($res1->num_rows>0){
            $fila = $res1->fetch_assoc();
            $id = $fila['id'];
        }
        return $id;
    }
    public function ObtenerCargosPacienteExpID($conx, $pid)
    {

        $query = "SELECT * FROM cargos WHERE pid = ? ORDER BY fechacirugia DESC LIMIT 3";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosCargos = $consulta->get_result();
        return $datosCargos;
    }
    public function ObtenerExamenesPID($conx, $pid)
    {
        $query = "SELECT * FROM laboratorio2 WHERE pid = ? ORDER BY id DESC LIMIT 3";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosExams = $consulta->get_result();
        return $datosExams;
    }
    public function ObtenerExamenesOrden($conx, $pid)
    {
        $query = "SELECT * FROM laboratorio WHERE ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosExams = $consulta->get_result();
        return $datosExams;
    }
    public function ObtenerExamenesGabinetePID($conx, $pid)
    {
        $query = "SELECT * FROM rayosx2 WHERE pid = ? ORDER BY id DESC LIMIT 3";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosGab = $consulta->get_result();
        return $datosGab;
    }
    public function ObtenerExamenesGabineteOrden($conx, $pid)
    {
        $query = "SELECT * FROM rayosx WHERE ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosGab = $consulta->get_result();
        return $datosGab;
    }

    public function ObtenerNombreAsesor($conx, $login)
    {
        $query = "SELECT * FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosUser = $consulta->get_result();
        return $datosUser;
    }
}
