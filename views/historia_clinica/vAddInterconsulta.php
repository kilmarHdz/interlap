<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Interconsulta</title>
    <script type="text/javascript" src="assets/js/historia_clinica/agregarInterconsulta.js"></script>
    <script type="text/javascript" src="assets/js/historia_clinica/cargarDiagnosticoEvolucion.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/historia_clinica/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($datosPaciente = $pacienteExistencia->fetch_array()) {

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

            if ($edad == 0) {

                $mostraredad = "Menos de 1 año";
            } else {

                if ($edad < 0) {

                    $mostraredad = "No def.";
                } else {

                    $mostraredad = $edad . " Años";
                }
            }
            ?>
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Agregar Interconsulta <?php echo "$nombre1 $nombre2 $apellido1 $apellido2 - $mostraredad"; ?></span>
                </div>
                <div class="action-buttons">
                    <a href="./index.php?acc=vHistoriaClinica&pid=<?php echo $pid ?>" class="btn-primary">VER LISTA CONTROLES</a>
                    <a href="./index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-secondary">VER EXPEDIENTE</a>
                </div>
            </div>
            <div class="contenidoform">
                <form id="formInterconsulta" method="post">
                    <div class="primero">
                        <label for="" class="form-label">Seleccione ingreso de paciente</label>
                        <select class="form-select" name="idIngreso" id="idIngreso">

                            <option value="">Selecione una opción</option>

                            <?php

                            while ($datosIngresos = $listadoIngresos->fetch_array()) {

                                $idIngreso = $datosIngresos['id'];

                                $fecha = $datosIngresos['fecha'];

                                echo "<option value='$idIngreso'>" . "Ingreso del " . fechaok($fecha) . "</option>";
                            }

                            ?>

                        </select>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Cirugías</label>
                        <?php
                        while ($datosInfoCirugias = $infoCirugias->fetch_array()) {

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



                            if ($primerayudante != "") {

                                $nombrePrimer = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $primerayudante), 0);
                            } else {

                                $nombrePrimer = "";
                            }



                            if ($segundoayudante != "") {

                                $nombreSegundo = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $segundoayudante), 0);
                            } else {

                                $nombreSegundo = "";
                            }



                            if ($anestesiologo != "") {

                                $nombreAnestesiologo = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $anestesiologo), 0);
                            } else {

                                $nombreAnestesiologo = "";
                            }



                            if ($enfermera != "") {

                                $nombreEnfermera = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $enfermera), 0);
                            } else {

                                $nombreEnfermera = "";
                            }



                            echo <<<INFODELACIRUGIA
        
                            <div class="primero">
        
                                <b>Fecha de la Cirugía:</b> $fechabuena <b>Tipo de Cirugía:</b> $tipodecirugia<br />
        
                                <b>Cirujano principal:</b> $nombreCirujano
        
                            </div><br />
        
                            INFODELACIRUGIA;
                        }
                        ?>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Evolución Clínica</label>
                        <textarea class="form-input textarea" name='evolucion' id='evolucion'></textarea>
                    </div>
                    <div class="primero">
                        <span class="form-title">Exámen Físico Actual</span>
                        <label for="" class="form-label">Signos Vitales</label>
                        <div class="signos">
                            <div class="signos2">
                                <label for="" class="form-label">PA (mm de Hg)</label>
                                <input type="text" maxlength="7" name="pa" id="pa1a" size="10" value="" class="form-input">
                                <label for="" class="form-label">Pulso (Por min)</label>
                                <input type="text" name="pulso" id="pulso1a" size="10" class="form-input">
                            </div>
                            <div class="signos2">
                                <label for="" class="form-label">FR (Por min)</label>
                                <input type="text" name="fr" id="fr1a" size="10" class="form-input">
                                <label for="" class="form-label">TEMP (ºC)</label>
                                <input type="text" name="t" id="t1a" size="10" value="" class="form-input">
                            </div>
                            <?php
                            $resInfoNutricion = 0;
                            if ($resInfoNutricion < 1) {
                            ?>
                                <div class="signos2">
                                    <?php
                                    if ($sistemanum == "sistnum0") {
                                        echo "<label class='form-label'>Estatura (Cms)</label>
                                        <input type='text' name='estatura' id='estatura' size='10' value='$estaturacm0' oninput='cal0();' class='form-input'>";
                                        echo <<<prueba
                                        <label class='form-label'>Peso:</label> 
                                        <input type="text" class="form-input" name="pesoahorita" id="pesoahorita" size="4" value='$pesoactuallbs0' oninput="cal0();" class='form-input'>
                                        prueba;
                                        $estevalorestatura = $estaturacm0;
                                    }
                                    ?>
                                    <?php
                                    if ($sistemanum == "sistnum1") {
                                        $cuantaspulgadas = $estaturapies * 12;
                                        $alturatotal = $cuantaspulgadas + $estaturapulgadas;
                                        $estaturaencm = $alturatotal * 2.54;
                                        $estevalorestatura = round($estaturaencm, 0);
                                        echo "<label class='form-label'>Estatura: </label>
                                        <input type='text' name='estatura' id='estatura' size='10' value='$estevalorestatura' oninput='cal0();'class='form-input'>";
                                        echo <<<prueba
                                        <label class='form-label'>Peso:</label> 
                                        <input type="text" class="form-input" name="pesoahorita" id="pesoahorita" size="4" value='$pesoactuallbs' oninput="cal0();" class='form-input'>
                                        prueba;
                                    }
                                    ?>
                                    <?php
                                    if ($sistemanum == "sistnum2") {
                                        $estevalorestatura = $estaturacm;
                                        echo "<label class='form-label'>Estatura: </label>
                                        <input type='text' name='estatura' id='estatura' size='10' value='$estevalorestatura' oninput='cal0();' class='form-input'>";
                                        echo <<<prueba
                                        <label class='form-label'>Peso:</label> 
                                        <input type="text" class="form-input" name="pesoahorita" id="pesoahorita" size="4" value='$pesoactualkg' oninput="cal0();" class='form-input'>
                                        prueba;
                                    }
                                    echo "<script>
                                        setTimeout(function() {
                                            cal0();
                                        }, 100);  // Retraso de 100ms para asegurar que los inputs están completamente renderizados
                                    </script>";
                                    ?>
                                </div>
                                <div class="signos2">
                                    <label for="" class="form-label">IMC (kg/m2)</label>
                                    <input type='text' class='form-input' name='calculoimc' id='calculoimc' size='4' readonly>
                                </div>
                            <?php
                            } //principal
                            ?>
                        </div>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Complemento exámen físico</label>
                        <textarea class="form-input textarea" name="complementofisico" id="complementofisico"></textarea>
                        <div class="recuadroForms2">

                            <div class="textoazul">

                                <b>Diagnóstico de ingreso</b>

                            </div>

                            <div id="mostrarDiagnostico"></div>

                        </div><br>
                        <div class="recuadroForms2">

                            <div class="textoazul">

                                <b>Diagnóstico principal</b>

                            </div>

                            <input type="text" class="form-input" name="diagnostico" id="diagnostico" size="50">

                        </div>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Agregar otros diagnósticos</label>
                        <input type="text" autocomplete="off" class="form-input input2ss" size="74" name="" id="datoInput">

                        <button type="button" class="btnazulmas" onclick="agregarDiagnosticosInterconsulta()">+</button>
                        <label class="form-label"><b>Lista de diagnósticos</b></label>

                        <div class="recuadrodiagnosticos">

                            <ul id="listaDatos"></ul>

                        </div><br>
                        <div class="recuadroForms2" id="diagAdicional">

                            <div class="textoazul">

                                <b>Otros diagnósticos</b>

                            </div>

                            <div>

                                <span id='cat0'></span>

                            </div>

                        </div><br>
                        <div class="recuadroForms2">

                            <div class="textoazul">

                                <b>Plan Terapéutico</b>

                            </div>

                            <textarea class="form-input textarea" name='plan' id='plan'></textarea>

                        </div>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Requiere cirugía</label>
                        <select class="form-select" name="cirugiaprogramada" id="cirugiaprogramada" onchange="docirugia();">

                            <option value="NO">NO</option>

                            <option value="SI">SI</option>

                        </select>
                        <div id="cirugiadiv" style="display:none;">

                            <br />

                            <label>Tipo de cirugía:</label>

                            <br />

                            <input type="text" size="30" value="" autocomplete="off" name="tipodecirugia" id="tipodecirugia" onkeyup="lookup(this.value);" onblur="fill();" class="form-input" />

                            <div class="suggestionsBoxCirugia" id="suggestions" style="display: none;">

                                <div class="suggestionList" id="autoSuggestionsList">

                                    &nbsp;

                                </div>

                            </div>

                        </div>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Próxima Cita</label>
                        <select class="form-select" name='proximacita' id='proximacita'>

                            <option value=""></option>

                            <option value="7 dias">7 dias</option>

                            <option value="15 dias">15 dias</option>

                            <option value="1 mes">1 mes</option>

                            <option value="2 meses">2 meses</option>

                            <option value="3 meses">3 meses</option>

                            <option value="6 meses">6 meses</option>

                        </select>
                    </div>
                    <?php if($rol == 1 || $rol == 2 || $rol == 9){ ?>
                        <div class="primero">
                            <label for="" class="form-label">Observaciones (ADM)</label>
                            <textarea class="form-input textarea" name="observaciones" id="observaciones"></textarea>
                        </div>
                    <?php }else{ ?>
                        <input type="hidden" name="observaciones" id="observaciones" value="">
                    <?php } ?>
                    <div class="primero">
                        <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">
                        <button class="submit-button" type="button" onclick="validarDatosInterconsulta()">Agregar Información</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>