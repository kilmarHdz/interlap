<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script language=javascript type=text/javascript>

    function cancelacion(pid){

        var agree = confirm("Seguro desea cancelar este Estudio de Gabinete? Se perderán todos los datos");

        if (agree){

            window.location="add.php?pid="+pid;

        }else{

            return false ;

        }

    }

</script>



<style>

    .recuadrogris {

        background-color:#f6f9ca;

        border: solid 1px #95cc0e;

        padding: 5px 0 0 10px;

        width: 300px;

    }

</style>



<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    if (array_key_exists('pid',$_POST) && $_POST['pid'] != ""){

        $pid = $_POST['pid'];

        $fecha = date("Y-m-d");



        $info = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");



        while ( $dato = mysqli_fetch_array($info)){

            echo "<div align='center' class='tituloverde'>Agregar Orden de Rayos X para <b>".$dato['nombre1']." ".$dato['nombre2']." ".$dato['apellido1']." ".$dato['apellido2']."</b></div><br />";

            echo "<div align='center'><a href='../pacientes/expediente.php?pid=".$pid."'><img src='../images/verexp.png' /></a> <a href='rayosx.php?pid=".$pid."'><img src='../images/verrayos.png' /></a></div><br />";

            echo "<div align='center'><b>Esta orden será generada con fecha ".fechanice($fecha)." </b></div><br />";

        }



        if(array_key_exists('enviarorden', $_POST) && isset($_POST['r'])){

            $r = array();

            $r = $_POST['r'];

            $countr = count($r);



            echo "<form method='post' action='add3.php'>";

                echo "<input type='hidden' name='pid' value='".$pid."'><br />";



                $counter = 0;

                foreach($_POST['r'] as $thisexam){

                    if($thisexam != ""){

                        if($thisexam == "Obesidad 1"){

                            echo "<div class='recuadrogris'>";

                                echo "<b>Perfil Obesidad 1</b><br />";



                                echo "Rayos X Tórax PA<input type='hidden' name='rx[".$counter."]' value='Rayos X Torax PA'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                $counter++;



                                echo "USG Abdominal<input type='hidden' name='rx[".$counter."]' value='USG Abdominal'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                $counter++;



                                echo "Electrocardiograma<input type='hidden' name='rx[".$counter."]' value='Electrocardiograma'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                $counter++;



                                echo "Espirometria<input type='hidden' name='rx[".$counter."]' value='Espirometria'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                $counter++;

                            echo "</div><br />";

                        }else{

                            if($thisexam == "Obesidad 2"){

                                echo "<div class='recuadrogris'>";

                                    echo "<b>Perfil Obesidad 2</b><br />";



                                    echo "Rayos X Tórax PA<input type='hidden' name='rx[".$counter."]' value='Rayos X Torax PA'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                    $counter++;



                                    echo "USG Abdominal<input type='hidden' name='rx[".$counter."]' value='USG Abdominal'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                    $counter++;



                                    echo "Electrocardiograma<input type='hidden' name='rx[".$counter."]' value='Electrocardiograma'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                    $counter++;



                                    echo "Espirometria<input type='hidden' name='rx[".$counter."]' value='Espirometria'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                    $counter++;



                                    echo "Ecocardiograma<input type='hidden' name='rx[".$counter."]' value='Ecocardiograma'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                    $counter++;



                                    echo "Polisonografia del Sueño<input type='hidden' name='rx[".$counter."]' value='Polisonografia del Sueno'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                    $counter++;

                                echo "</div><br />";

                            }else{

                                if($thisexam == "Otro Estudio"){

                                    $otroestudio = $_POST['otroestudio'];



                                    echo "<div class='recuadrogris'>";

                                        echo "<b>Otro Estudio de Gabinete</b><br />";



                                        echo $otroestudio."<input type='hidden' name='rx[".$counter."]' value='".$otroestudio."'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";



                                        $counter++;

                                    echo "</div><br />";

                                }else{

                                    echo $thisexam."<input type='hidden' name='rx[".$counter."]' value='".$thisexam."'> <br /><input type='text' name='texto[".$counter."]' size='40'><br /><br />";

                                    $counter++;

                                }

                            }

                        }

                    }

                }



                echo "Datos Clínicos del paciente:<br />";

                echo "<textarea name='datosclinicos' cols='30'></textarea><br />";



                echo "<input type='submit' value='Confirmar' name='confirmar' id='confirmar' class='botonazul'> <input type='button' class='botonazul' value='Comenzar de nuevo' name='cancelar' id='cancelar' onclick=cancelacion('".$pid."')>";

            echo "</form>";

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>