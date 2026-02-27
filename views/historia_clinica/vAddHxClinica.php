<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
$pid = $_GET['pid'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Historia Clinica</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/historia_clinica/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba" align='center'>
                <span class="form-title">Agregar Historia Cx Primera Vez</span>
                <div class="action-buttons">
                    <a href="./index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>
                    <a href="./index.php?acc=vHistoriaClinica&pid=<?php echo $pid ?>" class="btn-secondary">REGRESAR</a>
                </div>
            </div>
            <div class="contenedorform">
                <form method="POST" name="editarinfo" id="hxClinica" action="">
                    <div class="primero">
                        <label for="" class="form-label">Consulta Por</label>
                        <textarea name="consulta_por" id="consulta_por" class="form-input textarea"></textarea>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Presente Enfermedad</label>
                        <textarea name="presenteenfermedad1a" id="presenteenfermedad1a" class="form-input textarea"></textarea>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Antecedentes Personales y Familiares</label>
                        <textarea class="form-input textarea" name="antecedentes" id="antecedentes"></textarea>
                    </div>
                    <div class="primero">
                        <span class="form-title">Exámen Físico</span>
                        <label for="" class="form-label">Signos Vitales</label>
                        <div class="signos">
                            <div class="signos2">
                                <label for="" class="form-label">PA (mm de Hg)</label>
                                <input type="text" name="pa1a" id="pa1a" class="form-input input2s" placeholder="000/000">
                                <label for="" class="form-label">Pulso (Por min)</label>
                                <input type="text" name="pulso1a" id="pulso1a" value="" class="form-input input2s">
                            </div>
                            <div class="signos2">
                                <label for="" class="form-label">FR (Por min)</label>
                                <input type="text" name="fr1a" id="fr1a" class="form-input input2s">
                                <label for="" class="form-label">TEMP (ºC)</label>
                                <input type="text" name="t1a" id="t1a" value="" class="form-input input2s">
                            </div>
                            <div class="signos2">
                                <label for="" class="form-label">Estatura (Cms)</label>
                                <input type='text' name='estatura' id='estatura' class='form-input input2s' value='' oninput='cal0();'>
                                <label for="" class="form-label">Peso</label>
                                <input type="text" class="form-input input2s" name="pesoahorita" id="pesoahorita" oninput="cal0();">
                            </div>
                            <div class="signos2">
                                <label for="" class="form-label">IMC (kg/m2)</label>
                                <input type='text' class='form-input input2s' name='calculoimc' id='calculoimc' readonly>
                            </div>
                        </div>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Complemento exámen físico</label>
                        <textarea class="form-input textarea" name="complementofisico1a" id="complementofisico1a"></textarea>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Diagnóstico principal</label>
                        <input class="form-input" type="text" name="diagnostico_principal" id="diagnostico_principal">
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Agregar otros diagnósticos</label>
                        <input type="text" autocomplete="off" class="form-input input2ss" name="" id="datoInput">
                        <button type="button" class="btnazulmas" onclick="agregarDato()">+</button>
                        <label class="form-label"><b>Lista de diagnósticos</b></label>
                        <div class="recuadrodiagnosticos">
                            <ul id="listaDatos"></ul>
                        </div><br>
                        <div class="recuadroForms2" id="diagAdicional">
                            <div class="form-label">
                                <b>Otros diagnósticos</b>
                            </div>
                            <div>
                                <span id='cat0' class="form-label"></span>
                            </div>
                        </div>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Plan Terapéutico</label>
                        <textarea class="form-input textarea" name="plan" id="plan"></textarea>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Requiere cirugía</label>
                        <select class="form-select" name="cirugiaprogramada" id="cirugiaprogramada" onchange="docirugia();">
                            <option value="NO">NO</option>
                            <option value="SI">SI</option>
                        </select>
                        <div id="cirugiadiv" style="display:none;">
                            <label class="form-label">Tipo de cirugía:</label>
                            <input type="text" class="form-input input2s" autocomplete="off" value="" name="tipodecirugia" id="tipodecirugia" onkeyup="lookup(this.value);" onblur="fill();" />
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
                        <button class="submit-button" type="button" onclick="validarDatosHx()">Agregar Información</button>
                    </div>
                </form>
                <div id="errorDiv"></div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/historia_clinica/borrarHistoria.js"></script>
    <script type="text/javascript" src="./assets/js/historia_clinica/agregarDiagnosticosHx.js"></script>
    <script type="text/javascript" src="./assets/js/historia_clinica/calcularIMC.js"></script>
</body>

</html>