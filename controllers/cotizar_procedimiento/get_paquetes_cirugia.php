<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(array_key_exists('especialidad', $_POST)){

        $especialidad = $_POST['especialidad'];



        $listado = mysqli_query($conx,"SELECT id, especialidad, cirugia FROM paquetes_preestablecidos WHERE especialidad = '$especialidad' ORDER BY id DESC");

        $reslistado = mysqli_num_rows($listado);



        if($reslistado > 0){

            echo "<select name='cirugia_paquete' id='cirugia_paquete'>";

                echo "<option value=''></option>";

                while($data = mysqli_fetch_array($listado)){

                    $estenombre = $data['especialidad'];

                    $cirugia = $data['cirugia'];

                    if($especialidad == $estenombre){

                        echo "<option value='$cirugia'>$cirugia</option>";

                    }

                }

            echo "</select>";

        }else{

            echo "<select name='cirugia_paquete' id='cirugia_paquete'><option value=''></option></select>";

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>