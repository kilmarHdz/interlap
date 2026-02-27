<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    $contenido = <<<CONT

        <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

        <html xmlns="http://www.w3.org/1999/xhtml">

        <head>

        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <title>Imprimir Reporte Operatorio - Cirugía</title>



        <style type="text/css">

            body{

                font-family:Arial, Helvetica, sans-serif;

                font-size:12px;

                color: #000000;

                top-margin:0px;

            }



            .recuadrogris {

                border-radius: 9px;

                border: solid 1px #000000;

                padding:5px 5px 5px 5px;

                width:710px;

            }



            .recuadro {

                border-radius: 8px;

                border: solid 1px #000000;

                padding:5px 5px 5px 5px;

                width:690px;

            }



            .establa{

                border: solid 1px #000;

                padding:1px 1px 1px 1px;

            }

        </style>



        </head>

        <body>

    CONT;



    if (array_key_exists('id',$_POST) && $_POST['id']!=""){

        $id = $_POST['id'];

        $id = (int)($id);



        $tiempoan = $_POST['tiempoan'];

        $tiempoop = $_POST['tiempoop'];



        $checkgastos = mysqli_num_rows(mysqli_query($conx,"select id from gastosdeinsumos where reporte='$id'"));



        $infodelcontrol = mysqli_query($conx,"select * from operatorio where id='$id'");

        $resinfodelcontrol = mysqli_num_rows($infodelcontrol);



        if($resinfodelcontrol == 0){

            exit();

        }else{

            while($datosdelcontrol = mysqli_fetch_array($infodelcontrol)){

                $id = $datosdelcontrol['id'];

                $pid = $datosdelcontrol['pid'];

                $fecha_cirugia = $datosdelcontrol['fecha'];

                $hora_reporte = $datosdelcontrol['hora'];

                $fecha_reporte = $datosdelcontrol['fecha_reporte'];

                $esteuser = $datosdelcontrol['usuario'];

                $cirujano = $datosdelcontrol['cirujano'];

                $primer_ayudante = $datosdelcontrol['primer_ayudante'];

                $segundo_ayudante = $datosdelcontrol['segundo_ayudante'];

                $nombre_anestesiologo = $datosdelcontrol['anestesiologo'];

                $instrumentista = $datosdelcontrol['instrumentista'];

                $anestesiadesdee = $datosdelcontrol['anestesiadesdee'];

                $anestesiahastaa = $datosdelcontrol['anestesiahastaa'];

                $operatoriodesdee = $datosdelcontrol['operatoriodesdee'];

                $operatoriohastaa = $datosdelcontrol['operatoriohastaa'];

                $otracirugia = $datosdelcontrol['otracirugia'];

                $codigo = $datosdelcontrol['codigo'];

                $postoperatorio = $datosdelcontrol['postoperatorio'];

                $hallazgo = $datosdelcontrol['hallazgo'];

                $tecnica = $datosdelcontrol['tecnica'];

                $drenajes = $datosdelcontrol['drenajes'];

                $especimenes = $datosdelcontrol['especimenes'];

                $habitacion = $datosdelcontrol['habitacion'];

                $registro = $datosdelcontrol['registro'];

                $observaciones = $datosdelcontrol['observaciones'];

                $dxpreopnew = $datosdelcontrol['dxpreopnew'];

                $preoperatorio = $datosdelcontrol['preoperatorio'];

            }



            $nombreusuario = "select nombre,apellido from usuarios where login='$esteuser'";

            $nombreusuario2 = mysqli_query($conx,$nombreusuario);

            $resnombreusuario = mysqli_num_rows($nombreusuario2);



            if($resnombreusuario > 0){

                while($esteusuario = mysqli_fetch_array($nombreusuario2)){

                    $nombre = $esteusuario['nombre'];

                    $apellido = $esteusuario['apellido'];

                    $mostrarusuario = $nombre." ".$apellido;

                }

            }else{

                $mostrarusuario = "";

            }



            $pexistencia = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2,fechanac,sistemanum,estaturacm0,pesoactuallbs0,estaturapies,estaturapulgadas,pesoactuallbs,estaturacm,pesoactualkg,pesoideal,porcentajedegrasa,nuevocuestionarioid from pacientes where pid='$pid'");

            $respexistencia = mysqli_num_rows($pexistencia);



            if ($respexistencia == 0){



            }else{

                while($info = mysqli_fetch_array($pexistencia)){

                    $nombre1 = $info['nombre1'];

                    $nombre2 = $info['nombre2'];

                    $apellido1 = $info['apellido1'];

                    $apellido2 = $info['apellido2'];

                    $fechanac = $info['fechanac'];

                    $sistemanum = $info['sistemanum'];

                    $estaturacm0 = $info['estaturacm0'];

                    $pesoactuallbs0 = $info['pesoactuallbs0'];

                    $estaturapies = $info['estaturapies'];

                    $estaturapulgadas = $info['estaturapulgadas'];

                    $pesoactuallbs = $info['pesoactuallbs'];

                    $estaturacm = $info['estaturacm'];

                    $pesoactualkg = $info['pesoactualkg'];

                    $pesoideal = $info['pesoideal'];

                    $porcentajedegrasa = $info['porcentajedegrasa'];

                    $nuevocuestionarioid = $info['nuevocuestionarioid'];

                }



                $edad = calcage($fechanac);

                if($edad == 0){

                    $mostraredad = "Menos de 1 año";

                }else{

                    if($edad < 0){

                        $mostraredad = "No def.";

                    }else{

                        $mostraredad = $edad." Años";

                    }

                }



                if($sistemanum == "sistnum0"){

                    $estatm = $estaturacm0/100;

                    $estatcuad = $estatm * $estatm;

                    $pesoact = $pesoactuallbs0/(2.2);

                    $imcc = $pesoact/$estatcuad;

                    $imcc = number_format($imcc, 1, '.', '');

                }



                if($sistemanum == "sistnum1"){

                    $cuantaspulgadas = $estaturapies*12;

                    $alturatotal = $cuantaspulgadas + $estaturapulgadas;

                    $estaturacuad = $alturatotal * $alturatotal;

                    $imcc = $pesoactuallbs/$estaturacuad*703;

                    $imcc = number_format($imcc, 1, '.', '');

                }



                if($sistemanum == "sistnum2"){

                    $estatm = $estaturacm/100;

                    $estatcuad = $estatm * $estatm;

                    $imcc = $pesoactualkg/$estatcuad;

                    $imcc = number_format($imcc, 1, '.', '');

                }



                $versiexiste = "select * from primeraciru where pid='$pid'";

                $versiexiste2 = mysqli_query($conx,$versiexiste);

                $resversiexiste = mysqli_num_rows($versiexiste2);



                if($resversiexiste == 0){

                    $complementodiagnostico1acirugia = "";

                }else{

                    while($datos1acirugia = mysqli_fetch_array($versiexiste2)){

                        $complementodiagnostico1acirugia = $datos1acirugia['complementodiagnostico1a'];

                    }

                }



                if($nuevocuestionarioid != ""){

                    $datoscuestionario = mysqli_query($conx,"select * from cuestionario2 where id='$nuevocuestionarioid'");

                    $resdatoscuestionario = mysqli_num_rows($datoscuestionario);



                    if($resdatoscuestionario == 0){



                    }else{

                        while($datos = mysqli_fetch_array($datoscuestionario)){

                            $diabetes = trim($datos['diabetes']);

                            $hipertension = trim($datos['hipertension']);

                            $grasas = trim($datos['grasas']);

                            $articulares = trim($datos['articulares']);

                            $ronca = trim($datos['ronca']);

                            $seduerme = trim($datos['seduerme']);

                        }

                    }

                }else{

                    $diabetes = "";

                    $hipertension = "";

                    $grasas = "";

                    $articulares = "";

                    $ronca = "";

                    $seduerme = "";

                }



                $vercirugiafecha = unresmas(mysqli_query($conx,"select max(fechacirugia) from cirugias where pid='$pid'"),0);



                $vercirugiaid = "select id from cirugias where fechacirugia='$vercirugiafecha' and pid='$pid'";

                $vercirugiaid2 = mysqli_query($conx,$vercirugiaid);

                $resvercirugiaid = mysqli_num_rows($vercirugiaid2);



                if($resvercirugiaid == 0){



                }else{

                    $cirugiaid = unresmas($vercirugiaid2,0);



                    $infocirugia = "select * from cirugias where id='$cirugiaid'";

                    $infocirugia2 = mysqli_query($conx,$infocirugia);



                    while($datoscirugia = mysqli_fetch_array($infocirugia2)){

                        $fechacirugia = $datoscirugia['fechacirugia'];

                        $fechabuena = fechaok($fechacirugia);



                        $desde = $datoscirugia['desde'];

                        $hasta = $datoscirugia['hasta'];



                        $tipodecirugia = $datoscirugia['tipodecirugia'];

                        $cirujanoprincipal = $datoscirugia['cirujanoprincipal'];

                        $primerayudante = $datoscirugia['primerayudante'];

                        $segundoayudante = $datoscirugia['segundoayudante'];

                        $anestesiologo = $datoscirugia['anestesiologo'];

                        $enfermera = $datoscirugia['enfermera'];

                        $hospital = $datoscirugia['hospital'];

                    }



                    /*$nombrecirujano = unresmas(mysqli_query($conx,"select nombre from medicos where login='$cirujanoprincipal'"),0);



                    if($primerayudante != ""){

                        $nombreprimer = unresmas(mysqli_query($conx,"select nombre from medicos where login='$primerayudante'"),0);

                    }else{

                        $nombreprimer = "";

                    }



                    if($segundoayudante != ""){

                        $nombresegundo = unresmas(mysqli_query($conx,"select nombre from medicos where login='$segundoayudante'"),0);

                    }else{

                        $nombresegundo = "";

                    }



                    if($anestesiologo != ""){

                        $nombreanestesiologo = unresmas(mysqli_query($conx,"select nombre from medicos where login='$anestesiologo'"),0);

                    }else{

                        $nombreanestesiologo = "";

                    }



                    if($enfermera != ""){

                        $nombreenfermera = unresmas(mysqli_query($conx,"select nombre from medicos where login='$enfermera'"),0);

                    }else{

                        $nombreenfermera = "";

                    }*/



                    $contenido .= "<div align='center'><img src='https://huespedelsalvador.com/INTERLAP-MVC/sistema/assets/images/logomini.jpg' border='0'></div>";

                    $contenido .= "<div align='center' style='font-size:16px;'><b>REPORTE OPERATORIO</b></div><br />";



                    $contenido .= <<<INFODELACIRUGIA

                        <b>Cirujano:</b> $cirujano - <b>1er. Ayudante:</b> $primer_ayudante 

                    INFODELACIRUGIA;



                    if($segundo_ayudante != ""){

                        $contenido .= "- <b>2o. Ayudante:</b> $segundo_ayudante";

                    }



                    $contenido .= "<br />";



                    if($instrumentista != ""){

                        $contenido .= "<b>Instrumentista:</b> $instrumentista";

                    }else{

                        $contenido .= "<b>Instrumentista:</b> ____________________________";

                    }



                    $contenido .= <<<INFODELACIRUGIA

                        <b>Anestesia:</b> $nombre_anestesiologo<br />

                    INFODELACIRUGIA;

                                

                    $contenido .= "<b>Fecha de la Cirugía: </b>".fechaok($fecha_cirugia)."<br />";



                    $contenido .= <<<INFODELACIRUGIA

                        <b>Tiempo de Anestesia:</b> <span id="tiempoanestesia">$tiempoan</span> - <b>H. Inicio:</b> $anestesiadesdee Hrs. - <b>H. Final:</b> $anestesiahastaa Hrs.

                        <br />

                        <b>Tiempo Operatorio:</b> <span id="tiempooperatorio">$tiempoop</span> - <b>H. Inicio:</b> $operatoriodesdee Hrs. - <b>H. Final:</b> $operatoriohastaa Hrs.<br />

                    INFODELACIRUGIA;

                }



                $contenido .= "<b>Dx Preoperatorio</b> $preoperatorio. ";

                $contenido .= " ";





                $contenido .= "$dxpreopnew";

                $contenido .= "<br />";



                if($resvercirugiaid > 0){

                    $contenido .= "<b>Operación practicada: </b> $tipodecirugia + $otracirugia ";

                }else{



                }

                $contenido .= "<b>Código:</b> $codigo<br />";



                $contenido .= "<b>Diagnóstico Post-Operatorio: </b> ";

                $contenido .= $postoperatorio;



                $contenido .= "<br /><br />";



                $contenido .= "<b>Hallazgos Operatorios: </b>$hallazgo<br /><br />";



                $contenido .= "<b>Drenajes:</b> $drenajes<br /><b>Especímenes remitidos al Lab.</b> $especimenes <br /><br />";



                $contenido .= "<b>Descripción de Tecnicas Quirurgicas: </b>$tecnica<br />";

                $contenido .= "<br />";



                $contenido .= "<table><tr>";

                $contenido .= "<td width='500'>&nbsp;</td><td align='center'><br /><br />";

                $contenido .= "_____________________________<br />";

                $contenido .= $mostrarusuario;

                $contenido .= "</td></tr></table>";



                $contenido .= "<div class='recuadrogris'>";

                $contenido .= "<b>ESQUEMAS</b><br />";



                if($tipodecirugia == "Manga Gastrica Laparoscopica"){

                    $contenido .= "<div align='center'><img src='https://huespedelsalvador.com/INTERLAP-MVC/sistema/assets/images/manga.jpg' border='0'></div>";

                }else{

                    if($tipodecirugia == "Bypass Gastrico Laparoscopico"){

                        $contenido .= "<div align='center'><img src='https://huespedelsalvador.com/INTERLAP-MVC/sistema/assets/images/bypass.jpg' border='0'></div>";

                    }else{

                        if($tipodecirugia == "Plicatura Gastrica Laparoscopico"){

                            $contenido .= "<div align='center'><img src='https://huespedelsalvador.com/INTERLAP-MVC/sistema/assets/images/plicatura.jpg' border='0'></div>";

                        }else{

                            if($tipodecirugia == "Colecistectomia Laparoscopica"){

                                $contenido .= "<div align='center'><img src='https://huespedelsalvador.com/INTERLAP-MVC/sistema/assets/images/vesicula.jpg' border='0'></div>";

                            }else{

                                $contenido .= "<br /><br /><br /><br /><br /><br /><br />";

                            }

                        }

                    }

                }



                $contenido .= "</div>";



                $contenido .= "<table><tr><td valign='top'><img src='https://huespedelsalvador.com/INTERLAP-MVC/sistema/assets/images/logomini.jpg' border='0'></td><td valign='top' align='center' width='500'></td></tr></table>";



                $contenido .= "<b>Nombre del paciente: </b> $nombre1 $nombre2 $apellido1 $apellido2 - <b>No. de habitación:</b> $habitacion<br /><b>Fecha del Reporte:</b> ".fechaok($fecha_reporte)."<b> - Hora del Reporte:</b> ".$hora_reporte." - <b>No. de registro:</b> $registro<br /><br />";

            }

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }



    $contenido .= <<<ESTOOO

            </body>

        </html>

    ESTOOO;



    require_once('html2pdf.class.php');

    $html2pdf = new HTML2PDF('P','A4','es',true,'UTF-8',array(10,10,10,10));

    $html2pdf->WriteHTML($contenido);

    $html2pdf->Output('reporte.pdf');

?>