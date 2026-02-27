<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<style type="text/css">

    .espacio a{

        /* padding-left: 10%; */

        /* display: block; */

        margin-left: 10px;

    }



    .recuadrogriss {

        background-color:#D7D6D6;

        border: solid 1px #0387d1;

        border-radius: 5px;

        padding:5px 5px 5px 5px;

        width:650px;

    }

</style>

<div class="right_content">

    <?php

        if(array_key_exists('pid',$_GET) && $_GET['pid'] != "") {

            $usuario = $_SESSION['vsUser'];

            $rolUsuario = $_SESSION['vsRol'];

            $pexistencia = $historiaClinica->obtenerDatosPaciente($conx, $pid);

            $respexistencia = $historiaClinica->obtenerFilasDatosPaciente($conx, $pid);



            if($respexistencia == 0) {

                echo "Lo sentimos, no existe este paciente. Intente una <a href='../pacientes/buscarexp.php'>Nueva Búsqueda</a><br /><br />";

            } else {

                while($datosPaciente = $pexistencia->fetch_array()) {

                    $nombre1 = mb_convert_encoding($datosPaciente['nombre1'], 'UTF-8', 'ISO-8859-1');

                    $nombre2 = mb_convert_encoding($datosPaciente['nombre2'], 'UTF-8', 'ISO-8859-1');

                    $apellido1 = mb_convert_encoding($datosPaciente['apellido1'], 'UTF-8', 'ISO-8859-1');

                    $apellido2 = mb_convert_encoding($datosPaciente['apellido2'], 'UTF-8', 'ISO-8859-1');

                    $sexo = $datosPaciente['sexo'];



                    $sistemanum = trim($datosPaciente['sistemanum']);

                    $estaturacm0 = trim($datosPaciente['estaturacm0']);

                    $pesoactuallbs0 = trim($datosPaciente['pesoactuallbs0']);

                    $estaturapies = trim($datosPaciente['estaturapies']);

                    $estaturapulgadas = trim($datosPaciente['estaturapulgadas']);

                    $pesoactuallbs = trim($datosPaciente['pesoactuallbs']);

                    $estaturacm = trim($datosPaciente['estaturacm']);

                    $pesoactualkg = trim($datosPaciente['pesoactualkg']);



                    $fechanac = $datosPaciente['fechanac'];

                    $consultapor = $datosPaciente['causaprimeravisita'];





                    $pesoideal = $datosPaciente['pesoideal'];

                    $porcentajedegrasa = $datosPaciente['porcentajedegrasa'];

                }



                $edad = calcage($fechanac);

                if($edad == 0){

                    $mostraredad = "Menos de un año";

                } else {

                    if($edad < 0) {

                        $mostraredad = "No definida";

                    } else {

                        $mostraredad = $edad." Años";

                    }

                }

    ?>   

                <div align="center" class="tituloverde">

                    Historia Clínica<br />

                    <b><?php echo $nombre1." ".$nombre2." ".$apellido1." ".$apellido2 ?></b><?php echo " - ".$mostraredad ?>

                </div>

                <div align='center'>

                    <a href='./index.php?acc=exp&pid=<?php echo $pid ?>'>

                        <img src='./assets/images/verexp.png' />

                    </a>

                    <br />

                    <a href="index.php?acc=vFormAddHallazgo" style="text-decoration:none;">

                        <button class="new_btn_principal">Agregar Nuevo</button>

                    </a>

                </div><br /><br />

                <?php

                if($resexistePrimeraCiru == 0) {

                    echo "Historia Clínica no se ha generado para $nombre1 $nombre2 $apellido1 $apellido2";

                    echo <<<esteboton

                        <form action='addprimera.php' method='post' name="agregar" onsubmit='return confirmar("$usuario");'>

                            <input type="hidden" name="pid" id="pid" value="$pid">

                            <input type="submit" name="enviar" value="Generar Historia Clínica" class="botonazul">

                            <br /><br />

                        </form>

                    esteboton;

                } else {

                    $contador = 1;

                    while($datosHxClinica = $existePrimeraCiru2->fetch_array()) {

                        $idHxClinica = $datosHxClinica['id'];

                        //$primeraciruid = $infoprimeraciru['id'];

                        $presenteenfermedad1a = $datosHxClinica['presenteenfermedad1a'];



                        $pa1a = $datosHxClinica['pa1a'];

                        $pulso1a = $datosHxClinica['pulso1a'];

                        $fr1a = $datosHxClinica['fr1a'];

                        $t1a = $datosHxClinica['t1a'];



                        $complementofisico1a = $datosHxClinica['complementofisico1a'];





                        $complementodiagnostico1a = $datosHxClinica['complementodiagnostico1a'];



                        $creadoPor = $datosHxClinica['usuario'];

                        $estafecha = $datosHxClinica['fecha'];



                        $antecedentes = $datosHxClinica['antecedentes'];

                        $plan = $datosHxClinica['plan'];

                        $observaciones = $datosHxClinica['observaciones'];



                        $proximacita = $datosHxClinica['proximacita'];



                        $nomUsuario = $historiaClinica->obtenerNombreUsuario($conx, $usuario);

                        while($datosNombre = $nomUsuario->fetch_array()) {

                            $nombre = $datosNombre['nombre'];

                            $apellido = $datosNombre['apellido'];

                            $mostrarNomUsuario = $nombre." ".$apellido;

                        }



                        echo "<div class='recuadrogris'>";

                            echo "<table>";

                                echo "<tr>";

                                    echo "<td valign='top'>";

                                        echo "<b>$contador- "."Hoja del ".fechaok($estafecha)."</b><br />";

                                    echo "</td>";

                                    echo "<td valign='top'>";

                                        echo "<input type='button' id='buttshow".$contador."' onclick=cambio('estadiv".$contador."','buttshow".$contador."') value='Ver' class='ver'> ";

                                    echo "</td>";

                                    echo "<td valign='top' class='espacio'>";

                                        if($rolUsuario == 1 || $rolUsuario == 2 || $creadoPor == $usuario) {

                                            echo "<a href='index.php?acc=vModHxClinica&id=".$datosHxClinica['id']."'><img src='./assets/images/recetas_modif.png'/></a>"; 

                                            echo "<a href='javascript:void(0);' onclick=borrarHistoria('".$datosHxClinica['id']."')><img src='./assets/images/recetas_borrar.png'/></a> ";

                                        }

                                        echo <<<ESTO

                                        <a href="javascript:void(0)" onclick="window.open('views/pacientes/ingreso_egreso/imprimirHoja.php?id=', 'imphoja',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" /><img src='./assets/images/print.png' border='0'/></a>

                                        ESTO;

                                    echo "</td>";

                                echo "</tr>";

                            echo "</table>";



                            echo "<div id='estadiv".$contador."' style='display:none;'>";

                                echo "<div align='center' style='color:#000;'>Creada el ".fechaok($estafecha)." por <b>".$mostrarNomUsuario." (".$creadoPor.")</b></div><br />";

                                echo <<<IMP1

                                    <div class='recuadrogriss'>

                                        <b>Consulta por:</b> $consultapor<br /><br />

                                    </div>

                                    <br />

                                    <div class='recuadrogriss'>

                                        <b>Presente enfermedad:</b> $presenteenfermedad1a

                                        <br /><br />

                                    </div>

                                    <br />

                                    <div class='recuadrogriss'>

                                        <b>Antecedentes Personales y Familiares:</b> $antecedentes<br>

                                    </div>

                                    <br />

                                    <div class='recuadrogriss'>

                                        <b>Examen Físico:</b>

                                        <br><br>

                                        <b>Signos Vitales</b><br />

                                        <b>-PA:</b> <span style='color:#990000;'>$pa1a</span> mm de Hg

                                        <b>-Pulso:</b> <span style='color:#990000;'>$pulso1a</span> por min

                                        <b>-FR:</b> <span style='color:#990000;'>$fr1a</span> por min

                                        <b>-T:</b> <span style='color:#990000;'>$t1a</span> ºC

                                

                                IMP1;

                                echo <<<ESTEIMC



                                    <table cellpadding="0" cellspacing="0">

                                        <tr>

                                            <td>

                                ESTEIMC;

                                                if($sistemanum == "sistnum0"){

                                                echo "Escogió el sistema: <u>Libras-Centímetros</u>";

                                                }

                                                

                                                if($sistemanum == "sistnum1"){

                                                echo "Escogió el sistema: <u>Libras-Pies/Pulgadas</u>";

                                                }

                                                

                                                if($sistemanum == "sistnum2"){

                                                echo "Escogió el sistema: <u>Kilogramos-Centímetros</u>";

                                                }



                                echo <<<ESTEIMC

                                            </td>

                                        </tr>

                                        <tr>

                                            <td>

                                ESTEIMC;

                                if($sistemanum == "sistnum0"){



                                    $estatm = $estaturacm0/100;

                                    

                                    $estatcuad = $estatm * $estatm;

                                    

                                    $pesoact = $pesoactuallbs0/(2.2);

                                    

                                    $imc = $pesoact/$estatcuad;

                                    

                                    $imc = number_format($imc, 1, '.', '');

                                    

                                    echo "Estatura: ".$estaturacm0." Cms.<br />";

                                    echo "Peso: ".$pesoactuallbs0." Lbs.<br />";

                                    echo "<b>IMC:</b> ".$imc." kg/m2";

                                    

                                    if($pesoideal != ""){

                                    $excesodepeso = $pesoactuallbs0 - $pesoideal;

                                    }else{

                                    $excesodepeso = "";

                                    }

                                    

                                    

                                } // del if sistemanum

                                if($sistemanum == "sistnum1"){



                                    $cuantaspulgadas = $estaturapies*12;

                                    

                                    $alturatotal = $cuantaspulgadas + $estaturapulgadas;

                                    

                                    $estaturacuad = $alturatotal * $alturatotal;

                                    

                                    $imc = $pesoactuallbs/$estaturacuad*703;

                                    

                                    $imc = number_format($imc, 1, '.', '');

                                    

                                    echo "Estatura: ".$estaturapies." Pies - ".$estaturapulgadas." Pulgadas <br />";

                                    echo "Peso: ".$pesoactuallbs." Lbs.<br />";

                                    echo "<b>IMC:</b> ".$imc." kg/m2";

                                    

                                    if($pesoideal != ""){

                                    $excesodepeso = $pesoactuallbs - $pesoideal;

                                    }else{

                                    $excesodepeso = "";

                                    }

                                    

                                    } // del if sistemanum

                                    

                                    

                                    if($sistemanum == "sistnum2"){

                                    

                                    $estatm = $estaturacm/100;

                                    

                                    $estatcuad = $estatm * $estatm;

                                    

                                    $imc = $pesoactualkg/$estatcuad;

                                    

                                    $imc = number_format($imc, 1, '.', '');

                                    

                                    echo "Estatura: ".$estaturacm." Cms. <br />";

                                    echo "Peso: ".$pesoactualkg." Kgs.<br />";

                                    echo "<b>IMC:</b> ".$imc." kg/m2";

                                    

                                    if($pesoideal != ""){

                                    $excesodepeso = $pesoactualkg*(2.2) - $pesoideal;

                                    }else{

                                    $excesodepeso = "";

                                    }

                                    

                                } // del if sistemanum

                                    

                                echo "<br />";

                                echo "<b>Peso ideal:</b> ".$pesoideal." Lbs. <br />";

                                echo "<b>Porcentaje de grasa:</b> ".$porcentajedegrasa." % <br />";

                                echo "<b>Exceso de Peso:</b> ".$excesodepeso." Lbs.<br />";

                                

                                echo <<<ESTEIMC

                                            </td>

                                        </tr>

                                        

                                        </table>

                                        <br /><br />

                                    </div>

                                    <br />

                                    <div class='recuadrogriss'>

                                        <b>Complemento Exámen Físico: </b><span style='color:#000;'>$complementofisico1a</span>

                                        <br /><br />

                                    </div>

                                    ESTEIMC;



                                echo <<<IMP1

                                    <br />

                                    <div class='recuadrogriss'>

                                        <b>Diagnóstico:</b><br>

                                        $complementodiagnostico1a

                                        <br><br>

                                    </div>

                                    <br />

                                    <div class='recuadrogriss'>

                                        <b>Plan Terapéutico:</b><br><br>

                                        $plan

                                    </div>

                                    <br />

                                    <div class='recuadrogriss'>

                                        <b>Próxima cita:</b><br><br>

                                        $proximacita

                                    </div>

                                    <br />

                                    <div class='recuadrogriss'>

                                        <b>Observaciones (ADM):</b><br><br>

                                        $observaciones

                                    </div>

                                IMP1;



                            echo "</div>";



                        echo "</div><br />";

                        $contador++;    

                    }

                }

                ?>         

    <?php

            }// Cierre del if($respexistencia == 0) else, linea 12

        } else {//Cierre del if(array_key_exists('pid',$_GET) && $_GET['pid'] != ""), linea 3

            $CUATRO = <<<CUATRO

                <script language="javascript" type="text/javascript">

                <!--

                window.location="./index.php?acc=exp&pid=$pid";

                -->

                </script>

            CUATRO;

            echo $CUATRO;

        }

    ?>

</div>

