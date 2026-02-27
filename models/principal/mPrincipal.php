<?php
class Principal
{
    public function ObtenerCirugiasHoyMañana($conx, $hoy)
    {
        $inicio_dia = $hoy . " 00:00:00";
        $fin_dia = $hoy . " 23:59:59";
        $query = "SELECT
        e.medico,
        e.details,
        e.start_date,
        e.end_date,
        e.tipo,
        e.quirofano,
        e.event_id,
        c.cirujanoprincipal,
        c.primerayudante,
        c.segundoayudante,
        c.anestesiologo,
        c.enfermera,
        c.pid,
        c.fecha
        FROM events e
        INNER JOIN cirugias c ON e.event_id = c.event_id
        WHERE e.tipo = 'Cirugia' 
        AND e.start_date BETWEEN ? AND ?
        ORDER BY e.start_date ASC";

        $stmt = $conx->prepare($query);
        $stmt->bind_param('ss', $inicio_dia, $fin_dia);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $cantidadCirugias = $resultado->num_rows;
        return [
            'datosCirugias' => $resultado,
            'cantidadCirugias' => $cantidadCirugias
        ];
    }
    public function ObtenerCirugiasHoyMañana2($conx, $manana)
    {
        $inicio_dia = $manana . " 00:00:00";
        $fin_dia = $manana . " 23:59:59";
        $query = "SELECT
        e.medico,
        e.details,
        e.start_date,
        e.end_date,
        e.tipo,
        e.quirofano,
        e.event_id,
        c.cirujanoprincipal,
        c.primerayudante,
        c.segundoayudante,
        c.anestesiologo,
        c.enfermera,
        c.pid,
        c.fecha
        FROM events e
        INNER JOIN cirugias c ON e.event_id = c.event_id
        WHERE e.tipo = 'Cirugia' 
        AND e.start_date BETWEEN ? AND ?
        ORDER BY e.start_date ASC";

        $stmt = $conx->prepare($query);
        $stmt->bind_param('ss', $inicio_dia, $fin_dia);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $cantidadCirugias = $resultado->num_rows;
        return [
            'datosCirugias' => $resultado,
            'cantidadCirugias' => $cantidadCirugias
        ];
    }
    public function ObtenerCitasmanana($conx, $hoy)
    {
        $mañana = date('Y-m-d', strtotime($hoy . ' +1 day'));

        $query = "
        SELECT SQL_CALC_FOUND_ROWS * 
        FROM events 
        WHERE DATE(start_date) = '$mañana' 
        AND tipo = 'Cita' 
        ORDER BY start_date ASC;";
        $consulta = $conx->prepare($query);
        $consulta->execute();

        // Convertir los resultados en un array asociativo
        $datosCitasM = $consulta->get_result()->fetch_all(MYSQLI_ASSOC);

        $totalQuery = "SELECT FOUND_ROWS() AS totalCitas";
        $totalResult = $conx->query($totalQuery);
        $totalRow = $totalResult->fetch_assoc();
        $cantidadCitas = $totalRow['totalCitas'];

        return [
            'datosCitasM' => $datosCitasM,
            'cantidadCitas' => $cantidadCitas
        ];
    }
    public function cirugiaIndex($conx, $ajapid)
    {
        $query = "SELECT tipodecirugia FROM cirugias WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $ajapid);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $name = null;
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $name = $fila['tipodecirugia'];
        }
        return $name;
    }
    public function ObtenerUltimasCirugias($conx, $hoy)
    {
        $query = "
                SELECT SQL_CALC_FOUND_ROWS pid, fechacirugia, tipodecirugia, cirujanoprincipal
                FROM cirugias 
                WHERE fechacirugia < '$hoy' 
                ORDER BY fechacirugia DESC 
                LIMIT 10
            ";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $totalQuery = "SELECT FOUND_ROWS() AS totalCirugias";
        $totalResult = $conx->query($totalQuery);
        $totalRow = $totalResult->fetch_assoc();
        $cantidadCirugias = $totalRow['totalCirugias'];
        return [
            'datosCirugias' => $datosCirugias,
            'cantidadCirugias' => $cantidadCirugias
        ];
    }

    public function ObtenerCumpleañosMedicos($conx)
    {
        $query = "SELECT login FROM medicos WHERE MONTH(fechanac) = MONTH(CURRENT_DATE) AND DAY(fechanac) = DAY(CURRENT_DATE)
        UNION
        SELECT login FROM usuarios WHERE MONTH(fechanac) = MONTH(CURRENT_DATE) AND DAY(fechanac) = DAY(CURRENT_DATE) AND admin IN ('s', 'n')";

        $datoscumplemedicos = $conx->query($query);
        $cantidadCumpleañeros = $datoscumplemedicos->num_rows;

        return [
            'datosCumpleMedicos' => $datoscumplemedicos,
            'cantidadCumpleañeros' => $cantidadCumpleañeros
        ];
    }

    public function ObtenerCumpleañosPacientes($conx)
    {
        $query = "
            SELECT SQL_CALC_FOUND_ROWS pid, nombre1, nombre2, apellido1, apellido2
            FROM pacientes 
            WHERE MONTH(fechanac) = MONTH(NOW()) 
            AND DAYOFMONTH(fechanac) = DAYOFMONTH(NOW());
        ";

        $consulta = $conx->prepare($query);

        if ($consulta === false) {
            die('Error en la consulta SQL: ' . $conx->error);
        }

        $consulta->execute();
        $datosCumplePacientes = $consulta->get_result();

        $totalQuery = "SELECT FOUND_ROWS() AS totalCumpleaneros";
        $totalResult = $conx->query($totalQuery);
        $totalRow = $totalResult->fetch_assoc();
        $cantidadCumpleañeros = $totalRow['totalCumpleaneros'];

        if ($cantidadCumpleañeros > 0) {
            return [
                'datosCumplePacientes' => $datosCumplePacientes,
                'cantidadCumpleañeros' => $cantidadCumpleañeros
            ];
        } else {
            return null;
        }
    }


    public function ObtenerCitasHoyMañana($conx, $hoy)
    {
        $query = "
                SELECT SQL_CALC_FOUND_ROWS * 
                FROM events 
                WHERE DATE(start_date) BETWEEN '$hoy' AND DATE_ADD('$hoy', INTERVAL 1 DAY) 
                AND tipo = 'Cita' 
                ORDER BY start_date ASC;
            ";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosCitas = $consulta->get_result();
        $totalQuery = "SELECT FOUND_ROWS() AS totalCitas";
        $totalResult = $conx->query($totalQuery);
        $totalRow = $totalResult->fetch_assoc();
        $cantidadCitas = $totalRow['totalCitas'];
        return [
            'datosCitas' => $datosCitas,
            'cantidadCitas' => $cantidadCitas
        ];
    }

    public function ObtenerUltimosPacientes($conx, $user)
    {
        $query = "SELECT DISTINCT 
        p.pid,
        p.nombre1,
        p.nombre2,
        p.apellido1,
        p.apellido2,
        ie.medico,
        ie.anestesiologo,
        ie.habitacion,
        ie.diagnostico,
        c.cirujanoprincipal,
        c.primerayudante,
        c.segundoayudante,
        c.anestesiologo as anestesiologo_cirugia
        FROM pacientes p
        INNER JOIN ingresoegreso ie ON p.pid = ie.pid
        LEFT JOIN cirugias c ON p.pid = c.pid
        WHERE ie.alta = 'n'
        AND (
            ie.medico = ?
            OR c.cirujanoprincipal = ?
            OR c.primerayudante = ?
            OR c.segundoayudante = ?
            OR c.anestesiologo = ?
        )
        ORDER BY p.pid DESC
        LIMIT 5";

        $consulta = $conx->prepare($query);
        $consulta->bind_param("sssss", $user, $user, $user, $user, $user);
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        $cantidadPacientes = $datosPacientes->num_rows;

        return [
            'pacientes' => $datosPacientes,
            'cantidad' => $cantidadPacientes
        ];
    }
    public function ObtenerUltimosPacientes2($conx)
    {
        $query = "SELECT DISTINCT 
        p.pid,
        p.nombre1,
        p.nombre2,
        p.apellido1,
        p.apellido2,
        ie.medico,
        ie.anestesiologo,
        ie.habitacion,
        ie.diagnostico,
        c.cirujanoprincipal,
        c.primerayudante,
        c.segundoayudante,
        c.anestesiologo as anestesiologo_cirugia
        FROM pacientes p
        INNER JOIN ingresoegreso ie ON p.pid = ie.pid
        LEFT JOIN cirugias c ON p.pid = c.pid
        WHERE ie.alta = 'n'
        ORDER BY p.pid DESC
        LIMIT 5";

        $consulta = $conx->prepare($query);
        // $consulta->bind_param("sssss");
        $consulta->execute();
        $datosPacientes = $consulta->get_result();
        $cantidadPacientes = $datosPacientes->num_rows;

        return [
            'pacientes' => $datosPacientes,
            'cantidad' => $cantidadPacientes
        ];
    }
    public function ObtenerAllHabitaciones($conx)
    {
        $query = "SELECT * FROM habitaciones AS a INNER JOIN ingresoegreso AS b ON a.id = b.habitacion 
        INNER JOIN pacientes AS c ON b.pid = c.pid WHERE b.alta = 'n' ORDER BY a.numero ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosHabitaciones = $consulta->get_result();
        return $datosHabitaciones;
    }

    public function CantObtenerAllHabitaciones($conx)
    {
        $query = "SELECT * FROM habitaciones AS a INNER JOIN ingresoegreso AS b ON a.id = b.habitacion INNER JOIN pacientes AS c ON b.pid = c.pid WHERE b.alta = 'n' ORDER BY a.numero ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosHabitaciones = $consulta->get_result();
        $cantidadHabitaciones = $datosHabitaciones->num_rows;
        return $cantidadHabitaciones;
    }

    public function ObtenerUsuarioMedicos($conx)
    {
        $query = "SELECT login FROM medicos WHERE login != 'jportillo' ORDER BY login ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosLogin = $consulta->get_result();
        return $datosLogin;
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
    public function ultimacirub($conx, $hoy, $search = '')
    {
        $sql = "SELECT c.pid, c.fechacirugia, c.tipodecirugia, c.cirujanoprincipal 
            FROM cirugias AS c
            JOIN pacientes AS p ON c.pid = p.pid
            WHERE c.fechacirugia < ?
            AND (
                c.tipodecirugia LIKE ? OR 
                CONCAT(p.nombre1, ' ', p.nombre2, ' ', p.apellido1, ' ', p.apellido2) LIKE ?
            )
            ORDER BY c.fechacirugia DESC 
            LIMIT 10";

        $stmt = $conx->prepare($sql);
        $searchTerm = '%' . $search . '%';
        $stmt->bind_param("sss", $hoy, $searchTerm, $searchTerm);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }

    public function namePaciente($conx, $pid)
    {
        $sql = "SELECT concat(nombre1, ' ', apellido1) as nombrepaciente from pacientes where pid='$pid'";
        $stmt = $conx->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = null;
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $datos = $fila['nombrepaciente'];
        }
        return $datos;
    }
    public function nameMedico($conx, $cirujanoprincipal)
    {
        $sql = "SELECT nombre from usuarios where login='$cirujanoprincipal'";
        $stmt = $conx->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = null;
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $datos = $fila['nombre'];
        }
        return $datos;
    }
    //vista rol 5 y 6
    public function getCirugiasHoy($conx, $hoy, $user)
    {
        $inicio_dia = $hoy . " 00:00:00";
        $fin_dia = $hoy . " 23:59:59";

        $sql = "SELECT
        e.medico,
        e.details,
        e.start_date,
        e.end_date,
        e.tipo,
        e.quirofano,
        e.event_id,
        c.cirujanoprincipal,
        c.primerayudante,
        c.segundoayudante,
        c.anestesiologo,
        c.enfermera,
        c.pid,
        c.fecha
        FROM events e
        INNER JOIN cirugias c ON e.event_id = c.event_id
        WHERE (c.cirujanoprincipal = ?
        OR c.primerayudante = ?
        OR c.segundoayudante = ?
        OR c.anestesiologo = ?
        OR c.enfermera = ?
        OR e.medico = ?)
        AND e.start_date BETWEEN ? AND ? ORDER BY start_date ASC";

        $stmt = $conx->prepare($sql);
        $stmt->bind_param(
            'ssssssss',
            $user,
            $user,
            $user,
            $user,
            $user,
            $user,
            $inicio_dia,
            $fin_dia
        );
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function getCirugiasHoyGeneral($conx, $hoy)
    {
        $inicio_dia = $hoy . " 00:00:00";
        $fin_dia = $hoy . " 23:59:59";

        $sql = "SELECT
            e.medico,
            e.details,
            e.start_date,
            e.end_date,
            e.tipo,
            e.quirofano,
            e.event_id,
            COALESCE(c.cirujanoprincipal, d.cirujanoprincipal) AS cirujanoprincipal,
            COALESCE(c.primerayudante, d.primerayudante) AS primerayudante,
            COALESCE(c.segundoayudante, d.segundoayudante) AS segundoayudante,
            COALESCE(c.anestesiologo, d.anestesiologo) AS anestesiologo,
            COALESCE(c.enfermera, d.enfermera) AS enfermera,
            c.pid,
            COALESCE(c.fecha, d.fecha) AS fecha
        FROM events e
        LEFT JOIN cirugias c ON e.event_id = c.event_id
        LEFT JOIN programacion d ON e.event_id = d.event_id
        WHERE e.tipo = 'Cirugia' AND e.start_date BETWEEN ? AND ?
        ORDER BY e.start_date ASC";

        $stmt = $conx->prepare($sql);
        $stmt->bind_param('ss', $inicio_dia, $fin_dia);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }

    public function getCirugiasManana($conx, $manana, $user)
    {
        $inicio_dia = $manana . " 00:00:00";
        $fin_dia = $manana . " 23:59:59";

        $sql = "SELECT
        e.medico,
        e.details,
        e.start_date,
        e.end_date,
        e.tipo,
        e.quirofano,
        e.event_id,
        c.cirujanoprincipal,
        c.primerayudante,
        c.segundoayudante,
        c.anestesiologo,
        c.enfermera,
        c.pid,
        c.fecha
        FROM events e
        INNER JOIN cirugias c ON e.event_id = c.event_id
        WHERE (c.cirujanoprincipal = ?
        OR c.primerayudante = ?
        OR c.segundoayudante = ?
        OR c.anestesiologo = ?
        OR c.enfermera = ?
        OR e.medico = ?)
        AND e.start_date BETWEEN ? AND ? ORDER BY start_date ASC";

        $stmt = $conx->prepare($sql);
        $stmt->bind_param(
            'ssssssss',
            $user,
            $user,
            $user,
            $user,
            $user,
            $user,
            $inicio_dia,
            $fin_dia
        );
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function getCirugiasMananaGeneral($conx, $manana)
    {
        $inicio_dia = $manana . " 00:00:00";
        $fin_dia = $manana . " 23:59:59";

        $sql = "SELECT
            e.medico,
            e.details,
            e.start_date,
            e.end_date,
            e.tipo,
            e.quirofano,
            e.event_id,
            COALESCE(c.cirujanoprincipal, d.cirujanoprincipal) AS cirujanoprincipal,
            COALESCE(c.primerayudante, d.primerayudante) AS primerayudante,
            COALESCE(c.segundoayudante, d.segundoayudante) AS segundoayudante,
            COALESCE(c.anestesiologo, d.anestesiologo) AS anestesiologo,
            COALESCE(c.enfermera, d.enfermera) AS enfermera,
            c.pid,
            COALESCE(c.fecha, d.fecha) AS fecha
        FROM events e
        LEFT JOIN cirugias c ON e.event_id = c.event_id
        LEFT JOIN programacion d ON e.event_id = d.event_id
        WHERE e.tipo = 'Cirugia' AND e.start_date BETWEEN ? AND ?
        ORDER BY e.start_date ASC";

        $stmt = $conx->prepare($sql);
        $stmt->bind_param('ss', $inicio_dia, $fin_dia);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function ObtenerAllCirugiasMed($conx, $user, $pid)
    {
        $query = "SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
        FROM cirugias where pid = ? AND (cirujanoprincipal = ? or primerayudante = ? or segundoayudante = ? or anestesiologo = ? or enfermera = ?)
        UNION
        SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
        FROM programacion where pid = ? AND (cirujanoprincipal = ? or primerayudante = ? or segundoayudante = ? or anestesiologo = ? or enfermera = ?)
        ORDER BY fechacirugia DESC, desde DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ssssssssssss", $pid, $user, $user, $user, $user, $user, $pid, $user, $user, $user, $user, $user);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $datosenviar = [];
        if ($datosCirugias->num_rows > 0) {
            $datosenviar = $datosCirugias->fetch_all(MYSQLI_ASSOC);
        }
        return $datosenviar;
    }
    public function ObtenerAllCirugiasMed2($conx, $pid)
    {
        $query = "SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
        FROM cirugias where pid = ?
        UNION
        SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
        FROM programacion where pid = ?
        ORDER BY fechacirugia DESC, desde DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ss", $pid, $pid);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $datosenviar = [];
        if ($datosCirugias->num_rows > 0) {
            $datosenviar = $datosCirugias->fetch_all(MYSQLI_ASSOC);
        }
        return $datosenviar;
    }
    public function ObtenerAllCirugiasMed3($conx, $pid)
    {
        $query = "SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, 
        primerayudante, segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
        FROM cirugias where pid = ? 
        UNION
        SELECT id, pid, fechacirugia, tipodecirugia, nombre_especifico, cirujanoprincipal, primerayudante, 
        segundoayudante, anestesiologo, enfermera, asesor, desde, quirofano
        FROM programacion where pid = ? 
        ORDER BY fechacirugia DESC, desde DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ii", $pid, $pid);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $datosenviar = [];
        if ($datosCirugias->num_rows > 0) {
            $datosenviar = $datosCirugias->fetch_all(MYSQLI_ASSOC);
        }
        return $datosenviar;
    }
    public function getConsultasHoy($conx, $hoy, $user)
    {
        $inicio_dia = $hoy . " 00:00:00";
        $fin_dia = $hoy . " 23:59:59";

        $sql = "SELECT * FROM events WHERE start_date BETWEEN ? AND ? AND medico = ? AND tipo='Cita'";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('sss', $inicio_dia, $fin_dia, $user);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function getConsultasHoyGeneral($conx, $hoy)
    {
        $inicio_dia = $hoy . " 00:00:00";
        $fin_dia = $hoy . " 23:59:59";

        $sql = "SELECT * FROM events WHERE start_date BETWEEN ? AND ? AND tipo='Cita'";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('ss', $inicio_dia, $fin_dia);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function getConsultasManana($conx, $manana, $user)
    {
        $inicio_dia = $manana . " 00:00:00";
        $fin_dia = $manana . " 23:59:59";

        $sql = "SELECT * FROM events WHERE start_date BETWEEN ? AND ? AND medico = ? AND tipo='Cita'";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('sss', $inicio_dia, $fin_dia, $user);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function getConsultasMananaGeneral($conx, $manana)
    {
        $inicio_dia = $manana . " 00:00:00";
        $fin_dia = $manana . " 23:59:59";

        $sql = "SELECT * FROM events WHERE start_date BETWEEN ? AND ? AND tipo='Cita'";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('ss', $inicio_dia, $fin_dia);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //termina cirugias

    //
    // public function getEvents($conx, $pid)
    // {
    //     $sql = "SELECT * FROM events WHERE pid = ? AND tipo='Cita' ORDER BY start_date ASC";
    //     $stmt = $conx->prepare($sql);
    //     $stmt->bind_param('s', $pid);
    //     $stmt->execute();
    //     $resultado = $stmt->get_result();
    //     $events = [];

    //     if ($resultado->num_rows > 0) {
    //         $events = $resultado->fetch_all(MYSQLI_ASSOC);
    //     }

    //     return $events; 
    // }
    public function getPrimeraCita($conx, $pid)
    {
        $query = "SELECT event_id, start_date FROM events 
                  WHERE pid = ? AND tipo='Cita'
                  ORDER BY start_date ASC 
                  LIMIT 1";
        $stmt = $conx->prepare($query);
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    public function getEvents($conx, $pid)
    {
        $sql = "SELECT * FROM events WHERE pid = ? AND tipo='Cita' ORDER BY start_date ASC";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $events = [];

        if ($resultado->num_rows > 0) {
            $events = $resultado->fetch_all(MYSQLI_ASSOC);
        }

        return $events;
    }

    public function getPacientes($conx, $pid)
    {
        $sql = "SELECT registrofecha FROM pacientes WHERE pid = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s', $pid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $tipo = null;
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $tipo = $fila['registrofecha'];
        }
        return $tipo;
    }
    public function getHabitacion($conx, $habitacion)
    {
        $sql = "SELECT numero FROM habitaciones WHERE id = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('i', $habitacion);
        $stmt->execute();
        $resultado  = $stmt->get_result();
        $habitacion = null;
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $habitacion = $fila['numero'];
        }
        return $habitacion;
    }
    public function getCirugiasMedicos($conx, $user, $inicio_hoy, $fin_manana)
    {
        $query = "SELECT
        e.medico,
        e.details,
        e.start_date,
        e.end_date,
        e.tipo,
        e.quirofano,
        e.event_id,
        c.cirujanoprincipal,
        c.primerayudante,
        c.segundoayudante,
        c.anestesiologo,
        c.enfermera,
        c.pid,
        c.fecha
        FROM events e
        INNER JOIN cirugias c ON e.event_id = c.event_id
        WHERE (c.cirujanoprincipal = ?
        OR c.primerayudante = ?
        OR c.segundoayudante = ?
        OR c.anestesiologo = ?
        OR c.enfermera = ?
        OR e.medico = ?)
        AND e.start_date BETWEEN ? AND ? ORDER BY start_date ASC";
        $stmt = $conx->prepare($query);
        $stmt->bind_param(
            'ssssssss',
            $user,
            $user,
            $user,
            $user,
            $user,
            $user,
            $inicio_hoy,
            $fin_manana
        );

        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado;
    }
    public function getCirugiasMedicos2($conx, $inicio_hoy, $fin_manana)
    {
        $query = "SELECT
            e.medico,
            e.details,
            e.start_date,
            e.end_date,
            e.tipo,
            e.quirofano,
            e.event_id,
            COALESCE(c.cirujanoprincipal, d.cirujanoprincipal) AS cirujanoprincipal,
            COALESCE(c.primerayudante, d.primerayudante) AS primerayudante,
            COALESCE(c.segundoayudante, d.segundoayudante) AS segundoayudante,
            COALESCE(c.anestesiologo, d.anestesiologo) AS anestesiologo,
            COALESCE(c.enfermera, d.enfermera) AS enfermera,
            c.pid,
            COALESCE(c.fecha, d.fecha) AS fecha
        FROM events e
        LEFT JOIN cirugias c ON e.event_id = c.event_id
        LEFT JOIN programacion d ON e.event_id = d.event_id
        WHERE e.tipo = 'Cirugia' AND e.start_date BETWEEN ? AND ? ORDER BY start_date ASC";
        $stmt = $conx->prepare($query);
        $stmt->bind_param(
            'ss',
            $inicio_hoy,
            $fin_manana
        );

        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado;
    }
    public function getConsultasGeneral($conx, $hoy, $manana, $user)
    {
        $inicio_dia = $hoy . " 00:00:00";
        $fin_dia = $manana . " 23:59:59";
        $sql = "SELECT * FROM events WHERE medico = ? AND start_date BETWEEN ? AND ? AND tipo='Cita' ORDER BY start_date ASC";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('sss', $user, $inicio_dia, $fin_dia);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function getConsultasGeneral2($conx, $hoy, $manana)
    {
        $inicio_dia = $hoy . " 00:00:00";
        $fin_dia = $manana . " 23:59:59";
        $sql = "SELECT * FROM events WHERE start_date BETWEEN ? AND ? AND tipo='Cita' ORDER BY start_date ASC";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('ss', $inicio_dia, $fin_dia);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function getImagenUsuarios($conx, $login){
        $sql = "SELECT ruta_imagen FROM usuarios WHERE login = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('s',$login);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $imagen = null;
        if($resultado->num_rows>0){
            $fila = $resultado->fetch_assoc();
            $imagen = $fila['ruta_imagen'];
        }
        return $imagen;
    }
    public function ObtenerDatosProgramacion($conx, $event_id)
    {
        $query = "SELECT *
        FROM programacion WHERE event_id = ?
        ORDER BY fechacirugia DESC, desde DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $event_id);
        $consulta->execute();
        $datosCirugias = $consulta->get_result();
        $datosenviar = [];
        if ($datosCirugias->num_rows > 0) {
            $datosenviar = $datosCirugias->fetch_all(MYSQLI_ASSOC);
        }
        return $datosenviar;
    }
    
    public function nombreMedico($conx, $cirujanoprincipal)
    {
        $sql = "SELECT nombre from medicos where login='$cirujanoprincipal'";
        $stmt = $conx->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $datos = null;
        if ($resultado->num_rows > 0) {
            $fila = $resultado->fetch_assoc();
            $datos = $fila['nombre'];
        }
        return $datos;
    }
}
