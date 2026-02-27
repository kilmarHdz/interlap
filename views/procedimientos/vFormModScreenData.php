<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Modificar Datos Quirofano</title>
    <script type="text/javascript" src="./assets/js/pantallas_quirofanos/quirofanos.js"></script>
    <script type="text/javascript" src="./assets/js/pacientes/apprise-1.5.full.js"></script>
    <!--<script type="text/javascript" src="./assets/js/cirugias/jquery.timePicker.js"></script>-->
    <link rel="stylesheet" href="./assets/css/quirofanos/modnew.css">
</head>

<body>
    <div class="principal">
        <?php
        if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
            if ($resgetinfo < 1) {
                echo '<div class="form-tiele">';
                echo '   <span>No existe este registro</span>';
                echo '</div>';
            } else {
                while ($datos = $resultado1->fetch_array()) {
                    $nombre = $datos['nombre'];

                    $edad = $datos['edad'];

                    $estatura = $datos['estatura'];

                    $peso = trim($datos['peso']);

                    $ciudad = trim($datos['ciudad']);

                    $pais = trim($datos['pais']);

                    $cirujano = trim($datos['cirujano']);

                    $anestesiologo = trim($datos['anestesiologo']);

                    $primerayudante = trim($datos['primerayudante']);

                    $segundoayudante = trim($datos['segundoayudante']);

                    $instrumentista = trim($datos['instrumentista']);

                    $circular = trim($datos['circular']);

                    $otro = trim($datos['otro']);

                    $nombrecirugia = trim($datos['nombrecirugia']);

                    $tipoanestesia = trim($datos['tipoanestesia']);

                    $inicioanestesia = trim($datos['inicioanestesia']);

                    $iniciocirugia = trim($datos['iniciocirugia']);

                    $tiempocirugia = trim($datos['tiempocirugia']);

                    $finalcirugia = trim($datos['finalcirugia']);

                    $finalanestesia = trim($datos['finalanestesia']);

                    $compresas = trim($datos['compresas']);

                    $compresaspaciente = trim($datos['compresaspaciente']);

                    $torundas = trim($datos['torundas']);

                    $torundaspaciente = trim($datos['torundaspaciente']);

                    $gasas = trim($datos['gasas']);

                    $gasaspaciente = trim($datos['gasaspaciente']);

                    $mechas = trim($datos['mechas']);

                    $mechaspaciente = trim($datos['mechaspaciente']);

                    $agujas = trim($datos['agujas']);

                    $agujaspaciente = trim($datos['agujaspaciente']);

                    $observaciones = trim($datos['observaciones']);

                    $alergias = trim($datos['alergias']);
                }
        ?>
                <div class="form-label" align='center'>
                    <span>Modificar datos en pantalla procedimientos</span>
                </div>
                <div class="contenedorform">
                    <form name='mod_datos_cirugia_pantalla3' id='mod_datos_cirugia_pantalla3' action='index.php?acc=update_datos_cirugia_procedimientos' method='POST' class="formm">
                        <div class="datos">
                            <div class="form-label" align='center'><span>Datos del Paciente</span></div>
                            <div class="paciente-datos">
                                <span><b>Paciente </b></span>
                                <input type='text' id='nombre' name='nombre' value='<?php echo $nombre; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Edad </b></span>
                                <input type='text' id='edad' name='edad' value='<?php echo $edad; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Estatura (cms)</b></span>
                                <input type='text' id='estatura' name='estatura' value='<?php echo $estatura; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Peso (lbs)</b></span>
                                <input type='text' id='peso' name='peso' value='<?php echo $peso; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Alergias</b></span>
                                <input type='text' id='alergias' name='alergias' value='<?php echo $alergias; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Ciudad</b></span>
                                <input type='text' id='ciudad' name='ciudad' value='<?php echo $ciudad; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>País</b></span>
                                <input type='text' id='pais' name='pais' value='<?php echo $pais; ?>' class="form-input">
                            </div>
                        </div>
                        <!-- medicos -->
                        <div class="datos">
                            <div class="form-label" align='center'><span>Datos del personal Médico</span></div>
                            <div class="paciente-datos">
                                <span><b>Cirujano: </b></span>
                                <input type='text' id='cirujano' name='cirujano' value='<?php echo $cirujano; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Anestesiólogo: </b></span>
                                <input type='text' id='anestesiologo' name='anestesiologo' value='<?php echo $anestesiologo; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Primer Ayudante</b></span>
                                <input type='text' id='primerayudante' name='primerayudante' value='<?php echo $primerayudante; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Segundo Ayudante</b></span>
                                <input type='text' id='segundoayudante' name='segundoayudante' value='<?php echo $segundoayudante; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Instrumentista</b></span>
                                <input type='text' id='instrumentista' name='instrumentista' value='<?php echo $instrumentista; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Circular</b></span>
                                <input type='text' id='circular' name='circular' value='<?php echo $circular; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Otro</b></span>
                                <input type='text' id='otro' name='otro' value='<?php echo $otro; ?>' class="form-input">
                            </div>
                        </div>
                        <!-- procedimiento -->
                        <div class="datos">
                            <div class="form-label" align='center'><span>Datos del personal Médico</span></div>
                            <div class="paciente-datos">
                                <span><b>Cirugía </b></span>
                                <input type='text' id='nombrecirugia' name='nombrecirugia' value='<?php echo $nombrecirugia; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Anestesia </b></span>
                                <input type='text' id='tipoanestesia' name='tipoanestesia' value='<?php echo $tipoanestesia; ?>' class="form-input">
                            </div>
                            <div class="paciente-datos">
                                <span><b>Hora de inicio de Anestesia</b></span>
                                <span id="horas">
                                    <input type='time' id='desde1' name='desde1' value='<?php echo $inicioanestesia; ?>' class="form-input">
                                </span>
                            </div>
                            <div class="paciente-datos">
                                <span><b>Hora de inicio de Cirugía</b></span>
                                <span id="horas">
                                    <input type='time' id='desde' name='desde' value='<?php echo $iniciocirugia; ?>' class="form-input">
                                </span>
                            </div>
                            <div class="paciente-datos">
                                <span><b>Hora final de Cirugía</b></span>
                                <span id="horas">
                                    <input type='time' id='hasta' name='hasta' value='<?php echo $finalcirugia; ?>' class="form-input">
                                </span>
                            </div>
                            <div class="paciente-datos">
                                <span><b>Hora final de Anestesia</b></span>
                                <span id="horas">
                                    <input type='time' id='hasta1' name='hasta1' value='<?php echo $finalanestesia; ?>' class="form-input">
                                </span>
                            </div>
                            <div align='center'>
                                <a href='javascript: void(0);' onclick='limpiarhoras_quirofanos();'>Limpiar HORAS</a>
                            </div>
                        </div>
                        <!-- campos y torundas -->
                        <div class="datos">
                            <div class="form-label" align='center'><span>Conteo de Campos y Torundas</span></div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Total</th>
                                        <th>Dentro de Pte</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>COMPRESAS</td>
                                        <td><input type='text' id='compresas' name='compresas' value='<?php echo $compresas; ?>' class="table-input"></td>
                                        <td><input type='text' id='compresaspaciente' name='compresaspaciente' value='<?php echo $compresaspaciente; ?>' class="table-input"></td>
                                    </tr>
                                    <tr>
                                        <td>TORUNDAS</td>
                                        <td><input type='text' id='torundas' name='torundas' value='<?php echo $torundas; ?>' class="table-input"></td>
                                        <td><input type='text' id='torundaspaciente' name='torundaspaciente' value='<?php echo $torundaspaciente; ?>' class="table-input"></td>
                                    </tr>
                                    <tr>
                                        <td>GASAS</td>
                                        <td><input type='text' id='gasas' name='gasas' value='<?php echo $gasas; ?>' class="table-input"></td>
                                        <td><input type='text' id='gasaspaciente' name='gasaspaciente' value='<?php echo $gasaspaciente; ?>' class="table-input"></td>
                                    </tr>
                                    <tr>
                                        <td>MECHAS V.</td>
                                        <td><input type='text' id='mechas' name='mechas' value='<?php echo $mechas; ?>' class="table-input"></td>
                                        <td><input type='text' id='mechaspaciente' name='mechaspaciente' value='<?php echo $mechaspaciente; ?>' class="table-input"></td>
                                    </tr>
                                    <tr>
                                        <td>AGUJAS</td>
                                        <td><input type='text' id='agujas' name='agujas' value='<?php echo $agujas; ?>' class="table-input"></td>
                                        <td><input type='text' id='agujaspaciente' name='agujaspaciente' value='<?php echo $agujaspaciente; ?>' class="table-input"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- observaciones -->
                        <div class="datos">
                            <div class="form-label">Observaciones</div>
                            <textarea name="observaciones" id="observaciones" class="textarea"><?php echo $observaciones; ?></textarea>
                            <input type='hidden' id='id' name='id' value='<?php echo $id; ?>'>
                            <br>
                            <!--  -->
                            <input type='submit' value='Modificar Datos' name='botgen' id='botgen' class='new_btn_principal'>
                            <div id='mensajes' style='color:#fff;'></div>
                        </div>
                    </form>
                </div>
        <?php
            }
        }
        ?>
    </div>
    <!--<script type="text/javascript" src="./assets/js/cirugias/timePicker.js"></script>-->
    <script type="text/javascript" src="./assets/js/pantallas_quirofanos/validar_modScreenData3.js"></script>
</body>

</html>