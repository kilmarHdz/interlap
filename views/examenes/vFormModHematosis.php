<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div class="right_content">

    <?php

        if(array_key_exists('ordenid',$_GET) && $_GET['ordenid'] != ""){

            if ($resdatos < 1){

                $regenerar = <<<REGEN

                    No existe esta Orden de Laboratorio<br /><br />

                REGEN;

                echo $regenerar;

                exit();

            }else{

                while($data = $res1->fetch_array()){

                    $pid = $data['pid'];

                    $orden_id = $data['ordenid'];

                    $doctor = $data['doctor'];

                    $esteuser = $data['usuario'];



                    $res2 = $obj->ObtenerUsuarioLogin($conx, $esteuser);

                    $resnombreusuario = $obj->ObtenerCantUsuarioLogin($conx, $esteuser);



                    if($resnombreusuario > 0){

                        while($esteusuario = $res2->fetch_array()){

                            $nombre = $esteusuario['nombre'];

                            $apellido = $esteusuario['apellido'];

                            $mostrarusuario = $nombre." ".$apellido;

                        }

                    }else{

                        $mostrarusuario = "";

                    }



                    $mostrarfecha = fechaok($data['fecha']);



                    $res3 = $obj->ObtenerPacienteID($conx, $pid);

                    while($info = $res3->fetch_array()){

                        $nombre1 = $info['nombre1'];

                        $nombre2 = $info['nombre2'];

                        $apellido1 = $info['apellido1'];

                        $apellido2 = $info['apellido2'];

                    }





                    echo <<<REGEN

                        <div align="center" class="tituloverde">Agregar Resultados de Examen de <b>$nombre1 $nombre2 $apellido1 $apellido2</b></div><br />

                        <div align="center">

                            <a href="index.php?acc=exp&pid=$pid"><img src='./assets/images/verexp.png' /></a>

                            <a href="index.php?acc=vAddExamenes&ordenid=$ordenid&pid=$pid"><img src='./assets/images/ver_exams_orden.png' /></a>

                        </div><br />

                        <div align="center"><b>Examen de Laboratorio creado el $mostrarfecha</b> por $mostrarusuario ($esteuser)</div><br />

                    REGEN;



                    //---------------- MOSTRAR FORMULARIO ---------------------------------------

                    echo "<div class='recuadrogris'>";

                        echo "<form name='mod_hematosis' id='mod_hematosis' action='index.php?acc=update_exam_hematosis' method='POST'>";

                        $res4 = $obj->ObtenerResultadosExamenes($conx, $id);



                            $estecontador = 0;



                            while($estosdatos = $res4->fetch_array()){

                                $id = $estosdatos['id'];

                                $examen1 = $estosdatos['examen1'];

                                $resultado1 = $estosdatos['resultado1'];

                                $examen2 = $estosdatos['examen2'];

                                $resultado2 = $estosdatos['resultado2'];

                                $examen3 = $estosdatos['examen3'];

                                $resultado3 = $estosdatos['resultado3'];

                                $examen4 = $estosdatos['examen4'];

                                $resultado4 = $estosdatos['resultado4'];

                                $examen5 = $estosdatos['examen5'];

                                $resultado5 = $estosdatos['resultado5'];

                                $examen6 = $estosdatos['examen6'];

                                $resultado6 = $estosdatos['resultado6'];

                                $examen7 = $estosdatos['examen7'];

                                $resultado7 = $estosdatos['resultado7'];

                                $examen8 = $estosdatos['examen8'];

                                $resultado8 = $estosdatos['resultado8'];

                                $examen9 = $estosdatos['examen9'];

                                $resultado9 = $estosdatos['resultado9'];

                                $examen10 = $estosdatos['examen10'];

                                $resultado10 = $estosdatos['resultado10'];

                                $examen11 = $estosdatos['examen11'];

                                $resultado11 = $estosdatos['resultado11'];

                                $examen12 = $estosdatos['examen12'];

                                $resultado12 = $estosdatos['resultado12'];

                                $examen13 = $estosdatos['examen13'];

                                $resultado13 = $estosdatos['resultado13'];

                                $examen14 = $estosdatos['examen14'];

                                $resultado14 = $estosdatos['resultado14'];



                                switch ($examen1) {

                                    case 'Antitrombina III':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> %<br /><br />";

                                    break;



                                    case 'Factores de Coagulacion':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Fibrinogeno':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Generacion de Tromboplastina':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Plasminogeno':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Proteina C':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Proteina S':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Tiempo y Valor de Protrombina':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> seg<br /><br />";

                                    break;



                                    case 'INR':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> xmm^3<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen2) {

                                    case 'Factores de Coagulacion':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Fibrinogeno':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Generacion de Tromboplastina':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Plasminogeno':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Proteina C':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Proteina S':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Tiempo y Valor de Protrombina':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> seg<br /><br />";

                                    break;



                                    case 'INR':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> xmm^3<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen3) {

                                    case 'Fibrinogeno':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Generacion de Tromboplastina':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Plasminogeno':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Proteina C':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Proteina S':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Tiempo y Valor de Protrombina':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> seg<br /><br />";

                                    break;



                                    case 'INR':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'>  xmm^3<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen4) {

                                    case 'Generacion de Tromboplastina':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Plasminogeno':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Proteina C':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Proteina S':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Tiempo y Valor de Protrombina':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> seg<br /><br />";

                                    break;



                                    case 'INR':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> xmm^3<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen5) {

                                    case 'Plasminogeno':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Proteina C':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Proteina S':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Tiempo y Valor de Protrombina':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> seg<br /><br />";

                                    break;



                                    case 'INR':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> xmm^3/l<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen6) {

                                    case 'Proteina C':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Proteina S':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Tiempo y Valor de Protrombina':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> seg<br /><br />";

                                    break;



                                    case 'INR':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> xmm^3<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen7) {

                                    case 'Proteina S':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/L<br /><br />";

                                    break;



                                    case 'Tiempo y Valor de Protrombina':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> seg<br /><br />";

                                    break;



                                    case 'INR':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> xmm^3<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen8) {

                                    case 'Tiempo y Valor de Protrombina':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> seg<br /><br />";

                                    break;



                                    case 'INR':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> xmm^3<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen9) {

                                    case 'INR':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9 value='".$resultado9."' size='5'> xmm^3<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen10) {

                                    case 'Recuento de Plaquetas':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10 value='".$resultado10."' size='5'> xmm^3<br /><br />";

                                    break;



                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen11) {

                                    case 'Retraccion del Coagulo en 24h.':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> min<br /><br />";

                                    break;



                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen12) {

                                    case 'Tiempo de Tromb. Parc. Activ. TTPA':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> seg<br /><br />";

                                    break;



                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen13) {

                                    case 'Tiempo Coagulacion':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> Minutos<br /><br />";

                                    break;



                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen14) {

                                    case 'Tiempo Sangramiento Ivy':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> min<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }





                                $estecontador++;

                            }



                            echo "<input type='hidden' name='id' id='id' value='".$id."'>";

                            echo "<input type='hidden' name='pid' id='pid' value='".$pid."'>";

                            echo "<input type='hidden' name='ordenid' id='ordenid' value='".$ordenid."'>";

                            echo "<input type='submit' name='addexamenes' id='addexamenes' class='new_btn_principal' value='Modificar Resultados'>";

                        echo "</form>";

                    echo "</div>";

                    echo "<br />";

                }

            }

        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }

    ?>

</div>