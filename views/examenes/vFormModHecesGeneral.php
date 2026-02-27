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

                        echo "<form name='mod_general_heces' id='mod_general_heces' action='index.php?acc=update_exam_general_heces' method='POST'>";

                            $res4 = $obj->ObtenerResultadosExamenes($conx, $id);



                            $estecontador = 0;



                            while($estosdatos = $res4->fetch_array()){

                                $id = $estosdatos['id'];

                                $resultado2 = $estosdatos['resultado2'];

                                $resultado3 = $estosdatos['resultado3'];

                                $resultado4 = $estosdatos['resultado4'];

                                $resultado5 = $estosdatos['resultado5'];

                                $resultado6 = $estosdatos['resultado6'];

                                $resultado7 = $estosdatos['resultado7'];

                                $resultado8 = $estosdatos['resultado8'];

                                $resultado9 = $estosdatos['resultado9'];

                                $resultado10 = $estosdatos['resultado10'];

                                $resultado11 = $estosdatos['resultado11'];

                                $resultado12 = $estosdatos['resultado12'];

                                $resultado13 = $estosdatos['resultado13'];

                                $resultado14 = $estosdatos['resultado14'];



                                echo <<<FORM

                                    <div align='center'>

                                        <table style=" width: 600px;">

                                            <tr>

                                                <td><b>Color:</b></td>

                                                <td><input type='text' name='examen2' id='examen2' value='$resultado2' size='10'></td>

                                                <td><b>Consistencia: </b></td>

                                                <td><input type='text' name='examen3' id='examen3' value='$resultado3' size='10'></td>

                                                <td><b>Mucus: </b></td>

                                                <td><input type='text' name='examen4' id='examen4' value='$resultado4' size='10'></td>

                                            </tr>

                                        </table>

                                    </div><br />

                                FORM;



                                echo "<div align='center'><b>PROTOZOARIOS</b></div><br />";

                                echo <<<FORM

                                    <div align='center'>

                                        <table style=" width: 600px;">

                                            <tr>

                                                <td><b>Activos:</b></td>

                                                <td><input type='text' name='examen5' id='examen5' value='$resultado5' size='10'></td>

                                                <td><b>Quistes: </b></td>

                                                <td><input type='text' name='examen6' id='examen6' value='$resultado6' size='10'></td>

                                            </tr>

                                        </table>

                                    </div><br />

                                FORM;



                                echo "<div align='center'><b>METAZOARIOS</b></div><br />";

                                echo <<<FORM

                                    <div align='center'>

                                        <table style=" width: 600px;">

                                            <tr>

                                                <td><b>Huevos:</b></td>

                                                <td><input type='text' name='examen7' id='examen7' value='$resultado7' size='10'></td>

                                                <td><b>Larvas: </b></td>

                                                <td><input type='text' name='examen8' id='examen8' value='$resultado8' size='10'></td>

                                            </tr>

                                            <tr>

                                                <td><b>Otros:</b></td>

                                                <td><input type='text' name='examen9' id='examen9' value='$resultado9' size='10'></td>

                                                <td><b>Res. Alimenticios macroscópicos: </b></td>

                                                <td><input type='text' name='examen10' id='examen10' value='$resultado10' size='10'></td>

                                            </tr>

                                            <tr>

                                                <td><b>Res. Alimenticios microscópicos:</b></td>

                                                <td><input type='text' name='examen11' id='examen11' value='$resultado11' size='10'></td>

                                                <td><b>Leucocitos: </b></td>

                                                <td><input type='text' name='examen12' id='examen12' value='$resultado12' size='10'></td>

                                            </tr>

                                            <tr>

                                                <td><b>Hematíes:</b></td>

                                                <td><input type='text' name='examen13' id='examen13' value='$resultado13' size='10'></td>

                                                <td></td>

                                                <td></td>

                                            </tr>

                                        </table><br /><br />

                                        <table style=" width: 600px;">

                                            <tr>

                                                <td colspan = "2"><b>Observaciones: </b></td>

                                                <td colspan = "2"><textarea name="examen14" id="examen14" style="width: 400px; height: 75px; resize: none;">$resultado14</textarea></td>

                                            </tr>

                                        </table>

                                    </div><br />

                                FORM;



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