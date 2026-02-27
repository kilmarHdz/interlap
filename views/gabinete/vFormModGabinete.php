<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<link rel="stylesheet" href="./assets/css/gabinete/addnew.css">
<script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
<script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
  
<div class="right_content">
    <?php
        if(array_key_exists('ordenid',$_GET) && $_GET['ordenid'] != ""){
            if ($resdatos < 1){
                $regenerar = <<<REGEN
                    <div class="rightdiv2">
                    <div class="contenedor">
                    <div align='center' class='form-title'>
                        <span>No existe esta Orden de Rayos X
                        </span>
                    </div>
                    </div>
                    </div>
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
                    <div class="rightdiv2">
                    <div class="contenedor">
                        <div align="center" class="form-title">Agregar Resultados de Estudio de Gabinete <b>$nombre1 $nombre2 $apellido1</b></div><br />
                        <div align="center" class="action-buttons">
                            <a class="btn-primary" href="index.php?acc=exp&pid=$pid">VER ESTE EXPEDIENTE</a>
                            <a class="btn-secondary" href="index.php?acc=vFormAddEstudioGabinete&pid=$pid">AGREGAR ESTUDIO DE GABINETE</a>
                            <a class="btn-primary" href="index.php?acc=vGabineteExams&pid=$pid">VER ESTUDIOS DE GABINETE</a>
                        </div><br />
                        <div align="center" class="form-label"><b>Estudio de Gabinete creado el $mostrarfecha</b> por $mostrarusuario ($esteuser)</div><br />
                    REGEN;
                    echo "<form name='mod_exam_gabinete' id='mod_exam_gabinete' action='index.php?acc=update_est_gabinete' method='POST'>";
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
                                echo "<div class='form-label'><b>".$examen."</b></div>";
                                echo "VT: <input type='text' class='form-input' name='vt[".$estecontador."]' id='vt[".$estecontador."]' value='".$vt."' size='5'>
                                 - VC: <input type='text' class='form-input' name='vc[".$estecontador."]' id='vc[".$estecontador."]' value='".$vc."' size='5'>
                                  - FEV1: <input type='text' class='form-input' name='fev1[".$estecontador."]' id='fev1[".$estecontador."]' value='".$fev1."' size='5'>
                                   - FEV1/VC: <input type='text' class='form-input' name='fev1vc[".$estecontador."]' id='fev1vc[".$estecontador."]' value='".$fev1vc."' size='5'><br />";
                                echo "Detalle: <input type='text' class='form-input' name='resultados[".$estecontador."]' id='resultados[".$estecontador."]' value='".$resultado."' size='93'><br /><br />";
                                echo "<input type='hidden' id='fe[".$estecontador."]' name='fe[".$estecontador."]' value='$fe'>";
                                echo "<input type='hidden' id='fa[".$estecontador."]' name='fa[".$estecontador."]' value='$fa'>";
                                echo "<input type='hidden' id='mv[".$estecontador."]' name='mv[".$estecontador."]' value='$mv'>";
                                echo "<input type='hidden' id='pv[".$estecontador."]' name='pv[".$estecontador."]' value='$pv'>";
                                echo "<input type='hidden' id='hp[".$estecontador."]' name='hp[".$estecontador."]' value='$hp'>";
                            }else{
                                if($examen == "Ecocardiograma"){
                                    echo "<div class='form-label'><b>".$examen."</b></div><br />";
                                    echo "Problemas valvulares: <input type='text' class='form-input' name='pv[".$estecontador."]' id='pv[".$estecontador."]' value='".$pv."' size='79'><br />";
                                    echo "Hipertensión pulmonar: <input type='text' class='form-input' name='hp[".$estecontador."]' id='hp[".$estecontador."]' value='".$hp."' size='78'><br />";
                                    echo "Detalle: <input type='text' class='form-input' name='resultados[".$estecontador."]' id='resultados[".$estecontador."]' value='".$resultado."' size='93'><br />";
                                    echo "Fracción de eyección: <input type='text' class='form-input' name='fe[".$estecontador."]' id='fe[".$estecontador."]' value='".$fe."' size='4'>% ";
                                    echo "Fracción de acortamiento: <input type='text' class='form-input' name='fa[".$estecontador."]' id='fa[".$estecontador."]' value='".$fa."' size='4'>% ";
                                    echo "Masa Ventricular Izquierda: <input type='text' class='form-input' name='mv[".$estecontador."]' id='mv[".$estecontador."]' value='".$mv."' size='4'>g/m2<br /><br />";
                                    echo "<input type='hidden' id='vt[".$estecontador."]' name='vt[".$estecontador."]' value='$vt'>";
                                    echo "<input type='hidden' id='vc[".$estecontador."]' name='vc[".$estecontador."]' value='$vc'>";
                                    echo "<input type='hidden' id='fev1[".$estecontador."]' name='fev1[".$estecontador."]' value='$fev1'>";
                                    echo "<input type='hidden' id='fev1vc[".$estecontador."]' name='fev1vc[".$estecontador."]' value='$fev1vc'>";
                                }else{
                                    echo "<div class='form-label'><b>".$examen."</b></div>
                                    Resultado: <input type='text' class='form-input' name='resultados[".$estecontador."]' id='resultados[".$estecontador."]' value='".$resultado."' size='90'><br /><br />";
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
                        echo "<input type='submit' class='btn-secondary' name='addexamenes' id='addexamenes' class='new_btn_principal' value='Modificar Resultados'>";
                    echo "</form><br />";
                }
            }
        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }
    ?>
</div>

