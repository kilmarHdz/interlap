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

                        echo "<form name='mod_electrolitos' id='mod_electrolitos' action='index.php?acc=update_exam_electrolitos' method='POST'>";

                            $res4 = $obj->ObtenerResultadosExamenes($conx, $id);



                            $estecontador = 0;



                            while($estosdatos = $res4->fetch_array()){

                                $id = $estosdatos['id'];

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



                                echo "<b>Calcio:</b><br /> <input type='text' name='examen2' id='examen2' value='".$resultado2."' size='5'> mg/dL <br /><br />";

                                echo "<b>Cloro:</b><br /> <input type='text' name='examen3' id='examen3' value='".$resultado3."' size='5'> mmol/L <br /><br />";

                                echo "<b>Fosforo:</b><br /> <input type='text' name='examen4' id='examen4' value='".$resultado4."' size='5'> mg/dL <br /><br />";

                                echo "<b>Magnesio:</b><br /> <input type='text' name='examen5' id='examen5' value='".$resultado5."' size='5'> mg/dL <br /><br />";

                                echo "<b>Potasio:</b><br /> <input type='text' name='examen6' id='examen6' value='".$resultado6."' size='5'> mmol/L <br /><br />";

                                echo "<b>Sodio:</b><br /> <input type='text' name='examen7' id='examen7' value='".$resultado7."' size='5'> mg/L <br /><br />";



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