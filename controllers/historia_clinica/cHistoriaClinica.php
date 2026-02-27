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



    require_once('./models/conexion-latin1.php');



    require_once('./models/historia_clinica/mHistoriaClinica.php');



    require_once('./models/historia_clinica/mControlesNotasMedicas.php');



    require_once('./controllers/functions.php');







    $historiaClinica = new historiaClinica();



    $evolucionInterconsulta = new evolucionInterconsulta();



    $interconsultas = new Interconsultas();











    switch ($acHxClinica) {



        case 1:



            $pid = $_GET['pid'];



            $pid = (int)($pid);







            //Variables para la vista de Historia por primeravez



            $existePrimeraCiru2 = $historiaClinica->obtenerHistoriaClinica($conx, $pid);



            $resexistePrimeraCiru = $historiaClinica->obtenerFilaHistoriaClinica($conx, $pid);







            //Variables para la vista de Evolucion e interconsulta



            $subsecuentes = $evolucionInterconsulta->obtenerControles($conx, $pid);



            $ressubsecuentes = $evolucionInterconsulta->obtenerFilaControles($conx, $pid);



            $existeingreso = $evolucionInterconsulta->obtenerIngreso($conx, $pid);



            require_once('./views/historia_clinica/vHistoriaClinica2.php');



            # code...



        break;



        case 2:



            date_default_timezone_set("America/El_Salvador");



            if(array_key_exists('pid', $_POST) && $_POST['pid'] != "") {



                $pid = trim($_POST['pid']);



                $fecha = date("Y-m-d");



                $hora = date("H:i");



                $usuario = $_SESSION['vsUser'];







                $historiaClinica->agregarPrimeraHistoriaClinica($conx, $pid, $fecha, $hora, $usuario);



                $datosPrimeraHx = $historiaClinica->obtenerDatosHistoriaClinicaXPid ($conx, $pid);







                while($resultadoHx = $datosPrimeraHx->fetch_array()) {



                    $idHxClinica = $resultadoHx['id'];



                }



                $CUATRO = <<<CUATRO



                    <script language="JavaScript" type="text/javascript">



                    <!--



                    window.location="./index.php?acc=vModHxClinica&pid=$idHxClinica";



                    -->



                    </script>



                CUATRO;



                echo $CUATRO;







            }



            break;



        case 3:
            $rol = $_SESSION['vsRol'];


            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {            



                /* $pid = trim($_GET['pid']);



                $pid = (int)($pid); */







                $idHxClinica = trim($_GET['id']);



                $idHxClinica = (int)($idHxClinica);



                $Respid = $historiaClinica->obtenerPidHistoriaClinica($conx, $idHxClinica);



                while($resultadoPid = $Respid->fetch_array()) {



                    $pid = $resultadoPid['pid'];



                }







                



                $resDatos = $historiaClinica->obtenerFilaNomPaciente($conx, $pid);



                $datosNomPaciente = $historiaClinica->obtenerNomPaciente($conx, $pid);



                $existePrimeraCiru = $historiaClinica->obtenerDatosHistoriaClinica($conx, $idHxClinica);



                $resexistePrimeraCiru = $historiaClinica->obtenerFilaDatosHistoriaClinica($conx, $idHxClinica);



                require_once('./views/historia_clinica/vModHistoriaClinica.php');



            } 



            break;



        case 4:



            $id = trim($_POST['hxId']);



            $id = (int)($id);







            $pid = trim($_POST['pid']);



            $pid = (int)($pid);







            $consulta_por = trim($_POST['consulta_por']);



            $presenteenfermedad1a = trim($_POST['presenteenfermedad1a']);



            $pa1a = trim($_POST['pa1a']);



            $pulso1a = trim($_POST['pulso1a']);



            $fr1a = trim($_POST['fr1a']);



            $t1a = trim($_POST['t1a']);



            $estatura = trim($_POST['estatura']);



            $peso = trim($_POST['pesoahorita']);



            $complementofisico1a = trim($_POST['complementofisico1a']);



            $complementodiagnostico1a = trim($_POST['complementodiagnostico1a']);











            $antecedentes = trim($_POST['antecedentes']);



            $plan = trim($_POST['plan']);



            $observaciones = trim($_POST['observaciones']);



            $cirugia_programada = trim($_POST['cirugiaprogramada']);



            $tipo_cirugia = trim($_POST['tipodecirugia']);







            $proximacita = trim($_POST['proximacita']);











            $presenteenfermedad1a = ($presenteenfermedad1a);



            $pa1a = ($pa1a);



            $pulso1a = ($pulso1a);



            $fr1a = ($fr1a);



            $t1a = ($t1a);



            $complementofisico1a = ($complementofisico1a);







            $complementodiagnostico1a = ($complementodiagnostico1a);







            $antecedentes = ($antecedentes);



            $plan = ($plan);



            $observaciones = ($observaciones);







            $proximacita = ($proximacita);







            $historiaClinica->modificarHistoriaClinica($conx, $consulta_por,$presenteenfermedad1a, $pa1a, $pulso1a, $fr1a, $t1a, $complementofisico1a, $antecedentes, $plan, $observaciones, $cirugia_programada, $tipo_cirugia, $complementodiagnostico1a, $proximacita, $estatura, $peso, $id);



            echo "<script>"."Swal.fire({



                icon: 'success',



                title: 'Historia modificada exitosamente.',



                text: '',



                confirmButtonText: 'Aceptar',



                allowOutsideClick: false,



                allowEscapeKey: false,



                allowEnterKey: false,



                stopKeydownPropagation: false,



                showConfirmButton: false,



                html: '<br><a href='+'index.php?acc=vHistoriaClinica&pid=$pid'+'>ACEPTAR</a>',



            })"."</script>";



            break;



        case 5:



            $id = trim($_GET['id']);



            $id = (int)($id);







            $Respid = $historiaClinica->obtenerPidHistoriaClinica($conx, $id);



            while($resultadoPid = $Respid->fetch_array()) {



                $pid = $resultadoPid['pid'];



            }



            $historiaClinica->eliminarHistoriaClinica($conx, $id);



            



            $CUATRO = <<<CUATRO



                <script language="JavaScript" type="text/javascript">



                <!--



                window.location="./index.php?acc=vHistoriaClinica&pid=$pid";



                -->



                </script>



            CUATRO;



            echo $CUATRO;



            break;



        case 6:



            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {



                $idHxClinica = trim($_GET['id']);



                $idHxClinica = (int)($idHxClinica);







                $Respid = $historiaClinica->obtenerPidHistoriaClinica($conx, $idHxClinica);



                while($resultadoPid = $Respid->fetch_array()) {



                    $pid = $resultadoPid['pid'];



                }







                $pexistencia = $historiaClinica->obtenerDatosPaciente($conx, $pid);



                $resDatos = $historiaClinica->obtenerFilaNomPaciente($conx, $pid);



                $datosNomPaciente = $historiaClinica->obtenerNomPaciente($conx, $pid);



                $existePrimeraCiru = $historiaClinica->obtenerDatosHistoriaClinica($conx, $idHxClinica);



                $resexistePrimeraCiru = $historiaClinica->obtenerFilaDatosHistoriaClinica($conx, $idHxClinica);



                require_once('./views/historia_clinica/vDetallesHxClinica.php');



            }



            break;



        case 7:
            $rol = $_SESSION['vsRol'];


            require_once('./views/historia_clinica/vAddHxClinica.php');



            break;



        case 8:



            date_default_timezone_set("America/El_Salvador");



            $pid = trim($_POST['pid']);



            $pid = (int)($pid);







            $usuario = $_SESSION['vsUser'];







            $fecha = date("Y-m-d");



            $hora = date("H:i");







            $consulta_por = trim($_POST['consulta_por']);



            $presenteenfermedad1a = trim($_POST['presenteenfermedad1a']);



            $pa1a = trim($_POST['pa1a']);



            $pulso1a = trim($_POST['pulso1a']);



            $fr1a = trim($_POST['fr1a']);



            $t1a = trim($_POST['t1a']);



            $estatura = trim($_POST['estatura']);



            $peso = trim($_POST['pesoahorita']);



            $complementofisico1a = trim($_POST['complementofisico1a']);



            $complementodiagnostico1a = trim($_POST['complementodiagnostico1a']);











            $antecedentes = trim($_POST['antecedentes']);



            $plan = trim($_POST['plan']);



            $observaciones = trim($_POST['observaciones']);







            $proximacita = trim($_POST['proximacita']);







            $cirugia_programada = trim($_POST['cirugiaprogramada']);



            $tipo_cirugia = trim($_POST['tipodecirugia']);











            $historiaClinica->agregarHistoriaClinica($conx, $pid, $fecha, $hora, $usuario, $consulta_por, $presentaEnfermedad, $pa1a, $pulso1a, $fr1a, $t1a, 

            $complementoFisico, $antecedentes, $plan, $observaciones, $cirugia_programada, $tipo_cirugia, $diagnostico_principal, 

            $complementoDiagnostico, $proximaCita, $estatura, $peso);







            echo "<script>"."Swal.fire({



                icon: 'success',



                title: 'Historia agregada exitosamente.',



                text: '',



                confirmButtonText: 'Aceptar',



                allowOutsideClick: false,



                allowEscapeKey: false,



                allowEnterKey: false,



                stopKeydownPropagation: false,



                showConfirmButton: false,



                html: '<br><a href='+'index.php?acc=vHistoriaClinica&pid=$pid'+'>ACEPTAR</a>',



            })"."</script>";



            break;



        case 9: //Detalles de control e interconsulta



            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {



                date_default_timezone_set("America/El_Salvador");



                $id = $_GET['id'];



                $id = (int)($id);



                $hoy = date("Y-m-d");







                $infoControl = $evolucionInterconsulta->obtenerControlesXIId($conx, $id);



                $resinfodelcontrol = $evolucionInterconsulta->obtenerFilaControlesXIId($conx, $id);



                require_once('./views/historia_clinica/vDetallesControl.php');



            }



            break;



        case 10:



            $id = trim($_GET['id']);



            $id = (int)($id);







            $Respid = $evolucionInterconsulta->obtenerPidDeControl($conx, $id);



            while($resultadoPid = $Respid->fetch_array()) {



                $pid = $resultadoPid['pid'];



            }







            $evolucionInterconsulta->eliminarControl($conx, $id);







            $CUATRO = <<<CUATRO



                <script language="JavaScript" type="text/javascript">



                <!--



                window.location="./index.php?acc=vHistoriaClinica&pid=$pid";



                -->



                </script>



            CUATRO;



            echo $CUATRO;



            break;



        case 11:
            $rol = $_SESSION['vsRol'];


            date_default_timezone_set("America/El_Salvador");



            if(array_key_exists('pid',$_GET) && $_GET['pid'] != "") {



                $pid = $_GET['pid'];



                $pid = (int)($pid);



                $hoy = date("Y-m-d");







                $listadoHxClinica = $historiaClinica->obtenerHistoriaClinica($conx, $pid);



                $existeHxClinica = $historiaClinica->obtenerFilaHistoriaClinica($conx, $pid);



                $pacienteExistencia = $evolucionInterconsulta->obtenerDatosPaciente($conx, $pid);



                $infoCirugias = $evolucionInterconsulta->obtenerCirugiasPaciente($conx, $pid, $hoy);



                $infoNutricion = $evolucionInterconsulta->obtenerPesoNutricion($conx, $pid, $hoy);



                $resInfoNutricion = $evolucionInterconsulta->obtenerFilaPesoNutricion($conx, $pid, $hoy);



                require_once('./views/historia_clinica/vAddSubsecuente.php');



            }



            break;



        case 12: //Ingresar Subsecuente



            date_default_timezone_set("America/El_Salvador");



            $idHxClinica = $_POST['hxClinica'];



            $pid = $_POST['pid'];



            $fecha = date("Y-m-d");



            $hora = date("H:i");



            $usuario = $_SESSION['vsUser'];



            $evolucion = $_POST['evolucion'];



            $pa = $_POST['pa'];



            $pulso = $_POST['pulso'];



            $fr = $_POST['fr'];



            $temp = $_POST['t'];



            $estatura = $_POST['estatura'];



            $peso = $_POST['pesoahorita'];



            $complementoFisico = $_POST['complementofisico'];



            $diagnostico = $_POST['diagnostico'];



            $plan = $_POST['plan'];



            $cirugiaProgramada = $_POST['cirugiaprogramada'];



            $tipoCirugia = $_POST['tipodecirugia'];



            $proximaCita = $_POST['proximacita'];



            $observaciones = $_POST['observaciones'];



            $tipoControl = "subsecuente";







            $evolucionInterconsulta->agregarSubsecuente($conx, $pid, $fecha, $hora, $usuario, $evolucion, $pa, $pulso, $fr, $temp, $estatura, $peso, $complementoFisico, $diagnostico, $plan, $cirugiaProgramada, $tipoCirugia, $proximaCita, $observaciones, $tipoControl, $idHxClinica);







            echo "<script>"."Swal.fire({



                icon: 'success',



                title: 'Consulta subsecuente agregada exitosamente.',



                text: '',



                confirmButtonText: 'Aceptar',



                allowOutsideClick: false,



                allowEscapeKey: false,



                allowEnterKey: false,



                stopKeydownPropagation: false,



                showConfirmButton: false,



                html: '<br><a href='+'index.php?acc=vHistoriaClinica&pid=$pid'+'>ACEPTAR</a>',



            })"."</script>";



            break;



        case 13: //Vista formulario de modificar subsecuente

            $rol = $_SESSION['vsRol'];

            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {



                date_default_timezone_set("America/El_Salvador");



                $id = $_GET['id'];



                $id = (int)($id);



                $hoy = date("Y-m-d");







                $infoControl = $evolucionInterconsulta->obtenerControlesXIId($conx, $id);



                $resinfodelcontrol = $evolucionInterconsulta->obtenerFilaControlesXIId($conx, $id);



                $diagnosticoHx = $evolucionInterconsulta->obtenerDiagnosticoHx($conx, $id);



                require_once('./views/historia_clinica/vModSubsecuente.php');



            }



            break;



        case 14: //Actualizar datos de subsecuente



            date_default_timezone_set("America/El_Salvador");



            $idHxClinica = $_POST['hxClinica'];



            $fecha = date("Y-m-d");



            $hora = date("H:i");



            $usuario = $_SESSION['vsUser'];



            $evolucion = $_POST['evolucion'];



            $pa = $_POST['pa'];



            $pulso = $_POST['pulso'];



            $fr = $_POST['fr'];



            $temp = $_POST['t'];



            $estatura = $_POST['estatura'];



            $peso = $_POST['pesoahorita'];



            $complementoFisico = $_POST['complementofisico'];



            $diagnostico = $_POST['diagnostico'];



            $plan = $_POST['plan'];



            $cirugiaProgramada = $_POST['cirugiaprogramada'];



            $tipoCirugia = $_POST['tipodecirugia'];



            $proximaCita = $_POST['proximacita'];



            $observaciones = $_POST['observaciones'];



            $idControl = $_POST['idControl'];



            $pid = $_POST['pid'];







            $evolucionInterconsulta->modificarControl($conx, $fecha, $hora, $usuario, $evolucion, $pa, $pulso, $fr, $temp, $estatura, $peso, $complementoFisico, $diagnostico, $plan, $cirugiaProgramada, $tipoCirugia, $proximaCita, $observaciones, $idHxClinica, $idControl);







            echo "<script>"."Swal.fire({



                icon: 'success',



                title: 'Consulta subsecuente modificada exitosamente.',



                text: '',



                confirmButtonText: 'Aceptar',



                allowOutsideClick: false,



                allowEscapeKey: false,



                allowEnterKey: false,



                stopKeydownPropagation: false,



                showConfirmButton: false,



                html: '<br><a href='+'index.php?acc=vHistoriaClinica&pid=$pid'+'>ACEPTAR</a>',



            })"."</script>";



            break;



        //========================================= INTERCONSULTAS ===============================================================



        case 15:
            $rol = $_SESSION['vsRol'];


            date_default_timezone_set("America/El_Salvador");



            $pid = $_GET['pid'];



            $hoy = date("Y-m-d");







            $pacienteExistencia = $evolucionInterconsulta->obtenerDatosPaciente($conx, $pid);



            $listadoIngresos = $interconsultas->obtenerDatosIngreso($conx, $pid);



            $infoCirugias = $evolucionInterconsulta->obtenerCirugiasPaciente($conx, $pid, $hoy);



            require_once('./views/historia_clinica/vAddInterconsulta.php');



            break;



        case 16:



            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {



                date_default_timezone_set("America/El_Salvador");



                $id = $_GET['id'];



                $id = (int)($id);



                $hoy = date("Y-m-d");







                $infoControl = $evolucionInterconsulta->obtenerControlesXIId($conx, $id);



                $resinfodelcontrol = $evolucionInterconsulta->obtenerFilaControlesXIId($conx, $id);



                require_once('./views/historia_clinica/vDetalleInterconsulta.php');



            }



        break;

        case 17:
            $rol = $_SESSION['vsRol'];
            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {



                date_default_timezone_set("America/El_Salvador");



                $id = $_GET['id'];



                $id = (int)($id);



                $hoy = date("Y-m-d");







                $infoControl = $evolucionInterconsulta->obtenerControlesXIId($conx, $id);



                $resinfodelcontrol = $evolucionInterconsulta->obtenerFilaControlesXIId($conx, $id);



                $diagnosticoHx = $evolucionInterconsulta->obtenerDiagnosticoHx($conx, $id);



                require_once('./views/historia_clinica/vModInterconsulta.php');



            }

        break;

        case 18:
            $rol = $_SESSION['vsRol'];

            date_default_timezone_set("America/El_Salvador");



            $pid = $_GET['pid'];



            $hoy = date("Y-m-d");





            $pacienteExistencia = $evolucionInterconsulta->obtenerDatosPaciente($conx, $pid);



            $listadoIngresos = $interconsultas->obtenerDatosIngreso($conx, $pid);



            $infoCirugias = $evolucionInterconsulta->obtenerCirugiasPaciente($conx, $pid, $hoy);



            require_once('./views/historia_clinica/vAddEvolucion.php');

        break;

        case 19:



            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {



                date_default_timezone_set("America/El_Salvador");



                $id = $_GET['id'];



                $id = (int)($id);



                $hoy = date("Y-m-d");







                $infoControl = $evolucionInterconsulta->obtenerControlesXIId($conx, $id);



                $resinfodelcontrol = $evolucionInterconsulta->obtenerFilaControlesXIId($conx, $id);



                require_once('./views/historia_clinica/vDetalleEvolucion.php');



            }



        break;

        case 20:
            $rol = $_SESSION['vsRol'];
            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {



                date_default_timezone_set("America/El_Salvador");



                $id = $_GET['id'];



                $id = (int)($id);



                $hoy = date("Y-m-d");







                $infoControl = $evolucionInterconsulta->obtenerControlesXIId($conx, $id);



                $resinfodelcontrol = $evolucionInterconsulta->obtenerFilaControlesXIId($conx, $id);



                $diagnosticoHx = $evolucionInterconsulta->obtenerDiagnosticoHx($conx, $id);



                require_once('./views/historia_clinica/vModEvolucion.php');



            }

        break;



        default:



            # code...



            break;



    }



?>