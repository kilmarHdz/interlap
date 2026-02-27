<?php
class Reportes
{
    public function ObtenerDatosPaciente($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPaciente = $consulta->get_result();
        return $datosPaciente;
    }

    public function ObtenerCantDatosPaciente($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPaciente = $consulta->get_result();
        $cantidadRegistros = $datosPaciente->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerReportesOperatorios($conx, $pid)
    {
        $query = "SELECT * FROM operatorio WHERE pid = ? ORDER BY id DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosReportes = $consulta->get_result();
        return $datosReportes;
    }

    public function ObtenerCantReportesOperatorios($conx, $pid)
    {
        $query = "SELECT * FROM operatorio WHERE pid = ? ORDER BY id DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosReportes = $consulta->get_result();
        $cantidadRegistros = $datosReportes->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerComplementoDiagnostico($conx, $pid)
    {
        $query = "SELECT * FROM primeraciru WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosDiagnostico = $consulta->get_result();
        return $datosDiagnostico;
    }

    public function ObtenerCantComplementoDiagnostico($conx, $pid)
    {
        $query = "SELECT * FROM primeraciru WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosDiagnostico = $consulta->get_result();
        $cantidadRegistros = $datosDiagnostico->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerDatosCuestionario($conx, $nuevocuestionarioid)
    {
        $query = "SELECT * FROM cuestionario2 WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $nuevocuestionarioid);
        $consulta->execute();
        $datosCuestionario = $consulta->get_result();
        return $datosCuestionario;
    }

    public function ObtenerCantDatosCuestionario($conx, $nuevocuestionarioid)
    {
        $query = "SELECT * FROM cuestionario2 WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $nuevocuestionarioid);
        $consulta->execute();
        $datosCuestionario = $consulta->get_result();
        $cantidadRegistros = $datosCuestionario->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerCirugiaID($conx, $vercirugiafecha, $pid)
    {
        $query = "SELECT id FROM cirugias WHERE fechacirugia = '$vercirugiafecha' AND pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCirugiaID = $consulta->get_result();
        return $datosCirugiaID;
    }

    public function ObtenerCantCirugiaID($conx, $vercirugiafecha, $pid)
    {
        $query = "SELECT id FROM cirugias WHERE fechacirugia = '$vercirugiafecha' AND pid = '$pid'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCirugiaID = $consulta->get_result();
        $cantidadRegistros = $datosCirugiaID->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerDatosCirugia($conx, $id)
    {
        $query = "SELECT * FROM cirugias WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosCirugia = $consulta->get_result();
        return $datosCirugia;
    }

    public function ObtenerHallazgosAll($conx)
    {
        $query = "SELECT id, nombre FROM hallazgos ORDER BY nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosHallazgos = $consulta->get_result();
        return $datosHallazgos;
    }

    public function ObtenerCantHallazgosAll($conx)
    {
        $query = "SELECT id, nombre FROM hallazgos ORDER BY nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosHallazgos = $consulta->get_result();
        $cantidadRegistros = $datosHallazgos->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerMedicoID($conx, $user)
    {
        $query = "SELECT * FROM medicos WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $user);
        $consulta->execute();
        $datosMedico = $consulta->get_result();
        return $datosMedico;
    }

    public function ObtenerEspecialidadesMedico($conx, $id)
    {
        $query = "SELECT * FROM medico_especialidad WHERE id_medico = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosEsp = $consulta->get_result();
        return $datosEsp;
    }

    public function ObtenerHallazgosUser($conx, $user, $categoria)
    {
        $query = "SELECT a.id AS id, a.nombre AS nombre FROM hallazgos AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE ((a.creado_por = ?) OR (a.categoria = ? AND (a.rol = 1 OR a.rol = 2))) ORDER BY a.nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $user, $categoria);
        $consulta->execute();
        $datosHallazgos = $consulta->get_result();
        return $datosHallazgos;
    }

    public function ObtenerCantHallazgosUser($conx, $user, $categoria)
    {
        $query = "SELECT a.id AS id, a.nombre AS nombre FROM hallazgos AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE ((a.creado_por = ?) OR (a.categoria = ? AND (a.rol = 1 OR a.rol = 2))) ORDER BY a.nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $user, $categoria);
        $consulta->execute();
        $datosHallazgos = $consulta->get_result();
        $cantidadRegistros = $datosHallazgos->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerTecnicasAll($conx)
    {
        $query = "SELECT id, nombre FROM tecnicas ORDER BY nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosTecnicas = $consulta->get_result();
        return $datosTecnicas;
    }

    public function ObtenerCantTecnicasAll($conx)
    {
        $query = "SELECT id, nombre FROM tecnicas ORDER BY nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosTecnicas = $consulta->get_result();
        $cantidadRegistros = $datosTecnicas->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerTecnicasUser($conx, $user, $categoria)
    {
        $query = "SELECT a.id AS id, a.nombre AS nombre FROM tecnicas AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE ((a.creado_por = ?) OR (a.categoria = ? AND (a.rol = 1 OR a.rol = 2))) ORDER BY a.nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $user, $categoria);
        $consulta->execute();
        $datosTecnicas = $consulta->get_result();
        return $datosTecnicas;
    }

    public function ObtenerCantTecnicasUser($conx, $user, $categoria)
    {
        $query = "SELECT a.id AS id, a.nombre AS nombre FROM tecnicas AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE ((a.creado_por = ?) OR (a.categoria = ? AND (a.rol = 1 OR a.rol = 2))) ORDER BY a.nombre ASC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $user, $categoria);
        $consulta->execute();
        $datosTecnicas = $consulta->get_result();
        $cantidadRegistros = $datosTecnicas->num_rows;
        return $cantidadRegistros;
    }

    public function EliminarReporteOperatorio($conx, $id)
    {
        $query = "DELETE FROM operatorio WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosReporte = $consulta->get_result();
        return $datosReporte;
    }

    public function EliminarGastosInsumos($conx, $id)
    {
        $query = "DELETE FROM gastosdeinsumos WHERE reporte = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosGastos = $consulta->get_result();
        return $datosGastos;
    }

    public function ObtenerReporteOperatorioID($conx, $id)
    {
        $query = "SELECT * FROM operatorio WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosReporte = $consulta->get_result();
        return $datosReporte;
    }

    public function ObtenerCantReporteOperatorioID($conx, $id)
    {
        $query = "SELECT * FROM operatorio WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosReporte = $consulta->get_result();
        $cantidadRegistros = $datosReporte->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerUserLogin($conx, $login)
    {
        $query = "SELECT nombre, apellido FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosUser = $consulta->get_result();
        return $datosUser;
    }

    public function ObtenerCantUserLogin($conx, $login)
    {
        $query = "SELECT nombre, apellido FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $datosUser = $consulta->get_result();
        $cantidadRegistros = $datosUser->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerGastosInsumos($conx, $id)
    {
        $query = "SELECT insumo, SUM(cantidad) AS cant FROM gastosdeinsumos WHERE reporte = ? GROUP BY insumo ORDER BY id ASC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosGastos = $consulta->get_result();
        return $datosGastos;
    }

    public function ObtenerCantGastosInsumos($conx, $id)
    {
        $query = "SELECT insumo, SUM(cantidad) AS cant FROM gastosdeinsumos WHERE reporte = ? GROUP BY insumo ORDER BY id ASC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosGastos = $consulta->get_result();
        $cantidadRegistros = $datosGastos->num_rows;
        return $cantidadRegistros;
    }

    // -------------------------------  Funciones nuevas 29-10-2025 ------------------------------- //

    // Funcion para traer cirugias del paciente de este dia o un dia antes
    public function obtenerCirugiasPorPaciente($conx, $pid, $fecha_un_dia_antes, $fecha_actual)
    {
        $query = "SELECT * FROM cirugias WHERE pid = ? AND fechacirugia BETWEEN ? AND ? ORDER BY id DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("iss", $pid, $fecha_un_dia_antes, $fecha_actual);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        return $datosCirugias;
    }

    // Funcion para traer la cirugia segun id

    public function seleccionarCirugiaPorID($conx, $id_cirugia)
    {
        $query = "SELECT * FROM cirugias WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id_cirugia);
        $consulta->execute();
        $datosCirugia = $consulta->get_result();
        return $datosCirugia;
    }
}
