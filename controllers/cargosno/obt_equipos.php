<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(isset($_POST['queryString'])) {

        $queryString = ($_POST['queryString']);

        $queryString = utf8_decode($queryString);

            

        if(strlen($queryString) >0) {

            $query = mysqli_query($conx,"(SELECT id,codigo,nombre,tipo,cantidad,via FROM equipos WHERE (nombre LIKE '%$queryString%' or codigo LIKE '%$queryString%') and activo='y') UNION (SELECT id,codigo,nombre,tipo,cantidad,via FROM servicios WHERE (nombre LIKE '%$queryString%' or codigo LIKE '%$queryString%') and activo='y') UNION (SELECT id,codigo,nombre,tipo,cantidad,via FROM examenes WHERE (nombre LIKE '%$queryString%' or codigo LIKE '%$queryString%') and activo='y') LIMIT 20");



            if($query) {

                while ($result = mysqli_fetch_array($query)) {

                    $esteid = $result['id'];

                    $estecodigo = $result['codigo'];

                    $estenombre = $result['nombre'];

                    $estetipo = $result['tipo'];

                    $estacantidad = $result['cantidad'];

                    $estavia = $result['via'];



                    echo "<li onclick=add_this_equipo_cargosno('$estecodigo','$estetipo');>$estecodigo - $estenombre - $estetipo $estavia</li>";

                }// del while

            } else {

                echo "Hubo un problema con la busqueda";

            }

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>