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
    <title>INTERLAP | Modificar Historia Clinica</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/historia_clinica/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if ($resDatos < 1) {
                echo "<div class='form-title><span>No existe este paciente</span></div>";
            } else {
                while ($datosPaciente = $datosNomPaciente->fetch_array()) {
                    $nombre1 = mb_convert_encoding($datosPaciente['nombre1'], 'UTF-8', 'ISO-8859-1');
                    $nombre2 = mb_convert_encoding($datosPaciente['nombre2'], 'UTF-8', 'ISO-8859-1');
                    $apellido1 = mb_convert_encoding($datosPaciente['apellido1'], 'UTF-8', 'ISO-8859-1');
                    $apellido2 = mb_convert_encoding($datosPaciente['apellido2'], 'UTF-8', 'ISO-8859-1');
                    $sexo = $datosPaciente['sexo'];
                } //while de paciente
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">
                        <span>Modificar Historia Clínica <?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></span>
                    </div>
                    <div class="action-buttons">
                        <a href="./index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>
                        <a href="./index.php?acc=vHistoriaClinica&pid=<?php echo $pid ?>" class="btn-secondary">REGRESAR</a>
                    </div>
                </div>
                <?php
                while ($datosHxClinica = $existePrimeraCiru->fetch_array()) {
                    $primeraciruid = $datosHxClinica['id'];
                    $presenteenfermedad1a = $datosHxClinica['presenteenfermedad1a'];
                    $pa1a = $datosHxClinica['pa1a'];
                    $pulso1a = $datosHxClinica['pulso1a'];
                    $fr1a = $datosHxClinica['fr1a'];
                    $t1a = $datosHxClinica['t1a'];
                    $estatura = $datosHxClinica['estatura'];
                    $peso = $datosHxClinica['pesoahorita'];
                    $complementofisico1a = $datosHxClinica['complementofisico1a'];
                    $diagnostico_principal = $datosHxClinica['diagnostico_principal'];
                    $diagnosticos_otros = $datosHxClinica['complementodiagnostico1a'];
                    $esteuser = $datosHxClinica['usuario'];
                    $consultaPor = $datosHxClinica['consulta_por'];
                    $estafecha = $datosHxClinica['fecha'];
                    $antecedentes = $datosHxClinica['antecedentes'];
                    $plan = $datosHxClinica['plan'];
                    $observaciones = $datosHxClinica['observaciones'];
                    (string)$cirugia_programada = $datosHxClinica['cirugia_programada'];
                    $tipo_cirugia = $datosHxClinica['tipo_cirugia'];
                    $proximacita = $datosHxClinica['proximacita'];
                }
                if ($peso != "" && $estatura != "") {
                    (float)$estatm = $estatura / 100;
                    $estatcuad = $estatm * $estatm;
                    (float)$pesoact = $peso / (2.2);
                    $imc = $pesoact / $estatcuad;
                    $imc = number_format($imc, 1, '.', '');
                } else {
                    $imc = 0;
                }
                ?>
                <div class="contenedorform">
                    <form method="post" name="editarinfo" id="hxClinicaMod">
                        <div class="primero">
                            <label for="" class="form-label">Consulta Por</label>
                            <textarea class="form-input textarea" name="consulta_por" id="consulta_por"><?php echo $consultaPor ?></textarea>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Presente Enfermedad</label>
                            <textarea class="form-input textarea" name="presenteenfermedad1a" id="presenteenfermedad1a"><?php echo $presenteenfermedad1a ?></textarea>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Antecedentes Personales y Familiares</label>
                            <textarea class="form-input textarea" name="antecedentes" id="antecedentes"><?php echo $antecedentes ?></textarea>
                        </div>
                        <div class="primero">
                            <span class="form-title">Exámen Físico</span>
                            <label for="" class="form-label">Signos Vitales</label>
                            <div class="signos">
                                <div class="signos2">
                                    <label for="" class="form-label">PA (mm de Hg)</label>
                                    <input type="text" name="pa1a" id="pa1a" class="form-input" value="<?php echo $pa1a ?>">

                                    <label for="" class="form-label">Pulso (Por min)</label>
                                    <input type="text" name="pulso1a" id="pulso1a" class="form-input" value="<?php echo $pulso1a ?>">
                                </div>
                                <div class="signos2">
                                    <label for="" class="form-label">FR (Por min)</label>
                                    <input type="text" name="fr1a" id="fr1a" class="form-input" value="<?php echo $fr1a ?>">

                                    <label for="" class="form-label">TEMP (ºC)</label>
                                    <input type="text" name="t1a" id="t1a" class="form-input" value="<?php echo $t1a ?>">
                                </div>
                                <div class="signos2">
                                    <label for="" class="form-label">Estatura (Cms)</label>
                                    <input type='text' name='estatura' id='estatura' class='form-input' value='<?php echo $estatura ?>' oninput='cal0();'>
                                    <label for="" class="form-label">Peso</label>
                                    <input type="text" class="form-input" name="pesoahorita" id="pesoahorita" oninput="cal0();" value="<?php echo $peso ?>">
                                </div>
                                <div class="signos2">
                                    <label for="" class="form-label">IMC (kg/m2)</label>
                                    <input type='text' class='form-input' value='<?php echo $imc ?>' name='calculoimc' id='calculoimc' readonly>
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Complemento exámen físico</label>
                            <textarea class="form-input textarea" name="complementofisico1a" id="complementofisico1a"><?php echo $complementofisico1a ?></textarea>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Diagnóstico principal</label>
                            <input class="form-input" type="text" value="<?php echo $diagnostico_principal ?>" name="diagnostico_principal" id="diagnostico_principal">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Agregar otros diagnósticos</label>
                            <input type="text" autocomplete="off" class="form-input input2ss" name="" id="datoInput">
                            <button type="button" class="btnazulmas" onclick="agregarDato()">+</button>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Lista de diagnósticos</label>
                            <input class="form-input" size="50" type="hidden" value="<?php echo $diagnosticos_otros ?>" name="diagnosticos_otros" id="diagnosticos_otros">
                            <div class="recuadrodiagnosticos">
                                <ul id="listaDatos"></ul>
                            </div>
                            <div class="recuadroForms2" id="diagAdicional">
                                <div class="textoazul">
                                    <b>Otros diagnósticos</b>
                                </div>
                                <div>
                                    <span id='cat0'></span>
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Plan Terapéutico</label>
                            <textarea class="form-input textarea" name="plan" id="plan"><?php echo $plan ?></textarea>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Requiere cirugía</label>
                            <?php
                            echo '<select class="form-select" name="cirugiaprogramada" id="cirugiaprogramada" onchange="docirugia();">';
                            if ($cirugia_programada == "SI") {
                                echo "<option value='SI' selected>SI</option>";
                                echo "<option value='NO'>NO</option>";
                            } else {
                                echo "<option value='SI'>SI</option>";
                                echo "<option value='NO' selected>NO</option>";
                            }
                            echo '</select>';
                            ?>
                            <div id="cirugiadiv">
                                <label class="form-label">Tipo de cirugía:</label>
                                <input type="text" autocomplete="off" value="<?php echo $tipo_cirugia ?>" name="tipodecirugia" id="tipodecirugia" onkeyup="lookup(this.value);" onblur="fill();" class="form-input">
                                <div class="suggestionsBoxCirugia" id="suggestions" style="display: none;">
                                    <div class="suggestionList" id="autoSuggestionsList">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Próxima Cita</label>
                            <?php
                            $opciones_citas = [
                                "",
                                "7 dias",
                                "15 dias",
                                "1 mes",
                                "2 meses",
                                "3 meses",
                                "6 meses",
                                "1 ano"
                            ];
                            ?>
                            <select class='form-select' name='proximacita' id='proximacita'>
                                <?php foreach ($opciones_citas as $opcion): ?>
                                    <option value='<?php echo $opcion ?>'
                                        <?php echo ($proximacita == $opcion) ? 'selected' : '' ?>>
                                        <?php echo $opcion ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php
                        if ($rol == 1 || $rol == 2 || $rol == 9) {
                            echo <<<ESTAPARTE
                                <div class="primero">
                                <label for="" class="form-label">Observaciones (ADM)</label>
                                    <textarea class="form-input textarea" name="observaciones" id="observaciones">$observaciones</textarea>
                                    <div align="center">
                                        <input type="hidden" name="hxId" id="hxId" value="$idHxClinica">
                                        <input type="hidden" name="pid" id="pid" value="$pid">
                                        <button class="submit-button" type="button" onclick="validarDatosHxMod()">Modificar Información</button>
                                    </div>
                                </div>
                                <br /><br />
                            ESTAPARTE;
                        } else {
                            echo <<<ESTAPARTE
                                <input type="hidden" name="observaciones" id="observaciones" value="$observaciones">
                                <div align="center">
                                    <input type="hidden" name="hxId" id="hxId" value="$idHxClinica">
                                    <input type="hidden" name="pid" id="pid" value="$pid">
                                    <button class="submit-button" type="button" onclick="validarDatosHxMod()">Modificar Información</button>
                                </div>
                            ESTAPARTE;
                        }
                        ?>
                    </form>
                    <div id='errorDiv'></div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/historia_clinica/borrarHistoria.js"></script>
    <script type="text/javascript" src="./assets/js/historia_clinica/agregarDiagnosticosHx.js"></script>
    <script type="text/javascript" src="./assets/js/historia_clinica/calcularIMC.js"></script>
</body>

</html>