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
    <link rel="stylesheet" href="assets/css/pacientes/new_exp.css">
</head>

<body>
    <?php
    $ahoritaconectado = $_SESSION['vsUser'];
    ?>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php

            if ($respexistencia == 0) {
                echo "<br /><div align='center'>Lo sentimos, no existe este paciente. Intente una <a href='buscarexp.php'>Nueva Búsqueda</a></div><br />";
            } else {
                //fotografia
                if ($resverfoto == 0) {
                    $foto = "<img src='./assets/images/unknown.jpg' border='0'>";
                } else {
                    $nombrefoto = unresmas($verfoto, 0);
                    $nombreestafoto = "avatars/$nombrefoto";
                    $foto = "<a href='avatars/" . $nombrefoto . "' class='highslide' onclick='return hs.expand(this)'>
                        <img src='resize.php?filename=$nombreestafoto&width=150&height=150' border='0'/>
                    </a>";
                }

                if ($rescantidadnotas > 0) {
                    $notaslink = "index.php?acc=vGrupoNotas&proced=$getultimanota";
                } else {
                    $notaslink = "index.php?acc=vNotas&pid=$pid";
                }

                if ($rescantidadsignos > 0) {
                    $signoslink = "./index.php?acc=vGruposSignos&pid=$pid";
                } else {
                    $signoslink = "./index.php?acc=vGruposSignos&pid=$pid";
                }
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
                    error_reporting(0);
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
                    if ($causaprimeravisita == "") {
                        $mostrarcausaprimeravisita = "";
                    } else {
                        $mostrarcausaprimeravisita = "<span class='contenu'><br />Consulta por:</span>&nbsp;<span class='contenu1'>" . $causaprimeravisita . "</span><br/><br/>";
                    }
                    $mostrarnombre1 = "<span class='contenu'><br />Primer Nombre:</span>&nbsp;<span class='contenu1'>" . $nombre1 . "</span><br/>";

                    $mostrarapellido1 = "<span class='contenu'><br />Primer Apellido:</span>&nbsp;<span class='contenu1'>" . $apellido1 . "</span><br/>";

                    $mostrarregistrofecha = "<span class='contenu'>" . $nombre1 . " " . $apellido1 . " fue registrado el</span>&nbsp;<span class='contenu1'>" . fechanice($registrofecha) . "</span>";

                    $mostrarregistrohora = "<span class='contenu'> a las</span>&nbsp;<span class='contenu1'>" . $registrohora . " Hrs.</span>";

                    $mostrarexpsist = "<span class='contenu'>Expediente en el Sistema:</span>&nbsp;<span class='contenu1'>" . $pid . "</span>";

                    $mostrarexpalternativo = "<span class='contenu'> - Alternativo:</span>&nbsp;<span class='contenu1'>" . $expediente . "</span>";
                    if ($nombre2 == "") {

                        $mostrarnombre2 = "";
                    } else {

                        $mostrarnombre2 = "<span class='contenu'><br />Segundo Nombre:</span>&nbsp;<span class='contenu1'>" . $nombre2 . "</span><br/>";
                    }

                    if ($apellido2 == "") {

                        $mostrarapellido2 = "";
                    } else {

                        $mostrarapellido2 = "<span class='contenu'><br />Segundo Apellido:</span>&nbsp;<span class='contenu1'>" . $apellido2 . "</span><br/>";
                    }



                    if ($sexo == "") {

                        $mostrarsexo = "";
                    } else {

                        $mostrarsexo = "<span class='contenu'><br />Sexo:</span>&nbsp;<span class='contenu1'>" . $sexo . "</span> ";
                    }



                    if ($fechanac == "0000-00-00") {

                        $mostrarfechanac = "";
                    } else {

                        $mostrarfechanac = "<span class='contenu'><br />Fecha de Nacimiento:</span>&nbsp;<span class='contenu1'>" . fechanice($fechanac) . "</span><br/>";
                    }



                    if ($email == "") {

                        $mostrarelmail = "";
                    } else {

                        $mostrarelmail = "<span class='contenu'><br />Email:</span>&nbsp;<span class='contenu1'>" . $email . "</span><br/>";
                    }



                    if ($codigopostal == "") {

                        $mostrarcodigopostal = "";
                    } else {

                        $mostrarcodigopostal = "<span class='contenu'><br />Código Postal:</span>&nbsp;<span class='contenu1'>" . $codigopostal . "</span><br/>";
                    }



                    if ($departamento == "") {

                        $mostrardepartamento = "";
                    } else {

                        $mostrardepartamento = "<span class='contenu'><br />Departamento:</span>&nbsp;<span class='contenu1'>" . $departamento . "</span><br/>";
                    }



                    if ($ciudad == "") {

                        $mostrarciudad = "";
                    } else {

                        $mostrarciudad = "<span class='contenu'><br />Ciudad:</span>&nbsp;<span class='contenu1'>" . $ciudad . "</span><br/>";
                    }





                    if ($direccion == "") {

                        $mostrardireccion = "";
                    } else {

                        $mostrardireccion = "<span class='contenu'><br />Dirección:</span>&nbsp;<span class='contenu1'>" . $direccion . "</span><br/>";
                    }



                    if ($ocupacion == "") {

                        $mostrarocupacion = "";
                    } else {

                        $mostrarocupacion = "<span class='contenu'><br />Ocupación:</span>&nbsp;<span class='contenu1'>" . $ocupacion . "</span><br/>";
                    }



                    if ($telefono == "") {

                        $mostrartelefono  = "";
                    } else {

                        $mostrartelefono  = "<span class='contenu'><br />Teléfono Casa:</span>&nbsp;<span class='contenu1'>" . $telefono . "</span><br/>";
                    }



                    if ($celular == "") {

                        $mostrarcelular = "";
                    } else {

                        $mostrarcelular = "<span class='contenu'><br />Celular:</span>&nbsp;<span class='contenu1'>" . $celular . "</span><br/>";
                    }



                    if ($teloficina == "") {

                        $mostrarteloficina = "";
                    } else {

                        $mostrarteloficina = "<span class='contenu'><br />Teléfono Oficina:</span>&nbsp;<span class='contenu1'>" . $teloficina . "</span><br/>";
                    }

                    if ($referidopor == "") {

                        $mostrarreferidopor = "";
                    } else {

                        $mostrarreferidopor = "<span class='contenu'><br />Referido por:</span>&nbsp;<span class='contenu1'>" . $referidopor . "</span> <span class='contenu'>Especifique:</span>&nbsp;<span class='contenu1'>" . $referidoporespecifique . "</span><br/>";
                    }

                    if ($checkroll == "m") {

                        if ($checkroll2 != "Enfermera") {

                            $mostrartelefono  = "";

                            $mostrarcelular  = "";

                            $mostrarteloficina = "";

                            $mostrardireccion = "";

                            $mostrarelmail = "";
                        }
                    }
                    $nombres = $nombre1 . " " . $nombre2;

                    $apellidos = $apellido1 . " " . $apellido2;



                    $nombres = substr($nombres, 0, 29);

                    $apellidos = substr($apellidos, 0, 29);
                    if ($fechanac == "0000-00-00") {

                        $mostraredad = "Edad sin establecer";
                    } else {

                        $mostraredad = calcage($fechanac) . " años";
                    }



                    $registroel = fechanice($datos['registrofecha']);
                    //------------------ CODIGO PARA CELULARES -----------------------------

                    $celular = $datos['celular'];

                    $firstcelular = substr($celular, 0, 1);



                    if ($celular != "" && is_numeric($celular) && $firstcelular == "7" && strlen($celular) == 8) {

                        $celularr = substr($celular, 0, 4);

                        $getempresa = mysqli_query($conx, "select empresa from celulares where '$celularr' between desde and hasta");

                        $empresa = unresmas($getempresa, 0);



                        if ($empresa != "Movistar") {



                            $mostrarsms = <<<MOSTRARMENSAJITO

                                <b>Enviar SMS al $celular</b><br />

                                <form>

                                <textarea maxlength='120' onkeyup='return ismaxlength(this)' id='mensajesms'>

                                </textarea><br />

                                <input type='hidden' id='empresasms' value='$empresa'>

                                <input type='hidden' id='celularsms' value='$celular'>

                                <input type='button' value='Enviar SMS' id='botonsms' onclick='enviarsms(this.form)' >

                                </form>

                                <div id='divsms'></div>

                                

                            MOSTRARMENSAJITO;
                        } else { // del if($empresa != "Movistar"



                            $mostrarsms = <<<MOSTRARMENSAJITO

                                <b>Enviar SMS al $celular</b><br /><br />

                                

                                Lo sentimos, el número de celular pertenece a Movistar

                                

                                

                            MOSTRARMENSAJITO;
                        } // del if($empresa != "Movistar"

                    } else { // del if($celular != "" &&



                        $mostrarsms = <<<MOSTRARMENSAJITO

                            <span class='smserror'><br/>Por favor, verifique que el número de celular esté ingresado en el sistema y esté bien escrito.</span>

                        MOSTRARMENSAJITO;
                    } // del if($celular != "" &&



                    // -----------------------------------------------------------------------





                    // ----------------------------- PARA EL CORREO -------------------------



                    $estecorreo = $datos['email'];



                    if ($estecorreo != "") {



                        $mostrarcorreo = <<<MOSTRAREMAIL

                            <form>

                            Asunto: <input type='text' id='titulocorreo' name='titulocorreo' >

                            <div>Mensaje del correo:

                            <textarea id='mensajecorreo' >

                            </textarea><br/>

                            <input type='hidden' id='estecorreo' name='estecorreo' value='$estecorreo'>

                            <input type='button' value='Enviar Correo' id='botoncorreo' onclick='enviarestecorreo(this.form)' ></div>

                            </form>

                            <div id='divcorreo'></div>

                        MOSTRAREMAIL;
                    } else {

                        $mostrarcorreo = <<<MOSTRAREMAIL

                            $nombre1 No tiene asignado ningún Correo Electrónico.

                        MOSTRAREMAIL;
                    }
                    // ----------------------------------------------------------------------
                } //fin while

                $paiss = "<b class='paistext'>" . getpais($birthcountry) . "</b>";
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
                $ultimosDigitosAno = substr($registrofecha, 2, 2);
                $pid2 = "<b> Expediente: " . $pid . "-" . $ultimosDigitosAno . "</b>";
                // iconos 
                $ingreso_icon = "<img src='./assets/img/iconos-exp/ingreso.png' border='0'><p>INGRESOS</p>";
                $indicaciones_icon = "<img src='./assets/img/iconos-exp/indicaciones.png' border='0'><p>INIDACIONES</p>";
                $notas_enf_icon = "<img src='./assets/img/iconos-exp/notas_enf.png' border='0'><p>NOTAS ENF</p>";
                $signos_vitales_icon = "<img src='./assets/img/iconos-exp/signos_vitales.png' border='0'><p>SIGNOS VIT</p>";
                $reportes_op_icon = "<img src='./assets/img/iconos-exp/reportes_op.png' border='0'><p>REPORTES OP</p>";
                $imagenes_icon = "<img src='./assets/img/iconos-exp/imagenes.png' border='0'><p>IMAGENES</p>";
                $documentos_icon = "<img src='./assets/img/iconos-exp/documentos.png' border='0'><p>DOCUMENTOS</p>";
                $examen_lab_icon = "<img src='./assets/img/iconos-exp/examen_lab.png' border='0'><p>EXAMEN LAB</p>";
                $gabinete_icon = "<img src='./assets/img/iconos-exp/gabinete.png' border='0'><p>GABINETE</p>";
                $recetas_icon = "<img src='./assets/img/iconos-exp/recetas.png' border='0'><p>RECETAS</p>";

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
                // consulta de primera vez exp 
                $primerahx = $obj->primeraVez($conx, $pid);
                // $primeracount = count($primerahx);
                if (!empty($primerahx)) { // Verifica si el arreglo no está vacío
                    // Recorre todos los resultados (aunque en este caso solo habrá uno)
                    foreach ($primerahx as $datoshx) {
                        $consultaPor = $datoshx['consulta_por'];
                        $creadoPor = $datoshx['usuario'];
                        $estafecha = $datoshx['fecha'];
                    }
                    function formatearFecha($fechaOriginal)
                    {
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
                    $primera = "<label class='form-label'>1a vez:</label>";
                    $nom_medico = $obj->selectMedico($conx, $creadoPor);
                    $creadoPor1 = "<p class='nmedico'>Dr." . $nom_medico . "</p>";
                    $consultaPor1 = "<label class='form-label'>$consultaPor</label>";
                } else {
                    $primera = "<label class='form-label'>No hay registros de 1a vez</label>";
                }
                //subsecuentes
                $subsecuente = $obj->obtenerControles($conx, $pid);
                if (!empty($subsecuente)) {
                    foreach ($subsecuente as $datosControl2) {
                        $idControl = $datosControl2['id'];
                        $fechaControl = $datosControl2['fecha'];
                        $tipoControl = $datosControl2['tipo_control'];
                        $creadoPor3 = $datosControl2['usuario'];
                        $diagnostico = $datosControl2['evolucion'];
                    }
                    $fechaControl2 = formatearFecha($fechaControl);
                    $subsecuente_text = "<label class='form-label'>Subsecuente:</label>";

                    $nom_medico_sub = $obj->selectMedico($conx, $creadoPor3);

                    $creadoPor2 = "<p class='nmedico'>Dr." . $nom_medico_sub . "</p>";
                    $consultaPor2 = "<label class='form-label'>$diagnostico</label>";
                } else {
                    $subsecuente_text = "<label class='form-label'>No hay registros de subsecuente</label>";
                }

                //interconsulta
                $interconsulta = $obj->obtenerControles2($conx, $pid);
                if (!empty($interconsulta)) {
                    foreach ($interconsulta as $datosControl2i) {
                        $idControlinterconsulta = $datosControl2i['id'];
                        $fechaControlinterconsulta = $datosControl2i['fecha'];
                        $tipoControlinterconsulta = $datosControl2i['tipo_control'];
                        $creadoPor3interconsulta = $datosControl2i['usuario'];
                        $diagnosticointerconsulta = $datosControl2i['evolucion'];
                    }

                    $fecha_interconsulta = formatearFecha($fechaControlinterconsulta);
                    $interconsulta_text = "<label class='form-label'>Interconsulta:</label>";

                    $nom_medico_sub_interconsulta = $obj->selectMedico($conx, $creadoPor3);

                    $creadoPor_interconsulta = "<p class='nmedico'>Dr." . $nom_medico_sub_interconsulta . "</p>";
                    $consultaPor_interconsulta = "<label class='form-label'>$diagnosticointerconsulta</label>";
                } else {
                    $interconsulta_text = "<label class='form-label'>No hay registros de Interconsulta</label>";
                }

                //signos vitales
                $peso_text = "<img src='assets/img/iconos-exp/aumento-de-peso.png' width='30px' height='30px'/> <label class='form-label'>Peso:</label>";
                $estatura_text = "<img src='assets/img/iconos-exp/hombre.png' width='30px' height='30px'/> <label class='form-label'>Estatura:</label>";
                $imc_text = "<img src='assets/img/iconos-exp/mujer.png' width='30px' height='30px'/> <label class='form-label'>IMC:</label>";
                $ta_text = "<img src='assets/img/iconos-exp/saludable.png' width='30px' height='30px'/> <label class='form-label'>TA:</label>";
                $pulso_text = "<img src='assets/img/iconos-exp/buen-corazon.png' width='30px' height='30px'/> <label class='form-label'>Pulso:</label>";
                $fr_text = "<img src='assets/img/iconos-exp/silueta-de-pulmones.png' width='30px' height='30px'/> <label class='form-label'>FR:</label>";
                $temp_text = "<img src='assets/img/iconos-exp/fiebre.png' width='30px' height='30px'/> <label class='form-label'>Temp:</label>";


                $gruposSignos = $obj->obtenerGruposSignos($conx, $pid);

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
                } else {
                    $prueba = "no hay nada";
                }
                //peso y altura
                $resultado2 = $obj->ObtenerPesoAltura3($conx, $pid);
                $peso_imprimir = null;
                $altura_imprimir = null;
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
                            $peso_imprimir = "<label class='form-label imprimirtext'>$peso_libras1 Lbs.</label>";
                            $altura_imprimir = "<label class='form-label imprimirtext'>$altura_cm1 cm.</label>";
                        } else if ($selector2 == "sistnum1") {
                            $peso_imprimir = "<label class='form-label imprimirtext'>$peso_libras1 Lbs.</label>";
                            $altura_imprimir = "<label class='form-label imprimirtext'>$altura_pies2 Pies y $altura_pulgadas2 Pul.</label>";
                        } else if ($selector2 == "sistnum2") {
                            $peso_imprimir = "<label class='form-label' imprimirtext>$peso_kg3 Kg.</label>";
                            $altura_imprimir = "<label class='form-label imprimirtext'>$altura_cm3 cm.</label>";
                        }
                    }
                }else{
                    $prueba = "no hay nada";
                }
                $imc_text2 = "<label class='form-label imprimirtext'>Kg/m<sup>2</sup></label>";
                $ta_text2 = "<label class='form-label imprimirtext'>mm. Hg.</label>";
                $lpm2 = "<label class='form-label imprimirtext'>lpm</label>";
                $rpm2 = "<label class='form-label imprimirtext'>rpm</label>";
                $temp2 = "<label class='form-label imprimirtext'>°C</label>";


                //consultas
                $citas = $obj->ObtenerCantCitas($conx, $pid);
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
                        $citasHTML .= <<<CITAS
                            <div class='citas-ind $class'>
                                <div class='fecha'>$fechaCita2</div>
                                <div class='form-label'>$motivoCita</div>
                                <div class='doctor'>Dr. $doctorCita2</div>
                            </div><br>
                        CITAS;
                    }
                } else {
                    $citas_text2 = "<b>No hay consultas para este paciente</b>";
                }
                //cirugias
                $cirugias = $obj->ObtenerCantCirugias($conx, $pid);
                if (!empty($cirugias)) {
                    $cirugiasHTML = '';
                    $validacionCirugias = $obj->getCirugiasByPid($conx, $pid);

                    foreach ($cirugias as $datosCirugia) {
                        $fechaCirugia = $datosCirugia['fechacirugia'];
                        $doctorCirugia = $datosCirugia['cirujanoprincipal'];
                        $motivoCirugia = $datosCirugia['tipodecirugia'];

                        // Buscar el estado de esta cirugía en $validacionCirugias
                        $estadoCirugia = 'pendiente'; // Estado por defecto
                        foreach ($validacionCirugias as $validacion) {
                            if ($validacion['id'] == $datosCirugia['id']) {
                                $estadoCirugia = strtolower($validacion['estado']);
                                break;
                            }
                        }

                        // Determinar la clase basada en el estado
                        $class = match ($estadoCirugia) {
                            'pendiente' => 'pendiente',
                            'en progreso' => 'en-progreso',
                            'finalizada' => 'realizada',
                            default => 'pendiente'
                        };

                        $fechaCirugia2 = formatearFecha($fechaCirugia);
                        $doctorCirugia2 = $obj->selectMedico($conx, $doctorCirugia);

                        $cirugiasHTML .= <<<CITAS
                            <div class='citas-ind $class'>
                                <div class='fecha'>$fechaCirugia2</div>
                                <div class='form-label'>$motivoCirugia</div>
                                <div class='doctor'>Dr. $doctorCirugia2</div>
                            </div><br>
                        CITAS;
                    }
                } else {
                    $cirugias_text2 = "<b>No hay cirugías para este paciente</b>";
                }

                $parte1 = <<<UNO
                <div class='contenedor-exp'>
                    <div class="nombre-persona">
                        <h2 class='form-title'>$nombre1 $apellido1</h2>
                        $foto
                    </div>
                    <div class="contenedor-exp-inferior">
                        <div class="divspar">
                            <div class="primero">$paiss $imgpais</div>
                            <div class="segundo">$pid2</div>
                            <div class="tercero">$mostraredad</div>
                        </div>
                    </div><br>
                    <div class="accesosdirectos">
                        <div class="ingreso" align='center'>$ingreso_icon</div>
                        <div class="indicaciones" align='center'>$indicaciones_icon</div>
                        <div class="notasEnf" align='center'>$notas_enf_icon</div>
                        <div class="signos" align='center'>$signos_vitales_icon</div>
                        <div class="reportes_op" align='center'>$reportes_op_icon</div>
                        <div class="imagenes" align='center'>$imagenes_icon</div>
                        <div class="documentos" align='center'>$documentos_icon</div>
                        <div class="examen_lab" align='center'>$examen_lab_icon</div>
                        <div class="gabinete" align='center'>$gabinete_icon</div>
                        <div class="recetas" align='center'>$recetas_icon</div>
                    </div>
                    $swiperJS
                    <div class="contenedor-info">
                        <div class="divspar medicos">
                            <div class="notas_medicas-info">
                                <h3 align='center'>NOTAS MÉDICAS</h3>
                                <div class="contenido-medico">
                                    <div class="estafecha"> $estafecha2 </div>
                                    $primera $consultaPor1 $creadoPor1
                                </div><br>
                                <div class="subsecuente-medico">
                                    <div class="estafecha">$fechaControl2</div>
                                    $subsecuente_text $consultaPor2 $creadoPor2
                                </div><br>
                                <div class="interconsulta-medico">
                                    <div class="estafecha">$fecha_interconsulta</div>
                                    $interconsulta_text $consultaPor_interconsulta $creadoPor_interconsulta
                                </div><br>
                                <a href="index.php?acc=vHistoriaClinica&pid=$pid" style="font-style: italic; text-decoration:none;">Ver más...</a>
                            </div><br>
                            <div class="notas_medicas-info">
                                <h3 align='center'>SIGNOS</h3>
                                <div class="signos1">
                                    <div class="peso">$peso_text $peso_imprimir</div>

                                    <div class="estatura">$estatura_text $altura_imprimir</div>

                                    <div class="imc">$imc_text $imc $imc_text2</div>

                                    <div class="ta">$ta_text $ta/$ta2 $ta_text2</div>

                                    <div class="pulso">$pulso_text $pulso $lpm2</div>

                                    <div class="fr" >$fr_text $fr $rpm2</div>

                                    <div class="temp">$temp_text $temp $temp2</div>
                                </div><br>
                                <a href="index.php?acc=vDetalleGrupoSignos&proced=$gruposSignos" style="font-style: italic; text-decoration:none;">Ver más...</a>
                            </div>
                        </div><br>
                        <div class="divspar medicos">
                            <div class="consultas-info">
                                <h3 align='center'>CONSULTAS</h3>
                                <div class="consultas2">
                                    $citasHTML
                                    $citas_text2
                                </div>
                            </div><br>
                            <div class="consultas-info">
                                <h3 align='center'>CIRUGÍAS</h3>
                                <div class="consultas2">
                                    $cirugiasHTML
                                    $cirugias_text2
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                UNO;
                echo $parte1;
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