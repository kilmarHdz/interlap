<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div class="right_contentForms">

    <?php

        if($resinfodelcontrol < 1) {

            echo "No existe este control <br /><br />";

            exit();

        } else {

            while($datosControl = $infoControl->fetch_array()) {

                $idControl = $datosControl['id'];

                $pid = $datosControl['pid'];

                $fecha = $datosControl['fecha'];

                $esteuser = $datosControl['usuario'];

                $evolucion = $datosControl['evolucion'];

                $fuga = $datosControl['fuga'];

                $trombosis = $datosControl['trombosis'];

                $seroma = $datosControl['seroma'];

                $otro = $datosControl['otro'];

                $otrocual = $datosControl['otrocual'];

                $descripcion = $datosControl['descripcion'];

                $pa = $datosControl['pa'];

                $pulso = $datosControl['pulso'];

                $fr = $datosControl['fr'];

                $t = $datosControl['t'];

                $estatura = $datosControl['estatura'];

                $pesoahorita = $datosControl['pesoahorita'];

                $plan = $datosControl['plan'];

                $requiereCirugia = $datosControl['cirugia_programada'];

                $tipoCirugia = $datosControl['tipo_cirugia'];

                $proximacitaControl = $datosControl['proximacita'];

                $observaciones = $datosControl['observaciones'];

                $complementoexamenfisico = $datosControl['complementoexamenfisico'];

                $diagnostico_control = $datosControl['diagnostico'];

                $otros_diagnosticosControl = $datosControl['otros_diagnosticos'];

                $tipoControl  = $datosControl['tipo_control'];

                $idHx = $datosControl['id_primeraciru'];

            }



            //Asignar el titulo por tipo de control

            if($tipoControl = "subsecuente") {

                $titulo = "Ver Consulta Subsecuente";

            }



            //obtener datos de consulta por primera vez

            $listadoHxClinica = $historiaClinica->obtenerDatosHistoriaClinica($conx, $idHx);

            while($datosHx = $listadoHxClinica->fetch_array()) {

                $idHxClinica = $datosHx['id'];

                $estafecha = $datosHx['fecha'];

                $consultaPor = $datosHx['consulta_por'];

                $diagnosticoHx = $datosHx['diagnostico_principal'];

                $diagnosticoHx_otros = $datosHx['complementodiagnostico1a'];

                $cirugia_programada = $datosHx['cirugia_programada'];

                $tipo_cirugia = $datosHx['tipo_cirugia'];

                $proximacita = $datosHx['proximacita'];

            }



            $resNombreUsuario = $evolucionInterconsulta->obtenerNombreUsuario($conx, $esteuser);

            while($datosNombreUsuario = $resNombreUsuario->fetch_array()) {

                $nombre = $datosNombreUsuario['nombre'];

                $apellido = $datosNombreUsuario['apellido'];

                $mostrarusuario = $nombre." ".$apellido;

            }



            $pacienteExistencia = $evolucionInterconsulta->obtenerDatosPaciente($conx, $pid);

            while($datosPaciente = $pacienteExistencia->fetch_array()) {

                $nombre1 = $datosPaciente['nombre1'];

                $nombre2 = $datosPaciente['nombre2'];

                $apellido1 = $datosPaciente['apellido1'];

                $apellido2 = $datosPaciente['apellido2'];

                $fechanac = $datosPaciente['fechanac'];

                $sistemanum = $datosPaciente['sistemanum'];

                $estaturacm0 = $datosPaciente['estaturacm0'];

                $pesoactuallbs0 = $datosPaciente['pesoactuallbs0'];

                $estaturapies = $datosPaciente['estaturapies'];

                $estaturapulgadas = $datosPaciente['estaturapulgadas'];

                $pesoactuallbs = $datosPaciente['pesoactuallbs'];

                $estaturacm = $datosPaciente['estaturacm'];

                $pesoactualkg = $datosPaciente['pesoactualkg'];

                $pesoideal = $datosPaciente['pesoideal'];

                $porcentajedegrasa = $datosPaciente['porcentajedegrasa'];

                $nuevocuestionarioid = $datosPaciente['nuevocuestionarioid'];

            }



            $edad = calcage($fechanac);

            if($edad == 0) {

                $mostraredad = "Menos de 1 año";

            } else {

                if($edad < 0) {

                    $mostraredad = "No def.";

                }else {

                    $mostraredad = $edad." Años";

                }

            }



            if($estatura == "") {

                $estatura = 1;

            }



            if($pesoahorita == "") {

                $peso = 1;

            }



            if($sistemanum == "sistnum0") {

                $estatm = $estaturacm0/100;

                $estatcuad = $estatm * $estatm;

                $pesoact = $pesoactuallbs0/(2.2);

                $imcc = $pesoact/$estatcuad;

                $imcc = number_format($imcc, 1, '.', '');

                $pesoinicial = $pesoactuallbs0;

            } // del if sistemanum

                

                

                

            if($sistemanum == "sistnum1") {

                $cuantaspulgadas = $estaturapies*12;

                $alturatotal = $cuantaspulgadas + $estaturapulgadas;

                $estaturacuad = $alturatotal * $alturatotal;

                $imcc = $pesoactuallbs/$estaturacuad*703;

                $imcc = number_format($imcc, 1, '.', '');

                $pesoinicial = $pesoactuallbs;

            } // del if sistemanum

            

            

            if($sistemanum == "sistnum2") {

                $estatm = $estaturacm/100;

                $estatcuad = $estatm * $estatm;

                $imcc = $pesoactualkg/$estatcuad;

                $imcc = number_format($imcc, 1, '.', '');

                $pesoinicial = $pesoactualkg/(2.2);

                $pesoinicial = number_format($pesoinicial, 1, '.', '');

            } // del if sistemanum



            (float)$estatm = (float)$estatura/100;

                        

            $estatcuad = $estatm * $estatm;

            

            (float)$pesoact = (float)$pesoahorita/(2.2);

            

            if($estatura == 1) {

                $estatura = 0;

                $imc = 0;

            } else {

                $imc = (float)$pesoahorita/(2.2)/$estatcuad;

            }

            

            $imc = number_format($imc, 1, '.', '');



            if($estatura == 0) {

                $estatura = "";

            }

?>

            <div align="center" class="tituloverde">

                <label>Modificar Consulta Subsecuente</label>

                <br />

                <b><?php echo $nombre1." ".$nombre2." ".$apellido1." ".$apellido2; ?></b> <?php echo " - ".$mostraredad?>

            </div>

            <div align="center" class="botones">

                <a href="./index.php?acc=vHistoriaClinica&pid=<?php echo $pid ?>" style="text-decoration:none;">

                    <button class="BtnNav azul">Ver lista de controles</button>

                </a>

                <a href="./index.php?acc=exp&pid=<?php echo $pid ?>" style="text-decoration:none;">

                    <button class="BtnNav azulNav">Ver Expediente</button>

                </a>

            </div>

            <br /> 

            <form action="" id="formSubsecuenteMod" method="post" style="width:95%; padding-right: 20px;">

                <div class="recuadroForms">

                    <div class="textoazul">

                        <b>Seleccione consulta de 1a vez:</b>

                        <br /><br />

                        <select class="select-style" name="hxClinica" id="frmSubsecuenteMod">

                            <option value="">Seleccione una opcion</option>

                            <?php

                            $listadoHxClinica = $historiaClinica->obtenerHistoriaClinica($conx, $pid);

                            while($datosHxClinica2 = $listadoHxClinica->fetch_array()) {

                                $idHxClinica = $datosHxClinica2['id'];

                                $estafecha = $datosHxClinica2['fecha'];

                                $consultaPor = $datosHxClinica2['consulta_por'];



                                if($idHx == $idHxClinica) {

                                    echo "<option value='".$idHxClinica."' selected>"."Cx: ".$consultaPor.", ".fechaok($estafecha)."</option>";

                                } else {

                                    echo "<option value='".$idHxClinica."'>"."Cx: ".$consultaPor.", ".fechaok($estafecha)."</option>";

                                }

                            }

                            ?>

                        </select>

                    </div>

                </div>

                <br />

                <div class="recuadroForms">

                    <div class="textoazul">

                        <b>Cirugías</b>

                    </div>

                    <?php

                    $infoCirugias = $evolucionInterconsulta->obtenerCirugiasPaciente($conx, $pid, $hoy);

                    while($datosInfoCirugias = $infoCirugias->fetch_array()) {

                        $fechacirugia = $datosInfoCirugias['fechacirugia'];

                        $fechabuena = fechaok($fechacirugia);

    

                        $desde = $datosInfoCirugias['desde'];

                        $hasta = $datosInfoCirugias['hasta'];

    

                        $tipodecirugia = $datosInfoCirugias['tipodecirugia'];

                        $cirujanoprincipal = $datosInfoCirugias['cirujanoprincipal'];

                        $primerayudante = $datosInfoCirugias['primerayudante'];

                        $segundoayudante = $datosInfoCirugias['segundoayudante'];

                        $anestesiologo = $datosInfoCirugias['anestesiologo'];

                        $enfermera = $datosInfoCirugias['enfermera'];

                        $hospital = $datosInfoCirugias['hospital'];

    

                        $nombreCirujano = unresmas($evolucionInterconsulta->obtenerNombreCirujano($conx, $cirujanoprincipal), 0);

    

                        if($primerayudante != "") {

                            $nombrePrimer = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $primerayudante), 0);

                        } else {

                            $nombrePrimer = "";

                        }

    

                        if($segundoayudante != "") {

                            $nombreSegundo = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $segundoayudante), 0);

                        } else {

                            $nombreSegundo = "";

                        }

    

                        if($anestesiologo != "") {

                            $nombreAnestesiologo = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $anestesiologo), 0);

                        } else {

                            $nombreAnestesiologo = "";

                        }

    

                        if($enfermera != "") {

                            $nombreEnfermera = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $enfermera), 0);

                        } else {

                            $nombreEnfermera = "";

                        }

    

                        echo <<<INFODELACIRUGIA

                        <div class="recuadro">

                            <b>Fecha de la Cirugía:</b> $fechabuena <b>Tipo de Cirugía:</b> $tipodecirugia<br />

                            <b>Cirujano principal:</b> $nombrecirujano <b>Hospital:</b> $hospital

                        </div><br />

                        INFODELACIRUGIA;

                    }

                    ?>

                </div>

                <br />

                <div class="recuadroForms">

                    <div class="textoazul">

                        <b>Evolución Clínica</b>

                        <textarea class="textarea-style" name='evolucion' id='evolucion' cols='80' rows='2'><?php echo $evolucion; ?></textarea>

                    </div>

                </div>

                <br />

                <div class="recuadroForms">

                    <div class="textoazul">

                        <b>Exámen Físico Actual</b>

                    </div>

                    <br />

                    <b>Signos Vitales:</b><br />

                    <div class="input-container">

                        <b>PA </b> <input type="text" maxlength="7" name="pa" id="pa1a" size="10" value="<?php echo $pa; ?>">mm de Hg - 

                        <div class="input-format">000/000</div> 

                    </div>

                    <b>Pulso </b> <input type="text" name="pulso" id="pulso1a" size="10" value="<?php echo $pulso; ?>">min -

                    <b>FR </b> <input type="text" name="fr" id="fr1a" size="10" value="<?php echo $fr; ?>"> - 

                    <b>TEMP </b> <input type="text" name="t" id="t1a" size="10" value="<?php echo $t; ?>">ºC

                    <br /><br />

                    <b>Estatura: </b><input type='text' name='estatura' id='estatura' size='10' value='<?php echo $estatura; ?>' oninput='cal0();'> Cms. -

                    <?php

                    echo <<<ESTAPARTEDELPESO

                        <b>Peso:</b> 

                        <!--[if !IE]><!-->

                        <input type="text" class="input-style" name="pesoahorita" id="pesoahorita" size="4" value="$pesoahorita" oninput="cal0();">

                        <!--<![endif]-->

                        <!--[if lte IE 8]>

                        <input type="text" class="input-style" name="pesoahorita" id="pesoahorita" size="4" value="$pesoahorita" onpropertychange="cal0();"> <![endif]-->

                        <!--[if gte IE 9]>

                        <input type="text" class="input-style" name="pesoahorita" id="pesoahorita" size="4" value="$pesoahorita" oninput="cal0();">

                        <![endif]-->

                        Lbs. 

                    ESTAPARTEDELPESO;

                    ?>

                    <b>IMC:</b> <input type='text' class='input-style' value='<?php echo $imc; ?>' name='calculoimc' id='calculoimc' size='4' readonly> kg/m2

                    <br />

                    <b>Complemento exámen físico: </b>

                    <textarea class="textarea-style" name="complementofisico" id="complementofisico" value="<?php echo $complementoexamenfisico; ?>" cols="80" rows="2"></textarea>

                </div>

                <br />

                <div class="recuadroForms">

                    <div class="textoazul">

                        <b>Diagnósticos previos</b>

                    </div>

                    <div id="mostrarDiagnostico">

                        <label>

                            <?php

                            echo $diagnosticoHx;

                            echo "<br />";

                            $diagnosticosArray = explode(",", $diagnosticoHx_otros);



                            echo "<ul>";

                                // Generar los elementos de la lista en HTML

                                foreach ($diagnosticosArray as $diagnostico) {

                                    

                                    echo "<li>" . $diagnostico . "</li>";

                                }

                            echo "</ul>";

                            ?>

                        </label>

                    </div>

                </div>

                <br />

                <div class="recuadroForms">

                    <div class="textoazul">

                        <b>Diagnóstico principal</b>

                    </div>

                    <input type="text" class="textarea-style" value="<?php echo $diagnostico_control; ?>" name="diagnostico" id="diagnostico" size="50">

                </div>

                <br />

                <div class="recuadroForms">

                    <div class="textoazul"><b>Agregar otros diagnósticos</b></div>

                    <input type="text" autocomplete="off" class="textarea-style" size="74" name="" id="datoInput"> 

                    <button type="button" class="BtnNavSmall azulNav" onclick="agregarDatoSubsecuente()">+</button>

                    <br />

                    <label><b>Lista de diagnósticos</b></label>

                    <div class="recuadro-diagnosticos">

                        <ul id="listaDatos"></ul>

                    </div>

                </div>

                <br />

                <?php

                if($imc >= 18.5 && $imc <= 24.9) {

                    //vacio

                } else {

                    echo "<div class='recuadroForms' id='diagAdicional'>";

                        echo "<div class='textoazul'><b>Otros diagnósticos</b></div>";

                        echo "<div style='display: block;' id='categoriaIMC'>".categoria2($imc)."</div>";

                        echo "<div>";

                            echo "<span id='cat0'></span>";

                        echo "</div>";

                    echo "</div>";

                }

                ?>

                <br />

                <div class="recuadroForms">

                    <div class="textoazul">

                        <b>Plan Terapéutico</b>

                    </div>

                    <textarea class="textarea-style" name='plan' id='plan' cols='80' rows='2'><?php echo $plan; ?></textarea>

                </div>

                <br />

                <div class="recuadroForms">

                    <div class="textoazul">

                        <b>Requiere cirugía</b>

                    </div>

                    <br />

                    <select class="select-style" name="cirugiaprogramada" id="cirugiaprogramada" onchange="docirugia();">

                        <?php

                        if($requiereCirugia == "SI") {

                            echo "<option value='SI' selected>SI</option>";

                            echo "<option value='NO'>NO</option>";

                        } else {

                            echo "<option value='SI'>SI</option>";

                            echo "<option value='NO' selected>NO</option>";

                        }

                        ?>

                    </select>

                    <br /><br />

                    <div id="cirugiadiv"">

                        <label>Tipo de cirugía:</label>

                        <input type="text" size="30" autocomplete="off" value="<?php echo $tipoCirugia; ?>" name="tipodecirugia" id="tipodecirugia" onkeyup="lookup(this.value);" onblur="fill();"/>

                        <div class="suggestionsBoxCirugia" id="suggestions" style="display: none;">

                            <div class="suggestionList" id="autoSuggestionsList" style="width: 250px;">

                                &nbsp;

                            </div>

                        </div>

                    </div>

                </div>

                <br />

                <div class="recuadroForms">

                    <div class="textoazul">

                        <b>Próxima Cita</b>

                    </div>

                    <?php

                    $opcintentobajar = array();

                    $opcintentobajar[0] = "";

                    $opcintentobajar[1] = "7 dias";

                    $opcintentobajar[2] = "15 dias";

                    $opcintentobajar[3] = "1 mes";

                    $opcintentobajar[4] = "2 meses";

                    $opcintentobajar[5] = "3 meses";

                    $opcintentobajar[6] = "6 meses";

                    $opcintentobajar[7] = "1 ano";

                    $mostrarintentobajar = "<br /><select class='select-style' name='proximacita' id='proximacita'>";

                    for($i=0;$i<8;$i++){



                    if($proximacitaControl == $opcintentobajar[$i]){

                    $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."' selected>".$opcintentobajar[$i]."</option>";

                    }else{

                    $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."'>".$opcintentobajar[$i]."</option>";

                    }

                    } // del for



                    $mostrarintentobajar = $mostrarintentobajar."</select>";

                    echo $mostrarintentobajar;

                    ?>

                </div>

                <br />

                <?php if ($rol == 1 || $rol == 2 || $rol == 9) { ?>
                    <div class="recuadroForms">
                        <div class="textoazul">
                            <b>Observaciones (ADM)</b>
                        </div>
                        <textarea class="textarea-style" name="observaciones" id="observaciones" cols="80" rows="2"><?php echo $observaciones; ?></textarea>
                    </div>
                    <br />
                <?php }else{ ?>
                    <input type="hidden" name="observaciones" id="observaciones" value="<?php echo $observaciones ?>">
                <?php } ?>

                <div align="center">
                    <input type="hidden" name="idControl" id="idControl" value="<?php echo $idControl ?>">
                    <input type="hidden" name="diagnosticos_otros" id="diagnosticos_otros" value="<?php echo $otros_diagnosticosControl ?>">
                    <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">
                    <button class="new_btn_principal" type="button" onclick="validarDatosSubsecuenteMod()">Agregar Información</button>

                </div>

                <br />

            </form>  

    <?php    

        }

    ?>

</div>
<script type="text/javascript" src="./assets/js/historia_clinica/agregarDiagnosticosSubsecuente.js"></script>
<script type="text/javascript" src="./assets/js/historia_clinica/calcularIMC.js"></script>
<script type="text/javascript" src="./assets/js/historia_clinica/borrarHistoria.js"></script>