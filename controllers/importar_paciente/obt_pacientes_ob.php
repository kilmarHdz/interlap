<?php

    require_once(__DIR__."/../../models/conexion-latin1_ob.php");



    if(isset($_POST['queryString'])) {

        $queryString = ($_POST['queryString']);

        $queryString = utf8_decode($queryString);

            

        if(strlen($queryString) >0) {

            $query = mysqli_query($conx2,"SELECT pid,nombre1,nombre2,apellido1,apellido2,MATCH(nombrecompleto) AGAINST('$queryString') as score FROM pacientes WHERE MATCH(nombrecompleto) AGAINST('$queryString') order by score desc LIMIT 10");



            if($query) {

                while ($result = mysqli_fetch_array($query)) {

                    echo "<li onclick=show_paciente_ob('".$result['pid']."');>".$result['nombre1']." ".$result['nombre2']." ".$result['apellido1']." ".$result['apellido2']."</li>";

                }

            }else{

                echo "Hubo un problema con la busqueda";

            }

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

    mysqli_close($conx2);

?>