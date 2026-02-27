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

                        echo "<form name='mod_inmuno' id='mod_inmuno' action='index.php?acc=update_exam_inmuno' method='POST'>";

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

                                $examen15 = $estosdatos['examen15'];

                                $resultado15 = $estosdatos['resultado15'];

                                $examen16 = $estosdatos['examen16'];

                                $resultado16 = $estosdatos['resultado16'];

                                $examen17 = $estosdatos['examen17'];

                                $resultado17 = $estosdatos['resultado17'];

                                $examen18 = $estosdatos['examen18'];

                                $resultado18 = $estosdatos['resultado18'];

                                $examen19 = $estosdatos['examen19'];

                                $resultado19 = $estosdatos['resultado19'];



                                switch ($examen1) {

                                    case 'Acaros IgA':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/dl<br /><br />";

                                    break;



                                    case 'Ac. Antimitocondriales':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Aglutininas Anti-Rh':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> %<br /><br />";

                                    break;



                                    case 'Anticoagulantes de Lupus':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Antiestreptolisinas':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> UI/ml<br /><br />";

                                    break;



                                    case 'Celulas LE + ANA':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Clamydia IgA':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Coombs Directo/Indirecto':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Criptosporidium':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen2) {

                                    case 'Ac. Antimitocondriales':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Aglutininas Anti-Rh':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> %<br /><br />";

                                    break;



                                    case 'Anticoagulantes de Lupus':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Antiestreptolisinas':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> UI/ml<br /><br />";

                                    break;



                                    case 'Celulas LE + ANA':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Clamydia IgA':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Coombs Directo/Indirecto':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Criptosporidium':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen2."</b><br />Resultado: <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen3) {

                                    case 'Aglutininas Anti-Rh':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> %<br /><br />";

                                    break;



                                    case 'Anticoagulantes de Lupus':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Antiestreptolisinas':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> UI/ml<br /><br />";

                                    break;



                                    case 'Celulas LE + ANA':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Clamydia IgA':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Coombs Directo/Indirecto':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Criptosporidium':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen3."</b><br />Resultado: <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen4) {

                                    case 'Anticoagulantes de Lupus':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Antiestreptolisinas':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> UI/ml<br /><br />";

                                    break;



                                    case 'Celulas LE + ANA':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Clamydia IgA':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Coombs Directo/Indirecto':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Criptosporidium':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen4."</b><br />Resultado: <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen5) {

                                    case 'Antiestreptolisinas':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> UI/ml<br /><br />";

                                    break;



                                    case 'Celulas LE + ANA':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Clamydia IgA':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Coombs Directo/Indirecto':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Criptosporidium':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen5."</b><br />Resultado: <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen6) {

                                    case 'Celulas LE + ANA':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Clamydia IgA':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Coombs Directo/Indirecto':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Criptosporidium':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen6."</b><br />Resultado: <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen7) {

                                    case 'Clamydia IgA':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Coombs Directo/Indirecto':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Criptosporidium':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen7."</b><br />Resultado: <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen8) {

                                    case 'Coombs Directo/Indirecto':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Criptosporidium':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen8."</b><br />Resultado: <input type='text' name='examen8' id='examen8' value='".$resultado8."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen9) {

                                    case 'Criptosporidium':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen9."</b><br />Resultado: <input type='text' name='examen9' id='examen9' value='".$resultado9."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen10) {

                                    case 'Factor Reumatoideo (LatexFR)':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> UM/ml<br /><br />";

                                    break;



                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen10."</b><br />Resultado: <input type='text' name='examen10' id='examen10' value='".$resultado10."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen11) {

                                    case 'FTA-ABS (Treponema)':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> <br /><br />";

                                    break;



                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen11."</b><br />Resultado: <input type='text' name='examen11' id='examen11' value='".$resultado11."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen12) {

                                    case 'Histoplasma Capsulatum Ac.':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> <br /><br />";

                                    break;



                                    case 'IgE Totales':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen12."</b><br />Resultado: <input type='text' name='examen12' id='examen12' value='".$resultado12."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen13) {

                                    case 'IgE Totales':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> <br /><br />";

                                    break;



                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen13."</b><br />Resultado: <input type='text' name='examen13' id='examen13' value='".$resultado13."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen14) {

                                    case 'IgG, IgM, IgA Sericas':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> <br /><br />";

                                    break;



                                    case 'Leptospira Ac':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen14."</b><br />Resultado: <input type='text' name='examen14' id='examen14' value='".$resultado14."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen15) {

                                    case 'Leptospira Ac':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> <br /><br />";

                                    break;



                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen15."</b><br />Resultado: <input type='text' name='examen15' id='examen15' value='".$resultado15."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen16) {

                                    case 'Linfocitos CD4-CD8':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> <br /><br />";

                                    break;



                                    case 'Monotest':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen16."</b><br />Resultado: <input type='text' name='examen16' id='examen16' value='".$resultado16."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen17) {

                                    case 'Monotest':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> meg/L<br /><br />";

                                    break;



                                    case 'Seroameba':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen17."</b><br />Resultado: <input type='text' name='examen17' id='examen17' value='".$resultado17."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen18) {

                                    case 'Seroameba':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> <br /><br />";

                                    break;



                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen18."</b><br />Resultado: <input type='text' name='examen18' id='examen18' value='".$resultado18."' size='5'> UI/ml<br /><br />";

                                    break;

                                    

                                    default:

                                        # code...

                                        break;

                                }



                                switch ($examen19) {

                                    case 'Toxoplasma IgG, IgM':

                                        echo "<b>".$examen19."</b><br />Resultado: <input type='text' name='examen19' id='examen19' value='".$resultado19."' size='5'> UI/ml<br /><br />";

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