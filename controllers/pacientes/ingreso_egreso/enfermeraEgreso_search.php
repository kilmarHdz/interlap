<?php

    // Conexión a la base de datos

    require_once(__DIR__ . '/../../../models/conexion-latin1.php');

    require_once(__DIR__ . '/../../../models/pacientes/ingreso_egreso/mIngresoEgreso.php');

    $ingresoEgreso = new IngresoEgreso();



    if(isset($_POST['queryString'])) {

        $queryString = ($_POST['queryString']);

        $queryString = utf8_decode($queryString);



        if(strlen($queryString) > 0) {

            $query = $ingresoEgreso->enfermeraEgresoAutocompletar($conx, $queryString);

            if($query){

                while($result = mysqli_fetch_array($query)) {

                    echo "<li onclick=\"selectData('" . $result['nombre'] . "','" . $result['login'] . "')\">" . $result['nombre'] . "</li>";

                }

            } else {

                echo "Hubo un problema con la busqueda";

            }

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>



<script>

    function selectData(nombre, login) {

        document.getElementById('enfermeraegreso').value = nombre;

        document.getElementById('enfermeraegreso_user').value = login;

    }

</script>