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

                        echo "<form name='mod_quimica_sanguinea' id='mod_quimica_sanguinea' action='index.php?acc=update_exam_quimica_sanguinea' method='POST'>";

                            $res4 = $obj->ObtenerResultadosExamenes($conx, $id);



                            $estecontador = 0;



                            while($estosdatos = $res4->fetch_array()){

                                $id = $estosdatos['id'];

                                $examen1 = $estosdatos['examen1']; $resultado1 = $estosdatos['resultado1'];

                                $examen2 = $estosdatos['examen2']; $resultado2 = $estosdatos['resultado2'];

                                $examen3 = $estosdatos['examen3']; $resultado3 = $estosdatos['resultado3'];

                                $examen4 = $estosdatos['examen4']; $resultado4 = $estosdatos['resultado4'];

                                $examen5 = $estosdatos['examen5']; $resultado5 = $estosdatos['resultado5'];

                                $examen6 = $estosdatos['examen6']; $resultado6 = $estosdatos['resultado6'];

                                $examen7 = $estosdatos['examen7']; $resultado7 = $estosdatos['resultado7'];

                                $examen8 = $estosdatos['examen8']; $resultado8 = $estosdatos['resultado8'];

                                $examen9 = $estosdatos['examen9']; $resultado9 = $estosdatos['resultado9'];

                                $examen10 = $estosdatos['examen10']; $resultado10 = $estosdatos['resultado10'];

                                $examen11 = $estosdatos['examen11']; $resultado11 = $estosdatos['resultado11'];

                                $examen12 = $estosdatos['examen12']; $resultado12 = $estosdatos['resultado12'];

                                $examen13 = $estosdatos['examen13']; $resultado13 = $estosdatos['resultado13'];

                                $examen14 = $estosdatos['examen14']; $resultado14 = $estosdatos['resultado14'];

                                $examen15 = $estosdatos['examen15']; $resultado15 = $estosdatos['resultado15'];

                                $examen16 = $estosdatos['examen16']; $resultado16 = $estosdatos['resultado16'];

                                $examen17 = $estosdatos['examen17']; $resultado17 = $estosdatos['resultado17'];

                                $examen18 = $estosdatos['examen18']; $resultado18 = $estosdatos['resultado18'];

                                $examen19 = $estosdatos['examen19']; $resultado19 = $estosdatos['resultado19'];

                                $examen20 = $estosdatos['examen20']; $resultado20 = $estosdatos['resultado20'];

                                $examen21 = $estosdatos['examen21']; $resultado21 = $estosdatos['resultado21'];

                                $examen22 = $estosdatos['examen22']; $resultado22 = $estosdatos['resultado22'];

                                $examen23 = $estosdatos['examen23']; $resultado23 = $estosdatos['resultado23'];

                                $examen24 = $estosdatos['examen24']; $resultado24 = $estosdatos['resultado24'];

                                $examen25 = $estosdatos['examen25']; $resultado25 = $estosdatos['resultado25'];

                                $examen26 = $estosdatos['examen26']; $resultado26 = $estosdatos['resultado26'];

                                $examen27 = $estosdatos['examen27']; $resultado27 = $estosdatos['resultado27'];

                                $examen28 = $estosdatos['examen28']; $resultado28 = $estosdatos['resultado28'];

                                $examen29 = $estosdatos['examen29']; $resultado29 = $estosdatos['resultado29'];

                                $examen30 = $estosdatos['examen30']; $resultado30 = $estosdatos['resultado30'];

                                $examen31 = $estosdatos['examen31']; $resultado31 = $estosdatos['resultado31'];



                                switch ($examen1) {

                                    case 'Acido Folico':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> ng/dL<br /><br />";

                                    break;



                                    case 'Acido Urico':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Albumina':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Total':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Calcio':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Captación de Hierro':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Cloro':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Colesterol Baja Densidad-LDL':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Alta Densidad-HDL':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Total':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen2) {

                                    case 'Acido Urico':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Albumina':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Total':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Calcio':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Captación de Hierro':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Cloro':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Colesterol Baja Densidad-LDL':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Alta Densidad-HDL':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Total':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen3) {

                                    case 'Albumina':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> g/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Total':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Calcio':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Captación de Hierro':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Cloro':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Colesterol Baja Densidad-LDL':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Alta Densidad-HDL':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Total':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen4) {

                                    case 'Bilirrubina Total':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Calcio':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Captación de Hierro':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Cloro':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Colesterol Baja Densidad-LDL':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Alta Densidad-HDL':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Total':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen5) {

                                    case 'Calcio':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Captación de Hierro':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Cloro':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Colesterol Baja Densidad-LDL':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Alta Densidad-HDL':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Total':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen6) {

                                    case 'Captación de Hierro':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Cloro':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Colesterol Baja Densidad-LDL':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Alta Densidad-HDL':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Total':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen5' id='examen6' value='".$resultado6."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen7) {

                                    case 'Cloro':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Colesterol Baja Densidad-LDL':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Alta Densidad-HDL':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Total':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen8) {

                                    case 'Colesterol Baja Densidad-LDL':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Alta Densidad-HDL':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Total':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen9) {

                                    case 'Colesterol Alta Densidad-HDL':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Colesterol Total':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen10) {

                                    case 'Colesterol Total':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Creatinina':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen11) {

                                    case 'Creatinina':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen12) {

                                    case 'Depuracion Creatinina':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> ml/min<br /><br />";

                                    break;



                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen13) {

                                    case 'Evaluacion Totallipido':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen14) {

                                    case 'Fosfatasa Acida':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen15) {

                                    case 'Fosfatasa Alcalina':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> UI/L<br /><br />";

                                    break;



                                    case 'Fosforo':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen16) {

                                    case 'Fosforo':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Glucosa':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen17) {

                                    case 'Glucosa':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen18) {

                                    case 'Glucosa Post-Prandrial':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen19) {

                                    case 'Glucosa Tolerancia':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Hierro Serico':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen20) {

                                    case 'Hierro Serico':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> µg/dL<br /><br />";

                                    break;



                                    case 'Insulina':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen20."</b><br />Resultado: <input type='text' name='examen20' id='examen20' value='".$resultado20."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen21) {

                                    case 'Insulina':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> <br /><br />";

                                    break;



                                    case 'Magnesio':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen21."</b><br />Resultado: <input type='text' name='examen21' id='examen21' value='".$resultado21."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen22) {

                                    case 'Magnesio':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen22."</b><br />Resultado: <input type='text' name='examen22' id='examen22' value='".$resultado22."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen23) {

                                    case 'Nitrogeno Ureico':

                                        echo "<b>".$examen23."</b><br />Resultado: <input type='text' name='examen23' id='examen23' value='".$resultado23."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Potasio':

                                        echo "<b>".$examen23."</b><br />Resultado: <input type='text' name='examen23' id='examen23' value='".$resultado23."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen23."</b><br />Resultado: <input type='text' name='examen23' id='examen23' value='".$resultado23."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen23."</b><br />Resultado: <input type='text' name='examen23' id='examen23' value='".$resultado23."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen23."</b><br />Resultado: <input type='text' name='examen23' id='examen23' value='".$resultado23."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen23."</b><br />Resultado: <input type='text' name='examen23' id='examen23' value='".$resultado23."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen23."</b><br />Resultado: <input type='text' name='examen23' id='examen23' value='".$resultado23."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen23."</b><br />Resultado: <input type='text' name='examen23' id='examen23' value='".$resultado23."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen23."</b><br />Resultado: <input type='text' name='examen23' id='examen23' value='".$resultado23."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen24) {

                                    case 'Potasio':

                                        echo "<b>".$examen24."</b><br />Resultado: <input type='text' name='examen24' id='examen24' value='".$resultado24."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen24."</b><br />Resultado: <input type='text' name='examen24' id='examen24' value='".$resultado24."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen24."</b><br />Resultado: <input type='text' name='examen24' id='examen24' value='".$resultado24."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen24."</b><br />Resultado: <input type='text' name='examen24' id='examen24' value='".$resultado24."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen24."</b><br />Resultado: <input type='text' name='examen24' id='examen24' value='".$resultado24."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen24."</b><br />Resultado: <input type='text' name='examen24' id='examen24' value='".$resultado24."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen24."</b><br />Resultado: <input type='text' name='examen24' id='examen24' value='".$resultado24."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen24."</b><br />Resultado: <input type='text' name='examen24' id='examen24' value='".$resultado24."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen25) {

                                    case 'Proteínas Tot. y Dif.':

                                        echo "<b>".$examen25."</b><br />Resultado: <input type='text' name='examen25' id='examen25' value='".$resultado25."' size='5'> gr/dL<br /><br />";

                                    break;



                                    case 'Sodio':

                                        echo "<b>".$examen25."</b><br />Resultado: <input type='text' name='examen25' id='examen25' value='".$resultado25."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen25."</b><br />Resultado: <input type='text' name='examen25' id='examen25' value='".$resultado25."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen25."</b><br />Resultado: <input type='text' name='examen25' id='examen25' value='".$resultado25."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen25."</b><br />Resultado: <input type='text' name='examen25' id='examen25' value='".$resultado25."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen25."</b><br />Resultado: <input type='text' name='examen25' id='examen25' value='".$resultado25."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen25."</b><br />Resultado: <input type='text' name='examen25' id='examen25' value='".$resultado25."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen26) {

                                    case 'Sodio':

                                        echo "<b>".$examen26."</b><br />Resultado: <input type='text' name='examen26' id='examen26' value='".$resultado26."' size='5'> mmol/L<br /><br />";

                                    break;



                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen26."</b><br />Resultado: <input type='text' name='examen26' id='examen26' value='".$resultado26."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen26."</b><br />Resultado: <input type='text' name='examen26' id='examen26' value='".$resultado26."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen26."</b><br />Resultado: <input type='text' name='examen26' id='examen26' value='".$resultado26."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen26."</b><br />Resultado: <input type='text' name='examen26' id='examen26' value='".$resultado26."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen26."</b><br />Resultado: <input type='text' name='examen26' id='examen26' value='".$resultado26."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen27) {

                                    case 'Transaminasa Oxalacetica-GOT/AST':

                                        echo "<b>".$examen27."</b><br />Resultado: <input type='text' name='examen27' id='examen27' value='".$resultado27."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen27."</b><br />Resultado: <input type='text' name='examen27' id='examen27' value='".$resultado27."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen27."</b><br />Resultado: <input type='text' name='examen27' id='examen27' value='".$resultado27."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen27."</b><br />Resultado: <input type='text' name='examen27' id='examen27' value='".$resultado27."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen27."</b><br />Resultado: <input type='text' name='examen27' id='examen27' value='".$resultado27."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen28) {

                                    case 'Transaminasa Piruvica-GPT /ALT':

                                        echo "<b>".$examen28."</b><br />Resultado: <input type='text' name='examen28' id='examen28' value='".$resultado28."' size='5'> U/L<br /><br />";

                                    break;



                                    case 'Trigliceridos':

                                        echo "<b>".$examen28."</b><br />Resultado: <input type='text' name='examen28' id='examen28' value='".$resultado28."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen28."</b><br />Resultado: <input type='text' name='examen28' id='examen28' value='".$resultado28."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen28."</b><br />Resultado: <input type='text' name='examen28' id='examen28' value='".$resultado28."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen29) {

                                    case 'Trigliceridos':

                                        echo "<b>".$examen29."</b><br />Resultado: <input type='text' name='examen29' id='examen29' value='".$resultado29."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen29."</b><br />Resultado: <input type='text' name='examen29' id='examen29' value='".$resultado29."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen29."</b><br />Resultado: <input type='text' name='examen29' id='examen29' value='".$resultado29."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen30) {

                                    case 'Bilirrubina Directa':

                                        echo "<b>".$examen30."</b><br />Resultado: <input type='text' name='examen30' id='examen30' value='".$resultado30."' size='5'> mg/dL<br /><br />";

                                    break;



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen30."</b><br />Resultado: <input type='text' name='examen30' id='examen30' value='".$resultado30."' size='5'> mg/dL<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen31) {



                                    case 'Bilirrubina Indirecta':

                                        echo "<b>".$examen31."</b><br />Resultado: <input type='text' name='examen31' id='examen31' value='".$resultado31."' size='5'> mg/dL<br /><br />";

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