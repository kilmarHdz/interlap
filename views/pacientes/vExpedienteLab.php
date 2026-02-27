<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Expedientes de Pacientes</title>
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script type="text/javascript" language="javascript">
        function mostrarcuadro() {
            document.getElementById('mostrarcuadrodiv').style.display = 'inline';
            document.getElementById('botonasignarnueva').disabled = true;
            document.getElementById('botonasignarmanual').disabled = true;
        }

        function ocultarcuadro() {
            document.getElementById('mostrarcuadrodiv').style.display = 'none';
            document.getElementById('botonasignarnueva').disabled = false;
            document.getElementById('botonasignarmanual').disabled = false;
            document.getElementById('credenciales3').innerHTML = '';
        }

        function borrarpac() {
            var agree = confirm("PRECAUCION: Seguro desea eliminar este paciente? TODOS sus datos serán eliminados. Esta acción es irreversible");

            if (agree) {
                return true;
            } else {
                return false;
            }
        }
    </script>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <link rel="stylesheet" href="assets/css/pacientes/new_exp.css">

</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if ($respexistencia == 0) {
                echo "<br /><div align='center'>Lo sentimos, no existe este paciente. Intente una <a href='buscarexp.php'>Nueva Búsqueda</a></div><br />";
            } else {
                //notas de enfermeria
                if ($rescantidadnotas > 0) {
                    $notaslink = "index.php?acc=vGrupoNotas&proced=$getultimanota";
                } else {
                    $notaslink = "index.php?acc=vNotas&pid=$pid";
                }
                //para notas de enfermeria, estoy intentando agarrar el proced, que es idcirugia.
                $idcirugia = null;
                $resultado2 = $obj->ObtenerNotasPacienteID($conx, $pid);
                if ($resultado2->num_rows > 0) {
                    while ($datoss = $resultado2->fetch_array()) {
                        $idcirugia = $datoss['id'];
                        $fechacirugia = $datoss['fechacirugia'];
                        $tipodecirugia = $datoss['tipodecirugia'];
                        // $fechayabuena = fechaok($fechacirugia);
                    }
                    //recorriendo los while para las variables
                    $resultado1 = $obj->ObtenerNotasID($conx, $idcirugia);
                    if (!empty($resultado1)) {
                        while ($datoss = $resultado1->fetch_array()) {
                            $pid = $datoss['pid'];
                            $fechacirugia = $datoss['fechacirugia'];
                            $tipodecirugia = $datoss['tipodecirugia'];
                            // $fechayabuena = fechaok($fechacirugia);
                            $habitacion = $datoss['habitacion'];
                        }
                    }
                }

                $resultado2 = $obj->ObtenerPacientesId($conx, $pid);
                while ($info = $resultado2->fetch_array()) {
                    $nombre1 = $info['nombre1'];
                    $nombre2 = $info['nombre2'];
                    $apellido1 = $info['apellido1'];
                    $apellido2 = $info['apellido2'];
                    $fechanac = $info['fechanac'];
                    $sistemanum = $info['sistemanum'];
                }

                $resultado3 = $obj->ObtenerNotasProce($conx, $idcirugia);
                //
                while ($datos = mysqli_fetch_array($pexistencia)) {
                    $nombre1 = $datos['nombre1'];
                    $nombre2 = $datos['nombre2'];
                    $apellido1 = $datos['apellido1'];
                    $apellido2 = $datos['apellido2'];
                    $fechanac = $datos['fechanac'];
                    $sexo = $datos['sexo'];
                    $email = $datos['email'];
                    $direccion = $datos['direccion'];
                    $telefono = $datos['telefono'];
                    $celular = $datos['celular'];
                    $causaprimeravisita = $datos['causaprimeravisita'];
                    $registrofecha = $datos['registrofecha'];
                    $registrohora = $datos['registrohora'];
                    $expediente = $datos['expediente'];
                    $ocupacion = $datos['ocupacion'];
                    $referidopor = $datos['referidopor'];
                    $referidoporespecifique = $datos['referidoporespecifique'];
                    $birthcountry = $datos['pais'];
                    $codigopostal = $datos['codigopostal'];
                    $departamento = $datos['departamento'];
                    $ciudad = $datos['ciudad'];
                    $teloficina = $datos['teloficina'];
                    $sistemanum = $datos['sistemanum'];
                    $estaturacm0 = $datos['estaturacm0'];
                    $pesoactuallbs0 = $datos['pesoactuallbs0'];
                    $estaturapies = $datos['estaturapies'];
                    $estaturapulgadas = $datos['estaturapulgadas'];
                    $pesoactuallbs = $datos['pesoactuallbs'];
                    $estaturacm = $datos['estaturacm'];
                    $pesoactualkg = $datos['pesoactualkg'];
                    $pesoideal = $datos['pesoideal'];
                    $porcentajedegrasa = $datos['porcentajedegrasa'];
                    $doc = $datos['doc'];
                    $numdoc = $datos['numdoc'];
                    $nit = $datos['nit'];
                    $nrf = $datos['nrf'];
                    $giro = $datos['giro'];
                    $seguro = $datos['seguro'];
                    $certificado = $datos['certificado'];
                    $poliza = $datos['poliza'];
                    $contratante = $datos['contratante'];
                    $asesor = $datos['asesor'];
                    $medicoprincipal = $datos['medicoprincipal'];
                    $limite = $datos['limite'];
                    $plazomaximo = $datos['plazomaximo'];
                    $disponibilidad = $datos['disponibilidad'];
                    $prefijo1 = $datos['prefijo1'];
                    $prefijo2 = $datos['prefijo2'];
                    $prefijo3 = $datos['prefijo3'];
                    error_reporting(0);
                    if ($fechanac == "0000-00-00") {

                        $mostraredad = "Edad sin establecer";
                    } else {

                        $mostraredad = calcage($fechanac) . " años";
                    }
                    if ($resverdis < 1 && $resverdiss < 1) {

                        $mostrardisponibilidad = $limite;
                    } else {



                        $sumacreditos = 0;

                        while ($estadis = mysqli_fetch_array($verdis)) {

                            $creditoasignado = $estadis['creditoasignado'];

                            $sumacreditos = $creditoasignado + $sumacreditos;
                        } // del while



                        $sumacreditoss = 0;

                        while ($estadiss = mysqli_fetch_array($verdiss)) {

                            $creditoasignadoo = $estadiss['creditoasignado'];

                            $sumacreditoss = $creditoasignadoo + $sumacreditoss;
                        } // del while



                        $mostrardisponibilidad = $limite - $sumacreditos - $sumacreditoss;
                    }



                    $totalsumacreditos = $sumacreditos + $sumacreditoss;
                }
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
                // iconos 
                $ingreso_icon = "<a href='index.php?acc=vIngresoEgreso&pid=$pid'><img src='./assets/img/iconos-exp/ingreso.png' border='0'></a><p>INGRESOS</p>";
                $indicaciones_icon = "<a href='index.php?acc=vIndicaciones&pid=$pid'><img src='./assets/img/iconos-exp/indicaciones.png' border='0'></a><p>INIDACIONES</p>";
                $notas_enf_icon = "<a href='$notaslink'><img src='./assets/img/iconos-exp/notas_enf.png' border='0'></a><p>NOTAS ENF</p>";
                $signos_vitales_icon = "<a href='index.php?acc=vGruposSignos&pid=$pid'><img src='./assets/img/iconos-exp/signos_vitales.png' border='0'></a><p>SIGNOS VIT</p>";
                //$imagenes_icon = "<a href='index.php?acc=vImagenes&pid=$pid'><img src='./assets/img/iconos-exp/imagenes.png' border='0'></a><p>IMAGENES</p>";
                $documentos_icon = "<a href='index.php?acc=vDocumentos&pid=$pid'><img src='./assets/img/iconos-exp/documentos.png' border='0'></a><p>DOCUMENTOS</p>";
                $examen_lab_icon = "<a href='index.php?acc=vExamenes&pid=$pid'><img src='./assets/img/iconos-exp/examen_lab.png' border='0'></a><p>EXAMEN LAB</p>";
                $gabinete_icon = "<a href='index.php?acc=vGabineteExams&pid=$pid'><img src='./assets/img/iconos-exp/gabinete.png' border='0'></a><p>GABINETE</p>";
                $recetas_icon = "<a href='index.php?acc=vRecetasExp&pid=$pid'><img src='./assets/img/iconos-exp/recetas.png' border='0'></a><p>RECETAS</p>";
                // $cargos_icon = "<a href='index.php?acc=vRecetasExp&pid=$pid'><img src='./assets/images/billete-de-banco.png' border='0'></a><p>CARGOS</p>";
                // $necesidades_icon = "<a href='index.php?acc=vRecetasExp&pid=$pid'><img src='./assets/images/pagina-de-errores.png' border='0'></a><p>NECESIDADES</p>";
                $swiperJS = <<<SWIPER
                    <div class="swiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">$ingreso_icon</div>
                            <div class="swiper-slide">$indicaciones_icon</div>
                            <div class="swiper-slide">$notas_enf_icon</div>
                            <div class="swiper-slide">$signos_vitales_icon</div>
                            <div class="swiper-slide">$documentos_icon</div>
                            <div class="swiper-slide">$examen_lab_icon</div>
                            <div class="swiper-slide">$gabinete_icon</div>
                            <div class="swiper-slide">$recetas_icon</div>
                        </div>
                    </div>
                SWIPER;

                $ultimosDigitosAno = substr($registrofecha, 2, 2);
                //funcion para fecha
                function formatearFecha($fechaOriginal)
                {
                    if (empty($fechaOriginal) || $fechaOriginal === null || strtotime($fechaOriginal) === false) {
                        return '';
                    }

                    $fecha = new DateTime($fechaOriginal);
                    $mesesEspanol = [
                        '01' => 'Ene',
                        '02' => 'Feb',
                        '03' => 'Mar',
                        '04' => 'Abr',
                        '05' => 'May',
                        '06' => 'Jun',
                        '07' => 'Jul',
                        '08' => 'Ago',
                        '09' => 'Sep',
                        '10' => 'Oct',
                        '11' => 'Nov',
                        '12' => 'Dic'
                    ];
                    $mesNumero = $fecha->format('m');
                    return $fecha->format('d') . ' ' . $mesesEspanol[$mesNumero] . ' ' . $fecha->format('Y');
                }

                $nom_medico = $obj->selectMedico($conx, $creadoPor);

                $cirugias = $obj->ObtenerCantCirugias($conx, $pid);
                $cirugias_text2 = '';
                if (!empty($cirugias)) {
                    $cirugiasHTML = '';
                    $validacionCirugias = $obj->getCirugiasByPid($conx, $pid);

                    foreach ($cirugias as $datosCirugia) {
                        $fechaCirugia = $datosCirugia['fechacirugia'];
                        $doctorCirugia = $datosCirugia['cirujanoprincipal'];
                        $motivoCirugia = $datosCirugia['tipodecirugia'];
                        $desdeCirugia = $datosCirugia['desde'];
                        $estadoCirugia = 'pendiente';

                        foreach ($validacionCirugias as $validacion) {
                            if ($validacion['id'] == $datosCirugia['id']) {
                                $estadoCirugia = strtolower($validacion['estado']);
                                break;
                            }
                        }

                        $class = match ($estadoCirugia) {
                            'pendiente' => 'pendiente',
                            'en progreso' => 'en-progreso',
                            'finalizada' => 'realizada',
                            default => 'pendiente'
                        };
                        $fechaCirugia2 = formatearFecha($fechaCirugia);
                        $doctorCirugia2 = $obj->selectMedico($conx, $doctorCirugia);
                        $doctorimp2 = explode(" ", $doctorCirugia2);
                        $cirugiasHTML .= <<<CIRUGIAS
                            <div class='citas-ind $class'>
                                <div class='fecha'>$fechaCirugia2 $desdeCirugia</div>
                                <div class='flex2'>
                                    <div class='form-label'>$motivoCirugia</div>
                                    <div class='doctor'>Dr. $doctorimp2[0] $doctorimp2[2]</div>
                                </div>
                            </div><br>
                        CIRUGIAS;
                    }
                } else {
                    $cirugias_text2 = "<b>No hay cirugías para este paciente</b>";
                }

                //IMAGENES
                $imagen = $obj->getImagen($conx, $pid);
                if (!empty($imagen)) {
                    foreach ($imagen as $datosimagen) {
                        // Cambiamos para usar 'ruta_imagen' en lugar de cualquier otro nombre que estuviera antes
                        $imgimprimir = $datosimagen['ruta_imagen'];

                        // Verificamos que la ruta no esté vacía
                        if (!empty($imgimprimir) && file_exists($imgimprimir)) {
                            $imagen_mostrar = '<img src="' . $imgimprimir . '" alt="IMAGEN DE PERFIL 1" class="imagen-perfil">';
                        } else {
                            $imagen_mostrar = '<img src="./assets/images/unknown.jpg" alt="IMAGEN DE PERFIL 2" class="imagen-perfil">';
                        }
                    }
                } else {
                    $imagen_mostrar = '<img src="./assets/images/unknown.jpg" alt="IMAGEN DE PERFIL 3" class="imagen-perfil">';
                }



            ?>
                <div class="contenidoarriba2">
                    <div class="nombre-persona">
                        <div class="name">
                            <?php
                            echo "<span class='text'>$nombre1 $apellido1</span>";
                            $totalsumacreditos = $sumacreditos + $sumacreditoss;
                            ?>
                            <div class="estecontenido">
                                <?php
                                $login = $_SESSION['vsUser'];
                                $registrofechanice = fechanice($registrofecha);
                                $idmedico = $obj->obtenerIDmedico($conx, $login);
                                if ($id_medico == $idmedico) {
                                ?>
                                    <a href='index.php?acc=go_to_mod&pid=<?php echo $pid; ?>'>
                                        <img src='./assets/img/boton-editar.png' width='25px' class='img-iconos'>
                                    </a>
                                <?php
                                }
                                ?>

                                <a href="./views/pacientes/img.php?pid=<?php echo $pid; ?>" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })">
                                    <img src='./assets/img/camara.png' width='25px' class='img-iconos'>
                                </a>
                                <!-- formulario para modificar exp de paciente envio los datos hidden para no hacer mas consultas -->
                                <form method='post' action='index.php?acc=datosExp&pid=<?php echo $pid; ?>'>
                                    <input type='hidden' name='pid' value='<?php echo $pid; ?>'>
                                    <input type='hidden' name='nombre1' value='<?php echo $nombre1; ?>'>
                                    <input type='hidden' name='apellido1' value='<?php echo $apellido1; ?>'>
                                    <input type='hidden' name='sexo1' value='<?php echo $sexo; ?>'>
                                    <input type='hidden' name='asesor1' value='<?php echo $asesor; ?>'>
                                    <input type='hidden' name='medico1' value='<?php echo $medicoprincipal; ?>'>
                                    <input type='hidden' name='fecha1' value='<?php echo $fechanac; ?>'>
                                    <input type='hidden' name='email1' value='<?php echo $email; ?>'>
                                    <input type='hidden' name='doc1' value='<?php echo $doc; ?>'>
                                    <input type='hidden' name='doc2' value='<?php echo $numdoc; ?>'>
                                    <input type='hidden' name='pais1' value='<?php echo $paiss; ?>'>
                                    <input type='hidden' name='postal1' value='<?php echo $codigopostal; ?>'>
                                    <input type='hidden' name='departamento1' value='<?php echo $departamento; ?>'>
                                    <input type='hidden' name='ciudad1' value='<?php echo $ciudad; ?>'>
                                    <input type='hidden' name='direccion1' value='<?php echo $direccion; ?>'>
                                    <input type='hidden' name='ocupacion1' value='<?php echo $ocupacion; ?>'>
                                    <input type='hidden' name='telefono1' value='<?php echo $telefono; ?>'>
                                    <input type='hidden' name='telefono2' value='<?php echo $celular; ?>'>
                                    <input type='hidden' name='telefono3' value='<?php echo $teloficina; ?>'>
                                    <input type='hidden' name='referido1' value='<?php echo $referidopor; ?>'>
                                    <input type='hidden' name='referido2' value='<?php echo $referidoporespecifique; ?>'>
                                    <input type='hidden' name='credito1' value='<?php echo $limite; ?>'>
                                    <input type='hidden' name='credito2' value='<?php echo $plazomaximo; ?>'>
                                    <input type='hidden' name='credito3' value='<?php echo $mostrardisponibilidad; ?>'>
                                    <input type='hidden' name='credito4' value='<?php echo $totalsumacreditos; ?>'>
                                    <input type='hidden' name='consultapor' value='<?php echo $consultaPor; ?>'>
                                    <input type='hidden' name='sistemanum' value='<?php echo $selector2; ?>'>

                                    <input type='hidden' name='pesolibras1' value='<?php echo $peso_libras1; ?>'>
                                    <input type='hidden' name='alturacm1' value='<?php echo $altura_cm1; ?>'>
                                    <input type='hidden' name='alturapies2' value='<?php echo $altura_pies2; ?>'>
                                    <input type='hidden' name='alturapulgadas2' value='<?php echo $altura_pulgadas2; ?>'>
                                    <input type='hidden' name='pesokg3' value='<?php echo $peso_kg3; ?>'>
                                    <input type='hidden' name='pesocm3' value='<?php echo $peso_cm3; ?>'>
                                    <input type='hidden' name='sistemanum' value='<?php echo $selector2; ?>'>
                                    <input type='hidden' name='imc' value='<?php echo $imc; ?>'>
                                    <input type='hidden' name='categoria' value='<?php echo $categoria; ?>'>

                                    <input type='hidden' name='pesoideal' value='<?php echo $peso_ideal; ?>'>
                                    <input type='hidden' name='grasa' value='<?php echo $porcentajedegrasa; ?>'>
                                    <input type='hidden' name='excesopeso' value='<?php echo $exceso_peso; ?>'>
                                    <input type='hidden' name='registrofecha' value='<?php echo $registrofechanice; ?>'>
                                    <input type='hidden' name='registrofecha2' value='<?php echo $registrofecha; ?>'>
                                    <input type='hidden' name='registrohora' value='<?php echo $registrohora; ?>'>
                                    <input type='hidden' name='expediente' value='<?php echo $expediente; ?>'>
                                    <input type='hidden' name='nit' value='<?php echo $nit; ?>'>
                                    <input type='hidden' name='nrf' value='<?php echo $nrf; ?>'>
                                    <input type='hidden' name='rol' value='<?php echo $rol; ?>'>

                                    <input type='hidden' name='prefijo1' value='<?php echo $prefijo1; ?>'>
                                    <input type='hidden' name='prefijo2' value='<?php echo $prefijo2; ?>'>
                                    <input type='hidden' name='prefijo3' value='<?php echo $prefijo3; ?>'>
                                    <button type="submit" class="img-submit">
                                        <img src='./assets/img/searchbar.png' alt='Buscar' width='25px' class='img-iconos'>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="imagen-perfil-container">
                            <?php echo $imagen_mostrar; ?>
                        </div>
                    </div>
                    
                </div>
                <div class="contenedor-exp">
                    <div class="contenedor-exp-inferior">
                        <div class="divspar">
                            <div class="primero"><?php echo $paiss, $imgpais; ?></div>
                            <div class="segundo"><?php echo "<b> Expediente: " . $pid . "-" . $ultimosDigitosAno . "</b>"; ?></div>
                            <div class="tercero"><?php echo $mostraredad; ?></div>

                        </div>
                    </div><br>
                    <?php echo $swiperJS ?>
                    <div class="accesosdirectos">
                        <div class="ingreso" align='center'>
                            <a href="index.php?acc=vIngresoEgreso&pid=<?php echo $pid ?>"><img src="./assets/img/iconos-exp/ingreso.png" alt="Ingreso"></a>
                            <p>INGRESOS</p>
                        </div>
                        <div class="indicaciones" align='center'>
                            <a href="index.php?acc=vIndicaciones&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/indicaciones.png' border='0'></a>
                            <p>INDICACIONES</p>
                        </div>
                        <div class="notasEnf" align='center'>
                            <a href="<?php echo $notaslink ?>"><img src='./assets/img/iconos-exp/notas_enf.png' border='0'></a>
                            <p>NOTAS ENF</p>
                        </div>
                        <div class="signos" align='center'><a href="index.php?acc=vGruposSignos&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/signos_vitales.png' border='0'></a>
                            <p>SIGNOS VIT</p>
                        </div>
                        <div class="signos" align='center'><a href="index.php?acc=vCargos&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/cargos.png' border='0'></a>
                            <p>CARGOS</p>
                        </div>
                        <!--<div class="imagenes" align='center'>
                            <a href="index.php?acc=vImagenes&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/imagenes.png' border='0'></a>
                            <p>IMAGENES</p>
                        </div>-->
                        <div class="documentos" align='center'>
                            <a href="index.php?acc=vDocumentos&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/documentos.png' border='0'></a>
                            <p>DOCUMENTOS</p>
                        </div>
                        <div class="examen_lab" align='center'>
                            <a href="index.php?acc=vExamenes&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/examen_lab.png' border='0'></a>
                            <p>EXAMEN LAB</p>
                        </div>
                        <div class="gabinete" align='center'>
                            <a href="index.php?acc=vGabineteExams&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/gabinete.png' border='0'></a>
                            <p>GABINETE</p>
                        </div>
                        <div class="recetas" align='center'>
                            <a href="index.php?acc=vRecetasExp&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/recetas.png' border='0'></a>
                            <p>RECETAS</p>
                        </div>
                    </div><br />
                    <div class="contenedor-info">
                        <div class="divspar medicos">
                            <div class="notas_medicas-info">
                                <div class="hijocontainer">
                                    <div class="arriba">
                                        <h3 align='center'>EXÁMENES DE LABORATORIO</h3>
                                        <?php
                                        $resultado4 = $obj->ObtenerExamenesPID($conx, $pid);
                                        
                                        $href = "index.php?acc=vExamenes&pid=$pid";
                                        ?>
                                        <a href="<?php echo $href; ?>">
                                            <p class="notaadd">AGREGAR EXAMEN</p>
                                            <img src="./assets/img/iconos-exp/boton-agregar.png" alt="Agregar" width="30px" height="30px">
                                        </a>
                                    </div>
                                    <div class="consultas2">
                                        <?php
                                        if (!empty($resultado4)) {
                                            while ($datoss4 = $resultado4->fetch_array()) {
                                                $id_orden = $datoss4['id'];
                                                $fecha = $datoss4['fecha'];
                                                $ordenid = $datoss4['ordenid'];
                                                // $fechayabuena = fechaok($fechacirugia);
                                                $activo = $datoss4['activo'];
                                                
                                                $fecha = $datoss4['fecha'];
                                                $hora = $datoss4['hora'];
                                                $estafecha2 = formatearFecha($fecha);
                                        ?>
                                                <div class="contenido-notasenf">
                                                    <div class="estafecha"><?php echo "$estafecha2"; ?></div>
                                                    <br>
                                                    <div class="flex-between">
                                                        <div class="contenido-enf">
                                                            <?php
                                                                $examenes_orden = "";
                                                                $resultado5 = $obj->ObtenerExamenesOrden($conx, $ordenid);
                                                                while ($datos5 = $resultado5->fetch_array()) {
                                                                    $examen = $datos5['examen'];

                                                                    if($examenes_orden == ""){
                                                                        $examenes_orden = $examen;
                                                                    }else if ($examenes_orden !== ""){
                                                                        $examenes_orden = $examenes_orden.", ".$examen;
                                                                    }
                                                                }

                                                                echo $examenes_orden;
                                                            ?>
                                                        </div>
                                                        <div>
                                                            <a href="index.php?acc=vAddExamenes&ordenid=<?php echo $ordenid; ?>">
                                                                <img src="./assets/images/lupa.png" alt="buscar">
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                        <?php

                                            }
                                        } else {
                                            echo "<div class='error'>No hay exámenes de laboratorio para este paciente</div>";
                                        }
                                        ?>
                                    </div>
                                    <a href="index.php?acc=vExamenes&pid=<?php echo $pid ?>" style="font-style: italic; text-decoration:none;">Ver más...</a>
                                </div>
                            </div><br>
                            <div class="notas_medicas-info">
                                <div class="hijocontainer">
                                    <div class="arriba">
                                        <h3 align='center'>CUENTAS HOSPITALARIAS</h3>
                                        <a href="index.php?acc=vFormAddGrupoCuentaPTE&pid=<?php echo $pid; ?>">
                                            <p class="notaadd">AGREGAR CUENTA</p>
                                            <img src="./assets/img/iconos-exp/boton-agregar.png" alt="Agregar" width="30px" height="30px">
                                        </a>
                                    </div>
                                    <div class="consultas2">
                                        <?php
                                        //error_reporting(E_ALL);
                                        ini_set('display_errors', 1);
                                        //consulta general de cargos
                                        $cuentas = $obj->ObtenerCargosPacienteExpID($conx, $pid);
                                        $estafecha22 = '';
                                        $mostrarestahoraaa = '';
                                        if (!empty($cuentas)) {
                                            while ($datos_cuentas = $cuentas->fetch_array()) {
                                                $idcirugia = $datos_cuentas['id'];
                                                $fechacirugia = $datos_cuentas['fechacirugia'];
                                                $tipodecirugia = $datos_cuentas['tipodecirugia'];
                                                // $fechayabuena = fechaok($fechacirugia);
                                                $activo = $datos_cuentas['activo'];
                                                $activo2 = $activo == 's' ? 'Abierta' : 'Cerrada';
                                                $fecha = $datos_cuentas['fecha'];
                                                $hora = $datos_cuentas['hora'];
                                                $estafecha22 = formatearFecha($fechacirugia);
                                                $mostrarestahoraaa = substr($hora, 0, 5);
                                        ?>
                                                <div class="contenido-notasenf">
                                                    <div class="estafecha"><?php echo "$estafecha22 $mostrarestahoraaa"; ?></div>
                                                    <br>
                                                    <div class="flex-between">
                                                        <div class="contenido-enf">
                                                            <?php
                                                            if (empty($tipodecirugia)) {
                                                                echo "No hay datos";
                                                            } else {
                                                                echo $tipodecirugia;
                                                            }
                                                            ?>
                                                        </div>
                                                        <div>
                                                            <a href="index.php?acc=vCargosPteExp&id=<?php echo $idcirugia; ?>">
                                                                <img src="./assets/images/lupa.png" alt="buscar">
                                                            </a>
                                                            <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Azul2&id=<?php echo $idcirugia; ?>', 'imprdetallefact',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')">
                                                                <img src='./assets/images/impresora.png' border='0' />
                                                            </a>
                                                            <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Roja2&id=<?php echo $idcirugia; ?>', 'impcuenta',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')">
                                                                <img src='./assets/images/impresora(1).png' border='0' />
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                        <?php

                                            }
                                        }else {
                                            echo "<div class='error'>No hay cuentas para este paciente</div>";
                                        }
                                        ?>
                                    </div>
                                    <a href="index.php?acc=vCargos&pid=<?php echo $pid ?>" style="font-style: italic; text-decoration:none;">Ver más...</a>
                                </div>
                            </div>
                        </div><br>
                        <div class="divspar medicos">
                            <div class="consultas-info">
                                <div class="arriba">
                                    <h3 align='center'>INDICACIONES</h3>
                                    <a href="index.php?acc=vIndicaciones&pid=<?php echo $pid ?>">
                                        <p class="addcita">AGREGAR</p>
                                        <img src="./assets/img/iconos-exp/boton-agregar.png" alt="Agregar" width="30px" height="30px">
                                    </a>
                                </div>
                                <div class="consultas2">
                                    <?php
                                    $indicaciones_grupo = $obj->indicacionesGrupo($conx, $pid);
                                    if (!empty($indicaciones_grupo)) {
                                        foreach ($indicaciones_grupo as $indic) {
                                            $pid_indic = $indic['pid'];
                                            $proced_indic = $indic['id'];
                                            $tipodecirugia_indic = $indic['tipodecirugia'];
                                            $medico_indic = $indic['cirujanoprincipal'];
                                            $fecha_indic = $indic['fecha'];
                                            $hora_indic = $indic['hora'];

                                            $mediconame_indic = $obj->selectMedico($conx, $medico_indic);
                                            $estefecha_indic = formatearFecha($fecha_indic);
                                            $mostrarhora_indic = substr($hora_indic, 0, 5);

                                            $nombres3 = explode(" ", $mediconame_indic);
                                            $nombre_corto3 = $nombres3[0] . (isset($nombres3[1]) ? " " . $nombres3[1] : "");
                                            $inidacion_ind = $obj->indicacionesInd($conx, $proced_indic);
                                            $idindi = null;
                                            foreach ($inidacion_ind as $prueba) {
                                                $idindi = $prueba['id'];
                                            }
                                            //calculos
                                            $ultima_indicacion = reset($indicaciones_grupo);
                                            $es_ultima = ($indic['id'] === $ultima_indicacion['id']);
                                            //ingresos
                                            $estadoIngreso = $obj->obtenerultimoIngreso2($conx, $pid);
                                            // $clase = ($estadoIngreso == 'n' && $es_ultima) ? "ingresado" : "pendiente";

                                    ?>
                                            <div class="contenido-notasenf <?php if ($ingresado == 'n' && $es_ultima) {
                                                                                echo 'ingresado';
                                                                            } else if ($ingresado == 'n') {
                                                                                echo 'pendiente';
                                                                            } else {
                                                                                echo 'realizada';
                                                                            }
                                                                            ?>">
                                                <br>
                                                <div class="estafecha"><?php echo "$estefecha_indic $mostrarhora_indic"; ?></div>
                                                <div class="diagnostico"><a href="index.php?acc=vGrupoIndicaciones&proced=<?php echo $proced_indic; ?>"><?php echo $tipodecirugia_indic; ?></a></div>
                                                <div class="flex-between">
                                                    <div class="contenido-enf2"><?php echo "Dr. $nombre_corto3"; ?></div>
                                                    <div class="botones">
                                                        <a href="index.php?acc=vVerdetallesIndicaciones&proced=<?php echo $proced_indic ?>&pid=<?php echo $pid_indic ?>" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })">
                                                            <img src="./assets/images/lupa.png" alt="buscar">
                                                        </a>
                                                        <!-- <a href="#"><img src="./assets/images/gorro-de-enfermera.png" alt="enfermera"></a> -->
                                                    </div>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                    } else {
                                        echo "<div class='error'>No hay indicaciones para este paciente</div>";
                                    }
                                    ?>
                                </div>
                                <a href="index.php?acc=vIndicaciones&pid=<?php echo $pid ?>" style="font-style: italic; text-decoration:none;">Ver más...</a>
                            </div><br>
                            <div class="consultas-info">
                                <div class="arriba">
                                    <h3 align='center'>CIRUGÍAS</h3>
                                    <a href="index.php?acc=vAddCirugiaConExp&pid=<?php echo $pid ?>">
                                        <p class="addcirugia">AGREGAR</p>
                                        <img src="./assets/img/iconos-exp/boton-agregar.png" alt="Agregar" width="30px" height="30px">
                                    </a>
                                </div>
                                <div class="consultas2">
                                    <?php echo $cirugiasHTML ?>
                                    <?php echo $cirugias_text2 ?>
                                </div>
                                <a href="index.php?acc=vCirugias" style="font-style: italic; text-decoration:none;">Ver más...</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Swiper('.swiper', {
                // Optional parameters
                direction: 'horizontal',
                loop: true,
                slidesPerView: 3,
                spaceBetween: 10,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    480: {
                        slidesPerView: 4,
                        spaceBetween: 10
                    },
                    640: {
                        slidesPerView: 5,
                        spaceBetween: 20
                    }
                }
            });
        });
    </script>
</body>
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

</html>