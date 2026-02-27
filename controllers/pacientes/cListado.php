<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once("./models/conexion-latin1.php");

    //require_once('./models/conexion.php');

    require('./models/pacientes/mListado.php');



    $obj = new Listado();

    $rol = $_SESSION['vsRol'];
    $user = $_SESSION['vsUser'];
    $medico_asoc = $_SESSION["vsIdMedico"];

    $resultado = $obj->ObtenerPacientes($conx);
    $resultado2 = $obj->ObtenerCantPacientes($conx);

    $resultado3 = $obj->ObtenerPacientesMedico($conx, $user);
    $resultado4 = $obj->ObtenerCantPacientesMedico($conx, $user);

    

    if($rol == 5){
        require('./views/pacientes/vListadoForMedicos.php');
    }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
        $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
        while ($data = $resultado9->fetch_array()) {
            $user = $data['login'];
        }

        $resultado10 = $obj->ObtenerCantPacientesMedico($conx, $user);

        $resultado11 = $obj->ObtenerPacientesMedico($conx, $user);

        require('./views/pacientes/vListadoSecretarial2.php');
    }else{
        require('./views/pacientes/vListado.php');
    }

?>