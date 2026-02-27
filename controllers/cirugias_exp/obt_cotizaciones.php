<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(isset($_POST['queryString'])) {

        $queryString = ($_POST['queryString']);

        $queryString = utf8_decode($queryString);

            

        if(strlen($queryString) >0) {

            $query = mysqli_query($conx,"SELECT * FROM cotizar WHERE (programada = '') AND (cirugia LIKE '%$queryString%' OR id LIKE '%$queryString%') LIMIT 20");

            if($query) {

                while ($result = mysqli_fetch_array($query)) {

                    echo "<li onclick=\"selectData('" . $result['cirugia'] . "','" . $result['id'] . "')\">".$result['id']." | ". $result['cirugia'] . "</li>";

                }

            } else {

                echo "Hubo un problema con la búsqueda";

            }

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>



<script>

    function selectData(nombre, id) {

        document.getElementById('cotizacion').value = id + " - " + nombre;

    }

</script>