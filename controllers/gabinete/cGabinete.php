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

    require_once("./models/gabinete/mGabinete.php");

    require_once("./controllers/functions.php");



    $obj = new Gabinete();

    switch ($ac_exams_gabinete) {

        case 1: //Mostrar la vista de Exámenes de Gabinete.

            $pid = $_GET['pid'];

            $pid = (int)($pid);



            $user = $_SESSION['vsUser'];

            $rol = $_SESSION['vsRol'];



            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



            $resultado2 = $obj->ObtenerOrdenesGabinetePID($conx, $pid);

            $resver = $obj->ObtenerCantOrdenesGabinetePID($conx, $pid);



            require("./views/gabinete/vGabinete.php");

            break;

        case 2: //Ir a la vista de Agregar Estudio de Gabinete.

            $pid = $_GET['pid'];

            $pid = (int)($pid);



            $user = $_SESSION['vsUser'];



            require("./views/gabinete/vFormAddEstudioGabinete.php");

            break;

        case 3: //Agregar el Estudio de Gabinete al sistema.

            $pid = $_POST['pid'];

            $user = $_SESSION['vsUser'];

            $fecha = date("Y-m-d");

            $r = array();

            $r = $_POST['r'];



            $rx = array();

            $j = 0;

            foreach ($r as $examsGab) {

                if($examsGab != ""){

                    $rx[$j] = $examsGab;

                    $j++;

                }

            }



            $rxnum = count($rx);



            $inforden = mysqli_query($conx,"select max(ordenid) from rayosx2");

            $resinforden = unresmas($inforden,0);



            if ($resinforden == ""){

                $ordenid = 1;

            }else{

                $ordenid = $resinforden+1;

            }



            try {

                // Agregar a rayosx2

                mysqli_query($conx,"insert into rayosx2 (pid,ordenid,fecha,datosclinicos,usuario) values ('$pid','$ordenid','$fecha','','$user')");



                //Agregar a rayosx

                for($i=0;$i<$rxnum;$i++){

                    $esterx = $rx[$i];

                    mysqli_query($conx,"insert into rayosx (ordenid,examen,texto) values ('$ordenid','$esterx','')");

                }

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Estuidos de Gabinete agregados exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vGabineteExams&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Estudios de Gabinete.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vGabineteExams&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Imprimir la orden de exámenes de gabinete.

            $ordenid = $_GET['ordenid'];

            $ordenid = (int)($ordenid);



            $resultado1 = $obj->ObtenerOrdenGabineteID($conx, $ordenid);

            $resinfo = $obj->ObtenerCantOrdenGabineteID($conx, $ordenid);



            require("./views/gabinete/vImprimirOrdenGabinete.php");

            break;

        case 5: //Eliminar orden de gabinete.

            $ordenid = $_GET['ordenid'];

            $ordenid = (int)($ordenid);



            $pid = unresmas(mysqli_query($conx,"select pid from rayosx2 where ordenid='$ordenid'"),0);



            $obj->EliminarOrdenGabinete($conx, $ordenid);

            $obj->EliminarExamenesOrdenGabinete($conx, $ordenid);



            echo "<script>"."window.location.replace('index.php?acc=vGabineteExams&pid=$pid');"."</script>";

            break;

        case 6: //Agregar imágenes en el estudio de gabinete.

            $ordenid = $_GET['ordenid'];

            $ordenid = (int)($ordenid);



            $pid = $_GET['pid'];

            $pid = (int)($pid);



            require("./views/gabinete/vFormAddFotosEstGabinete.php");

            break;

        case 7: //Formulario para modificar los resultados del Estudio de Gabinete.

            $ordenid = $_GET['ordenid'];

            $ordenid = (int)($ordenid);



            $resultado1 = $obj->ObtenerOrdenGabineteID($conx, $ordenid);

            $resdatos = $obj->ObtenerCantOrdenGabineteID($conx, $ordenid);



            require("./views/gabinete/vFormModGabinete.php");

            break;

        case 8: //Modificar los resultados del Estudio de Gabinete.

            $pid = trim($_POST['pid']);

            $pid = (int)($pid);



            $resultados = array();

            $resultados = $_POST['resultados'];

            $resultcantidad = count($resultados);



            $id = array();

            $id = $_POST['id'];

            $idcantidad = count($id);



            $vt = array();

            $vt = $_POST['vt'];



            $vc = array();

            $vc = $_POST['vc'];



            $fev1 = array();

            $fev1 = $_POST['fev1'];



            $fev1vc = array();

            $fev1vc = $_POST['fev1vc'];



            $fe = array();

            $fe = $_POST['fe'];



            $fa = array();

            $fa = $_POST['fa'];



            $mv = array();

            $mv = $_POST['mv'];



            $pv = array();

            $pv = $_POST['pv'];



            $hp = array();

            $hp = $_POST['hp'];



            if($resultcantidad == $idcantidad){                

                for($i=0;$i<$idcantidad;$i++){

                    $esteid = (int)($id[$i]);

                    $esteresultado = ($resultados[$i]);

                    $estevt = ($vt[$i]);

                    $estevc = ($vc[$i]);

                    $estefev1 = ($fev1[$i]);

                    $estefev1vc = ($fev1vc[$i]);

                    

                    $estefe = ($fe[$i]);

                    $estefa = ($fa[$i]);

                    $estemv = ($mv[$i]);

                    

                    $estepv = ($pv[$i]);

                    $estehp = ($hp[$i]);

                

                    $obj->ModificarEstudioGab($conx, $esteresultado, $estevt, $estevc, $estefev1, $estefev1vc, $estefe, $estefa, $estemv, $estepv, $estehp, $esteid);

                }



                try {

                    echo "<script>"."Swal.fire({

                        icon: 'success',

                        title: 'Exámenes de Gabinete modificados exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vGabineteExams&pid=$pid'+'>ACEPTAR</a>',

                    })"."</script>";

                } catch (Exception $e) {

                    echo "<script>"."Swal.fire({

                        icon: 'error',

                        title: 'Error al modificar Exámenes de Gabinete.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vGabineteExams&pid=$pid'+'>ACEPTAR</a>',

                    })"."</script>";

    

                    $e->getMessage();

                }

            }

            break;

        case 9: //Ver vista de miniaturas con las imagenes.

            $ordenid = (int)($ordenid);

            $pid = (int)($pid);



            $user = $_SESSION['vsUser'];

            $rol = $_SESSION['vsRol'];



            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



            $resultado2 = $obj->ObtenerFotosEstudioPID($conx, $pid, $ordenid);

            $existencia = $obj->ObtenerCantFotosEstudioPID($conx, $pid, $ordenid);



            require("./views/gabinete/vVerFotosEstudiosGab.php");

            break;

        case 10: //Ver los Estudios de Gabinete pasados.

            $estudioid = ($estudioid);



            $user = $_SESSION['vsUser'];

            $rol = $_SESSION['vsRol'];



            $resultado1 = $obj->ObtenerOrdenGabinete($conx, $estudioid);

            while ($datos = $resultado1->fetch_array()){

                $fecha = $datos['fecha'];

                $ordenid = $datos['ordenid'];

                $pid = $datos['pid'];

                $datosclinicos = $datos['datosclinicos'];

                $esteuser = $datos['usuario'];

            }



            $resver = $obj->ObtenerCantOrdenGabinete($conx, $estudioid);



            $resultado2 = $obj->ObtenerNombreUser($conx, $esteuser);

            $resnombreusuario = $obj->ObtenerCantNombreUser($conx, $esteuser);



            if($resnombreusuario > 0){

                while($esteusuario = $resultado2->fetch_array()){

                    $nombre = $esteusuario['nombre'];

                    $apellido = $esteusuario['apellido'];

                    $mostrarusuario = $nombre." ".$apellido;

                }

            }else{

                $mostrarusuario = "";

            }



            $resultado3 = $obj->ObtenerExamenesOrdenGabinete($conx, $ordenid);



            $resultado4 = $obj->ObtenerPacienteID($conx, $pid);

            while($info = $resultado4->fetch_array()){

                $nombre1 = $info['nombre1'];

                $nombre2 = $info['nombre2'];

                $apellido1 = $info['apellido1'];

                $apellido2 = $info['apellido2'];

            }



            $resultado5 = $obj->ObtenerExamenesOrdenGabinete($conx, $ordenid);

            $cantdatosexamen = $obj->ObtenerCantExamenesOrdenGabinete($conx, $ordenid);



            require("./views/gabinete/vVerInfoEstudio.php");

            break;

        case 11: //Borrar imagen del Estudio.

            $id = $_GET['id'];

            $id = (int)($id);



            $pid = unresmas(mysqli_query($conx,"select pid from imgs_gabinete where id='$id'"),0);

            $ordenid = unresmas(mysqli_query($conx,"select ordenid from imgs_gabinete where id='$id'"),0);

            $nombrefoto = unresmas(mysqli_query($conx,"select nombre from imgs_gabinete where id='$id'"),0);



            $rutaArchivo = 'gabinete/'.$nombrefoto;

            $rutaCompleta = __DIR__ . '/' . $rutaArchivo;



            unlink($rutaCompleta);



            $obj->EliminarImagenEstudio($conx, $id);



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vVerFotosEstudiosGab&ordenid=$ordenid&pid=$pid";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        case 12: //Formulario para modificar los resultados del Estudio de Gabinete buscado.

            $ordenid = $_GET['ordenid'];

            $ordenid = (int)($ordenid);



            $resultado1 = $obj->ObtenerOrdenGabineteID($conx, $ordenid);

            $resdatos = $obj->ObtenerCantOrdenGabineteID($conx, $ordenid);



            require("./views/gabinete/vFormModGabinete2.php");

            break;

        case 13: //Modificar los resultados del Estudio de Gabinete buscado.

            $pid = trim($_POST['pid']);

            $pid = (int)($pid);



            $ordenid = $_POST['ordenid'];

            $ordenid = (int)($ordenid);



            $resultados = array();

            $resultados = $_POST['resultados'];

            $resultcantidad = count($resultados);



            $id = array();

            $id = $_POST['id'];

            $idcantidad = count($id);



            $vt = array();

            $vt = $_POST['vt'];



            $vc = array();

            $vc = $_POST['vc'];



            $fev1 = array();

            $fev1 = $_POST['fev1'];



            $fev1vc = array();

            $fev1vc = $_POST['fev1vc'];



            $fe = array();

            $fe = $_POST['fe'];



            $fa = array();

            $fa = $_POST['fa'];



            $mv = array();

            $mv = $_POST['mv'];



            $pv = array();

            $pv = $_POST['pv'];



            $hp = array();

            $hp = $_POST['hp'];



            if($resultcantidad == $idcantidad){                

                for($i=0;$i<$idcantidad;$i++){

                    $esteid = (int)($id[$i]);

                    $esteresultado = ($resultados[$i]);

                    $estevt = ($vt[$i]);

                    $estevc = ($vc[$i]);

                    $estefev1 = ($fev1[$i]);

                    $estefev1vc = ($fev1vc[$i]);

                    

                    $estefe = ($fe[$i]);

                    $estefa = ($fa[$i]);

                    $estemv = ($mv[$i]);

                    

                    $estepv = ($pv[$i]);

                    $estehp = ($hp[$i]);



                    $obj->ModificarEstudioGab($conx, $esteresultado, $estevt, $estevc, $estefev1, $estefev1vc, $estefe, $estefa, $estemv, $estepv, $estehp, $esteid);

                }



                try {

                    echo "<script>"."Swal.fire({

                        icon: 'success',

                        title: 'Estudio de Gabinete modificado exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vVerInfoEstudio&id=$ordenid'+'>ACEPTAR</a>',

                    })"."</script>";

                } catch (Exception $e) {

                    echo "<script>"."Swal.fire({

                        icon: 'error',

                        title: 'Error al modificar Estudio de Gabinete.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vVerInfoEstudio&id=$ordenid'+'>ACEPTAR</a>',

                    })"."</script>";

    

                    $e->getMessage();

                }

            }

            break;

        case 14: //Agregar imágenes en el estudio de gabinete buscado.

            $ordenid = $_GET['ordenid'];

            $ordenid = (int)($ordenid);



            $pid = $_GET['pid'];

            $pid = (int)($pid);



            require("./views/gabinete/vFormAddFotosEstGabinete2.php");

            break;

        case 15: //Mostar la vista de las Fotos 
            $pid= $_GET['pid'];
            $pid = (int)($pid);
            $ordenid = $_GET['ordenid'];
            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);
            $resultado2 = $obj->ObtenerFotosPID($conx, $pid);
            $resultado3 = $obj->ObtenerExamenesOrdenGabinete($conx, $ordenid);
            require("./views/gabinete/vImagenesGabinete.php");
            break;
        case 16: //Eliminar Foto 
            $ordenid = $_GET['ordenid'];
            $ordenid = (int)($ordenid);
            $id = $_GET['id'];
            $id = (int)($id);
            $pid = unresmas(mysqli_query($conx,"select pid from rayosx2 where ordenid='$ordenid'"),0);
            $nombrefoto = unresmas(mysqli_query($conx,"select nombre from imgs_gabinete where ordenid='$ordenid'"),0);

            $rutaArchivo = '../.'. $nombrefoto;
            $rutaCompleta = __DIR__ . '/' . $rutaArchivo;

            // Verificar si el archivo existe antes de intentar eliminarlo
            if (file_exists($rutaCompleta)) {
                unlink($rutaCompleta);

                // Obtener la carpeta contenedora
                $carpeta = dirname($rutaCompleta);

                // Verificar si la carpeta está vacía
                if (is_dir($carpeta) && count(scandir($carpeta)) === 2) { // Solo "." y ".."
                    rmdir($carpeta); // Eliminar la carpeta vacía
                }
            }
            
            $obj->EliminarFoto($conx, $ordenid, $id);
            $redirect = <<<REDIRECT
                <script type="text/javascript" language="javascript">
                    top.location.href="index.php?acc=vImagenesGabinete&pid=$pid&ordenid=$ordenid";
                </script>
            REDIRECT;
            echo $redirect;
            break;
        default:

            # code...

            break;

    }

?>