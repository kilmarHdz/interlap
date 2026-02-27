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

                        echo "<form name='mod_proteina_c' id='mod_proteina_c' action='index.php?acc=update_exam_proteina_c' method='POST'>";

                            $res4 = $obj->ObtenerResultadosExamenes($conx, $id);



                            $estecontador = 0;



                            while($estosdatos = $res4->fetch_array()){

                                $id = $estosdatos['id'];

                                $examen1 = $estosdatos['examen1'];

                                $resultado1 = $estosdatos['resultado1'];

                                $rango_referencia1 = $estosdatos['rango_referencia1'];



                                echo "<b>".$examen1."</b><br />Resultado: <input type='text' name='examen1' id='examen1' value='".$resultado1."' size='5'> mg/L - Valores de Referencia: <input type='text' name='referencia1' id='referencia1' value='".$rango_referencia1."' size='45'> 

                                <br /><br />";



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