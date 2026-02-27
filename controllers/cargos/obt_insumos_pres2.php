<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");

    header('Content-Type: text/html; charset=UTF-8');

    if(isset($_POST['queryString'], $_POST['selectValue'])) {
        $queryString = trim($_POST['queryString']);
        $id_area = (int)$_POST['selectValue']; // Convertir a entero para seguridad

        if(strlen($queryString) > 0 && $id_area > 0) {
            // Consulta preparada para evitar inyección SQL
            /*$sql = "(SELECT id, codigo, nombre, tipo, cantidad, via 
                    FROM productos 
                    WHERE (nombre LIKE CONCAT('%', ?, '%') OR codigo LIKE CONCAT('%', ?, '%')) 
                    AND activo='y' 
                    AND cantidad > 0 
                    AND area = ?) UNION
                    (SELECT id, codigo, CONCAT(nombre_comercial, ' ', nombre, ' ', concentracion) AS nombre, tipo, cantidad, via 
                    FROM medicamentos 
                    WHERE (nombre LIKE CONCAT('%', ?, '%') OR nombre_comercial LIKE CONCAT('%', ?, '%') OR codigo LIKE CONCAT('%', ?, '%')) 
                    AND activo='y' 
                    AND cantidad > 0 
                    AND area = ?) 
                    LIMIT 20";*/
            $sql = "(SELECT a.id as id_item, a.codigo, a.nombre, a.tipo, a.via, b.cantidad, c.area, c.id AS id_area
                    FROM productos AS a 
                    INNER JOIN productos_x_area AS b ON a.id = b.id_insumo_dep
                    INNER JOIN areas_insumos_inv AS c ON b.id_area = c.id
                    WHERE (a.nombre LIKE CONCAT('%', ?, '%') OR a.codigo LIKE CONCAT('%', ?, '%')) 
                    AND a.activo='y' 
                    AND b.cantidad > 0 
                    AND c.id = ?) UNION
                    (SELECT a.id as id_item, a.codigo, CONCAT(a.nombre_comercial, ' ', a.nombre, ' ', a.concentracion) AS nombre, a.tipo, a.via, b.cantidad, c.area, c.id AS id_area
                    FROM medicamentos AS a
                    INNER JOIN medicamentos_x_area AS b ON a.id = b.id_medicamento_dep
                    INNER JOIN areas_insumos_inv AS c ON b.id_area = c.id
                    WHERE (a.nombre LIKE CONCAT('%', ?, '%') OR a.nombre_comercial LIKE CONCAT('%', ?, '%') OR a.codigo LIKE CONCAT('%', ?, '%')) 
                    AND a.activo='y' 
                    AND b.cantidad > 0 
                    AND c.id = ?)
                    LIMIT 20";
            $stmt = mysqli_prepare($conx, $sql);
            
            if($stmt) {
                mysqli_stmt_bind_param($stmt, "ssisssi", $queryString, $queryString, $id_area, $queryString, $queryString, $queryString, $id_area);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);

                if(mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        // Escapar output para HTML
                        $codigo = htmlspecialchars($row['codigo']);
                        $nombre = htmlspecialchars($row['nombre']);
                        $tipo = htmlspecialchars($row['tipo']);
                        $via = htmlspecialchars($row['via']);
                        $id_area = htmlspecialchars($row['id_area']);
                        $id_item = htmlspecialchars($row['id_item']);
                        
                        echo "<li onclick=\"add_insumos_pres_cargos2('$codigo','$tipo',{$row['cantidad']}, $id_area, $id_item);\">"
                        . "$codigo - $nombre - $tipo $via"
                        . "</li>";
                    }
                } else {
                    echo "<li>No se encontraron resultados</li>";
                }
                
                mysqli_stmt_close($stmt);
            } else {
                error_log("Error en preparación: " . mysqli_error($conx));
                echo "<li>Error en la búsqueda</li>";
            }
        } else {
            echo "<li>Parámetros de búsqueda inválidos</li>";
        }
    } else {
        echo "<li>No se recibieron los parámetros necesarios</li>";
    }
?>