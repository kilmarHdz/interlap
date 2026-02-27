<?php

session_start();

require_once(__DIR__ . "/../../models/conexion-latin1.php");

require_once(__DIR__ . "/../../controllers/functions.php");

$id_cirugia = trim($_POST['id_cirugia']);
// echo '<span style="color: red;">INGRESANDO A REPORTES OPERATORIOS CONTROLLERS - ADD REPORTE OPERATORIO.PHP CON CIRUGIA ID: ' . $id_cirugia . '</span><br>';
if (array_key_exists('pid', $_POST) && $_POST['pid'] != "") {
    $usuario = $_SESSION['vsUser'];
    $id_cirugia = trim($_POST['id_cirugia']);
    $pid = trim($_POST['pid']);
    $pid = (int)($pid);
    $uno = $_POST['uno'];
    $dos = $_POST['dos'];
    $tres = $_POST['tres'];
    $cuatro = $_POST['cuatro'];
    $instrumentista = $_POST['cinco'];
    $anestesiadesdeehoras = $_POST['anestesiadesdeehoras'];
    $anestesiadesdeemin = $_POST['anestesiadesdeemin'];
    $anestesiahastaahoras = $_POST['anestesiahastaahoras'];
    $anestesiahastaamin = $_POST['anestesiahastaamin'];
    $operatoriodesdeehoras = $_POST['operatoriodesdeehoras'];
    $operatoriodesdeemin = $_POST['operatoriodesdeemin'];
    $operatoriohastaahoras = $_POST['operatoriohastaahoras'];
    $operatoriohastaamin = $_POST['operatoriohastaamin'];
    $otracirugia = $_POST['otracirugia'];
    $codigo = $_POST['codigo'];
    $postoperatorio = $_POST['postoperatorio'];
    $hallazgo = $_POST['hallazgo'];
    $tecnica = $_POST['tecnica'];
    $drenajes = $_POST['drenajes'];
    $especimenes = $_POST['especimenes'];
    $habitacion = $_POST['habitacion'];
    $registro = $_POST['registro'];
    $observaciones = $_POST['observaciones'];
    $dxpreopnew = $_POST['dxpreopnew'];
    $preoperatorio = $_POST['preoperatorio'];
    $fechareporte = $_POST['fechareporte'];

    if ($fechareporte == "") {

        echo "alert('La fecha del reporte es obligatoria');";

        exit();
    }



    $uno = ($uno);

    $dos = ($dos);

    $tres = ($tres);

    $cuatro = ($cuatro);

    $instrumentista = ($instrumentista);



    $anestesiadesdee = ($anestesiadesdeehoras . ":" . $anestesiadesdeemin);

    $anestesiahastaa = ($anestesiahastaahoras . ":" . $anestesiahastaamin);

    $operatoriodesdee = ($operatoriodesdeehoras . ":" . $operatoriodesdeemin);

    $operatoriohastaa = ($operatoriohastaahoras . ":" . $operatoriohastaamin);



    $otracirugia = ($otracirugia);

    $codigo = ($codigo);

    $postoperatorio = ($postoperatorio);

    $hallazgo = ($hallazgo);

    $tecnica = ($tecnica);

    $drenajes = ($drenajes);

    $especimenes = ($especimenes);

    $habitacion = ($habitacion);

    $registro = ($registro);

    $observaciones = ($observaciones);

    $dxpreopnew = ($dxpreopnew);

    $preoperatorio = ($preoperatorio);

    $fechareporte = ($fechareporte);



    //$fecha = date("Y-m-d");

    $fechadehoyy = date("Y-m-d");

    $hora = date("H:i");



    $insertar = "INSERT INTO operatorio (pid,id_cirugia,fecha,hora,fecha_reporte,usuario,cirujano,primer_ayudante,segundo_ayudante,anestesiologo,instrumentista,anestesiadesdee,anestesiahastaa,operatoriodesdee,operatoriohastaa,otracirugia,codigo,postoperatorio,hallazgo,tecnica,drenajes,especimenes,habitacion,registro,observaciones,dxpreopnew,preoperatorio) VALUES ('$pid','$id_cirugia','$fechareporte','$hora','$fechadehoyy','$usuario','$uno','$dos','$tres','$cuatro','$instrumentista','$anestesiadesdee','$anestesiahastaa','$operatoriodesdee','$operatoriohastaa','$otracirugia','$codigo','$postoperatorio','$hallazgo','$tecnica','$drenajes','$especimenes','$habitacion','$registro','$observaciones','$dxpreopnew','$preoperatorio')";



    $insertar2 = mysqli_query($conx, $insertar);



    $CUATRO = <<<CUATRO

            window.location="index.php?acc=vReportes_Operatorios&pid=$pid";

        CUATRO;

    echo $CUATRO;



    exit();
} else {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}
