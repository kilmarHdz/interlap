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

                            <a href="index.php?acc=vAddExamenes&ordenid=$ordenid"><img src='./assets/images/ver_exams_orden.png' /></a>

                        </div><br />

                        <div align="center">Examen de Laboratorio creado el <b>$mostrarfecha</b> por <b>$mostrarusuario ($esteuser)</b></div><br />

                    REGEN;

                        



                    //---------------- MOSTRAR FORMULARIO ---------------------------------------



                    echo "<div class='recuadrogris'>";

                        echo "<form name='mod_hematologia' id='mod_hematologia' action='index.php?acc=update_exam_hematologia' method='POST'>";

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



                                switch ($examen1) {

                                    case 'Eosinofilos en Sangre':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> %<br /><br />";

                                    break;



                                    case 'Eritrosedimentacion':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mm/Hora<br /><br />";

                                    break;



                                    case 'Falciformismo':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Hb. y Ht.':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Leucograma':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> %<br /><br />";

                                    break;



                                    case 'Plaquetas':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> 10^9/l<br /><br />";

                                    break;



                                    case 'Plasmoidum (Gota Gruesa)':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Reticulocitos':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> %<br /><br />";

                                    break;



                                    case 'Sangre Periferica':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen2) {

                                    case 'Eosinofilos en Sangre':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> %<br /><br />";

                                    break;



                                    case 'Eritrosedimentacion':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mm/Hora<br /><br />";

                                    break;



                                    case 'Falciformismo':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Hb. y Ht.':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Leucograma':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> %<br /><br />";

                                    break;



                                    case 'Plaquetas':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> 10^9/l<br /><br />";

                                    break;



                                    case 'Plasmoidum (Gota Gruesa)':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Reticulocitos':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> %<br /><br />";

                                    break;



                                    case 'Sangre Periferica':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen3) {

                                    case 'Eosinofilos en Sangre':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> %<br /><br />";

                                    break;



                                    case 'Eritrosedimentacion':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mm/Hora<br /><br />";

                                    break;



                                    case 'Falciformismo':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Hb. y Ht.':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Leucograma':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> %<br /><br />";

                                    break;



                                    case 'Plaquetas':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> 10^9/l<br /><br />";

                                    break;



                                    case 'Plasmoidum (Gota Gruesa)':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Reticulocitos':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> %<br /><br />";

                                    break;



                                    case 'Sangre Periferica':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen4) {

                                    case 'Eosinofilos en Sangre':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> %<br /><br />";

                                    break;



                                    case 'Eritrosedimentacion':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mm/Hora<br /><br />";

                                    break;



                                    case 'Falciformismo':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Hb. y Ht.':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Leucograma':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> %<br /><br />";

                                    break;



                                    case 'Plaquetas':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> 10^9/l<br /><br />";

                                    break;



                                    case 'Plasmoidum (Gota Gruesa)':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Reticulocitos':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> %<br /><br />";

                                    break;



                                    case 'Sangre Periferica':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen5) {

                                    case 'Eosinofilos en Sangre':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> %<br /><br />";

                                    break;



                                    case 'Eritrosedimentacion':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mm/Hora<br /><br />";

                                    break;



                                    case 'Falciformismo':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Hb. y Ht.':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Leucograma':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> %<br /><br />";

                                    break;



                                    case 'Plaquetas':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> 10^9/l<br /><br />";

                                    break;



                                    case 'Plasmoidum (Gota Gruesa)':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Reticulocitos':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> %<br /><br />";

                                    break;



                                    case 'Sangre Periferica':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen6) {

                                    case 'Eosinofilos en Sangre':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> %<br /><br />";

                                    break;



                                    case 'Eritrosedimentacion':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mm/Hora<br /><br />";

                                    break;



                                    case 'Falciformismo':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Hb. y Ht.':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Leucograma':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> %<br /><br />";

                                    break;



                                    case 'Plaquetas':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> 10^9/l<br /><br />";

                                    break;



                                    case 'Plasmoidum (Gota Gruesa)':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Reticulocitos':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> %<br /><br />";

                                    break;



                                    case 'Sangre Periferica':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen7) {

                                    case 'Eosinofilos en Sangre':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> %<br /><br />";

                                    break;



                                    case 'Eritrosedimentacion':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mm/Hora<br /><br />";

                                    break;



                                    case 'Falciformismo':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Hb. y Ht.':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Leucograma':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> %<br /><br />";

                                    break;



                                    case 'Plaquetas':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> 10^9/l<br /><br />";

                                    break;



                                    case 'Plasmoidum (Gota Gruesa)':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Reticulocitos':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> %<br /><br />";

                                    break;



                                    case 'Sangre Periferica':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen8) {

                                    case 'Eosinofilos en Sangre':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> %<br /><br />";

                                    break;



                                    case 'Eritrosedimentacion':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mm/Hora<br /><br />";

                                    break;



                                    case 'Falciformismo':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Hb. y Ht.':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Leucograma':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> %<br /><br />";

                                    break;



                                    case 'Plaquetas':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> 10^9/l<br /><br />";

                                    break;



                                    case 'Plasmoidum (Gota Gruesa)':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Reticulocitos':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> %<br /><br />";

                                    break;



                                    case 'Sangre Periferica':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen9) {

                                    case 'Eosinofilos en Sangre':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9 value='".$resultado9."' size='5'> %<br /><br />";

                                    break;



                                    case 'Eritrosedimentacion':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mm/Hora<br /><br />";

                                    break;



                                    case 'Falciformismo':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Hb. y Ht.':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Leucograma':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> %<br /><br />";

                                    break;



                                    case 'Plaquetas':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> 10^9/l<br /><br />";

                                    break;



                                    case 'Plasmoidum (Gota Gruesa)':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Reticulocitos':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> %<br /><br />";

                                    break;



                                    case 'Sangre Periferica':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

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