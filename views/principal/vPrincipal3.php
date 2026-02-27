<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Inicio de Medicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/principal/vPrincipal3new.css">
    <link rel="stylesheet" href="./assets/css/principal/styleSlider.css">
    <!-- highslides -->
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/cirugias/highslide.js'></script>
    <script type='text/javascript' src='./assets/js/principal/slider.js'></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">

            <a href='./controllers/citas/agenda.php?medico=<?php echo $user; ?>' target='_blank' class="agenda-btn">
                VER AGENDA
            </a>
            <div class="sections-container">
                <!-- cirugias <=1100px -->
                <?php if ($cirugiasmedicosgeneral->num_rows>0) { ?>
                    <section class="cirugias pacientes2">
                        <div class="textcirugia">
                            PROCEDIMIENTOS Y CIRUGÍAS DE HOY Y MAÑANA
                        </div>
                        <?php
                        if ($cirugiasmedicosgeneral->num_rows > 0) {
                            foreach ($cirugiasmedicosgeneral as $datosCirugiasGeneral) {
                                $fecha = $datosCirugiasGeneral['fecha'];
                                $details = $datosCirugiasGeneral['details'];
                                $medico = $datosCirugiasGeneral['medico'];
                                $tipo = $datosCirugiasGeneral['tipo'];
                                $quirofano = $datosCirugiasGeneral['quirofano'];
                                $pid = $datosCirugiasGeneral['pid'];
                                $startDate = $datosCirugiasGeneral['start_date'];
                                $endDate = $datosCirugiasGeneral['end_date'];
                                $event_id = $datosCirugiasGeneral['event_id'];
                                $nombrePaciente = $obj->namePaciente($conx, $pid);
                                $cirugiasmedicos = $obj->ObtenerAllCirugiasMed($conx, $user, $pid);
                                foreach ($cirugiasmedicos as $btnrecordar) {
                                    $id = $btnrecordar['id'];
                                }
                        ?>
                                <div class="card">
                                    <div class="section-card-one <?php
                                                                    //agarramos la fecha de hoy y seteamos la hora a 00
                                                                    $ahora = new DateTime();
                                                                    $ahora->setTime(0, 0, 0);

                                                                    //agarramos la fecha de manana y seteamos la hora a 00
                                                                    $manana = clone $ahora;
                                                                    $manana->modify('+1 day');

                                                                    //fecha de la cirugia, seteada a 00
                                                                    $fecha_cirugia = new DateTime($startDate);
                                                                    $fecha_cirugia->setTime(0, 0, 0);

                                                                    //comparamos la fecha
                                                                    echo ($fecha_cirugia == $manana) ? 'yellow' : '';
                                                                    ?>">
                                        <div class="fecha-wrapper">
                                            <?php
                                            $fecha_obj = new DateTime($startDate);
                                            $meses = array(
                                                'Jan' => 'ENE',
                                                'Feb' => 'FEB',
                                                'Mar' => 'MAR',
                                                'Apr' => 'ABR',
                                                'May' => 'MAY',
                                                'Jun' => 'JUN',
                                                'Jul' => 'JUL',
                                                'Aug' => 'AGO',
                                                'Sep' => 'SEP',
                                                'Oct' => 'OCT',
                                                'Nov' => 'NOV',
                                                'Dec' => 'DIC'
                                            );
                                            $mes_ingles = $fecha_obj->format('M');
                                            $mes_espanol = $meses[$mes_ingles];

                                            echo '<div class="fecha-dia">' . $fecha_obj->format('d') . '</div>';
                                            echo '<div class="fecha-mes">' . $mes_espanol . '</div>';
                                            echo '<div class="fecha-hora">' . $fecha_obj->format('g:iA') . '</div>';
                                            ?>
                                        </div>
                                        <span class="cirugia"><?php echo $details; ?></span>
                                        <div class="flex">
                                            <span class="paciente">
                                                <a href="index.php?acc=exp&pid=<?php echo $pid; ?>">
                                                    <?php
                                                    // echo $nombrePaciente;
                                                    $nombrePartes = explode(" ", trim($nombrePaciente));
                                                    if (count($nombrePartes) >= 3) {
                                                        echo " " . $nombrePartes[0] . " " . $nombrePartes[2];
                                                    } elseif (count($nombrePartes) == 2) {
                                                        echo " " . $nombrePartes[0] . " " . $nombrePartes[1];
                                                    } elseif (count($nombrePartes) == 1) {
                                                        echo " " . $nombrePartes[0];
                                                    } else {
                                                        echo " N/A";
                                                    }
                                                    ?>
                                                </a>
                                            </span>
                                            <span class="paciente2">
                                                <?php
                                                echo <<<REMINDERSCIRUGIA
                                            <a href="index.php?acc=vRecordatorioCirugiaStaff&event_id=$event_id"
                                            onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 250 })"/>
                                                <img src="assets/img/grupo.png" border="0" width="25px">
                                            </a>
                                        REMINDERSCIRUGIA;
                                                if ($pid != 0) {
                                                    echo <<<printestee
                                            <a href="index.php?acc=vVerCirugias1&id=$id" 
                                                onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })"/>
                                                <img src="./assets/images/lupa.png" border="0" width="25px">
                                            </a>
                                        printestee;
                                                } else {
                                                    echo <<<printestee
                                                <a href="index.php?acc=vVerCirugias2&id=$id" 
                                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })" />
                                                    <img src="./assets/images/lupa.png" border="0" width="25px">
                                                </a>
                                        printestee;
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<div align='center'>NO HAY PROCEDIMIENTOS PROGRAMADOS</div>";
                        }
                        ?>
                    </section>
                <?php } ?>
                <!-- consultas <=1100px -->
                <section class="consultas pacientes2">
                    <div class="textcirugia">
                        CITAS DE HOY Y MAÑANA
                    </div>
                    <?php
                    if (!empty($consultasgenerales)) {
                        foreach ($consultasgenerales as $consultasgenerales2) {
                            $fecha = $consultasgenerales2['fecha'];
                            $motivo = $consultasgenerales2['motivo'];
                            $details = $consultasgenerales2['details'];
                            $medico = $consultasgenerales2['medico'];
                            $tipo = $consultasgenerales2['tipo'];
                            $quirofano = $consultasgenerales2['quirofano'];
                            $pid = $consultasgenerales2['pid'];
                            $startDate = $consultasgenerales2['start_date'];
                            $event_id = $consultasgenerales2['event_id'];
                            $asistio = $consultasgenerales2['realizada'];
                            $nombrePaciente = $obj->namePaciente($conx, $pid);
                            $cirugiasmedicos = $obj->ObtenerAllCirugiasMed($conx, $user, $pid);
                            $medicomostrar = $obj->nameMedico($conx, $medico);
                            foreach ($cirugiasmedicos as $btnrecordar) {
                                $id = $btnrecordar['id'];
                            }
                    ?>
                            <div class="card">
                                <?php
                                // $fechapaciente = $obj->getPacientes($conx, $pid);
                                $consultaeventos = $obj->getEvents($conx, $pid);
                                foreach ($consultaeventos as $events) {
                                    $id_evento = $events['event_id'];
                                }
                                // $conteo = count($esPrimeraCita);
                                ?>
                                <div class="section-card-two">
                                    <div class="fecha-wrapper">
                                        <?php
                                        $fecha_obj = new DateTime($startDate);
                                        $meses = array(
                                            'Jan' => 'ENE',
                                            'Feb' => 'FEB',
                                            'Mar' => 'MAR',
                                            'Apr' => 'ABR',
                                            'May' => 'MAY',
                                            'Jun' => 'JUN',
                                            'Jul' => 'JUL',
                                            'Aug' => 'AGO',
                                            'Sep' => 'SEP',
                                            'Oct' => 'OCT',
                                            'Nov' => 'NOV',
                                            'Dec' => 'DIC'
                                        );
                                        $mes_ingles = $fecha_obj->format('M');
                                        $mes_espanol = $meses[$mes_ingles];

                                        echo '<div class="fecha-dia">' . $fecha_obj->format('d') . '</div>';
                                        echo '<div class="fecha-mes">' . $mes_espanol . '</div>';
                                        echo '<div class="fecha-hora">' . $fecha_obj->format('g:iA') . '</div>';
                                        ?>
                                    </div>
                                    <span class="cirugia">
                                        <a href="index.php?acc=exp&pid=<?php echo $pid; ?>">
                                            <?php
                                            // $nombrePartes = explode(" ", trim($medicomostrar));
                                            // if (count($nombrePartes) >= 3) {
                                            //     echo "Dr. " . $nombrePartes[0] . " " . $nombrePartes[2];
                                            // } elseif (count($nombrePartes) == 2) {
                                            //     echo "Dr. " . $nombrePartes[0] . " " . $nombrePartes[1];
                                            // } elseif (count($nombrePartes) == 1) {
                                            //     echo "Dr. " . $nombrePartes[0];
                                            // } else {
                                            //     echo "Dr. N/A";
                                            // }
                                            $nombrePartes = explode(" ", trim($nombrePaciente));
                                            if (count($nombrePartes) >= 3) {
                                                echo " " . $nombrePartes[0] . " " . $nombrePartes[2];
                                            } elseif (count($nombrePartes) == 2) {
                                                echo " " . $nombrePartes[0] . " " . $nombrePartes[1];
                                            } elseif (count($nombrePartes) == 1) {
                                                echo " " . $nombrePartes[0];
                                            } else {
                                                echo " N/A";
                                            }
                                            ?>
                                        </a>
                                    </span>
                                    <div class="flex">
                                        <span class="paciente3">
                                            <?php

                                            $nuevo_identificador = 'xx' . substr($event_id, -2);
                                            echo "$nuevo_identificador $motivo";
                                            ?>
                                        </span>
                                        <div class="btns">
                                            <?php
                                            if ($asistio == "s") {
                                            ?>
                                                <img src="./assets/img/marca-de-verificacion.png" alt="CHECK" width="25px" border="0">
                                            <?php
                                            } else if ($asistio == "n" || $asistio = "") {
                                            ?>

                                                <a href='index.php?acc=vFormAddHonorarioCita&cita=<?php echo $id_evento ?>'
                                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 500 })"
                                                    class="btn-asistencia">
                                                    <img src="./assets/img/boton-eliminar.png" alt="CHECK" width="25px" border="0">
                                                </a>
                                            <?php
                                            }
                                            ?>
                                            <a href="./index.php?acc=vDetalleCitas&pid=<?php echo $pid; ?>" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 350 })">
                                                <img src="./assets/images/lupa.png" alt="VER DETALLES" width="25px">
                                            </a>
                                            <a href="./index.php?acc=vFormModCita&event_id=<?php echo $event_id ?>">
                                                <img src="./assets/img/editar.png" alt="EDITAR" width="25px">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<div align='center'>NO HAY CITAS DE HOY Y MAÑANA</div>";
                    }
                    ?>
                </section>
                <!-- cirugias de hoy manana validacion principal -->
                <?php if (!empty($cirugiasHoy) || !empty($cirugiasManana)) { ?>
                    <!-- cirugias de hoy -->
                    <section class="cirugias-hoy pacientes2">
                        <div class="textcirugia">
                            <span>PROCEDIMIENTOS Y CIRUGÍAS DE HOY</span>
                        </div>
                        <!-- recorrer los datos de la consulta -->
                        <?php
                        if (!empty($cirugiasHoy)) {
                            foreach ($cirugiasHoy as $datosCirugiasHoy) {
                                $fecha = $datosCirugiasHoy['fecha'];
                                $details = $datosCirugiasHoy['details'];
                                $medico = $datosCirugiasHoy['medico'];
                                $tipo = $datosCirugiasHoy['tipo'];
                                $quirofano = $datosCirugiasHoy['quirofano'];
                                $pid = $datosCirugiasHoy['pid'];
                                $startDate = $datosCirugiasHoy['start_date'];
                                $endDate = $datosCirugiasHoy['end_date'];
                                $event_id = $datosCirugiasHoy['event_id'];
                                $nombrePaciente = $obj->namePaciente($conx, $pid);
                                $cirugiasmedicos = $obj->ObtenerAllCirugiasMed($conx, $user, $pid);
                                foreach ($cirugiasmedicos as $btnrecordar) {
                                    $id = $btnrecordar['id'];
                                }
                        ?>
                                <div class="card">
                                    <div class="section-card-one">
                                        <div class="fecha-wrapper">
                                            <?php
                                            $fecha_obj = new DateTime($startDate);
                                            $meses = array(
                                                'Jan' => 'ENE',
                                                'Feb' => 'FEB',
                                                'Mar' => 'MAR',
                                                'Apr' => 'ABR',
                                                'May' => 'MAY',
                                                'Jun' => 'JUN',
                                                'Jul' => 'JUL',
                                                'Aug' => 'AGO',
                                                'Sep' => 'SEP',
                                                'Oct' => 'OCT',
                                                'Nov' => 'NOV',
                                                'Dec' => 'DIC'
                                            );
                                            $mes_ingles = $fecha_obj->format('M');
                                            $mes_espanol = $meses[$mes_ingles];

                                            echo '<div class="fecha-dia">' . $fecha_obj->format('d') . '</div>';
                                            echo '<div class="fecha-mes">' . $mes_espanol . '</div>';
                                            echo '<div class="fecha-hora">' . $fecha_obj->format('g:iA') . '</div>';
                                            ?>
                                        </div>
                                        <span class="cirugia"><?php echo $details; ?></span>
                                        <div class="flex">
                                            <span class="paciente">
                                                <?php
                                                // echo $nombrePaciente; 
                                                $nombrePartes = explode(" ", trim($nombrePaciente));
                                                ?>
                                                <a href="index.php?acc=exp&pid=<?php echo $pid; ?>">
                                                    <?php
                                                    if (count($nombrePartes) >= 3) {
                                                        echo " " . $nombrePartes[0] . " " . $nombrePartes[2];
                                                    } elseif (count($nombrePartes) == 2) {
                                                        echo " " . $nombrePartes[0] . " " . $nombrePartes[1];
                                                    } elseif (count($nombrePartes) == 1) {
                                                        echo " " . $nombrePartes[0];
                                                    } else {
                                                        echo " N/A";
                                                    }
                                                    ?>
                                                </a>
                                            </span>
                                            <span class="paciente2">
                                                <?php
                                                echo <<<REMINDERSCIRUGIA
                                                <a href="index.php?acc=vRecordatorioCirugiaStaff&event_id=$event_id" 
                                                onclick="return hs.htmlExpand(this, {
                                                    objectType: 'iframe', 
                                                    minWidth: 600, 
                                                    minHeight: 250, 
                                                    resizable: false,
                                                    nofollow: true, 
                                                    outlineType: 'rounded-white'
                                                })">
                                                    <img src="assets/img/grupo.png" border="0" width="25px">
                                                </a>
                                            REMINDERSCIRUGIA;
                                                if ($pid != 0) {
                                                    echo <<<printestee
                                                <a href="index.php?acc=vVerCirugias1&id=$id" 
                                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })"/>
                                                    <img src="./assets/images/lupa.png" border="0" width="25px">
                                                </a>
                                            printestee;
                                                } else {
                                                    echo <<<printestee
                                                    <a href="index.php?acc=vVerCirugias2&id=$id" 
                                                        onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })" />
                                                        <img src="./assets/images/lupa.png" border="0" width="25px">
                                                    </a>
                                            printestee;
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<div align='center'>NO HAY CIRUGIAS PROGRAMADAS</div>";
                        }
                        ?>
                    </section>
                    <!-- cirugias de manana -->
                    <section class="cirugias-manana pacientes2">
                        <div class="textcirugia">
                            <span>PROCEDIMIENTOS Y CIRUGÍAS DE MAÑANA</span>
                        </div>
                        <!-- recorrer los datos de la consulta -->
                        <?php
                        if (!empty($cirugiasManana)) {
                            foreach ($cirugiasManana as $datosCirugiasManana) {
                                $fecha = $datosCirugiasManana['fecha'];
                                $details = $datosCirugiasManana['details'];
                                $medico = $datosCirugiasManana['medico'];
                                $tipo = $datosCirugiasManana['tipo'];
                                $quirofano = $datosCirugiasManana['quirofano'];
                                $pid = $datosCirugiasManana['pid'];
                                $startDate = $datosCirugiasManana['start_date'];
                                $event_id = $datosCirugiasManana['event_id'];
                                $nombrePaciente = $obj->namePaciente($conx, $pid);
                                $cirugiasmedicos = $obj->ObtenerAllCirugiasMed($conx, $user, $pid);
                                foreach ($cirugiasmedicos as $btnrecordar) {
                                    $id = $btnrecordar['id'];
                                }
                        ?>
                                <div class="card">
                                    <div class="section-card-one yellow">

                                        <div class="fecha-wrapper">
                                            <?php
                                            $fecha_obj = new DateTime($startDate);
                                            $meses = array(
                                                'Jan' => 'ENE',
                                                'Feb' => 'FEB',
                                                'Mar' => 'MAR',
                                                'Apr' => 'ABR',
                                                'May' => 'MAY',
                                                'Jun' => 'JUN',
                                                'Jul' => 'JUL',
                                                'Aug' => 'AGO',
                                                'Sep' => 'SEP',
                                                'Oct' => 'OCT',
                                                'Nov' => 'NOV',
                                                'Dec' => 'DIC'
                                            );
                                            $mes_ingles = $fecha_obj->format('M');
                                            $mes_espanol = $meses[$mes_ingles];

                                            echo '<div class="fecha-dia">' . $fecha_obj->format('d') . '</div>';
                                            echo '<div class="fecha-mes">' . $mes_espanol . '</div>';
                                            echo '<div class="fecha-hora">' . $fecha_obj->format('g:iA') . '</div>';
                                            ?>
                                        </div>
                                        <span class="cirugia"><?php echo $details; ?></span>
                                        <div class="flex">
                                            <span class="paciente">
                                                <a href="index.php?acc=exp&pid=<?php echo $pid; ?>">
                                                    <?php
                                                    $nombrePartes = explode(" ", trim($nombrePaciente));
                                                    if (count($nombrePartes) >= 3) {
                                                        echo " " . $nombrePartes[0] . " " . $nombrePartes[2];
                                                    } elseif (count($nombrePartes) == 2) {
                                                        echo " " . $nombrePartes[0] . " " . $nombrePartes[1];
                                                    } elseif (count($nombrePartes) == 1) {
                                                        echo " " . $nombrePartes[0];
                                                    } else {
                                                        echo " N/A";
                                                    }
                                                    ?>
                                                </a>
                                            </span>
                                            <span class="paciente2">
                                                <?php
                                                echo <<<REMINDERSCIRUGIA
                                                <a href="index.php?acc=vRecordatorioCirugiaStaff&event_id=$event_id" 
                                                onclick="return hs.htmlExpand(this, {
                                                    objectType: 'iframe', 
                                                    minWidth: 600, 
                                                    minHeight: 250, 
                                                    resizable: false,
                                                    nofollow: true, 
                                                    outlineType: 'rounded-white'
                                                })">
                                                    <img src="assets/img/grupo.png" border="0" width="25px">
                                                </a>
                                            REMINDERSCIRUGIA;
                                                if ($pid != 0) {
                                                    echo <<<printestee
                                                <a href="index.php?acc=vVerCirugias1&id=$id" 
                                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })"/>
                                                    <img src="./assets/images/lupa.png" border="0" width="25px">
                                                </a>
                                            printestee;
                                                } else {
                                                    echo <<<printestee
                                                    <a href="index.php?acc=vVerCirugias2&id=$id" 
                                                        onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })" />
                                                        <img src="./assets/images/lupa.png" border="0" width="25px">
                                                    </a>
                                            printestee;
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<div align='center'>NO HAY CIRUGIAS PROGRAMADAS</div>";
                        }
                        ?>
                    </section>
                <?php } ?>
                <!-- consultas de hoy -->
                <section class="consultas-hoy pacientes2">
                    <div class="textcirugia">
                        CONSULTAS DE HOY
                    </div>
                    <?php
                    if (!empty($consultashoy)) {
                        foreach ($consultashoy as $datosConsultasHoy) {
                            $fecha = $datosConsultasHoy['fecha'];
                            $motivo = $datosConsultasHoy['motivo'];
                            $details = $datosConsultasHoy['details'];
                            $medico = $datosConsultasHoy['medico'];
                            $tipo = $datosConsultasHoy['tipo'];
                            $quirofano = $datosConsultasHoy['quirofano'];
                            $pid = $datosConsultasHoy['pid'];
                            $startDate = $datosConsultasHoy['start_date'];
                            $event_id = $datosConsultasHoy['event_id'];
                            $asistio = $datosConsultasHoy['realizada'];
                            $nombrePaciente = $obj->namePaciente($conx, $pid);
                            $cirugiasmedicos = $obj->ObtenerAllCirugiasMed($conx, $user, $pid);
                            $medicomostrar = $obj->nameMedico($conx, $medico);
                            foreach ($cirugiasmedicos as $btnrecordar) {
                                $id = $btnrecordar['id'];
                            }
                    ?>
                            <div class="card">
                                <?php
                                $consultaeventos = $obj->getEvents($conx, $pid);
                                foreach ($consultaeventos as $events) {
                                    $id_evento = $events['event_id'];
                                }
                                // $conteo = count($esPrimeraCita);
                                ?>
                                <?php
                                // Obtener la primera cita del paciente
                                $primeraCita = $obj->getPrimeraCita($conx, $pid);
                                // Determinar si la cita actual es la primera
                                $esLaPrimeraCita = ($primeraCita && $primeraCita['event_id'] == $event_id);
                                // Agregar la clase 'azul' si es la primera cita
                                ?>
                                <div class="section-card-two <?php echo $esLaPrimeraCita ? 'color-azul' : ''; ?>">
                                    <div class="fecha-wrapper">
                                        <?php
                                        $fecha_obj = new DateTime($startDate);
                                        $meses = array(
                                            'Jan' => 'ENE',
                                            'Feb' => 'FEB',
                                            'Mar' => 'MAR',
                                            'Apr' => 'ABR',
                                            'May' => 'MAY',
                                            'Jun' => 'JUN',
                                            'Jul' => 'JUL',
                                            'Aug' => 'AGO',
                                            'Sep' => 'SEP',
                                            'Oct' => 'OCT',
                                            'Nov' => 'NOV',
                                            'Dec' => 'DIC'
                                        );
                                        $mes_ingles = $fecha_obj->format('M');
                                        $mes_espanol = $meses[$mes_ingles];

                                        echo '<div class="fecha-dia">' . $fecha_obj->format('d') . '</div>';
                                        echo '<div class="fecha-mes">' . $mes_espanol . '</div>';
                                        echo '<div class="fecha-hora">' . $fecha_obj->format('g:iA') . '</div>';
                                        ?>
                                    </div>
                                    <span class="cirugia">
                                        <a href="index.php?acc=exp&pid=<?php echo $pid; ?>">
                                            <?php
                                            $nuevo_identificador = 'xx' . substr($event_id, -2);
                                            // $nombrePartes = explode(" ", trim($medicomostrar));
                                            // if (count($nombrePartes) >= 3) {
                                            //     echo "Dr. " . $nombrePartes[0] . " " . $nombrePartes[2];
                                            // } elseif (count($nombrePartes) == 2) {
                                            //     echo "Dr. " . $nombrePartes[0] . " " . $nombrePartes[1];
                                            // } elseif (count($nombrePartes) == 1) {
                                            //     echo "Dr. " . $nombrePartes[0];
                                            // } else {
                                            //     echo "Dr. N/A";
                                            // }
                                            $nombrePartes = explode(" ", trim($nombrePaciente));
                                            if (count($nombrePartes) >= 3) {
                                                echo " " . $nombrePartes[0] . " " . $nombrePartes[2];
                                            } elseif (count($nombrePartes) == 2) {
                                                echo " " . $nombrePartes[0] . " " . $nombrePartes[1];
                                            } elseif (count($nombrePartes) == 1) {
                                                echo " " . $nombrePartes[0];
                                            } else {
                                                echo " N/A";
                                            }

                                            ?>
                                        </a>
                                    </span>
                                    <div class="flex">
                                        <span class="paciente3">
                                            <?php
                                            echo "$nuevo_identificador $motivo";
                                            // echo $nombrePaciente;
                                            ?>
                                        </span>
                                        <div class="btns">
                                            <?php
                                            if ($asistio == "s") {
                                            ?>
                                                <img src="./assets/img/marca-de-verificacion.png" alt="CHECK" width="25px" border="0">
                                            <?php
                                            } else if ($asistio == "n" || $asistio = "") {
                                            ?>

                                                <a href='index.php?acc=vFormAddHonorarioCita&cita=<?php echo $id_evento ?>'
                                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 500 })"
                                                    class="btn-asistencia">
                                                    <img src="./assets/img/boton-eliminar.png" alt="CHECK" width="25px" border="0">
                                                </a>
                                            <?php
                                            }
                                            ?>
                                            <a href="./index.php?acc=vDetalleCitas&pid=<?php echo $pid; ?>" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 350 })">
                                                <img src="./assets/images/lupa.png" alt="VER DETALLES" width="25px">
                                            </a>
                                            <a href="./index.php?acc=vFormModCita&event_id=<?php echo $event_id ?>">
                                                <img src="./assets/img/editar.png" alt="EDITAR" width="25px">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<div align='center'>NO HAY CITAS PROGRAMADAS</div>";
                    }
                    ?>
                </section>
                <!-- consultas de manana -->
                <section class="consultas-manana pacientes2">
                    <div class="textcirugia">
                        <span>CONSULTAS DE MAÑANA</span>
                    </div>
                    <!-- recorrer los datos de la consulta -->
                    <?php
                    if (!empty($consultasManana)) {
                        foreach ($consultasManana as $datosConsultasManana) {
                            $fecha = $datosConsultasManana['fecha'];
                            $motivo = $datosConsultasManana['motivo'];
                            $details = $datosConsultasManana['details'];
                            $medico = $datosConsultasManana['medico'];
                            $tipo = $datosConsultasManana['tipo'];
                            $quirofano = $datosConsultasManana['quirofano'];
                            $pid = $datosConsultasManana['pid'];
                            $startDate = $datosConsultasManana['start_date'];
                            $event_id = $datosConsultasManana['event_id'];
                            $asistio2 = $datosConsultasManana['realizada'];
                            $nombrePaciente = $obj->namePaciente($conx, $pid);
                            $cirugiasmedicos = $obj->ObtenerAllCirugiasMed($conx, $user, $pid);
                            $medicomostrar = $obj->nameMedico($conx, $medico);
                            foreach ($cirugiasmedicos as $btnrecordar) {
                                $id = $btnrecordar['id'];
                            }

                    ?>
                            <div class="card">
                                <?php
                                // Obtener la primera cita del paciente
                                $primeraCita = $obj->getPrimeraCita($conx, $pid);
                                // Determinar si la cita actual es la primera
                                $esLaPrimeraCita = ($primeraCita && $primeraCita['event_id'] == $event_id);
                                // Agregar la clase 'azul' si es la primera cita
                                ?>
                                <div class="section-card-two <?php echo $esLaPrimeraCita ? 'color-azul' : ''; ?>">
                                    <div class="fecha-wrapper">
                                        <?php
                                        $fecha_obj = new DateTime($startDate);
                                        $meses = array(
                                            'Jan' => 'ENE',
                                            'Feb' => 'FEB',
                                            'Mar' => 'MAR',
                                            'Apr' => 'ABR',
                                            'May' => 'MAY',
                                            'Jun' => 'JUN',
                                            'Jul' => 'JUL',
                                            'Aug' => 'AGO',
                                            'Sep' => 'SEP',
                                            'Oct' => 'OCT',
                                            'Nov' => 'NOV',
                                            'Dec' => 'DIC'
                                        );
                                        $mes_ingles = $fecha_obj->format('M');
                                        $mes_espanol = $meses[$mes_ingles];

                                        echo '<div class="fecha-dia">' . $fecha_obj->format('d') . '</div>';
                                        echo '<div class="fecha-mes">' . $mes_espanol . '</div>';
                                        echo '<div class="fecha-hora">' . $fecha_obj->format('g:iA') . '</div>';
                                        ?>
                                    </div>
                                    <span class="cirugia">
                                        <a href="index.php?acc=exp&pid=<?php echo $pid; ?>">
                                            <?php
                                            $nombrePartes = explode(" ", trim($nombrePaciente));
                                            if (count($nombrePartes) >= 3) {
                                                echo " " . $nombrePartes[0] . " " . $nombrePartes[2];
                                            } elseif (count($nombrePartes) == 2) {
                                                echo " " . $nombrePartes[0] . " " . $nombrePartes[1];
                                            } elseif (count($nombrePartes) == 1) {
                                                echo " " . $nombrePartes[0];
                                            } else {
                                                echo " N/A";
                                            }

                                            ?>
                                        </a>
                                    </span>
                                    <div class="flex">
                                        <span class="paciente3">
                                            <?php
                                            $nuevo_identificador = 'xx' . substr($event_id, -2);
                                            echo "$nuevo_identificador $motivo";
                                            ?>
                                        </span>
                                        <div class="btns">

                                            <?php
                                            $consultaeventos = $obj->getEvents($conx, $pid);
                                            foreach ($consultaeventos as $events) {
                                                $id_evento = $events['event_id'];
                                            }
                                            if ($asistio2 == "s") {
                                            ?>
                                                <img src="./assets/img/marca-de-verificacion.png" alt="CHECK" width="25px" border="0">
                                            <?php
                                            } else if ($asistio2 == "n" || $asistio2 == "") {
                                            ?>
                                                <a href='index.php?acc=vFormAddHonorarioCita&cita=<?php echo $id_evento ?>'
                                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 500 })"
                                                    class="btn-asistencia">
                                                    <img src="./assets/img/boton-eliminar.png" alt="CHECK" width="25px" border="0">
                                                </a>
                                            <?php
                                            }
                                            ?>
                                            <a href="./index.php?acc=vDetalleCitas&pid=<?php echo $pid; ?>" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 350 })">
                                                <img src="./assets/images/lupa.png" alt="VER DETALLES" width="25px">
                                            </a>
                                            <a href="./index.php?acc=vFormModCita&event_id=<?php echo $event_id ?>">
                                                <img src="./assets/img/editar.png" alt="EDITAR" width="25px">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<div align='center'>NO HAY CITAS PROGRAMADAS</div>";
                    }
                    ?>
                </section>
                <!-- ultimos 5 pacientes -->
                <section class="ultimos-pacientes pacientes2">
                    <div class="textcirugia">
                        <span>PACIENTES INGRESADOS</span>
                    </div>
                    <?php
                    $contador = 1;
                    if ($result->num_rows > 0) {
                        foreach ($result as $datosConsultaHabitaciones) {
                            $nombre1 = $datosConsultaHabitaciones['nombre1'];
                            $apellido1 = $datosConsultaHabitaciones['apellido1'];
                            $pid2 = $datosConsultaHabitaciones['pid'];
                            $habitacion = $datosConsultaHabitaciones['habitacion'];
                            $diagnostico = $datosConsultaHabitaciones['diagnostico'];
                            $iniciales = strtoupper(substr($nombre1, 0, 1) . substr($apellido1, 0, 1));
                            $habitacionMostrar = $obj->getHabitacion($conx, $habitacion);
                            $nombrecompleto = "$nombre1 $apellido1";
                            $namemostrar = explode(" ", $nombrecompleto);
                            if (empty($namemostrar[0])) {
                                $nombre1 = '';
                                $apellido1 = '';
                            }

                            if (count($namemostrar) < 2) {
                                $namemostrar[1] = '';
                            }
                    ?>
                            <div class="card2">
                                <div class="iniciales"><?php echo $habitacionMostrar; ?></div>
                                <span class="paciente3">
                                    <a href="index.php?acc=exp&pid=<?php echo $pid2; ?>">
                                        <?php
                                        if (!empty($namemostrar[0])) {
                                            echo "{$namemostrar[0]}";
                                        }
                                        if (!empty($namemostrar[1])) {
                                            echo " {$namemostrar[1]}";
                                        }
                                        echo "<br>";
                                        echo  "<span class='letra-gris'> $diagnostico </span>";
                                        ?>
                                    </a>
                                </span>
                            </div>
                    <?php
                            $contador++;
                        }
                    } else {
                        echo "<div align='center'>NO HAY PACIENTES INGRESADOS</div>";
                    }

                    ?>
                </section>
                <!-- cumpleaneros -->
                <section class="cumpleanos">
                    <div class="textcirugia">
                        <span>CUMPLEAÑEROS DE HOY</span>
                    </div>
                    <div class="textcirugia2">Médicos y Personal</div>
                    <div class="scroll">
                        <?php

                        if ($datoscumplemedicos->num_rows > 0) {
                            foreach ($datoscumplemedicos as $datosCumpleanosMedicos) {
                                $nombre1 = $datosCumpleanosMedicos['login'];
                                $nombreMedico = $obj->nameMedico($conx, $nombre1);
                                $nombreApellido = explode(' ', $nombreMedico);
                                // Las iniciales ahora las tomamos del nombreMedico, no del login
                                $iniciales = strtoupper(substr($nombreApellido[0], 0, 1) . substr($nombreApellido[1], 0, 1));
                        ?>
                                <div class="card2">
                                    <div class="iniciales"><?php echo $iniciales; ?></div>
                                    <span class="paciente2">
                                        <?php echo "" . $nombreApellido[0] . " " . $nombreApellido[1]; ?>
                                    </span>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<div align='center'>NO HAY CUMPLEAÑEROS ESTE DÍA</div>";
                        }
                        ?>
                    </div>
                </section>

            </div>
            <?php
            $imagen = $obj2->getPublicidad($conx);
            ?>
            <!-- publicidad -->
            <div class="publicidad">
                <section class="slider-container">
                    <div class="slider">
                        <div class="slides">
                            <?php
                            $imagenesLimitadas = array_slice($imagen, 0, 5); //para limitar a 5 imagenes
                            foreach ($imagenesLimitadas as $imagenes) {
                                $imagenMostrar = $imagenes['ruta_imagen'];
                            ?>
                                <div class="slide">
                                    <img src="<?php echo $imagenMostrar ?>" alt="Slide 1">
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                        <button class="btn-prev" aria-label="Previous slide">❮</button>
                        <button class="btn-next" aria-label="Next slide">❯</button>
                        <div class="dots"></div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <script>
        // esta funcion se utiliza en todos los highslide.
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