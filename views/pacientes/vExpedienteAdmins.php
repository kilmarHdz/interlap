<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Expediente</title>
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
            if ($rescantidadnotas > 0) {
                $notaslink = "index.php?acc=vGrupoNotas&proced=$getultimanota";
            } else {
                $notaslink = "index.php?acc=vNotas&pid=$pid";
            }
            // while con informacion del paciente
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
            } //finaliza while info pacientes

            //imagenes del pais en expediente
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
            $reportes_op_icon = "<a href='index.php?acc=vReportes_Operatorios&pid=$pid'><img src='./assets/img/iconos-exp/reportes_op.png' border='0'></a> <p>REPORTES OP</p>";
            $imagenes_icon = "<a href='index.php?acc=vImagenes&pid=$pid'><img src='./assets/img/iconos-exp/imagenes.png' border='0'></a><p>IMAGENES</p>";
            $documentos_icon = "<a href='index.php?acc=vDocumentos&pid=$pid'><img src='./assets/img/iconos-exp/documentos.png' border='0'></a><p>DOCUMENTOS</p>";
            $examen_lab_icon = "<a href='index.php?acc=vExamenes&pid=$pid'><img src='./assets/img/iconos-exp/examen_lab.png' border='0'></a><p>EXAMEN LAB</p>";
            $gabinete_icon = "<a href='index.php?acc=vGabineteExams&pid=$pid'><img src='./assets/img/iconos-exp/gabinete.png' border='0'></a><p>GABINETE</p>";
            $recetas_icon = "<a href='index.php?acc=vRecetasExp&pid=$pid'><img src='./assets/img/iconos-exp/recetas.png' border='0'></a><p>RECETAS</p>";
            //swiper para responsive
            $swiperJS = <<<SWIPER
                <div class="swiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">$ingreso_icon</div>
                        <div class="swiper-slide">$indicaciones_icon</div>
                        <div class="swiper-slide">$notas_enf_icon</div>
                        <div class="swiper-slide">$signos_vitales_icon</div>
                        <div class="swiper-slide">$reportes_op_icon</div>
                        <div class="swiper-slide">$imagenes_icon</div>
                        <div class="swiper-slide">$documentos_icon</div>
                        <div class="swiper-slide">$examen_lab_icon</div>
                        <div class="swiper-slide">$gabinete_icon</div>
                        <div class="swiper-slide">$recetas_icon</div>
                    </div>
                </div>
            SWIPER;

            //primera vez
            $primerahx = $obj->primeraVez($conx, $pid);
            $consultaPor = "";
            $creadoPor = "";
            $estafecha = "";
            if (!empty($primerahx)) {
                foreach ($primerahx as $datoshx) {
                    $consultaPor = $datoshx['consulta_por'];
                    $creadoPor = $datoshx['usuario'];
                    $estafecha = $datoshx['fecha'];
                }
                $nom_medico = $obj->selectMedico($conx, $creadoPor);
                $nom_medico2 = explode(" ", $nom_medico);
                $primeraVez_text = "<p class='nmedico'>Dr. $nom_medico2[0] $nom_medico2[2] </p>";
            } else {
                $primeraVez_text = "<label class='form-label'>No hay primera vez de este paciente</label>";
            }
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
            $estafecha2 = formatearFecha($estafecha);
            $nom_medico = $obj->selectMedico($conx, $creadoPor);

            //subsecuentes
            $subsecuente = $obj->obtenerControles($conx, $pid);
            $idControl = "";
            $fechaControl = "";
            $tipoControl = "";
            $creadoPor3 = "";
            $diagnostico = "";
            $fechaControl2 = "";
            if (!empty($subsecuente)) {
                foreach ($subsecuente as $datosControl2) {
                    $idControl = $datosControl2['id'];
                    $fechaControl = $datosControl2['fecha'];
                    $tipoControl = $datosControl2['tipo_control'];
                    $creadoPor3 = $datosControl2['usuario'];
                    $diagnostico = $datosControl2['evolucion'];
                }
                $fechaControl2 = formatearFecha($fechaControl);
                $nom_medico_sub = $obj->selectMedico($conx, $creadoPor3);
                $nom_medico_sub2 = explode(" ", $nom_medico_sub);
                $subsecuente_text = "<p class='nmedico'>Dr. $nom_medico_sub2[0] $nom_medico_sub2[2] </p>";
                $diagnostico2 = explode(" ", $diagnostico);
            } else {
                $subsecuente_text = "<label class='form-label'>No hay subsecuente para este paciente</label>";
            }
            //interconsulta
            $interconsulta = $obj->obtenerControles2($conx, $pid);
            $idControlinterconsulta = "";
            $fechaControlinterconsulta = "";
            $tipoControlinterconsulta = "";
            $creadoPor3interconsulta = "";
            $diagnosticointerconsulta = "";
            $fecha_interconsulta = "";
            if (!empty($interconsulta)) {
                foreach ($interconsulta as $datosControl2i) {
                    $idControlinterconsulta = $datosControl2i['id'];
                    $fechaControlinterconsulta = $datosControl2i['fecha'];
                    $tipoControlinterconsulta = $datosControl2i['tipo_control'];
                    $creadoPor3interconsulta = $datosControl2i['usuario'];
                    $diagnosticointerconsulta = $datosControl2i['evolucion'];
                }
                $fecha_interconsulta = formatearFecha($fechaControlinterconsulta);
                $nom_medico_sub_interconsulta = $obj->selectMedico($conx, $creadoPor3interconsulta);
                $nom_medico_sub_interconsulta2 = explode(" ", $nom_medico_sub_interconsulta);
                $interconsulta_text = "<p class='nmedico'>Dr. $nom_medico_sub_interconsulta2[0] $nom_medico_sub_interconsulta2[2] </p>";
            } else {
                $interconsulta_text = "<label class='form-label'>No hay interconsulta para este paciente</label>";
            }
            //signos vitales

            $gruposSignos = $obj->obtenerGruposSignos($conx, $pid);
            $signoID = "";
            $fechaSigno = "";
            $horaSigno = "";
            $pulso = "";
            $ta = "";
            $ta2 = "";
            $fr = "";
            $sat02 = "";
            $temp = "";
            $dreno = "";
            $diuresis = "";
            $hgt = "";
            $otro1 = "";
            $otro2 = "";
            $otro3 = "";
            $usuarioSignos = "";
            if (!empty($gruposSignos)) {
                $getSignos = $obj->obtenerSignosGrupo($conx, $gruposSignos);
                foreach ($getSignos as $datosSignos) {
                    $signoID = $datosSignos['id'];
                    $fechaSigno = $datosSignos['fecha'];
                    $horaSigno = $datosSignos['hora'];
                    $pulso = $datosSignos['pulso'];
                    $ta = $datosSignos['ta'];
                    $ta2 = $datosSignos['ta2'];
                    $fr = $datosSignos['fr'];
                    $sat02 = $datosSignos['sat02'];
                    $temp = $datosSignos['temp'];
                    $dreno = $datosSignos['dreno'];
                    $diuresis = $datosSignos['diuresis'];
                    $hgt = $datosSignos['hgt'];
                    $otro1 = $datosSignos['otro1'];
                    $otro2 = $datosSignos['otro2'];
                    $otro3 = $datosSignos['otro3'];
                    $usuarioSignos = $datosSignos['usuario'];
                }
            }
            $fechaSigno2 = "<div align='center' class='fechasigno2'>" . formatearFecha($fechaSigno) . " $horaSigno</div>";
            $ta_text2 = "<label class='form-label imprimirtext'>mm. Hg.</label>";
            $lpm2 = "<label class='form-label imprimirtext'>lpm</label>";
            $rpm2 = "<label class='form-label imprimirtext'>rpm</label>";
            $temp2 = "<label class='form-label imprimirtext'>°C</label>";
            //peso y altura
            $resultado2 = $obj->ObtenerPesoAltura3($conx, $pid);
            $peso_imprimir = null;
            $altura_imprimir = null;
            $imc = "";
            if (!empty($resultado2)) {
                while ($altura_peso = $resultado2->fetch_array()) {
                    $id = $altura_peso['id'];
                    $fecha = $altura_peso['fecha'];
                    $peso_libras1 = $altura_peso['peso_libras1'];
                    $altura_cm1 = $altura_peso['altura_cm1'];
                    $peso_libras2 = $altura_peso['peso_libras2'];
                    $altura_pies2 = $altura_peso['altura_pies2'];
                    $altura_pulgadas2 = $altura_peso['altura_pulgadas2'];
                    $peso_kg3 = $altura_peso['peso_kg3'];
                    $altura_cm3 = $altura_peso['altura_cm3'];
                    $imc = $altura_peso['imc'];
                    $categoria = $altura_peso['categoria'];
                    $peso_ideal = $altura_peso['peso_ideal'];
                    $porcentaje_grasa = $altura_peso['porcentaje_grasa'];
                    $exceso_peso = $altura_peso['exceso_peso'];

                    $resultado3 = $obj->ObtenerPacientesId($conx, $pid);
                    while ($selector = $resultado3->fetch_array()) {
                        $selector2 = $selector['sistemanum'];
                    }
                    if ($selector2 == "sistnum0") {
                        $peso_imprimir = "<label class='form-label'>$peso_libras1 <label class='cursiva-gris'>Lbs.</label></label>";
                        $altura_imprimir = "<label class='form-label'>$altura_cm1<label class='cursiva-gris'>Cm.</label></label>";
                    } else if ($selector2 == "sistnum1") {
                        $peso_imprimir = "<label class='form-label'>$peso_libras1 <label class='cursiva-gris'>Lbs.</label></label>";
                        $altura_imprimir = "<label class='form-label'>$altura_pies2 Pies y $altura_pulgadas2 Pul.</label>";
                    } else if ($selector2 == "sistnum2") {
                        $peso_imprimir = "<label class='form-label'>$peso_kg3 <label class='cursiva-gris'>Kg.</label></label>";
                        $altura_imprimir = "<label class='form-label'>$altura_cm3 <label class='cursiva-gris'>Cm.</label></label>";
                    }
                }
            }

            //imagen del exp paciente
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

            //consultas
            $citas = $obj->ObtenerCantCitas($conx, $pid);
            $citas_text2 = '';
            $citasHTML = '';
            if (!empty($citas)) {
                $citasHTML = '';
                foreach ($citas as $datos) {
                    $fechaCita = $datos['fecha'];
                    $doctorCita = $datos['medico'];
                    $motivoCita = $datos['motivo'];
                    $realizadaCita = $datos['realizada'];
                    // Determinar la clase según "realizada"
                    $class = $realizadaCita === 's' ? 'realizada' : 'pendiente';
                    $fechaCita2 = formatearFecha($fechaCita);
                    $doctorCita2 = $obj->selectMedico($conx, $doctorCita);
                    $doctorimp = explode(" ", $doctorCita2);
                    $citasHTML .= <<<CITAS
                        <div class='citas-ind $class'>
                            <div class='fecha'>$fechaCita2</div>
                            <div class='flex2'>
                            <div class='form-label'>$motivoCita</div>
                            <div class='doctor'>Dr. $doctorimp[0] $doctorimp[2]</div>
                            </div>
                        </div><br>
                    CITAS;
                }
            } else {
                $citas_text2 = "<b>No hay consultas para este paciente</b>";
            }
            //cirugias
            $cirugias = $obj->ObtenerCantCirugias($conx, $pid);
            $cirugias_text2 = '';
            $cirugiasHTML = '';
            if (!empty($cirugias)) {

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
                <!-- contenedor de expediente paciente -->
                <div class="contenedor-exp">
                    <div class="contenedor-exp-inferior">
                        <div class="divspar">
                            <div class="primero"><?php echo $paiss, $imgpais; ?></div>
                            <div class="segundo"><?php echo "<b> Expediente: " . $pid . "-" . $ultimosDigitosAno . "</b>"; ?></div>
                            <div class="tercero"><?php echo $mostraredad; ?></div>
                        </div>
                    </div><br>
                    <!-- mostramos el swiper para moviles -->
                    <?php echo $swiperJS; ?>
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
                        <div class="reportes_op" align='center'>
                            <a href="index.php?acc=vReportes_Operatorios&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/reportes_op.png' border='0'></a>
                            <p>REPORTES OP</p>
                        </div>
                        <div class="imagenes" align='center'>
                            <a href="index.php?acc=vImagenes&pid=<?php echo $pid ?>"><img src='./assets/img/iconos-exp/imagenes.png' border='0'></a>
                            <p>IMAGENES</p>
                        </div>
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
                    </div>
                    <div class="botones-extras">
                        <!-- cargos -->
                        <div class="btn-dentro" align='center'>
                            <a href="index.php?acc=vCargos&pid=<?php echo $pid ?>"><img src='./assets/images/billete-de-banco.png' border='0'></a>
                        </div>
                        <!-- necesidades -->
                        <div class="btn-dentro" align='center'>
                            <a href="index.php?acc=vNecesidades&pid=<?php echo $pid ?>"><img src='./assets/images/pagina-de-errores.png' border='0'></a>
                        </div>
                    </div>
                    <!-- parte de abajo del expediente -->
                    <div class="contenedor-info">
                        <div class="divspar medicos">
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
                                        error_reporting(E_ALL);
                                        ini_set('display_errors', 1);
                                        //consulta general de cargos
                                        $resultado2 = $obj->ObtenerCargosPacienteExpID($conx, $pid);
                                        $estafecha2 = '';
                                        $mostrarestahoraa = '';
                                        if (!empty($resultado2)) {
                                            while ($datoss = $resultado2->fetch_array()) {
                                                $idcirugia = $datoss['id'];
                                                $fechacirugia = $datoss['fechacirugia'];
                                                $tipodecirugia = $datoss['tipodecirugia'];
                                                // $fechayabuena = fechaok($fechacirugia);
                                                $activo = $datoss['activo'];
                                                $activo2 = $activo == 's' ? 'Abierta' : 'Cerrada';
                                                $fecha = $datoss['fecha'];
                                                $hora = $datoss['hora'];
                                                $estafecha2 = formatearFecha($fechacirugia);
                                                $mostrarestahoraa = substr($hora, 0, 5);
                                        ?>
                                                <div class="contenido-notasenf">
                                                    <div class="estafecha"><?php echo "$estafecha2 $mostrarestahoraa"; ?></div>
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
                                        }
                                        ?>
                                    </div>
                                    <a href="index.php?acc=vCargos&pid=<?php echo $pid ?>" style="font-style: italic; text-decoration:none;">Ver más...</a>
                                </div>
                            </div>
                            <div class="notas_medicas-info">
                                <div class="arriba">
                                    <h3 align='center'>INGRESOS</h3>
                                    <a href="index.php?acc=vAgregarHojaIngreso&pid=<?php echo $pid ?>">
                                        <p class="notaadd">AGREGAR INGRESO</p>
                                        <img src="./assets/img/iconos-exp/boton-agregar.png" alt="Agregar" width="30px" height="30px">
                                    </a>
                                </div>
                                <div class="consultas2 newprew">
                                    <?php
                                    $estafecha_ingreso = '';
                                    $mostrarhora_ingreso = '';
                                    $diagnostico_ingreso = '';
                                    $nombre_corto2 = '';
                                    $tiposervicio_ingreso = '';
                                    $cirugia_ingreso = '';
                                    $ultimIngreso = $obj->obtenerultimoIngreso($conx, $pid);
                                    $fecha_ingreso = null;
                                    $hora_ingreso = null;
                                    $fecha_egreso = null;
                                    $hora_egreso = null;
                                    foreach ($ultimIngreso as $ingresos) {
                                        $pid_ingreso = $ingresos['pid'];
                                        $diagnostico_ingreso = $ingresos['diagnostico'];
                                        $medico_ingreso = $ingresos['medico_nombre'];
                                        $tiposervicio_ingreso = $ingresos['tipodeservicio'];
                                        $cirugia_ingreso = $ingresos['tipodecirugia'];
                                        $fecha_ingreso = $ingresos['fecha'];
                                        $hora_ingreso = $ingresos['hora'];
                                        $fecha_egreso = $ingresos['fechaegreso'];
                                        $hora_egreso = $ingresos['horaegreso'];
                                        //faltaria calcular los dias de ingreso del paciente - pendiente
                                        date_default_timezone_set('America/El_Salvador');
                                        //
                                        $estafecha_ingreso = formatearFecha($fecha_ingreso);
                                        $mostrarhora_ingreso = substr($hora_ingreso, 0, 5);
                                        $nombres2 = explode(" ", $medico_ingreso);
                                        if (!empty($medico_ingreso)) {
                                            $nombre_corto2 = $nombres2[0] . (isset($nombres2[1]) ? " " . $nombres2[1] : "");
                                            if (empty($cirugia_ingreso)) {
                                                $cirugia_ingreso = "No tiene cirugia";
                                            }
                                        } else {
                                            $nombre_corto2 = '';
                                        }
                                    }
                                    ?>
                                    <div class="contenido-notasenf center <?php if ($ingresado == 'n') {
                                                                                echo 'pendiente';
                                                                            } else {
                                                                                echo 'realizada';
                                                                            }
                                                                            ?>">
                                        <br>
                                        <div class="estafecha"><?php echo "$estafecha_ingreso $mostrarhora_ingreso"; ?></div>
                                        <div class="diagnostico"><?php echo "Diagnostico: $diagnostico_ingreso"; ?></div>
                                        <div class="contenido-enf2"><?php echo "Médico: Dr. " . $nombre_corto2; ?></div>
                                        <div class="diagnostico"><?php echo "Servicio: $tiposervicio_ingreso"; ?></div>
                                        <div class="contenido-enf2"><?php echo "Procedimiento: $cirugia_ingreso"; ?></div>
                                        <div class="enfermera">
                                            <?php
                                            function calcularTiempoIngreso($fecha_ingreso, $hora_ingreso, $fecha_egreso = null, $hora_egreso = null)
                                            {
                                                $fecha_completa_ingreso = new DateTime($fecha_ingreso . ' ' . $hora_ingreso);

                                                if ($fecha_egreso && $hora_egreso) {
                                                    $fecha_completa_egreso = new DateTime($fecha_egreso . ' ' . $hora_egreso);
                                                    $diferencia = $fecha_completa_egreso->diff($fecha_completa_ingreso);
                                                } else { //aca agarro la fecha de hoy si no se cumple el primer if y calculo la diferencia
                                                    $fecha_actual = new DateTime('now');
                                                    $diferencia = $fecha_actual->diff($fecha_completa_ingreso);
                                                }

                                                return [
                                                    'dias' => $diferencia->d,
                                                    'horas' => $diferencia->h,
                                                    'minutos' => $diferencia->i
                                                ];
                                            }
                                            $tiempo = calcularTiempoIngreso($fecha_ingreso, $hora_ingreso, $fecha_egreso, $hora_egreso);
                                            echo "Tiempo de ingreso: {$tiempo['dias']} días, {$tiempo['horas']} horas, {$tiempo['minutos']} minutos<br>";

                                            $nombre_ase = "";
                                            $apellido_ase = "";
                                            $obt_nomasesor = $obj->ObtenerNombreAsesor($conx, $asesor);
                                            while ($data_ase = $obt_nomasesor->fetch_array()) {
                                                $nombre_ase = $data_ase['nombre'];
                                                $apellido_ase = $data_ase['apellido'];
                                            }
                                            
                                            if($nombre_ase == "" || $apellido_ase == ""){
                                                $nombre_asesor = $asesor;
                                            }else{
                                                $nombre_asesor = $nombre_ase." ".$apellido_ase;
                                            }

                                            ?>
                                            <div class="contenido-enf2"><?php echo "Cuenta Manejada por: " . $nombre_asesor; ?></div>
                                        </div>
                                    </div>
                                </div>
                                <a href="index.php?acc=vIngresoEgreso&pid=<?php echo $pid ?>" style="font-style: italic; text-decoration:none;">Ver más...</a>
                            </div>
                        </div>
                        <br>
                        <div class="divspar medicos">
                            <div class="consultas-info">
                                <div class="arriba">
                                    <h3 align='center'>CONSULTAS</h3>
                                    <a href="index.php?acc=vFormAddCita&pid=<?php echo $pid ?>">
                                        <p class="addcita">AGREGAR CITA</p>
                                        <img src="./assets/img/iconos-exp/boton-agregar.png" alt="Agregar" width="30px" height="30px">
                                    </a>
                                </div>
                                <div class="consultas2">
                                    <?php echo $citasHTML ?>
                                    <?php echo $citas_text2 ?>
                                </div>
                                <a href="index.php?acc=vCitas&pid=<?php echo $pid ?>" style="font-style: italic; text-decoration:none;">Ver más...</a>
                            </div>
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
                        <br>
                        <div class="divspar medicos">
                            <div class="notas_medicas-info">
                                <div class="hijocontainer">
                                    <div class="arriba">
                                        <h3 align='center'>NOTAS MÉDICAS</h3>
                                        <a href="index.php?acc=vHistoriaClinica&pid=<?php echo $pid ?>">
                                            <p class="notaadd">AGREGAR NOTA</p>
                                            <img src="./assets/img/iconos-exp/boton-agregar.png" alt="Agregar" width="30px" height="30px">
                                        </a>
                                    </div>
                                    <div class="contenido-medico">
                                        <div class="estafecha"><?php echo $estafecha2; ?></div>
                                        <div class="flex">
                                            <?php
                                            // para sacar el id de la primera vez
                                            $primeravezid = $obj->obtenerHistoriaClinica($conx, $pid);
                                            ?>
                                            <label class="form-label"><a href="index.php?acc=vDetalleHxClinica&id=<?php echo $primeravezid; ?>">Primera vez:</a></label>
                                            <?php $resultado2 = implode(" ", array_slice(explode(" ", $consultaPor), 0, 3)); ?>
                                            <label class="form-label">
                                                <a href="index.php?acc=vDetalleHxClinica&id=<?php echo $primeravezid; ?>">
                                                    <?php echo $resultado2 ?>
                                                </a>
                                            </label>
                                        </div>
                                        <?php echo $primeraVez_text ?>
                                    </div><br>

                                    <div class="subsecuente-medico">
                                        <div class="estafecha"><?php echo $fechaControl2; ?></div>
                                        <div class="flex">
                                            <?php
                                            // para sacar el id de subsecuente
                                            $subsecuenteid = $obj->obtenerControles($conx, $pid);
                                            foreach ($subsecuenteid as $datasub) {
                                                $idsub = $datasub['id'];
                                            }
                                            ?>
                                            <label class='form-label'><a href="index.php?acc=vDetalleControl&id=<?php echo $idsub; ?>">Subsecuente:</a></label>
                                            <?php $resultado = implode(" ", array_slice(explode(" ", $diagnostico), 0, 3)); ?>
                                            <label class='form-label'>
                                                <a href="index.php?acc=vDetalleControl&id=<?php echo $idsub; ?>">
                                                    <?php echo $resultado ?>
                                                </a>
                                            </label>
                                        </div>
                                        <?php echo $subsecuente_text ?>
                                    </div><br>

                                    <div class="interconsulta-medico">
                                        <div class="estafecha"><?php echo $fecha_interconsulta ?></div>
                                        <div class="flex">
                                            <?php
                                            // para sacar el id de interconsulta
                                            $interconsultaid = $obj->obtenerControles2($conx, $pid);
                                            foreach($interconsultaid as $datainter){
                                                $idinter = $datainter['id'];
                                            }
                                            ?>
                                            <label class='form-label'><a href="index.php?acc=vDetalleInterconsulta&id=<?php echo $idinter; ?>">Interconsulta:</a></label>
                                            <?php $resultado3 = implode(" ", array_slice(explode(" ", $diagnosticointerconsulta), 0, 6)); ?>
                                            <label class='form-label'>
                                                <a href="index.php?acc=vDetalleInterconsulta&id=<?php echo $idinter; ?>"><?php echo $resultado3 ?></a>
                                            </label>
                                        </div>
                                        <?php echo $interconsulta_text ?>
                                    </div><br>
                                    <a href="index.php?acc=vHistoriaClinica&pid=<?php echo $pid ?>" style="font-style: italic; text-decoration:none;">Ver más...</a>
                                </div>
                            </div><br>
                            <div class="notas_medicas-info">
                                <div class="altura">
                                    <div class="arriba">
                                        <h3 align='center'>SIGNOS</h3>
                                        <?php
                                        if ($gruposSignos > 0) {
                                        ?>
                                            <a href="index.php?acc=vDetalleGrupoSignos&proced=<?php echo $gruposSignos ?>">
                                                <p class="addregistro">NUEVO REGISTRO</p>
                                                <img src="./assets/img/iconos-exp/boton-agregar.png" alt="Agregar" width="30px" height="30px">
                                            </a>
                                        <?php
                                        } else {
                                        ?>
                                            <a href="index.php?acc=vGruposSignos&pid=<?php echo $pid ?>">
                                                <p class="addregistro">NUEVO REGISTRO</p>
                                                <img src="./assets/img/iconos-exp/boton-agregar.png" alt="Agregar" width="30px" height="30px">
                                            </a>
                                        <?php
                                        }
                                        ?>
                                    </div><br>

                                    <div class="signos1">
                                        <?php echo $fechaSigno2 ?>
                                        <div class="signos22">
                                            <div class="izquierdaprew">
                                                <div class="ta">
                                                    <?php
                                                    $tata2 = "$ta/$ta2 <span class='cursiva-gris'>mmHg</span>";
                                                    ?>
                                                    <div class="izquierda">
                                                        <img src='assets/img/iconos-exp/saludable.png' width='20px' height='20px' />
                                                        <label class="form-label cursiva-gris">TA:</label>
                                                    </div>
                                                    <div class="pruebaestavez">
                                                        <?php echo "<b>" . $tata2 . "</b>" ?>
                                                    </div>
                                                </div>

                                                <div class="pulso">
                                                    <?php
                                                    $pulsoo = "$pulso <span class='cursiva-gris'>lpm</span>";
                                                    ?>
                                                    <div class="izquierda">
                                                        <img src='assets/img/iconos-exp/buen-corazon.png' width='20px' height='20px' />
                                                        <label class='form-label cursiva-gris'>Pulso:</label>
                                                    </div>
                                                    <div class="pruebaestavez">
                                                        <?php echo "<b>$pulsoo</b>" ?>
                                                    </div>
                                                </div>

                                                <div class="fr">
                                                    <?php
                                                    $frr = "$fr <span class='cursiva-gris'>rpm</span>"
                                                    ?>
                                                    <div class="izquierda">
                                                        <img src='assets/img/iconos-exp/silueta-de-pulmones.png' width='20px' height='20px' />
                                                        <label class='form-label cursiva-gris'>FR:</label>
                                                    </div>
                                                    <div class="pruebaestavez">
                                                        <?php echo "<b>$frr</b>" ?>
                                                    </div>
                                                </div>

                                                <div class="temp">
                                                    <?php
                                                    $tempp = "$temp <span class='cursiva-gris'>°C</span>"
                                                    ?>
                                                    <div class="izquierda">
                                                        <img src='assets/img/iconos-exp/fiebre.png' width='20px' height='20px' />
                                                        <label class='form-label cursiva-gris'>Temp:</label>
                                                    </div>
                                                    <div class="pruebaestavez">
                                                        <?php echo "<b>$tempp</b>" ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="derechaprew">
                                                <div class="peso">
                                                    <div class="izquierda">
                                                        <img src='assets/img/iconos-exp/aumento-de-peso.png' width='20px' height='20px' />
                                                        <label class='form-label cursiva-gris'>Peso:</label>
                                                    </div>
                                                    <div class="pruebaestavez2">
                                                        <?php echo "<b>" . $peso_imprimir . "</b>" ?>
                                                    </div>
                                                </div>

                                                <div class="estatura">
                                                    <div class="izquierda">
                                                        <img src='assets/img/iconos-exp/hombre.png' width='20px' height='20px' />
                                                        <label class='form-label cursiva-gris'>Estatura:</label>
                                                    </div>
                                                    <div class="pruebaestavez2">
                                                        <?php echo "<div class='pruebaa'><b>" . $altura_imprimir . "</b></div>"; ?>
                                                    </div>
                                                </div>

                                                <div class="imc">
                                                    <?php
                                                    $imc2 = "$imc <span class='cursiva-gris'>Kg/m<sup>2</sup></span>";
                                                    ?>
                                                    <div class="izquierda">
                                                        <img src='assets/img/iconos-exp/mujer.png' width='20px' height='20px' />
                                                        <label class='form-label cursiva-gris'>IMC:</label>
                                                    </div>
                                                    <div class="pruebaestavez2">
                                                        <?php echo "<b>" . $imc2 . "</b>" ?>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div><br>
                                    <a href="index.php?acc=vGruposSignos&pid=<?php echo $pid ?>" style="font-style: italic; text-decoration:none;">Ver más...</a>
                                </div>
                            </div>
                        </div><br>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function openResponsiveHighslide(element, options) {
            const screenWidth = window.innerWidth;
            const screenHeight = window.innerHeight;
            const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
            const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

            return hs.htmlExpand(element, {
                objectType: options.objectType || 'iframe',
                width: width,
                height: height
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Swiper('.swiper', {
                // Optional parameters
                direction: 'horizontal',
                loop: false,
                slidesPerView: 3,
                spaceBetween: 10,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    // when window width is <= 480px
                    480: {
                        slidesPerView: 4,
                        spaceBetween: 10
                    },
                    // when window width is <= 640px
                    640: {
                        slidesPerView: 5,
                        spaceBetween: 20
                    }
                }
            });
        });
    </script>
</body>

</html>