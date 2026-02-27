<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");

    if(isset($_POST['queryString'])) {
        $queryString = ($_POST['queryString']);
        $queryString = utf8_decode($queryString);

        if(strlen($queryString) >0) {
            $query = mysqli_query($conx,"(SELECT id,codigo,nombre,nombre_comercial,concentracion,tipo,cantidad,via FROM medicamentos WHERE (nombre LIKE '%$queryString%' or codigo LIKE '%$queryString%') and activo='y' and cantidad > 0) LIMIT 20");

            if($query) {
                while ($result = mysqli_fetch_array($query)) {
                    $esteid = $result['id'];
                    $estecodigo = $result['codigo'];
                    $estenombre = $result['nombre'];
                    $estenombre_comercial = $result['nombre_comercial'];
                    $esteconcentracion = $result['concentracion'];
                    $estetipo = $result['tipo'];
                    $estacantidad = $result['cantidad'];
                    $estavia = $result['via'];

                    $nombre_completo = $estenombre_comercial." ".$estenombre." ".$esteconcentracion;

                    echo "<li onclick=addthismed_paquete('$estecodigo','$estetipo');>$estecodigo - $nombre_completo - $estetipo $estavia</li>";
                }// del while
            } else {
                echo "Hubo un problema con la busqueda";
            }
        }
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>