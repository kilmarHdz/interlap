<?php

    require_once(__DIR__ . '/../../models/conexion-latin1.php');

    require_once(__DIR__ . '/../../models/historia_clinica/mControlesNotasMedicas.php');



    $interconsultas2 = new Interconsultas();



    if(isset($_GET['id'])) {

        $id = trim($_GET['id']);



        $resultadoDiagnostico = $interconsultas2->obtenerDiagnosticoIngreso($conx, $id);



        if($resultadoDiagnostico) {

            //Crear un array asociativo con los datos y enviarlos como JSON

            $dataIngreso = array(

                'diagnostico' => $resultadoDiagnostico['diagnostico'],

                'cirugiaProgramada' => $resultadoDiagnostico['cirugiaprogramada'],

                'tipoCirugia' => $resultadoDiagnostico['tipodecirugia']

            );

            echo json_encode($dataIngreso);

        } else {

            echo json_encode(array("error" => "Diagnostico no encontrado para el ID proporcionado"));

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>