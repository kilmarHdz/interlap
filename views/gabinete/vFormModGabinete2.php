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

                    No existe esta Orden de Rayos X<br /><br />

                REGEN;

                echo $regenerar;



                exit();

            }else{

                while($data = $resultado1->fetch_array()){

                    $fecha = $data['fecha'];

                    $pid = $data['pid'];

                    $mostrarfecha = fechaok($data['fecha']);

                    $esteuser = $data['usuario'];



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



                    $resultado3 = $obj->ObtenerPacienteID($conx, $pid);

                    while($info = $resultado3->fetch_array()){

                        $nombre1 = $info['nombre1'];

                        $nombre2 = $info['nombre2'];

                        $apellido1 = $info['apellido1'];

                        $apellido2 = $info['apellido2'];

                    }



                    echo <<<REGEN

                        <div align="center" class="tituloverde">Modificar Resultados de Estudio de Gabinete <b>$nombre1 $nombre2 $apellido1</b></div><br />

                        <div align="center">

                            <a href="index.php?acc=vVerInfoEstudio&id=$ordenid" style="text-decoration:none;color:#990000;">Volver al Estudio</a>

                        </div><br />

                        <div align="center"><b>Estudio de Gabinete creado el $mostrarfecha</b> por $mostrarusuario ($esteuser)</div><br />

                    REGEN;



                    echo "<form name='mod_exam_gabinete' id='mod_exam_gabinete' action='index.php?acc=update_est_gabinete2' method='POST'>";

                        $exam = mysqli_query($conx,"select * from rayosx where ordenid='$ordenid'");



                        $estecontador = 0;



                        while($estosdatos = mysqli_fetch_array($exam)){

                            $id = $estosdatos['id'];

                            $examen = $estosdatos['examen'];

                            $resultado = $estosdatos['resultado'];

                            $vt = $estosdatos['vt'];

                            $vc = $estosdatos['vc'];

                            $fev1 = $estosdatos['fev1'];

                            $fev1vc = $estosdatos['fev1vc'];



                            $fe = $estosdatos['fe'];

                            $fa = $estosdatos['fa'];

                            $mv = $estosdatos['mv'];



                            $pv = $estosdatos['pv'];

                            $hp = $estosdatos['hp'];



                            if($examen == "Espirometria"){

                                echo "<b>".$examen."</b> ";



                                echo "VT: <input type='text' name='vt[".$estecontador."]' id='vt[".$estecontador."]' value='".$vt."' size='5'> - VC: <input type='text' name='vc[".$estecontador."]' id='vc[".$estecontador."]' value='".$vc."' size='5'> - FEV1: <input type='text' name='fev1[".$estecontador."]' id='fev1[".$estecontador."]' value='".$fev1."' size='5'> - FEV1/VC: <input type='text' name='fev1vc[".$estecontador."]' id='fev1vc[".$estecontador."]' value='".$fev1vc."' size='5'><br />";



                                echo "Detalle: <input type='text' name='resultados[".$estecontador."]' id='resultados[".$estecontador."]' value='".$resultado."' size='93'><br /><br />";



                                echo "<input type='hidden' id='fe[".$estecontador."]' name='fe[".$estecontador."]' value='$fe'>";

                                echo "<input type='hidden' id='fa[".$estecontador."]' name='fa[".$estecontador."]' value='$fa'>";

                                echo "<input type='hidden' id='mv[".$estecontador."]' name='mv[".$estecontador."]' value='$mv'>";

                                echo "<input type='hidden' id='pv[".$estecontador."]' name='pv[".$estecontador."]' value='$pv'>";

                                echo "<input type='hidden' id='hp[".$estecontador."]' name='hp[".$estecontador."]' value='$hp'>";

                            }else{

                                if($examen == "Ecocardiograma"){

                                    echo "<b>".$examen."</b><br />";



                                    echo "Problemas valvulares: <input type='text' name='pv[".$estecontador."]' id='pv[".$estecontador."]' value='".$pv."' size='79'><br />";



                                    echo "Hipertensión pulmonar: <input type='text' name='hp[".$estecontador."]' id='hp[".$estecontador."]' value='".$hp."' size='78'><br />";



                                    echo "Detalle: <input type='text' name='resultados[".$estecontador."]' id='resultados[".$estecontador."]' value='".$resultado."' size='93'><br />";



                                    echo "Fracción de eyección: <input type='text' name='fe[".$estecontador."]' id='fe[".$estecontador."]' value='".$fe."' size='4'>% ";

                                    echo "Fracción de acortamiento: <input type='text' name='fa[".$estecontador."]' id='fa[".$estecontador."]' value='".$fa."' size='4'>% ";

                                    echo "Masa Ventricular Izquierda: <input type='text' name='mv[".$estecontador."]' id='mv[".$estecontador."]' value='".$mv."' size='4'>g/m2<br /><br />";





                                    echo "<input type='hidden' id='vt[".$estecontador."]' name='vt[".$estecontador."]' value='$vt'>";

                                    echo "<input type='hidden' id='vc[".$estecontador."]' name='vc[".$estecontador."]' value='$vc'>";

                                    echo "<input type='hidden' id='fev1[".$estecontador."]' name='fev1[".$estecontador."]' value='$fev1'>";

                                    echo "<input type='hidden' id='fev1vc[".$estecontador."]' name='fev1vc[".$estecontador."]' value='$fev1vc'>";

                                }else{

                                    echo "<b>".$examen."</b><br />Resultado: <input type='text' name='resultados[".$estecontador."]' id='resultados[".$estecontador."]' value='".$resultado."' size='90'><br /><br />";



                                    echo "<input type='hidden' id='vt[".$estecontador."]' name='vt[".$estecontador."]' value='$vt'>";

                                    echo "<input type='hidden' id='vc[".$estecontador."]' name='vc[".$estecontador."]' value='$vc'>";

                                    echo "<input type='hidden' id='fev1[".$estecontador."]' name='fev1[".$estecontador."]' value='$fev1'>";

                                    echo "<input type='hidden' id='fev1vc[".$estecontador."]' name='fev1vc[".$estecontador."]' value='$fev1vc'>";



                                    echo "<input type='hidden' id='fe[".$estecontador."]' name='fe[".$estecontador."]' value='$fe'>";

                                    echo "<input type='hidden' id='fa[".$estecontador."]' name='fa[".$estecontador."]' value='$fa'>";

                                    echo "<input type='hidden' id='mv[".$estecontador."]' name='mv[".$estecontador."]' value='$mv'>";

                                    echo "<input type='hidden' id='pv[".$estecontador."]' name='pv[".$estecontador."]' value='$pv'>";

                                    echo "<input type='hidden' id='hp[".$estecontador."]' name='hp[".$estecontador."]' value='$hp'>";

                                }

                            }

                            echo "<input type='hidden' name='id[".$estecontador."]' id='id[".$estecontador."]' value='".$id."'>";



                            $estecontador++;

                        }



                        echo "<input type='hidden' name='pid' id='pid' value='".$pid."'>";

                        echo "<input type='hidden' name='ordenid' id='ordenid' value='".$ordenid."'>";

                        echo "<input type='submit' name='addexamenes' id='addexamenes' class='new_btn_principal' value='Modificar Resultados'>";

                    echo "</form><br />";

                }

            }

        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }

    ?>

</div>