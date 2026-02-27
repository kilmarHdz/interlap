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

                        echo "<form name='mod_general_orina' id='mod_general_orina' action='index.php?acc=update_exam_general_orina' method='POST'>";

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

                                $resultado15 = $estosdatos['resultado15'];

                                $resultado16 = $estosdatos['resultado16'];

                                $resultado17 = $estosdatos['resultado17'];

                                $resultado18 = $estosdatos['resultado18'];

                                $resultado19 = $estosdatos['resultado19'];

                                $resultado20 = $estosdatos['resultado20'];

                                $resultado21 = $estosdatos['resultado21'];

                                $resultado22 = $estosdatos['resultado22'];

                                $resultado23 = $estosdatos['resultado23'];



                                echo "<div align='center'><b>Examen Físico-Químico</b></div><br />";

                                echo <<<FORM

                                    <div align='center'>

                                        <table style=" width: 600px;">

                                            <tr>

                                                <td><b>Color:</b></td>

                                                <td><input type='text' name='examen2' id='examen2' value='$resultado2' size='10'></td>

                                                <td><b>Nitritos: </b></td>

                                                <td><input type='text' name='examen3' id='examen3' value='$resultado3' size='10'></td>

                                            </tr>

                                            <tr>

                                                <td><b>Densidad:</b></td>

                                                <td><input type='text' name='examen4' id='examen4' value='$resultado4' size='10'></td>

                                                <td><b>Proteínas: </b></td>

                                                <td><input type='text' name='examen5' id='examen5' value='$resultado5' size='10'> mg/dl</td>

                                            </tr>

                                            <tr>

                                                <td><b>Aspecto:</b></td>

                                                <td><input type='text' name='examen6' id='examen6' value='$resultado6' size='10'></td>

                                                <td><b>Glucosa: </b></td>

                                                <td><input type='text' name='examen7' id='examen7' value='$resultado7' size='10'> mg/dl</td>

                                            </tr>

                                            <tr>

                                                <td><b>Ph:</b></td>

                                                <td><input type='text' name='examen8' id='examen8' value='$resultado8' size='10'></td>

                                                <td><b>Cuerpos Cetonicos: </b></td>

                                                <td><input type='text' name='examen9' id='examen9' value='$resultado9' size='10'> mg/dl</td>

                                            </tr>

                                            <tr>

                                                <td><b>Sangre/Hemoglobina:</b></td>

                                                <td><input type='text' name='examen10' id='examen10' value='$resultado10' size='10'> Ery/ul </td>

                                                <td><b>Urobilinogeno:</b></td>

                                                <td><input type='text' name='examen11' id='examen11' value='$resultado11' size='10'></td>

                                            </tr>

                                            <tr>

                                                <td><b>Esterasa leucocitaria:</b></td>

                                                <td><input type='text' name='examen12' id='examen12' value='$resultado12' size='10'> Leu/ul</td>

                                                <td><b>Bilirrubina:</b></td>

                                                <td><input type='text' name='examen13' id='examen13' value='$resultado13' size='10'> mg/dl</td>

                                            </tr>

                                        </table>

                                    </div><br />

                                FORM;



                                echo "<div align='center'><b>Examen Microscopico</b></div><br />";

                                echo <<<FORM

                                    <div align='center'>

                                        <table style=" width: 600px;">

                                            <tr>

                                                <td><b>Hematíes:</b></td>

                                                <td><input type='text' name='examen14' id='examen14' value='$resultado14' size='10'></td>

                                                <td><b>Bacterias: </b></td>

                                                <td><input type='text' name='examen15' id='examen15' value='$resultado15' size='10'></td>

                                            </tr>

                                            <tr>

                                                <td><b>Leucocitos:</b></td>

                                                <td><input type='text' name='examen16' id='examen16' value='$resultado16' size='10'></td>

                                                <td><b>Levaduras: </b></td>

                                                <td><input type='text' name='examen17' id='examen17' value='$resultado17' size='10'></td>

                                            </tr>

                                            <tr>

                                                <td><b>Cel. Epiteliales Escamosas:</b></td>

                                                <td><input type='text' name='examen18' id='examen18' value='$resultado18' size='10'></td>

                                                <td><b>Filamentos: </b></td>

                                                <td><input type='text' name='examen19' id='examen19' value='$resultado19' size='10'></td>

                                            </tr>

                                            <tr>

                                                <td><b>Cel. Epiteliales Redondas:</b></td>

                                                <td><input type='text' name='examen20' id='examen20' value='$resultado20' size='10'></td>

                                                <td><b>Parásitos: </b></td>

                                                <td><input type='text' name='examen21' id='examen21' value='$resultado21' size='10'></td>

                                            </tr>

                                            <tr>

                                                <td><b>Cilindros:</b></td>

                                                <td><input type='text' name='examen22' id='examen22' value='$resultado22' size='10'></td>

                                                <td><b>Cristales: </b></td>

                                                <td><input type='text' name='examen23' id='examen23' value='$resultado23' size='10'></td>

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