<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(isset($_POST['queryString'])) {

        $queryString = ($_POST['queryString']);

        $queryString = utf8_decode($queryString);

            

        if(strlen($queryString) >0) {

            $query = mysqli_query($conx,"SELECT nombre, login FROM usuarios WHERE nombre LIKE '%$queryString%' AND admin='s' AND login != 'admin' ORDER BY nombre ASC LIMIT 20");

            if($query) {

                while ($result = mysqli_fetch_array($query)) {

                    echo "<li onclick=\"selectData('" . $result['nombre'] . "','" . $result['login'] . "')\">" . $result['nombre'] . "</li>";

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

    function selectData(nombre, login) {

        document.getElementById('asesor_cirugia').value = nombre;

        document.getElementById('asesor_cirugia_user').value = login;

    }

</script>