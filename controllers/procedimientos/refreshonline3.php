<link rel="stylesheet" href="assets/css/refresh.css">
<?php

date_default_timezone_set("America/El_Salvador");
require_once(__DIR__ . "/../../controllers/quirofano1/getpais.php");
require_once(__DIR__ . "/../../models/conexion-latin1.php");
require_once(__DIR__ . "/../../controllers/functions.php");
if (array_key_exists('token', $_POST)) {
    $estado = mysqli_query($conx, "select valor from screen3 where id='1'");
    $resestado = unresmas($estado, 0);

    if ($resestado == 1) {
        $datoss = mysqli_query($conx, "select * from screendata3 where id='1'");

        while ($datos = mysqli_fetch_array($datoss)) {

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
            $pid = trim($datos['pid']);
        }
        //datos de paciente
        $pacientedatos = mysqli_query($conx, "select registrofecha, ruta_imagen, fechanac, pais from pacientes where pid='$pid'");

        foreach ($pacientedatos as $data) {
            $registrofecha = trim($data['registrofecha']);
            $ruta_imagen = trim($data['ruta_imagen']);
            $fechanac = trim($data['fechanac']);
            $birthcountry = trim($data['pais']);
        }
        if (empty($ruta_imagen)) {
            $ruta_imagen = './assets/images/unknown.jpg';
        }
        $mostraredad = calcage($fechanac) . " años";
        $ultimosDigitosAno = substr($registrofecha, 2, 2);

?>
        <div class="contenedor2">
            <div class="flex">
                <div class="datos">
                    <div class="flexx">
                        <div class="pais">
                            <?php
                            $paiss = getpais($birthcountry);
                            $banderas = [
                                'BZAAA' => "<img src='./assets/img/paises/belice.png' border='0' class='imgpaises'>",
                                'CRAAA' => "<img src='./assets/img/paises/costarica.png' border='0' class='imgpaises'>",
                                'USAAA' => "<img src='./assets/img/paises/eeuu.png' border='0' class='imgpaises'>",
                                'GTAAA' => "<img src='./assets/img/paises/guatemala.png' border='0' class='imgpaises'>",
                                'HNAAA' => "<img src='./assets/img/paises/honduras.jpg' border='0' class='imgpaises'>",
                                'NIAAA' => "<img src='./assets/img/paises/nicaragua.png' border='0' class='imgpaises'>",
                                'PAAAA' => "<img src='./assets/img/paises/panama.png' border='0' class='imgpaises'>",
                                'SVAAA' => "<img src='./assets/img/paises/sv.png' border='0' class='imgpaises'>"
                            ];
                            $imgpais = $banderas[$birthcountry] ?? "<img src='./assets/img/paises/todos.webp' border='0' class='imgtodos'>";
                            ?>
                            <span><?php echo $imgpais; ?></span>
                        </div>
                        <!-- <div class='titulo'>PACIENTE</div><br> -->
                        <div class="nombre2">
                            <?php echo $nombre; ?>
                            <div class="edad2">
                                <?php echo $mostraredad; ?>
                            </div>
                        </div>
                        <div class="imagen">
                            <?php echo '<img src="' . $ruta_imagen . '"/>'; ?>
                        </div>

                    </div>

                    <!-- <div class="nombre">
                        <span><?php echo $nombre; ?></span>
                        <div class="edad">
                            <span><?php echo $mostraredad; ?></span>
                        </div>
                    </div> -->
                    <div class="flexbeetwen">
                        <div class="block">
                            <div class="alineado">
                                <div class="label2">Estatura:</div>
                                <div class="value2 "><?php echo "$estatura Cms"; ?></div>
                            </div>
                            <div class="alineado">
                                <div class="label2">Peso:</div>
                                <div class="value2 "><?php echo round((float)$peso / 2.20462262) . ' Kg' ?></div>
                            </div>
                            <?php
                            // if (!empty($alergias)) {
                            //     echo '<div class="alineado">';
                            //     echo '  <div class="label2">Alergias</div>';
                            //     echo '  <div class="value2">' . $alergias . '</div>';
                            //     echo '</div>';
                            // }
                            ?>
                        </div>
                        <div class="block block2">
                            <div class="alineado">
                                <div class="label2">Exp:</div>
                                <div class="value2 "><?php echo "$pid-$ultimosDigitosAno"; ?></div>
                            </div>
                            <div class="alineado">
                                <div class="label2">IMC:</div>
                                <div class="value2">
                                    <?php
                                    if ($estatura != '' && $peso != '' && is_numeric($estatura) && is_numeric($peso) && $estatura != '0' && $peso != '0') {
                                        $estaturacm0 = $estatura;
                                        $pesoactuallbs0 = $peso;
                                        $estatm = $estaturacm0 / 100;
                                        $estatcuad = $estatm * $estatm;
                                        $pesoact = $pesoactuallbs0 / (2.2);
                                        $imc = $pesoact / $estatcuad;
                                        $imc = number_format($imc, 1, '.', '');
                                        echo "$imc kg/m2";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="datos">
                    <div class='titulo'>STAFF</div><br>
                    <div class="block">
                        <div class="alineado">
                            <div class="label2">Cirujano:</div>
                            <div class="value2"><?php echo $cirujano; ?></div>
                        </div>
                        <div class="alineado">
                            <div class="label2">Primer ayudante:</div>
                            <div class="value2"><?php echo 'Dr. ' . $primerayudante; ?></div>
                        </div>
                        <div class="alineado">
                            <div class="label2">Segundo ayudante:</div>
                            <div class="value2"><?php echo $segundoayudante; ?></div>
                        </div>
                        <div class="alineado">
                            <div class="label2">Anestesiólogo:</div>
                            <div class="value2"><?php echo $anestesiologo; ?></div>
                        </div>
                        <div class="alineado">
                            <div class="label2">Instrumentista:</div>
                            <div class="value2"><?php echo $instrumentista; ?></div>
                        </div>
                        <div class="alineado">
                            <div class="label2">Circular:</div>
                            <div class="value2"><?php echo $circular; ?></div>
                        </div>
                    </div>
                </div>
                <div class="datos">
                    <div class='titulo'>PROCEDIMIENTO</div><br>
                    <!-- tiempo de cirugia -->
                    <?php
                    function get_time_difference($time1, $time2)
                    {
                        $time1 = strtotime("1980-01-01 $time1");
                        $time2 = strtotime("1980-01-01 $time2");

                        if ($time2 < $time1) {
                            $time2 += 86400;
                        }

                        return date("H:i", strtotime("1980-01-01 00:00:00") + ($time2 - $time1));
                    }

                    if ($iniciocirugia != '') {
                        $iniciocirugiafull = $iniciocirugia . ":00";
                        date_default_timezone_set('America/El_Salvador');
                        $tiempoahorita = date("H:i:s");
                        $tiempotranscurrido = get_time_difference($iniciocirugiafull, $tiempoahorita) . " (Hrs:Min)";
                    } else {
                        $tiempotranscurrido = '';
                    }
                    ?>
                    <div class="block">
                        <div class="alineado">
                            <div class="label2">Cirugía:</div>
                            <div class="value2"><?php echo $nombrecirugia; ?></div>
                        </div>
                        <div class="alineado">
                            <div class="label2">Tipo de Anestesia:</div>
                            <div class="value2"><?php echo $tipoanestesia; ?></div>
                        </div>
                        <div class="alineado">
                            <div class="label2">Hora de inicio de Anestesia:</div>
                            <div class="value2"><?php echo $inicioanestesia; ?></div>
                        </div>
                        <div class="alineado">
                            <div class="label2">Hora de inicio de Cirugía:</div>
                            <div class="value2"><?php echo $iniciocirugia; ?></div>
                        </div>
                        <div class="alineado">
                            <div class="label2">Tiempo transcurrido de Cirugía:</div>
                            <div class="value2"><?php echo $tiempotranscurrido; ?></div>
                        </div>
                        <?php
                        if (!empty($alergias)) { ?>
                            <div class="alineado">
                                <div class="label2 textred">Alergias</div>
                                <div class="value2"><?php echo $alergias; ?></div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="datos">
                    <div class="titulo">CAMPOS Y TORUNDAS</div><br>
                    <!-- <table class="tabla-conteo">
                        <tr>
                            <td class="tabla-conteo-campo">COMPRESAS</td>
                            <td class="tabla-conteo-total"><?php echo $compresas ?></td>
                            <td <?php echo ($compresaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                <?php echo ($compresaspaciente != 0) ? "<span class='alerta'>" . $compresaspaciente . "</span>" : $compresaspaciente; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="tabla-conteo-campo">TORUNDAS</td>
                            <td class="tabla-conteo-total"><?php echo $torundas ?></td>
                            <td <?php echo ($torundaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                <?php echo ($torundaspaciente != 0) ? "<span class='alerta'>" . $torundaspaciente . "</span>" : $torundaspaciente; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="tabla-conteo-campo">GASAS</td>
                            <td class="tabla-conteo-total"><?php echo $gasas ?></td>
                            <td <?php echo ($gasaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                <?php echo ($gasaspaciente != 0) ? "<span class='alerta'>" . $gasaspaciente . "</span>" : $gasaspaciente; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="tabla-conteo-campo">MECHAS V.</td>
                            <td class="tabla-conteo-total"><?php echo $mechas ?></td>
                            <td <?php echo ($mechaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                <?php echo ($mechaspaciente != 0) ? "<span class='alerta'>" . $mechaspaciente . "</span>" : $mechaspaciente; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="tabla-conteo-campo">AGUJAS</td>
                            <td class="tabla-conteo-total"><?php echo $agujas ?></td>
                            <td <?php echo ($agujaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                <?php echo ($agujaspaciente != 0) ? "<span class='alerta'>" . $agujaspaciente . "</span>" : $agujaspaciente; ?>
                            </td>
                        </tr>
                    </table>
                    <br>
                    <?php
                    if (!empty($observaciones)) {
                    ?>
                        <div class="label">OBSERVACIONES</div>
                        <div class="value2"><?php echo $observaciones; ?></div>
                    <?php
                    }
                    ?> -->
                    <div class="datos2">
                        <div class="datos2">
                            <table class="tabla-conteo">
                                <tr>
                                    <td class="tabla-conteo-campo">COMPRESAS</td>
                                    <td class="tabla-conteo-total"><?php echo $compresas ?></td>
                                    <td <?php echo ($compresaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                        <?php echo ($compresaspaciente != 0) ? "<span class='alerta'>" . $compresaspaciente . "</span>" : $compresaspaciente; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="tabla-conteo-campo">TORUNDAS</td>
                                    <td class="tabla-conteo-total"><?php echo $torundas ?></td>
                                    <td <?php echo ($torundaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                        <?php echo ($torundaspaciente != 0) ? "<span class='alerta'>" . $torundaspaciente . "</span>" : $torundaspaciente; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="tabla-conteo-campo">GASAS</td>
                                    <td class="tabla-conteo-total"><?php echo $gasas ?></td>
                                    <td <?php echo ($gasaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                        <?php echo ($gasaspaciente != 0) ? "<span class='alerta'>" . $gasaspaciente . "</span>" : $gasaspaciente; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="tabla-conteo-campo">MECHAS V.</td>
                                    <td class="tabla-conteo-total"><?php echo $mechas ?></td>
                                    <td <?php echo ($mechaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                        <?php echo ($mechaspaciente != 0) ? "<span class='alerta'>" . $mechaspaciente . "</span>" : $mechaspaciente; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="tabla-conteo-campo">AGUJAS</td>
                                    <td class="tabla-conteo-total"><?php echo $agujas ?></td>
                                    <td <?php echo ($agujaspaciente != 0) ? 'class="tabla-conteo-paciente"' : ''; ?>>
                                        <?php echo ($agujaspaciente != 0) ? "<span class='alerta'>" . $agujaspaciente . "</span>" : $agujaspaciente; ?>
                                    </td>
                                </tr>
                            </table>
                            <!-- <div class="observaciones"> -->
                            <?php
                            if (!empty($observaciones)) {
                                echo "<div class='observaciones'>";
                            ?>
                                <div class="label">OBSERVACIONES</div>
                                <div class="value2"><?php echo $observaciones; ?></div>
                            <?php
                                echo "</div>";
                            }
                            ?>
                            <!-- </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    } else {
        echo "";
    }
}
?>