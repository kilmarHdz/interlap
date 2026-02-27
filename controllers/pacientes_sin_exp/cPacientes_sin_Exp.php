<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

    require_once("./models/conexion-latin1.php");

    require('./models/pacientes_sin_exp/mPacientes_sin_Exp.php');



    $obj = new Pacientes_sin_Exp();

    switch ($ac_pte_sin_exp) {

        case 1: //Mostrar listado de PTE sin Expediente.

            $resultado = $obj->ObtenerPacientesSinExp($conx);

            $resultado2 = $obj->ObtenerCantPacientesSinExp($conx);

            require('./views/pacientes_sin_exp/vPacientes_sin_Exp.php');

            break;

        case 2: //Formulario para agregar PTE sin Expedinete.

            require('./views/pacientes_sin_exp/vFormAddPacienteSinExp.php');

            break;

        case 3://Insert de la información del formulario en la base de datos.

            $apellidos = trim($_POST['apellidos']);

            $nombres = trim($_POST['nombres']);

            $fechanac = trim($_POST['fechanac']);

            $email = trim($_POST['email']);

            $celular = trim($_POST['celular']);

            $registrofecha = date("Y-m-d");



            $nombrecompleto = "$nombres $apellidos";



            try {

                $obj->IngresarPacienteSinExp($conx, $nombres, $apellidos, $fechanac, $email, $celular, $registrofecha, $nombrecompleto);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'PTE sin Expediente agregado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vFormAddPacienteSinExp'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar PTE sin Expediente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vFormAddPacienteSinExp'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Formulario para modificar PTE sin Expedinete.

            $rol = $_SESSION["vsRol"];



            $resultado1 = $obj->ObtenerPacienteSinExpID($conx, $pid);

            while($data = $resultado1->fetch_array()){

                $nombre1 = $data['nombre1'];

                $apellido1 = $data['apellido1'];

                $fechanac = $data['fechanac'];

                $nombre2 = $data['nombre2'];

                $apellido2 = $data['apellido2'];

                $email = $data['email'];

                $celular = $data['celular'];

                

                $limite = $data['limite'];

                $plazomaximo = $data['plazomaximo'];

            }



            $resultado2 = $obj->ObtenerCreditoAsignadoPte($conx, $pid);

            while ($datos = $resultado2->fetch_array()) {

                $saldoactual = $datos['saldoactual'];

            }



            require('./views/pacientes_sin_exp/vFormModPacienteSinExp.php');

            break;

        case 5: //Update de la información del formulario en la base de datos.

            $pid = trim($_POST['pid']);

            $pid = (int)($pid);



            $nombres = trim($_POST['nombres']);

            $apellidos = trim($_POST['apellidos']);

            $fechanac = trim($_POST['fechanac']);

            $email = trim($_POST['email']);

            $celular = trim($_POST['celular']);

            $limite = trim($_POST['limite']);

            $plazomaximo = trim($_POST['plazomaximo']);



            $saldoactual = trim($_POST['saldoactual']);



            $nombrecompleto = "$nombres $apellidos";



            try {

                $obj->ActualizarPacienteSinExp($conx, $nombres, $apellidos, $fechanac, $email, $celular, $nombrecompleto, $limite, $plazomaximo, $pid);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'PTE sin Expediente modificado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vExpediente_Pte_Sin_Exp&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar PTE sin Expediente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vFormModPacienteSinExp&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 6: //Vista del expediente de PTE sin Expediente.

            $ahoritaconectado = $_SESSION["vsUser"];



            function fechanice($fecha){

                list($a, $m, $d) = explode("-", $fecha);

                $fecha = $d."-".$m."-".$a;

                return $fecha; 

            }



            function unresmas($queryfull){

                $estaquery = $queryfull;

                while($esteresultado = mysqli_fetch_array($estaquery)){

                    $resultado = $esteresultado[0];

                }

                

                return $resultado;

            }



            function calcage($birthday) {

                list($year, $month, $day) = explode("-", $birthday);

                $currentyear = date("Y");

                $currentmonth = date("m");

                $currentday = date("d");

                if (($month == $currentmonth) && ($day > $currentday)) {

                    $currentyear =($currentyear - 1); 

                }

                if ($month > $currentmonth) {

                    $currentyear =($currentyear - 1); 

                }

                $age = ($currentyear - $year);

                return $age;

            }

            require('./views/pacientes_sin_exp/vExpediente_Pte_Sin_Exp.php');

            break;

        default:

            # code...

            break;

    }

?>