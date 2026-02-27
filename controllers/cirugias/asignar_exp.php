
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(isset($_POST['queryString'])) {

        $queryString = ($_POST['queryString']);

        $queryString = utf8_decode($queryString);

            

        if(strlen($queryString) >0) {

            $query = mysqli_query($conx,"SELECT pid,nombre1,nombre2,apellido1,apellido2,MATCH(nombrecompleto) AGAINST('$queryString') as score FROM pacientes WHERE MATCH(nombrecompleto) AGAINST('$queryString') order by score desc LIMIT 20");



            if($query) {

                while ($result = mysqli_fetch_array($query)) {

                    echo "<li onclick=asignar_paciente('".$result['pid']."');>".$result['nombre1']." ".$result['nombre2']." ".$result['apellido1']." ".$result['apellido2']."</li>";

                }

            }else{

                echo "Hubo un problema con la busqueda";

            }

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>