<?php

session_start();

require_once(__DIR__ . "/../../models/conexion-latin1.php");

require_once(__DIR__ . "/../../controllers/functions.php");


// $id = $_POST['id'];
// echo "<span style='color:brown;'>ID:$id</span>";
if (array_key_exists('id', $_POST) && $_POST['id'] != "") {

    $id = trim($_POST['id']);

    $id = (int)($id);
    $id_cirugia = trim($_POST['id_cirugia']);
    $id_cirugia = (int)($id_cirugia);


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



    $pid = unresmas(mysqli_query($conx, "select pid from operatorio where id='$id'"), 0);



    $mod = "UPDATE operatorio SET cirujano='$uno',primer_ayudante='$dos',segundo_ayudante='$tres',anestesiologo='$cuatro',instrumentista='$instrumentista',anestesiadesdee='$anestesiadesdee',anestesiahastaa='$anestesiahastaa',operatoriodesdee='$operatoriodesdee',operatoriohastaa='$operatoriohastaa',otracirugia='$otracirugia',codigo='$codigo',postoperatorio='$postoperatorio',hallazgo='$hallazgo',tecnica='$tecnica',drenajes='$drenajes',especimenes='$especimenes',habitacion='$habitacion',registro='$registro',observaciones='$observaciones',dxpreopnew='$dxpreopnew',fecha='$fechareporte',preoperatorio='$preoperatorio' WHERE id='$id'";

    $mod2 = mysqli_query($conx, $mod);



    $CUATRO = <<<CUATRO

            window.location="index.php?acc=vVerReporteOperatorio&id=$id&id_cirugia=$id_cirugia";

        CUATRO;

    echo $CUATRO;



    exit();
} else {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}
