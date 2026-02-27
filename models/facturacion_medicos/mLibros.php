<?php
class mLibros
{
    private $conx;
    function obtenerUltimoDia($conx, $desde)
    {
        $consulta = $conx->prepare("SELECT LAST_DAY(?) AS ultimo_dia");
        $consulta->bind_param("s", $desde);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $fila = $resultado->fetch_assoc();
        return $fila['ultimo_dia'];
    }
    public function ObtenerCreditosDteMes($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT * FROM facturacion_dte_medicos 
                WHERE ambiente = ? 
                AND tipo_dte = '03'
                AND (descripcion_msg = 'RECIBIDO' OR descripcion_msg = 'RECIBIDO CON OBSERVACIONES') 
                AND fecha_emision BETWEEN ? AND ?
                AND (procesado_por = ? OR invalidado_por = ?)
                ORDER BY fecha_emision ASC, hora_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('sssss', $ambiente, $start, $end, $usuario, $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado && $resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //notas de credito
    public function ObtenerNotasCreditosDteMes($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT * FROM facturacion_dte_medicos 
                WHERE ambiente = ? 
                AND tipo_dte = '05'
                AND (descripcion_msg = 'RECIBIDO' OR descripcion_msg = 'RECIBIDO CON OBSERVACIONES') 
                AND fecha_emision BETWEEN ? AND ?
                AND procesado_por = ?
                ORDER BY fecha_emision ASC, hora_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('ssss', $ambiente, $start, $end, $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado && $resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //notas de debito
    public function ObtenerNotasDebitosDteMes($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT * FROM facturacion_dte_medicos
                WHERE ambiente = ? 
                AND tipo_dte = '06'
                AND (descripcion_msg = 'RECIBIDO' OR descripcion_msg = 'RECIBIDO CON OBSERVACIONES') 
                AND fecha_emision BETWEEN ? AND ?
                AND procesado_por = ?
                ORDER BY fecha_emision ASC, hora_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('ssss', $ambiente, $start, $end, $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado && $resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //
    public function ObtenerCreditosDteMes2($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT * FROM facturacion_dte_medicos 
                WHERE ambiente = ? 
                AND tipo_dte = '03'
                AND descripcion_msg = 'Invalidación Recibida y Procesada' 
                AND fecha_emision BETWEEN ? AND ?
                AND (procesado_por = ? OR invalidado_por = ?)
                ORDER BY fecha_emision ASC, hora_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('sssss', $ambiente, $start, $end, $usuario, $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado && $resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //
    public function ObtenerNotaCreditosDteMes2($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT * FROM facturacion_dte_medicos 
                WHERE ambiente = ? 
                AND tipo_dte = '05'
                AND descripcion_msg = 'Invalidación Recibida y Procesada' 
                AND fecha_emision BETWEEN ? AND ?
                AND (procesado_por = ? OR invalidado_por = ?)
                ORDER BY fecha_emision ASC, hora_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('sssss', $ambiente, $start, $end, $usuario, $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado && $resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //
    public function ObtenerNotaDebitoDteMes2($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT * FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '06'
                    AND descripcion_msg = 'Invalidación Recibida y Procesada' 
                    AND fecha_emision BETWEEN ? AND ?
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision ASC, hora_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('sssss', $ambiente, $start, $end, $usuario, $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado && $resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //
    public function ObtenerFacturasDteMes($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT 
                    fd.fecha_emision,
                    /* Primer y último código de generación */
                    (SELECT codigo_generacion FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND descripcion_msg IN ('RECIBIDO', 'RECIBIDO CON OBSERVACIONES')
                    AND fecha_emision = fd.fecha_emision
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision ASC, hora_emision ASC, id ASC
                    LIMIT 1) AS primer_codigo,
                    
                    (SELECT codigo_generacion FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND descripcion_msg IN ('RECIBIDO', 'RECIBIDO CON OBSERVACIONES')
                    AND fecha_emision = fd.fecha_emision
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision DESC, hora_emision DESC, id DESC
                    LIMIT 1) AS ultimo_codigo,
                    
                    /* Campos adicionales del primer registro */
                    (SELECT id_factura FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND descripcion_msg IN ('RECIBIDO', 'RECIBIDO CON OBSERVACIONES')
                    AND fecha_emision = fd.fecha_emision
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision ASC, hora_emision ASC, id ASC
                    LIMIT 1) AS id_factura,
                    
                    ? AS ambiente,
                    '01' AS tipo_dte,
                    
                    (SELECT tipo_operacion FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND descripcion_msg IN ('RECIBIDO', 'RECIBIDO CON OBSERVACIONES')
                    AND fecha_emision = fd.fecha_emision
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision ASC, hora_emision ASC, id ASC
                    LIMIT 1) AS tipo_operacion,
                    
                    /* Sumatorias de los totales */
                    SUM(total_exenta) AS total_exenta,
                    SUM(total_no_gravado) AS total_no_gravado,
                    SUM(total_gravada) AS total_gravada,
                    SUM(total_pagar) AS total_pagar
                    
                FROM 
                    facturacion_dte_medicos fd
                WHERE 
                    fd.ambiente = ?
                    AND fd.tipo_dte = '01'
                    AND fd.descripcion_msg IN ('RECIBIDO', 'RECIBIDO CON OBSERVACIONES')
                    AND fd.fecha_emision BETWEEN ? AND ?
                    AND (fd.procesado_por = ? OR fd.invalidado_por = ?)
                GROUP BY 
                    fd.fecha_emision
                ORDER BY 
                    fd.fecha_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param(
            'ssssssssssssssssss', // 18 's'
            $ambiente, // primer_codigo ambiente
            $usuario,
            $usuario,
            $ambiente, // ultimo_codigo ambiente
            $usuario,
            $usuario,
            $ambiente, // id_factura ambiente
            $usuario,
            $usuario,
            $ambiente, // campo ambiente
            $ambiente, // tipo_operacion ambiente
            $usuario,
            $usuario,
            $ambiente, // WHERE ambiente
            $start,
            $end,
            $usuario,
            $usuario
        );

        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function ObtenerFacturasDteMes2($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT 
                    fd.fecha_emision,
                    /* Primer y último código de generación */
                    (SELECT codigo_generacion FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND descripcion_msg IN ('Invalidación Recibida y Procesada')
                    AND fecha_emision = fd.fecha_emision
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision ASC, hora_emision ASC, id ASC
                    LIMIT 1) AS primer_codigo,
                    
                    (SELECT codigo_generacion FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND descripcion_msg IN ('Invalidación Recibida y Procesada')
                    AND fecha_emision = fd.fecha_emision
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision DESC, hora_emision DESC, id DESC
                    LIMIT 1) AS ultimo_codigo,
                    
                    /* Campos adicionales del primer registro */
                    (SELECT id_factura FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND descripcion_msg IN ('Invalidación Recibida y Procesada')
                    AND fecha_emision = fd.fecha_emision
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision ASC, hora_emision ASC, id ASC
                    LIMIT 1) AS id_factura,
                    
                    ? AS ambiente,
                    '01' AS tipo_dte,
                    
                    (SELECT tipo_operacion FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND descripcion_msg IN ('Invalidación Recibida y Procesada')
                    AND fecha_emision = fd.fecha_emision
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision ASC, hora_emision ASC, id ASC
                    LIMIT 1) AS tipo_operacion,
                    
                    /* Sumatorias de los totales */
                    SUM(total_exenta) AS total_exenta,
                    SUM(total_no_gravado) AS total_no_gravado,
                    SUM(total_gravada) AS total_gravada,
                    SUM(total_pagar) AS total_pagar
                    
                FROM 
                    facturacion_dte_medicos fd
                WHERE 
                    fd.ambiente = ? 
                    AND fd.tipo_dte = '01'
                    AND fd.descripcion_msg IN ('Invalidación Recibida y Procesada')
                    AND fd.fecha_emision BETWEEN ? AND ?
                    AND (fd.procesado_por = ? OR fd.invalidado_por = ?)
                GROUP BY 
                    fd.fecha_emision
                ORDER BY 
                    fd.fecha_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param(
            'ssssssssssssssssss', // 18 letras
            $ambiente,
            $usuario,
            $usuario,
            $ambiente,
            $usuario,
            $usuario,
            $ambiente,
            $usuario,
            $usuario,
            $ambiente,
            $ambiente,
            $usuario,
            $usuario,
            $ambiente,
            $start,
            $end,
            $usuario,
            $usuario
        );

        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function seleccionarNombreComercial($conx, $usuario)
    {
        $sql = "SELECT nombre_comercial FROM facturacion_dte_medicos WHERE procesado_por = ? ORDER BY id DESC LIMIT 1";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('s', $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $nombre_comercial = "";
        if ($resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
            $nombre_comercial = $row['nombre_comercial'];
        }
        return $nombre_comercial;
    }
    //
    public function ObtenerFacturasDteMesIndividuales($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT * FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND (descripcion_msg = 'RECIBIDO' OR descripcion_msg = 'RECIBIDO CON OBSERVACIONES')
                    AND fecha_emision BETWEEN ? AND ?
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision ASC, hora_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('sssss', $ambiente, $start, $end, $usuario, $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function ObtenerFacturasDteMesIndividuales2($conx, $start, $end, $usuario, $ambiente)
    {
        $sql = "SELECT * FROM facturacion_dte_medicos
                    WHERE ambiente = ? 
                    AND tipo_dte = '01'
                    AND descripcion_msg = 'Invalidación Recibida y Procesada'
                    AND fecha_emision BETWEEN ? AND ?
                    AND (procesado_por = ? OR invalidado_por = ?)
                    ORDER BY fecha_emision ASC, hora_emision ASC";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('sssss', $ambiente, $start, $end, $usuario, $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    //
    public function ObtenerAmbiente($conx, $usuario)
    {
        $sql = "SELECT ambiente FROM emisor_mh_medicos WHERE agregado_por = ? ORDER BY id DESC LIMIT 1";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $stmt->bind_param('s', $usuario);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        $resultado = $stmt->get_result();
        $ambiente = "";
        if ($resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
            $ambiente = $row['ambiente'];
        }
        return $ambiente;
    }
    //
    public function buscarUsuarioLibroContProcesadas($conx, $query)
    {
        $sql = "SELECT u.login, m.nombre 
            FROM usuarios u 
            LEFT JOIN medicos m ON m.login = u.login 
            WHERE ((u.id_rol IN (5,6) OR u.facturacion = 's') 
            AND (u.nombre LIKE ? OR u.apellido LIKE ? OR CONCAT(u.nombre, ' ', u.apellido) LIKE ?))";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }
        $like_query = "%" . $query . "%";
        $stmt->bind_param('sss', $like_query, $like_query, $like_query);
        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }
        return $stmt->get_result();
    }
    //
    public function ObtenerFacturasAnuladasDteMes($conx, $ambiente, $usuario, $start, $end)
    {
        $sql = "SELECT STR_TO_DATE(fd.fh_procesamiento, '%d/%m/%Y %H:%i:%s') AS fh_procesamiento_date,

                (SELECT codigo_generacion FROM facturacion_dte_medicos 
                WHERE ambiente = ? 
                AND tipo_dte = '01'
                AND descripcion_msg IN ('Invalidación Recibida y Procesada')
                AND STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') = STR_TO_DATE(fd.fh_procesamiento, '%d/%m/%Y %H:%i:%s')
                AND (procesado_por = ? OR invalidado_por = ?)
                ORDER BY STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') ASC, id ASC
                LIMIT 1) AS primer_codigo,

                (SELECT codigo_generacion FROM facturacion_dte_medicos 
                WHERE ambiente = ? 
                AND tipo_dte = '01'
                AND descripcion_msg IN ('Invalidación Recibida y Procesada')
                AND STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') = STR_TO_DATE(fd.fh_procesamiento, '%d/%m/%Y %H:%i:%s')
                AND (procesado_por = ? OR invalidado_por = ?)
                ORDER BY STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') DESC, id DESC
                LIMIT 1) AS ultimo_codigo,

                (SELECT id_factura FROM facturacion_dte_medicos 
                WHERE ambiente = ? 
                AND tipo_dte = '01'
                AND descripcion_msg IN ('Invalidación Recibida y Procesada')
                AND STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') = STR_TO_DATE(fd.fh_procesamiento, '%d/%m/%Y %H:%i:%s')
                AND (procesado_por = ? OR invalidado_por = ?)
                ORDER BY STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') ASC, id ASC
                LIMIT 1) AS id_factura,

                ? AS ambiente,
                '01' AS tipo_dte,

                (SELECT tipo_operacion FROM facturacion_dte_medicos 
                WHERE ambiente = ? 
                AND tipo_dte = '01'
                AND descripcion_msg IN ('Invalidación Recibida y Procesada')
                AND STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') = STR_TO_DATE(fd.fh_procesamiento, '%d/%m/%Y %H:%i:%s')
                AND (procesado_por = ? OR invalidado_por = ?)
                ORDER BY STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') ASC, id ASC
                LIMIT 1) AS tipo_operacion,

                SUM(total_exenta) AS total_exenta,
                SUM(total_no_gravado) AS total_no_gravado,
                SUM(total_gravada) AS total_gravada,
                SUM(total_pagar) AS total_pagar

            FROM 
                facturacion_dte_medicos fd
            WHERE 
                fd.ambiente = ? 
                AND fd.tipo_dte = '01'
                AND fd.descripcion_msg IN ('Invalidación Recibida y Procesada')
                AND (fd.procesado_por = ? OR fd.invalidado_por = ?)
                AND STR_TO_DATE(fd.fh_procesamiento, '%d/%m/%Y %H:%i:%s') 
                    BETWEEN STR_TO_DATE(CONCAT(?,' 00:00:00'), '%Y-%m-%d %H:%i:%s') 
                    AND STR_TO_DATE(CONCAT(?,' 23:59:59'), '%Y-%m-%d %H:%i:%s')
                    AND fd.fecha_emision 
                    BETWEEN DATE_SUB(DATE_FORMAT(?, '%Y-%m-01'), INTERVAL 2 MONTH) 
                    AND LAST_DAY(DATE_SUB(DATE_FORMAT(?, '%Y-%m-01'), INTERVAL 1 MONTH))

            GROUP BY 
                fh_procesamiento_date
            ORDER BY 
                fh_procesamiento_date ASC";

        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }

        $stmt->bind_param(
            'ssssssssssssssssssss',
            $ambiente,
            $usuario,
            $usuario,
            $ambiente,
            $usuario,
            $usuario,
            $ambiente,
            $usuario,
            $usuario,
            $ambiente,
            $ambiente,
            $usuario,
            $usuario,
            $ambiente,
            $usuario,
            $usuario,
            $start,
            $end,
            $start,
            $start
        );

        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }

        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
    public function ObtenerFacturasDteMesIndividualesInv($conx, $ambiente, $usuario, $start, $end)
    {
        $sql = "SELECT * FROM facturacion_dte_medicos 
                    WHERE ambiente = ? 
                        AND tipo_dte = '01'
                        AND (descripcion_msg = 'Invalidación Recibida y Procesada')
                        AND (procesado_por = ? OR invalidado_por = ?)
                        AND STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') 
                            BETWEEN STR_TO_DATE(?, '%Y-%m-%d %H:%i:%s') 
                            AND STR_TO_DATE(?, '%Y-%m-%d %H:%i:%s')
                        AND fecha_emision 
                            BETWEEN DATE_SUB(DATE_FORMAT(?, '%Y-%m-01'), INTERVAL 2 MONTH) 
                            AND LAST_DAY(DATE_SUB(DATE_FORMAT(?, '%Y-%m-01'), INTERVAL 1 MONTH))
                    ORDER BY STR_TO_DATE(fh_procesamiento, '%d/%m/%Y %H:%i:%s') ASC";

        $stmt = $conx->prepare($sql);

        if (!$stmt) {
            die("Error en la preparación: " . $conx->error);
        }

        $stmt->bind_param('sssssss', $ambiente, $usuario, $usuario, $start, $end, $start, $start);

        if (!$stmt->execute()) {
            die("Error en la ejecución: " . $stmt->error);
        }

        $resultado = $stmt->get_result();
        $datos = [];
        if ($resultado->num_rows > 0) {
            $datos = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $datos;
    }
}
