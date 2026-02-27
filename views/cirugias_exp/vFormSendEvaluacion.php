<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/js/cirugias_exp/evaluacion.js"></script>

<div style="background-color: white; height: 225px;">

    <?php

        if(array_key_exists('id', $_GET)){

            if($resultado2 < 1){

                echo "Lo sentimos, esta Cirugía no está registrada<br />";

            }else{

                while($datos = $resultado1->fetch_array()){

                    $pid = $datos['pid'];

                }



                $token = "A339435717UB39101342356122D40452W1423M4257821";



                echo <<<ESTO

                    <div class="recuadro_evaluacion">

                    <div align="center" style="color:#990000;"><b>ENVIAR EVALUACION A PACIENTE</b></div><br />

                    <div align="center"><b>Así verá el paciente la evaluación</b> <a href="https://www.intercirugia.com/pacientes/evaluacion/calificar.php?id=$id$token" target="_blank">VER ONLINE</a></div><br />

                ESTO;



                $resultado3 = $obj->ObtenerEmailPaciente($conx, $pid);

                while ($data = $resultado3->fetch_array()) {

                    $email = $data['email'];

                }



                if($email == ""){

                    echo "<div align='center'><b>Notificación:</b> El Paciente no tiene Email asignado</div>";

                }else{

                    echo <<<ESTO

                        <div align="center">La evaluación se enviará a: <span style='color:#000000;'>$email</span></div><br />

                        <div align="center">

                            <form>

                                <input type="hidden" name="id" id="id" value="$id">

                                <input type="hidden" name="pid" id="pid" value="$pid">

                                <input type="hidden" name="email" id="email" value="$email">

                                <input type="button" name="esteboton" id="esteboton" value="Enviar Evaluación" class="new_btn_principal" onclick="doevaluacion();">

                            </form>

                        </div><br />

                        <div id="resultados" align="center"></div>

                        </div>

                    ESTO;

                }

            }

        }

    ?>

</div>