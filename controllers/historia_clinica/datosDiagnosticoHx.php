<?php

    require_once(__DIR__ . '/../../models/conexion-latin1.php');

    require_once(__DIR__ . '/../../models/historia_clinica/mHistoriaClinica.php');

    $evolucionInterconsulta2 = new evolucionInterconsulta();



    if(isset($_GET['id'])) {

        $id = $_GET['id'];



        $resultado = $evolucionInterconsulta2->obtenerDiagnosticoHx($conx, $id);



        if($resultado) {

            //Crear un array asociativo con los datos y enviarlos como JSON

            $data = array(

                'diagnostico' => $resultado['complementodiagnostico1a'],

                'diagnostico_principal' => $resultado['diagnostico_principal'],

                'peso' => $resultado['pesoahorita'],

                'altura' => $resultado['estatura']

            );



            echo json_encode($data);

        } else {

            echo json_encode(array("error" => "Diagnóstico no encontrado para el ID proporcionado."));

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>