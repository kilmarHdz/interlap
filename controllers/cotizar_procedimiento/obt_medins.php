<?php
    require_once("../../models/conexion-latin1.php");

    if(isset($_POST['queryString'])) {
        $queryString = ($_POST['queryString']);
        //$queryString = utf8_decode($queryString);
        $queryString = iconv('UTF-8', 'ISO-8859-1', $queryString);
            
        if(strlen($queryString) >0) {
            $query = mysqli_query($conx,"(SELECT id,codigo,nombre,tipo,cantidad,via FROM productos WHERE (nombre LIKE '%$queryString%' or codigo LIKE '%$queryString%') and activo='y' and cantidad > 0) UNION (SELECT id,codigo,nombre,tipo,cantidad,via FROM medicamentos WHERE (nombre LIKE '%$queryString%' or codigo LIKE '%$queryString%') and activo='y' and cantidad > 0) UNION (SELECT id,codigo,nombre,tipo,cantidad,via FROM alimentos WHERE (nombre LIKE '%$queryString%' or codigo LIKE '%$queryString%') and activo='y') LIMIT 20");

            if($query) {
                while ($result = mysqli_fetch_array($query)) {
                    $esteid = $result['id'];
                    $estecodigo = $result['codigo'];
                    $estenombre = $result['nombre'];
                    $estetipo = $result['tipo'];
                    $estacantidad = $result['cantidad'];
                    $estavia = $result['via'];

                    echo "<li onclick=addthisprod_mod_cotizacion('$estecodigo','$estetipo');>$estecodigo - $estenombre - $estetipo $estavia</li>";
                }
            } else {
                echo "Hubo un problema con la busqueda";
            }
        }
    }
?>