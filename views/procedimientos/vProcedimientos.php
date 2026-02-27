<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Procedimientos</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/quirofanos/quiro1new.css">
</head>

<body>
    <?php
    $pid = '';
    if ($resultado1) {
        $datos = $resultado1->fetch_array();
        $pid = trim($datos['pid']);
        $resultado1->data_seek(0);
    }
    ?>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>PANTALLA EN PROCEDIMIENTOS</span>
                </div>
                <div class="action-buttons">
                    <a href="index.php?acc=vVerProyector3&pid=<?php echo $pid; ?>" target="_blank" class="btn-primary">VER PROYECTOR PROCEDIMIENTOS</a>
                </div>
                <div class="form-label" align='center'>
                    <span>REPRODUCCIÓN</span>
                </div>
            </div>
            <?php
            $resestado = unresmas($estado, 0);
            if ($resestado == 1) {
            ?>
                <div class="contenidomedio">
                    <div class="form-label" align='center'>
                        <span>Estado <span style="color: #109621;">REPRODUCIENDO</span></span>
                    </div>
                    <a href='index.php?acc=modstream3&goto=stop' style='text-decoration: none;'><img src='./assets/images/stop.png' border='0'></a>
                </div>
            <?php
            } else {
            ?>
                <div class="contenidomedio">
                    <div class="form-label" align='center'>
                        <span>Estado <span style="color: #990000;">DETENIDO</span></span>
                    </div>
                    <a href='index.php?acc=modstream3&goto=play' style='text-decoration: none;'><img src='./assets/images/play.png' border='0'></a>
                </div>
            <?php
            }
            ?>
            <div class="contenido">
                <div class="form-label" align='center'>
                    <span>
                        DATOS EN PANTALLA
                        <a href="index.php?acc=vFormModScreenData3&id=1" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 725, minHeight: 600 })"
                            style="color:#990000;"><img src='./assets/images/editmini.png' border='0'>
                        </a>
                    </span>
                    <br>
                    <span>
                        <a href="index.php?acc=vImportarDatos3" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 900, minHeight: 250 })"
                            style="color:#990000;">IMPORTAR DATOS DE CIRUGÍA</a>
                    </span>
                </div>
                <?php if ($respexistencia == 0) { ?>
                    <div class="form-title"><span>Lo sentimos, no existe este registro</span></div>
                <?php } else {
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
                    <div class="flex">
                        <div class="datos">
                            <span class="form-label">Datos del paciente</span>
                            <div class="flex-column">
                                <span><strong>Nombre</strong> <?php echo $nombre; ?></span>
                                <span><strong>Edad</strong> <?php echo $edad; ?></span>
                                <span><strong>Estatura</strong> <?php echo $estatura; ?></span>
                                <span><strong>Peso </strong><?php echo $peso; ?></span>
                                <span><strong>Alergias</strong> <?php echo $alergias; ?></span>
                            </div>
                            <div class="imc">
                                <span><strong>IMC</strong></span>
                                <?php
                                if ($estatura != '' && $peso != '' && is_numeric($estatura) && is_numeric($peso) && $estatura != '0' && $peso != '0') {
                                    $estaturacm0 = $estatura;
                                    $pesoactuallbs0 = $peso;
                                    $estatm = $estaturacm0 / 100;
                                    $estatcuad = $estatm * $estatm;
                                    $pesoact = $pesoactuallbs0 / (2.2);
                                    $imc = $pesoact / $estatcuad;
                                    $imc = number_format($imc, 1, '.', '');
                                    echo "<b><strong>$imc</strong></b> kg/m2 ";
                                    categoria($imc);
                                }
                                ?>
                            </div>
                            <div class="flex-column">
                                <span><strong>Ciudad</strong> <?php echo $ciudad; ?></span>
                                <span><strong>País</strong> <?php echo $pais; ?></span>
                            </div>
                        </div>

                        <div class="datos">
                            <span class="form-label">Datos del personal Médicos</span>
                            <div class="flex-column">
                                <span><strong>Cirujano:</strong> <?php echo $cirujano; ?></span>
                                <span><strong>Anestesiólogo:</strong> <?php echo $anestesiologo; ?></span>
                                <span><strong>1er Ayudante:</strong> <?php echo $primerayudante; ?></span>
                                <span><strong>2o Ayudante:</strong> <?php echo $segundoayudante; ?></span>
                                <span><strong>Instrumentista:</strong> <?php echo $instrumentista; ?></span>
                                <span><strong>Circular:</strong> <?php echo $circular; ?></span>
                                <span><strong>Otro:</strong> <?php echo $otro; ?></span>
                            </div>
                        </div>
                        <div class="datos">
                            <span class="form-label">Datos del procedimiento</span>
                            <div class="flex-column">
                                <span><strong>Cirugía:</strong> <?php echo $nombrecirugia; ?></span>
                                <span><strong>Anestesia:</strong> <?php echo $tipoanestesia; ?></span>
                                <span><strong>Hora de inicio de Anestesia:</strong> <?php echo $inicioanestesia; ?></span>
                                <span><strong>Hora de inicio de Cirugía:</strong> <?php echo $iniciocirugia; ?></span>
                                <span><strong>Tiempo transcurrido de Cirugía:</strong> -</span>
                                <span><strong>Hora final de Cirugía:</strong> <?php echo $finalcirugia; ?></span>
                                <span><strong>Hora final de Anestesia:</strong> <?php echo $finalanestesia; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="datos2">
                            <span class="form-label">CONTEO DE CAMPOS Y TORUNDAS</span>
                            <div class="contenedortablaa">
                                <table class="crud">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Total</th>
                                            <th>DENTRO DE PTE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>COMPRESAS</td>
                                            <td><?php echo $compresas; ?></td>
                                            <td><span style='color:#990000;'><?php echo $compresaspaciente; ?></span></td>
                                        </tr>
                                        <tr>
                                            <td>TORUNDAS</td>
                                            <td><?php echo $torundas; ?></td>
                                            <td><span style='color:#990000;'><?php echo $torundaspaciente; ?></span></td>
                                        </tr>
                                        <tr>
                                            <td>GASAS</td>
                                            <td><?php echo $gasas; ?></td>
                                            <td><span style='color:#990000;'><?php echo $gasaspaciente; ?></span></td>
                                        </tr>
                                        <tr>
                                            <td>MECHAS V.</td>
                                            <td><?php echo $mechas; ?></td>
                                            <td><span style='color:#990000;'><?php echo $mechaspaciente; ?></span></td>
                                        </tr>
                                        <tr>
                                            <td>AGUJAS</td>
                                            <td><?php echo $agujas; ?></td>
                                            <td><span style='color:#990000;'><?php echo $agujaspaciente; ?></span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <br>
                            <div class="datos2">
                                <span class="form-label">Observaciones</span>
                                <span><?php echo "$observaciones"; ?></span>
                            </div>

                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <script>
        // Función para abrir un iframe responsivo con highslide
        function openResponsiveHighslide(element, options) {
            // Calcular tamaño basado en la ventana actual
            const screenWidth = window.innerWidth;
            const screenHeight = window.innerHeight;

            // Ajustar el tamaño a porcentajes de la pantalla
            const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
            const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

            // Abrir el iframe con los nuevos valores
            return hs.htmlExpand(element, {
                objectType: options.objectType || 'iframe',
                width: width,
                height: height
            });
        }
    </script>
</body>

</html>