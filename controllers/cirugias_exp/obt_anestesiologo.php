<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(isset($_POST['queryString'])) {

        $queryString = ($_POST['queryString']);

        $queryString = utf8_decode($queryString);

            

        if(strlen($queryString) >0) {

            $query = mysqli_query($conx,"SELECT nombre, login FROM medicos WHERE nombre LIKE '%$queryString%' AND login != 'Drortiz' AND login != 'jumanzor' AND login != 'jportillo' AND cat = 'Anestesista' ORDER BY login ASC LIMIT 20");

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

        document.getElementById('anestesiologo_con_exp').value = nombre;

        document.getElementById('anestesiologo_user_con_exp').value = login;

    }

</script>