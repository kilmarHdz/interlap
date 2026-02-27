<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Datos de expediente</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/pacientes/datosExp.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="medical-container">
                <?php
                $pid = $_POST['pid'];
                $nombre1 = $_POST['nombre1'];
                $apellido1 = $_POST['apellido1'];
                $sexo = $_POST['sexo1'];
                $asesor = $_POST['asesor1'];
                $medicoprincipal = $_POST['medico1'];
                $mostrarfechanac = $_POST['fecha1'];
                $mostrarelmail = $_POST['email1'];
                $doc = $_POST['doc1'];
                $numdoc = $_POST['doc2'];
                $paiss = $_POST['pais1'];
                $codigopostal = $_POST['postal1'];
                $departamento = $_POST['departamento1'];
                $ciudad = $_POST['ciudad1'];
                $direccion = $_POST['direccion1'];
                $ocupacion = $_POST['ocupacion1'];
                $telefono = $_POST['telefono1'];
                $celular = $_POST['telefono2'];
                $teloficina = $_POST['telefono3'];
                $referido = $_POST['referido1'];
                $referidoespecifique = $_POST['referido2'];
                $limite = $_POST['credito1'];
                $plazomaximo = $_POST['credito2'];
                $mostrardisponibilidad = $_POST['credito3'];
                $totalsumacreditos = $_POST['credito4'];
                $consultapor = $_POST['consultapor'];
                $peso_libras1 = $_POST['pesolibras1'];
                $altura_cm1 = $_POST['alturacm1'];
                $altura_pies2 = $_POST['alturapies2'];
                $altura_pulgadas2 = $_POST['alturapulgadas2'];
                $peso_kg3 = $_POST['pesokg3'];
                $altura_cm3 = $_POST['pesocm3'];
                $imc = $_POST['imc'];
                $categoria = $_POST['categoria'];
                $pesoideal = $_POST['pesoideal'];
                $grasa = $_POST['grasa'];
                $excesopeso = $_POST['excesopeso'];
                $registrofecha = $_POST['registrofecha'];
                $registrofecha2 = $_POST['registrofecha2'];
                $registrohora = $_POST['registrohora'];
                $expediente = $_POST['expediente'];
                $nit = $_POST['nit'];
                $nrf = $_POST['nrf'];
                $rol = $_POST['rol'];
                $prefijo1 = $_POST['prefijo1'];
                $prefijo2 = $_POST['prefijo2'];
                $prefijo3 = $_POST['prefijo3'];
                $ultimosDigitosAno = substr($registrofecha2, 2, 2);
                //estatura y peso

                $resultado3 = $obj->ObtenerPacientesId($conx, $pid);
                $selector3 = null;
                $peso_imprimir = null;
                $altura_imprimir = null;
                while ($selector = $resultado3->fetch_array()) {
                    $selector2 = $selector['sistemanum'];
                }
                if ($selector2 == "sistnum0") {
                    $selector3 = "Libras-Centímetros";
                    $peso_imprimir = "<span>" . $peso_libras1 . " Lbs</span>";
                    $altura_imprimir = "<span>" . $altura_cm1 . " Cms</span>";
                } else if ($selector2 == "sistnum1") {
                    $selector3 = "Libras-Pies/Pulgadas";
                    $peso_imprimir = "<span>$peso_libras1 Lbs</span>";
                    $altura_imprimir = "<span>$altura_pies2 Pies y $altura_pulgadas2 Pul.</span>";
                } else if ($selector2 == "sistnum2") {
                    $selector3 = "Kilogramos-Centímetros";
                    $peso_imprimir = "<span>$peso_kg3 Kg</span>";
                    $altura_imprimir = "<label>$altura_cm3 Cms</label>";
                }

                ?>
                <div class="action-buttons">
                    <a href="index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>
                </div>
                <section class="card">
                    <h2 class="card-title">Datos Personales</h2>

                    <div class="info-grid">
                        <div class="info-group">
                            <label>Nombre Completo</label>
                            <span><?php echo "$nombre1 $apellido1"; ?></span>
                        </div>

                        <div class="info-group">
                            <label>Sexo</label>
                            <span><?php echo $sexo; ?></span>
                        </div>

                        <div class="info-group">
                            <label>Fecha de nacimiento</label>
                            <span><?php echo $mostrarfechanac; ?></span>
                        </div>

                        <div class="info-group document-group">
                            <div>
                                <label>Documento</label>
                                <span><?php echo $doc; ?></span>
                            </div>
                            <div>
                                <label>No.</label>
                                <span><?php echo $numdoc; ?></span>
                            </div>
                        </div>

                        <div class="info-group">
                            <label>Email</label>
                            <span><?php echo $mostrarelmail; ?></span>
                        </div>

                        <div class="info-group">
                            <label>País</label>
                            <span><?php echo $paiss; ?></span>
                        </div>

                        <div class="info-group">
                            <label>Ciudad</label>
                            <span><?php echo $ciudad; ?></span>
                        </div>

                        <div class="info-group">
                            <label>Dirección</label>
                            <span><?php echo $direccion; ?></span>
                        </div>
                        <div class="info-group">
                            <label>Teléfono Principal</label>
                            <span><?php echo "(".$prefijo1.") ".$telefono; ?></span>
                        </div>

                        <div class="info-group">
                            <label>Teléfono Casa</label>
                            <span><?php echo "(".$prefijo2.") ".$celular; ?></span>
                        </div>

                        <div class="info-group">
                            <label>Teléfono Oficina</label>
                            <span><?php echo "(".$prefijo3.") ".$teloficina; ?></span>
                        </div>

                        <div class="info-group">
                            <label>Ocupación</label>
                            <span><?php echo $ocupacion; ?></span>
                        </div>


                        <div class="info-group">
                            <label>Referido por</label>
                            <span><?php echo $referido; ?></span>
                        </div>

                        <?php
                        if ($rol == 5 || $rol == 6) {
                        } else {
                        ?>
                            <div class="info-group">
                                <label>Especifique</label>
                                <span><?php echo $referidoespecifique; ?></span>
                            </div>
                            <div class="info-group">
                                <label>Limite de credito</label>
                                <span><?php echo "$ " . $limite; ?></span>
                            </div>
                            <div class="info-group">
                                <label>Plazo maximo</label>
                                <span><?php echo $plazomaximo . " días"; ?></span>
                            </div>
                            <div class="info-group">
                                <label>Credito disponible</label>
                                <span><?php echo "$ " . $mostrardisponibilidad; ?></span>
                            </div>
                            <div class="info-group">
                                <label>SALDO</label>
                                <span><?php echo "$ " . $totalsumacreditos; ?></span>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                </section>
                <section class="card">
                    <h2 class="card-title">Datos Médicos</h2>
                    <div class="info-grid">
                        <div class="info-group">
                            <label>Consulta Por</label>
                            <span><?php echo $consultapor; ?></span>
                        </div>
                        <div class="info-group">
                            <label>Asesor</label>
                            <span><?php echo $asesor; ?></span>
                        </div>
                        <div class="info-group">
                            <label>Médico</label>
                            <span><?php echo $medicoprincipal; ?></span>
                        </div>
                    </div>
                </section>
                <section class="card">
                    <h2 class="card-title">Estatura y Peso</h2>
                    <div class="info-grid">
                        <div class="info-group">
                            <label>Escogio el sistema</label>
                            <span><?php echo $selector3; ?></span>
                            <label>Estatura</label>
                            <?php echo $altura_imprimir; ?>
                            <label>Peso</label>
                            <span><?php echo $peso_imprimir; ?></span>
                            <label>IMC</label>
                            <span><?php echo $imc; ?></span>
                        </div>
                        <div class="info-group">
                            <label>Categoria</label>
                            <span><?php echo $categoria; ?></span>
                            <label>Peso ideal</label>
                            <span><?php echo $pesoideal . " Lbs"; ?></span>
                            <label>Porcentaje de grasa</label>
                            <span><?php echo $grasa . "%"; ?></span>
                            <label>Exceso de peso</label>
                            <span><?php echo $excesopeso . " Lbs"; ?></span>
                        </div>
                    </div>
                </section>
                <section class="card">
                    <h2 class="card-title">Datos del Sistema</h2>
                    <div class="info-grid">
                        <div class="info-group">
                            <label>Fecha de registro</label>
                            <span><?php echo "Registrado el dia $registrofecha a las $registrohora" ?></span>
                            <label>Expediente de Sistema</label>
                            <?php echo "$pid-$ultimosDigitosAno"; ?>
                            <label>Expediente alternativo</label>
                            <span><?php echo $expediente; ?></span>
                            <label>NIT (Opción CCF)</label>
                            <span><?php echo $nit; ?></span>
                            <label>NRF (Opción CCF)</label>
                            <span><?php echo $nrf; ?></span>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</body>

</html>