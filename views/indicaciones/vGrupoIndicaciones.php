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
    <title>INTERLAP | Grupo de Indicaciones</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/indicaciones/borrar_indicacion_pte.js"></script>
    <script type="text/javascript" src="./assets/js/indicaciones/cumplimiento.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones/grupoInd_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('proced', $_GET) && $_GET['proced'] != "") {
                if ($numinfo == 0) {
                    echo "<div class='form-title'>No existe este Grupo de Indicaciones<br /></div>";
                } else {
                    while ($datoss = $resultado1->fetch_array()) {
                        $pid = $datoss['pid'];
                        $fechacirugia = $datoss['fechacirugia'];
                        $tipodecirugia = $datoss['tipodecirugia'];
                        $fechayabuena = fechaok($fechacirugia);
                        $estecirujano = $datoss['cirujanoprincipal'];
                        $habitacion = $datoss['habitacion'];
                    }
                    $resultado2 = $obj->ObtenerPacienteID($conx, $pid);
                    while ($info = $resultado2->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                        $fechanac = $info['fechanac'];
                    }
                    $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";
                    $edad = calcage($fechanac);
                    if ($edad == 0) {
                        $mostraredad = "Menos de un año";
                    } else {
                        if ($edad < 0) {
                            $mostraredad = "No definida";
                        } else {
                            $mostraredad = $edad . " Años";
                        }
                    }
                    if ($estecirujano != "") {
                        $mostrarcirujano = unresmas(mysqli_query($conx, "select nombre from medicos where login='$estecirujano'"), 0);
                    } else {
                        $mostrarcirujano = "";
                    }
            ?>
                    <div class="form-title">
                        Grupo de Indicaciones de <b><?php echo "$nombrepaciente - $mostraredad" ?></b>
                    </div>
                    <div class="form-label" align='center'>
                        Grupo del <?php echo $fechayabuena ?>
                    </div>
                    <div class="action-buttons">
                        <a href='index.php?acc=vIndicaciones&pid=<?php echo $pid ?>' class="btn-primary">ÍNDICE DE INDICACIONES</a>
                    </div>
                    <div class="contenedormas">
                        <div class="infopaciente">
                            <div class="informacionpacientes">
                                <label class="form-label textazul">Paciente:
                                    <span style="color: black;"><?php echo $nombrepaciente ?></span>
                                </label>


                                <label class="form-label textazul">Médico:
                                    <span style="color: black;"><?php echo $mostrarcirujano ?></span>
                                </label>
                                <label class="form-label textazul">Motivo: <span style="color: black;"><?php echo $tipodecirugia ?></span></label>
                            </div><br>
                            <?php
                            $resultado3 = $obj->ObtenerIndicacionesGrupoID($conx, $proced);
                            $resindicaciones = $obj->ObtenerCantIndicacionesGrupoID($conx, $proced);
                            if ($resindicaciones < 1) {
                                if ($rol == 1 || $rol == 2 || $rol == 10 || $rol == 5 || $rol == 6) {
                                    echo <<<esto
                                        <div class="form-label">ASIGNACIÓN AUTOMÁTICA DE INDICACIONES</div>
                                        <div class="action-buttons">
                                            <a href="index.php?acc=vVerIndicacionesConjuntas&proced=$proced&pid=$pid" class='btn-secondary'
                                            onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 550, minHeight: 260 })">
                                               AGREGAR INDICACIONES PREGUARDADAS
                                            </a>
                                        </div>
                                        <div class="form-label">AGREGAR INDICACIONES</div>
                                        <div class="action-buttons">
                                            <a href="index.php?acc=vFormAddIndicaciones&proced=$proced" class="btn-primary">AGREGAR INDICACIONES</a>
                                        </div>
                                    esto;
                                }
                                echo <<<div
                                    <div class="form-label">No se han ingresado Indicaciones Médicas para este Grupo.</div>
                                div;
                            } else {
                                $cant_medidas = $obj->ObtenerCantIndicacionesGrupoTipo($conx, $proced, 'medidas');
                                $medidas_com = $obj->ObtenerCantIndicacionesMedidas($conx, $proced, 'medidas');
                            ?>
                                <div class="contenedor2">
                                    <div class="form-title mini">MEDIDAS GENERALES Y TERAPIA</div>
                                    <?php
                                    if ($cant_medidas != 0 && $rol == 3 && $medidas_com != 0) {
                                        echo <<<CONTENT
                                            <div class="marcar_todas">
                                                <a href='javascript: void(0);' onclick=cumplimiento_enf_all_medidas('$proced')>Marcar Todas</a>
                                            </div>
                                        CONTENT;
                                    }
                                    ?>
                                    <table class='crud'>
                                        <thead>
                                            <tr>
                                                <th>Indicaciones</th>
                                                <th>Agregado Por</th>
                                                <th>Cumplimiento</th>
                                                <th>Acc</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <div class="informaciontable">
                                                <?php
                                                $resultado4 = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'medidas');
                                                while ($datos = $resultado4->fetch_array()) {
                                                    $id = $datos['id'];
                                                    $indicacion = $datos['indicacion'];
                                                    $creado_por = $datos['usuario'];
                                                    $fecha = $datos['fecha'];
                                                    $hora = $datos['hora'];
                                                    $h1 = $datos['h1'];
                                                    $cumplimiento = $datos['cumplimiento'];

                                                    if ($cumplimiento == "") {
                                                        $nombre_enfermera = "";
                                                    } else {
                                                        $enf_completo = unresmas(mysqli_query($conx, "select nombre from medicos where login = '$cumplimiento'"), 0);
                                                        list($nombre_enf, $apellido_enf) = extraerNombreApellido($enf_completo);
                                                        $nombre_enfermera = $nombre_enf . " " . $apellido_enf;
                                                    }

                                                    $med_completo = unresmas(mysqli_query($conx, "select nombre from medicos where login = '$creado_por'"), 0);
                                                    list($nombre, $apellido) = extraerNombreApellido($med_completo);
                                                    $nombre_medico = $nombre . " " . $apellido;
                                                    echo "<tr>";
                                                    echo "<td>";
                                                    echo $indicacion;
                                                    echo "</td>";

                                                    echo "<td>";
                                                    echo "<b class='cursiva-gris'>Dr. " . $nombre_medico . "</b> " . fechanice($fecha) . " " . $hora;
                                                    echo "</td>";

                                                    echo "<td>";
                                                    echo "<b>Hora: </b>" . $h1;
                                                    echo "<br />";
                                                    echo "<b>Cumplió: </b>Enf. " . $nombre_enfermera;
                                                    echo "</td>";

                                                    echo "<td>";
                                                    if ($rol == 1 || $rol == 5 || $rol == 6) {

                                                        echo <<<ACC
                                                                            <a href='index.php?acc=vFormModIndicacion&id=$id&proced=$proced'><img src='./assets/images/editmini.png'/></a>
                                                                            <a href='javascript: void(0);' onclick=borrar_indicacion_pte('$id')><img src='./assets/images/trash.png'/></a>
                                                                        ACC;
                                                    } else if ($rol == 3) {
                                                        if ($h1 == "" && $cumplimiento == "") {
                                                            echo <<<ACC
                                                                        <a href='javascript: void(0);' onclick=cumplimiento_enf('$id','$proced')><img src='./assets/images/proced_enfermeria.png' width='25px' height='25px'/></a>
                                                                    ACC;
                                                        } else {
                                                            echo <<<ACC
                                                                        <img src='./assets/images/valid.png' width='25px' height='25px'/>
                                                                    ACC;
                                                        }
                                                    }
                                                    echo "</td>";
                                                    echo "</tr>";
                                                } //fin while
                                                ?>
                                            </div>
                                        </tbody>
                                    </table><br>


                                    <?php
                                    $cant_medicamentos = $obj->ObtenerCantIndicacionesGrupoTipo($conx, $proced, 'medicamento');
                                    $medicamentos_com = $obj->ObtenerCantIndicacionesMedidas($conx, $proced, 'medicamento');
                                    ?>
                                    <div class="form-title mini">LIQUIDOS IV, MEDICAMENTOS Y TRANSFUSIONES</div>
                                    <?php
                                    if ($cant_medicamentos != 0 && $rol == 3 && $medicamentos_com != 0) {
                                        echo <<<CONTENT
                                            <div class="marcar_todas">
                                                <a href='javascript: void(0);' onclick=cumplimiento_enf_all_medicamentos('$proced')>Marcar Todas</a>
                                            </div>
                                        CONTENT;
                                    }
                                    ?>
                                    <table class='crud'>
                                        <thead>
                                            <tr>
                                                <th>Indicaciones</th>
                                                <th>Agregado Por</th>
                                                <th>Cumplimiento</th>
                                                <th>Acc</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $resultado4 = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'medicamento');
                                            while ($datos = $resultado4->fetch_array()) {
                                                $id = $datos['id'];
                                                $indicacion = $datos['indicacion'];
                                                $creado_por = $datos['usuario'];
                                                $fecha = $datos['fecha'];
                                                $hora = $datos['hora'];
                                                $h1 = $datos['h1'];
                                                $cumplimiento = $datos['cumplimiento'];

                                                if ($cumplimiento == "") {
                                                    $nombre_enfermera = "";
                                                } else {
                                                    $enf_completo = unresmas(mysqli_query($conx, "select nombre from medicos where login = '$cumplimiento'"), 0);
                                                    list($nombre_enf, $apellido_enf) = extraerNombreApellido($enf_completo);
                                                    $nombre_enfermera = $nombre_enf . " " . $apellido_enf;
                                                }
                                                $med_completo = unresmas(mysqli_query($conx, "select nombre from medicos where login = '$creado_por'"), 0);
                                                list($nombre, $apellido) = extraerNombreApellido($med_completo);
                                                $nombre_medico = $nombre . " " . $apellido;
                                                echo "<tr>";

                                                echo "<td>";

                                                echo $indicacion;

                                                echo "</td>";

                                                echo "<td>";

                                                echo "<b class='cursiva-gris'>Dr. " . $nombre_medico . "</b> " . fechanice($fecha) . " " . $hora;

                                                echo "</td>";

                                                echo "<td>";

                                                echo "<b>Hora: </b>" . $h1;

                                                echo "<br />";

                                                echo "<b>Cumplió: </b>Enf. " . $nombre_enfermera;

                                                echo "</td>";

                                                echo "<td>";

                                                if ($rol == 1 || $rol == 5 || $rol == 6) {

                                                    echo <<<ACC

                                                    <a href='index.php?acc=vFormModIndicacion&id=$id&proced=$proced'><img src='./assets/images/editmini.png'/></a>

                                                    <a href='javascript: void(0);' onclick=borrar_indicacion_pte('$id')><img src='./assets/images/trash.png'/></a>

                                                ACC;
                                                } else if ($rol == 3) {

                                                    if ($h1 == "" && $cumplimiento == "") {

                                                        echo <<<ACC

                                                        <a href='javascript: void(0);' onclick=cumplimiento_enf('$id','$proced')><img src='./assets/images/proced_enfermeria.png' width='25px' height='25px'/></a>

                                                    ACC;
                                                    } else {

                                                        echo <<<ACC

                                                        <img src='./assets/images/valid.png' width='25px' height='25px'/>

                                                    ACC;
                                                    }
                                                }

                                                echo "</td>";

                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table><br>
                                    <?php
                                    $cant_examen = $obj->ObtenerCantIndicacionesGrupoTipo($conx, $proced, 'examen');
                                    $examen_com = $obj->ObtenerCantIndicacionesMedidas($conx, $proced, 'examen');
                                    ?>
                                    <div class="form-title mini">EXÁMENES DE LABORATORIO</div>
                                    <table class='crud'>
                                        <thead>
                                            <tr>
                                                <th>Indicaciones</th>
                                                <th>Agregado Por</th>
                                                <th>Cumplimiento</th>
                                                <th>Acc</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $resultado5 = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'examen');

                                            while ($datos = $resultado5->fetch_array()) {

                                                $id = $datos['id'];

                                                $indicacion = $datos['indicacion'];

                                                $creado_por = $datos['usuario'];

                                                $fecha = $datos['fecha'];

                                                $hora = $datos['hora'];

                                                $h1 = $datos['h1'];

                                                $cumplimiento = $datos['cumplimiento'];



                                                if ($cumplimiento == "") {

                                                    $nombre_enfermera = "";
                                                } else {

                                                    $enf_completo = unresmas(mysqli_query($conx, "select nombre from medicos where login = '$cumplimiento'"), 0);



                                                    list($nombre_enf, $apellido_enf) = extraerNombreApellido($enf_completo);

                                                    $nombre_enfermera = $nombre_enf . " " . $apellido_enf;
                                                }



                                                $med_completo = unresmas(mysqli_query($conx, "select nombre from medicos where login = '$creado_por'"), 0);



                                                list($nombre, $apellido) = extraerNombreApellido($med_completo);

                                                $nombre_medico = $nombre . " " . $apellido;



                                                echo "<tr>";

                                                echo "<td>";

                                                echo $indicacion;

                                                echo "</td>";

                                                echo "<td>";

                                                echo "<b class='cursiva-gris'>Dr. " . $nombre_medico . "</b> " . fechanice($fecha) . " " . $hora;

                                                echo "</td>";

                                                echo "<td>";

                                                echo "<b>Hora: </b>" . $h1;

                                                echo "<br />";

                                                echo "<b>Cumplió: </b>Enf. " . $nombre_enfermera;

                                                echo "</td>";

                                                echo "<td>";

                                                if ($rol == 1 || $rol == 5 || $rol == 6) {

                                                    echo <<<ACC
            
                                                                <a href='index.php?acc=vFormModIndicacion&id=$id&proced=$proced'><img src='./assets/images/editmini.png'/></a>
            
                                                                <a href='javascript: void(0);' onclick=borrar_indicacion_pte('$id')><img src='./assets/images/trash.png'/></a>
            
                                                            ACC;
                                                } else if ($rol == 3) {

                                                    if ($h1 == "" && $cumplimiento == "") {

                                                        echo <<<ACC
            
                                                                    <a href='javascript: void(0);' onclick=cumplimiento_enf('$id','$proced')><img src='./assets/images/proced_enfermeria.png' width='25px' height='25px'/></a>
            
                                                                ACC;
                                                    } else {

                                                        echo <<<ACC
            
                                                                    <img src='./assets/images/valid.png' width='25px' height='25px'/>
            
                                                                ACC;
                                                    }
                                                }

                                                echo "</td>";

                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table><br>
                                    <?php
                                    $cant_gabinete = $obj->ObtenerCantIndicacionesGrupoTipo($conx, $proced, 'gabinete');
                                    $gabinete_com = $obj->ObtenerCantIndicacionesMedidas($conx, $proced, 'gabinete');
                                    ?>
                                    <div class="form-title mini">EXÁMENES DE GABINETE</div>
                                    <?php
                                    if ($cant_gabinete != 0 && $rol == 3 && $gabinete_com != 0) {
                                        echo <<<CONTENT
                                            <div class="marcar_todas">
                                                <a href='javascript: void(0);' onclick=cumplimiento_enf_all_gabinete('$proced')>Marcar Todas</a>
                                            </div>
                                        CONTENT;
                                    }
                                    ?>
                                    <table class='crud'>
                                        <thead>
                                            <tr>
                                                <th>Indicaciones</th>
                                                <th>Agregado Por</th>
                                                <th>Cumplimiento</th>
                                                <th>Acc</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $resultado6 = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'gabinete');
                                            while ($datos = $resultado6->fetch_array()) {

                                                $id = $datos['id'];

                                                $indicacion = $datos['indicacion'];

                                                $creado_por = $datos['usuario'];

                                                $fecha = $datos['fecha'];

                                                $hora = $datos['hora'];

                                                $h1 = $datos['h1'];

                                                $cumplimiento = $datos['cumplimiento'];



                                                if ($cumplimiento == "") {

                                                    $nombre_enfermera = "";
                                                } else {

                                                    $enf_completo = unresmas(mysqli_query($conx, "select nombre from medicos where login = '$cumplimiento'"), 0);



                                                    list($nombre_enf, $apellido_enf) = extraerNombreApellido($enf_completo);

                                                    $nombre_enfermera = $nombre_enf . " " . $apellido_enf;
                                                }



                                                $med_completo = unresmas(mysqli_query($conx, "select nombre from medicos where login = '$creado_por'"), 0);



                                                list($nombre, $apellido) = extraerNombreApellido($med_completo);

                                                $nombre_medico = $nombre . " " . $apellido;



                                                echo "<tr>";

                                                echo "<td>";

                                                echo $indicacion;

                                                echo "</td>";

                                                echo "<td>";

                                                echo "<b class='cursiva-gris'>Dr. " . $nombre_medico . "</b> " . fechanice($fecha) . " " . $hora;

                                                echo "</td>";

                                                echo "<td>";

                                                echo "<b>Hora: </b>" . $h1;

                                                echo "<br />";

                                                echo "<b>Cumplió: </b>Enf. " . $nombre_enfermera;

                                                echo "</td>";

                                                echo "<td>";

                                                if ($rol == 1 || $rol == 5 || $rol == 6) {

                                                    echo <<<ACC
            
                                                                <a href='index.php?acc=vFormModIndicacion&id=$id&proced=$proced'><img src='./assets/images/editmini.png'/></a>
            
                                                                <a href='javascript: void(0);' onclick=borrar_indicacion_pte('$id')><img src='./assets/images/trash.png'/></a>
            
                                                            ACC;
                                                } else if ($rol == 3) {

                                                    if ($h1 == "" && $cumplimiento == "") {

                                                        echo <<<ACC
            
                                                                    <a href='javascript: void(0);' onclick=cumplimiento_enf('$id','$proced')><img src='./assets/images/proced_enfermeria.png' width='25px' height='25px'/></a>
            
                                                                ACC;
                                                    } else {

                                                        echo <<<ACC
            
                                                                    <img src='./assets/images/valid.png' width='25px' height='25px'/>
            
                                                                ACC;
                                                    }
                                                }

                                                echo "</td>";

                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table><br>
                                </div>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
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