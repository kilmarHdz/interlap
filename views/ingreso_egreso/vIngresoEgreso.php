<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Ingreso y Egreso</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/ingreso_egreso/highslide_ingresoegreso.js'></script>
    <script type="text/javascript" src="./assets/js/ingreso_egreso/ingreso_egreso.js"></script>
    <script type="text/javascript" src="./assets/js/ingreso_egreso/borrar_ingreso_egreso.js"></script>
    <link rel="stylesheet" href="./assets/css/ingreso-egreso/ingreso_new.css">
    <link rel="stylesheet" href="./assets/css/general.css">
</head>

<body>

    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if ($resver == 0) {
                echo <<<CONTENT
                <div align='center' class='form-title'>
                    <b>Sin resultados para $nombre1 $nombre2 $apellido1 $apellido2</b>
                </div>
                <div class="action-buttons">
                    <a href='./index.php?acc=exp&pid=$pid' class='btn-primary'>VER EXPEDIENTE</a>
                    <span class="button-separator">•</span>
                    <a href='index.php?acc=vAgregarHojaIngreso&pid=$pid' class='btn-secondary'>AGREGAR NUEVA HOJA</a>
                </div>
            CONTENT;
            } else {
                echo <<<CONTENT
                <div align='center' class='form-title'>
                    Mostrando $resver Hojas de Ingreso-Egreso de <b>$nombre1 $nombre2 $apellido1 $apellido2</b>
                </div>
                <div class="action-buttons">
                    <a href='./index.php?acc=exp&pid=$pid' class='btn-primary'>VER EXPEDIENTE</a>
                    <span class="button-separator">•</span>
                    <a href='index.php?acc=vAgregarHojaIngreso&pid=$pid' class='btn-secondary'>AGREGAR NUEVA HOJA</a>
                </div>
            CONTENT;
                $contador = $resver;

                while ($datos = mysqli_fetch_array($ver)) {
                    $id = $datos['id'];
                    $fecha = $datos['fecha'];
                    $hora = $datos['hora'];
                    $showfecha = fechanice($fecha);
                    $familiar = $datos['familiar'];
                    $medico = $datos['medico'];
                    $tipodeservicio = $datos['tipodeservicio'];
                    $seguro = $datos['seguro'];
                    $poliza = $datos['poliza'];
                    $diagnostico = nl2br($datos['diagnostico']);
                    $cirugiaprogramada  = $datos['cirugiaprogramada'];
                    $tipodecirugia = $datos['tipodecirugia'];
                    $anestesiologo = $datos['anestesiologo'];
                    $fechaegreso = $datos['fechaegreso'];
                    $showfechaegreso = fechanice($fechaegreso);
                    $horaegreso = $datos['horaegreso'];
                    $diagnosticoegreso = nl2br($datos['diagnosticoegreso']);
                    $codigoegreso = $datos['codigoegreso'];
                    $tuvocirugia = $datos['tuvocirugia'];
                    $cirugiaegreso = $datos['cirugiaegreso'];
                    $condicionegreso = $datos['condicionegreso'];
                    $observacionesegreso = nl2br($datos['observacionesegreso']);
                    $medicoegreso = $datos['medicoegreso'];
                    $enfermeraegreso = $datos['enfermeraegreso'];
                    $habitacion = $datos['habitacion'];
                    $alta = $datos['alta'];
                    $usuario = $datos['usuario'];
                    if ($medico != "") {
                        $nomMedico = $obj->ObtenerNomMedico($conx, $medico);
                        $showmedico = unresmas($nomMedico, 0);
                    } else {
                        $showmedico = "";
                    }

                    if ($medicoegreso != "") {
                        $nomMedicoEgreso = $obj->ObtenerMedicoEgreso($conx, $medicoegreso);
                        $showmedicoegreso = unresmas($nomMedicoEgreso, 0);
                    } else {
                        $showmedicoegreso = "";
                    }

                    if ($anestesiologo != "") {
                        $nomAnestesiologo = $obj->ObtenerAnestesiologo($conx, $anestesiologo);
                        $showanestesiologo = unresmas($nomAnestesiologo, 0);
                    } else {
                        $showanestesiologo = "";
                    }

                    if ($enfermeraegreso != "") {
                        $nomEnfermera = $obj->ObtenerEnfermera($conx, $enfermeraegreso);
                        $showenfermeraegreso = unresmas($nomEnfermera, 0);
                    } else {
                        $showenfermeraegreso = "";
                    }

                    if ($seguro != "") {
                        $resultado1 = $obj->ObtenerNombreAseguradora($conx, $seguro);
                        while ($data = $resultado1->fetch_array()) {
                            $nom_aseguradora = $data['nombre_aseguradora'];
                        }
                    } else {
                        $nom_aseguradora = "No posee seguro";
                    }

                    $resultado2 = $obj->ObtenerNombreHabitacion($conx, $habitacion);
                    if ($resultado2->num_rows>0) {
                        while ($data2 = $resultado2->fetch_array()) {
                            $nom_habitacion = $data2['numero'];
                        }
                    }else{
                        $nom_habitacion = '';
                    }
                    $fecha2 = fechaok($fecha);
                    $elid = $datos['id'];
                    $alta1 = null;

                    echo <<<CONTENIDO
                        <div class='primero'>
                            <b>$contador - Hoja del $fecha2</b>
                            <br>
                            <img src='./assets/img/searchbar.png' id='buttshow$contador' onclick="cambio('estadiv$contador','buttshow$contador')" width="30px" height="30px" style="cursor:pointer;">
                            
                            <a href='index.php?acc=vModiciarHojaIngreso&id={$datos['id']}&pid=$pid'>
                                <img src='./assets/images/recetas_modif.png'/>
                            </a>
                            <a href='javascript:void(0);' onclick="borrar_ingreso_egreso('$contador','{$datos['id']}')">
                                <img src='./assets/images/recetas_borrar.png'/>
                            </a>
                            <a href="javascript:void(0)" onclick="window.open('../../interlap/sistema/views/ingreso_egreso/vImprimirHojaIngresoEgreso.php?id=$elid&pid=$pid', 
                            'imphoja',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                <img src='./assets/images/print.png' border='0'/>
                            </a>
                            <a href="../../interlap/sistema/views/pacientes/ingreso_egreso/medicoHonorarios.php?id=$elid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 925, objectHeight: 450 } )"/>
                                <img src='./assets/img/doctor.png' border='0' width='30px' height='28px'/>
                            </a>
                            
                    CONTENIDO;
                    if ($alta == "n") {
                        $checkmedsyhono = $obj->CantidadHonorarios($conx, $elid);
                        if ($checkmedsyhono > 0) {
                            $alta1 = <<<FORM
                                <form name='form$contador' method='post' action='index.php?acc=daralta' style='display: inline-block'>
                                    <input type='hidden' name='id' id='id' value='$id'>
                                    <input type='image' src='./assets/img/pulgar-arriba.png' style='width: 28px; height: 28px; border: none; cursor: pointer;' onclick="return confirm('¿Está seguro(a) que desea dar de alta a este paciente?');">
                                </form>
                            FORM;
                        } else {
                        }
                    } else {
                        $alta1 = "<input type='hidden' name='id' id='id'>
                        <img src='./assets/img/comprobado.png' width='35px'>";
                    }
                    echo <<<CONTENIDO
                            $alta1
                        </div>
                        <div id='estadiv$contador' class='oculto'>
                            <div class='contenedorinfo'>
                                <!-- Sección de información de ingreso -->
                                <div class="seccion">
                                    <div class='start'>
                                        <div class="info-grupo">
                                            <div class="info-item">
                                                <b>Fecha de ingreso:</b> $showfecha - $hora
                                            </div>
                                            <div class="info-item">
                                                <b>Habitación:</b> $nom_habitacion <br>
                                                <b>Familiar responsable:</b> $familiar
                                            </div>
                                        </div>
                                        
                                        <div class="info-grupo">
                                            <div class="info-item">
                                                <b>Médico a cargo:</b> $showmedico <br>
                                                <b>Tipo de servicio:</b> $tipodeservicio
                                            </div>
                                            <div class="info-item">
                                                <b>Compañía de seguro:</b> $nom_aseguradora <br>
                                                <b>Número de póliza:</b> $poliza
                                            </div>
                                        </div>

                                        <div class="diagnostico-box">
                                            <b>Diagnóstico de ingreso:</b>
                                            <div>$diagnostico</div>
                                            <b>Cirugía programada:</b> 
                                            <span class="estado-tag">$cirugiaprogramada</span> <br>
                                            <b>Tipo de cirugía:</b> $tipodecirugia <br>
                                            <b>Anestesiólogo:</b> $showanestesiologo
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <!-- Sección de egreso -->
                                <div class="egreso-section">
                                    <div class='start'>
                                        <div class="info-grupo">
                                            <div class="info-item">
                                                <b>Fecha de egreso:</b> $showfechaegreso - $horaegreso <br>
                                                <b>Usuario que hizo el ingreso:</b> $usuario
                                            </div>
                                        </div>

                                        <div class="diagnostico-box">
                                            <b>Diagnóstico de egreso:</b>
                                            <div>$diagnosticoegreso</div>
                                            <b>Código:</b> $codigoegreso
                                        </div>

                                        <div class="info-grupo">
                                            <div class="info-item">
                                                <b>Tuvo cirugía:</b> 
                                                <span class="estado-tag">$tuvocirugia</span>
                                                <b>Tipo de cirugía:</b> $cirugiaegreso
                                            </div>
                                        </div>

                                        <div class="diagnostico-box">
                                            <b>Condición al momento del alta:</b>
                                            <div>$condicionegreso</div>
                                            <b>Observación:</b>
                                            <div>$observacionesegreso</div>
                                        </div>

                                        <div class="info-grupo">
                                            <div class="info-item">
                                                <b>Médico que autoriza el alta:</b> $showmedicoegreso <br>
                                                <b>Enfermería responsable:</b> $showenfermeraegreso
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    CONTENIDO;
                    $contador = $contador - 1;
                }
            }
            ?>
        </div>
    </div>
</body>

</html>