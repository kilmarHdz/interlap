<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(isset($_POST['queryString'])) {

        $queryString = ($_POST['queryString']);

        $queryString = utf8_decode($queryString);

            

        if(strlen($queryString) >0) {

            $query = mysqli_query($conx,"(SELECT nombre FROM medicamentos WHERE nombre LIKE '%$queryString%') UNION (SELECT nombre FROM productos WHERE nombre LIKE '%$queryString%') LIMIT 20");

            if($query) {

                while ($result = mysqli_fetch_array($query)) {

                    echo "<li onclick=\"selectData('" . $result['nombre'] . "')\">" . $result['nombre'] . "</li>";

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

    function selectData(nombre) {

        document.getElementById('med_ins_necesidad').value = nombre;

    }

</script>