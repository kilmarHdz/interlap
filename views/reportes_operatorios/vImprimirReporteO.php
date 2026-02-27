<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<script type="text/javascript" src="./assets/js/reportes_operatorios/reportes_operatorios.js"></script>

<div style="background-color: white; width: 750px; height: auto; font-family:Arial, Helvetica, sans-serif; font-size:12px; color: #000000;">

    <?php

    if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
        $id_cirugia = $_GET['id_cirugia'];
        if ($resinfodelcontrol == 0) {
            echo "No existe este Reporte <br /><br />";
            exit();
        } else {

            while ($datosdelcontrol = $resultado1->fetch_array()) {

                $id = $datosdelcontrol['id'];

                $pid = $datosdelcontrol['pid'];

                $fecha_cirugia = $datosdelcontrol['fecha'];

                $hora_reporte = $datosdelcontrol['hora'];

                $fecha_reporte = $datosdelcontrol['fecha_reporte'];
                $fecha2 = $datosdelcontrol['fecha_reporte'];
                $fecha2_un_dia_antes = date('Y-m-d', strtotime($fecha2 . ' -1 day'));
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



            $resultado2 = $obj->ObtenerUserLogin($conx, $esteuser);

            $resnombreusuario = $obj->ObtenerCantUserLogin($conx, $esteuser);



            if ($resnombreusuario > 0) {

                while ($esteusuario = $resultado2->fetch_array()) {

                    $nombre = $esteusuario['nombre'];

                    $apellido = $esteusuario['apellido'];

                    $mostrarusuario = $nombre . " " . $apellido;
                }
            } else {

                $mostrarusuario = "";
            }



            $resultado3 = $obj->ObtenerDatosPaciente($conx, $pid);

            $respexistencia = $obj->ObtenerCantDatosPaciente($conx, $pid);



            if ($respexistencia == 0) {

                echo "Lo sentimos, no existe este paciente <br /><br />";
            } else {

                while ($info = $resultado3->fetch_array()) {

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

                if ($edad == 0) {

                    $mostraredad = "Menos de 1 año";
                } else {

                    if ($edad < 0) {

                        $mostraredad = "No def.";
                    } else {

                        $mostraredad = $edad . " Años";
                    }
                }



                if ($sistemanum == "sistnum0") {

                    $estatm = $estaturacm0 / 100;

                    $estatcuad = $estatm * $estatm;

                    $pesoact = $pesoactuallbs0 / (2.2);

                    $imcc = $pesoact / $estatcuad;

                    $imcc = number_format($imcc, 1, '.', '');
                }



                if ($sistemanum == "sistnum1") {

                    $cuantaspulgadas = $estaturapies * 12;

                    $alturatotal = $cuantaspulgadas + $estaturapulgadas;

                    $estaturacuad = $alturatotal * $alturatotal;

                    $imcc = $pesoactuallbs / $estaturacuad * 703;

                    $imcc = number_format($imcc, 1, '.', '');
                }



                if ($sistemanum == "sistnum2") {

                    $estatm = $estaturacm / 100;

                    $estatcuad = $estatm * $estatm;

                    $imcc = $pesoactualkg / $estatcuad;

                    $imcc = number_format($imcc, 1, '.', '');
                }



                $resultado4 = $obj->ObtenerComplementoDiagnostico($conx, $pid);

                $resversiexiste = $obj->ObtenerCantComplementoDiagnostico($conx, $pid);



                if ($resversiexiste == 0) {

                    $complementodiagnostico1acirugia = "";
                } else {

                    while ($datos1acirugia = $resultado4->fetch_array()) {

                        $complementodiagnostico1acirugia = $datos1acirugia['complementodiagnostico1a'];
                    }
                }



                if ($nuevocuestionarioid != "") {

                    $resultado5 = $obj->ObtenerDatosCuestionario($conx, $nuevocuestionarioid);

                    $resdatoscuestionario = $obj->ObtenerCantDatosCuestionario($conx, $nuevocuestionarioid);



                    if ($resdatoscuestionario == 0) {
                    } else {

                        while ($datos = $resultado5->fetch_array()) {

                            $diabetes = trim($datos['diabetes']);

                            $hipertension = trim($datos['hipertension']);

                            $grasas = trim($datos['grasas']);

                            $articulares = trim($datos['articulares']);

                            $ronca = trim($datos['ronca']);

                            $seduerme = trim($datos['seduerme']);
                        }
                    }
                } else {

                    $diabetes = "";

                    $hipertension = "";

                    $grasas = "";

                    $articulares = "";

                    $ronca = "";

                    $seduerme = "";
                }



                // $vercirugiafecha = unresmas(mysqli_query($conx, "select max(fechacirugia) from cirugias where pid='$pid'"), 0);
                // $resultado6 = $obj->ObtenerCirugiaID($conx, $vercirugiafecha, $pid);
                // $resvercirugiaid = $obj->ObtenerCantCirugiaID($conx, $vercirugiafecha, $pid);
                $datos_cirugia = $obj->ObtenerDatosCirugia($conx, $id_cirugia);
                $resvercirugiaid = mysqli_num_rows($datos_cirugia);
                $tipodecirugia = null;

                if ($datos_cirugia && $datos_cirugia->num_rows > 0) {
                    while ($fila = $datos_cirugia->fetch_array()) {
                        $tipodecirugia = $fila['tipodecirugia'];
                    }
                }

                if (empty($tipodecirugia) || empty($id_cirugia)) {
                    $sql = "SELECT tipodecirugia, hospital 
                                            FROM cirugias 
                                            WHERE pid= '$pid' AND fechacirugia BETWEEN '$fecha2_un_dia_antes' AND '$fecha2'
                                            ORDER BY id DESC 
                                            LIMIT 1";
                    $rescirugia = mysqli_query($conx, $sql);

                    if ($rescirugia && $fila2 = $rescirugia->fetch_array()) {
                        $tipodecirugia = $fila2['tipodecirugia'];
                        $hospital = $fila2['hospital'];
                    } else {
                        $tipodecirugia = "-";
                    }
                    $resvercirugiaid = mysqli_num_rows($rescirugia);
                }
                if ($resvercirugiaid == 0) {
                } else {
                    // $cirugiaid = unresmas($resultado6, 0);
                    $resultado7 = $obj->ObtenerDatosCirugia($conx, $id_cirugia);

                    while ($datoscirugia = $resultado7->fetch_array()) {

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



                    echo "<div align='center'><img src='./assets/images/logomini.jpg' border='0'></div>";

                    echo "<div align='center' style='font-size:16px;'><b>REPORTE OPERATORIO</b></div><br />";



                    echo <<<INFODELACIRUGIA

                            <b>Cirujano:</b> $cirujano - <b>1er. Ayudante:</b> $primer_ayudante 

                        INFODELACIRUGIA;



                    if ($segundo_ayudante != "") {

                        echo "- <b>2o. Ayudante:</b> $segundo_ayudante";
                    }



                    echo "<br />";



                    if ($instrumentista != "") {

                        echo "<b>Instrumentista:</b> $instrumentista";
                    } else {

                        echo "<b>Instrumentista:</b> ____________________________";
                    }



                    echo <<<INFODELACIRUGIA

                            <b>Anestesia:</b> $nombre_anestesiologo<br />

                        INFODELACIRUGIA;



                    echo "<b>Fecha de la Cirugía: </b>" . fechaok($fecha_cirugia) . "<br />";



                    echo <<<INFODELACIRUGIA



                            <b>Tiempo de Anestesia:</b> <span id="tiempoanestesia"></span> - <b>H. Inicio:</b> $anestesiadesdee Hrs. - <b>H. Final:</b> $anestesiahastaa Hrs.

                            <br />

                            <b>Tiempo Operatorio:</b> <span id="tiempooperatorio"></span> - <b>H. Inicio:</b> $operatoriodesdee Hrs. - <b>H. Final:</b> $operatoriohastaa Hrs.<br />



                            <input type="hidden" name="anestesiadesdee" id="anestesiadesdee" value="$anestesiadesdee">

                            <input type="hidden" name="anestesiahastaa" id="anestesiahastaa" value="$anestesiahastaa">

                            <input type="hidden" name="operatoriodesdee" id="operatoriodesdee" value="$operatoriodesdee">

                            <input type="hidden" name="operatoriohastaa" id="operatoriohastaa" value="$operatoriohastaa">

                        INFODELACIRUGIA;
                }



                echo "<b>Dx Preoperatorio</b> $preoperatorio. ";



                echo " ";



                echo "$dxpreopnew";



                echo "<br />";



                if ($resvercirugiaid > 0) {

                    echo "<b>Operación practicada: </b> $tipodecirugia + $otracirugia ";
                } else {
                }

                echo "<b>Código:</b> $codigo<br />";



                echo "<b>Diagnóstico Post-Operatorio: </b> ";

                echo $postoperatorio;



                echo "<br /><br />";



                echo "<b>Hallazgos Operatorios: </b>$hallazgo<br /><br />";

                echo "<b>Drenajes:</b> $drenajes<br /><b>Especímenes remitidos al Lab.</b> $especimenes <br /><br />";



                echo "<b>Descripción de Técnicas Quirúrgicas: </b>$tecnica<br />";

                echo "<br />";



                echo "<table>";

                echo "<tr>";

                echo "<td width='500'>&nbsp;</td>";

                echo "<td>";

                echo "<br /><br />";

                echo "<div align='center'>";

                echo "_____________________________<br />";

                echo $mostrarusuario;

                echo "</div>";

                echo "</td>";

                echo "</tr>";

                echo "</table>";



                echo "<div class='recuadrogris_esquemas'>";

                echo "<b>ESQUEMAS</b><br />";



                if ($tipodecirugia == "Manga Gastrica Laparoscopica") {

                    echo "<div align='center'><img src='./assets/images/manga.jpg' border='0'></div>";
                } else {

                    if ($tipodecirugia == "Bypass Gastrico Laparoscopico") {

                        echo "<div align='center'><img src='./assets/images/bypass.jpg' border='0'></div>";
                    } else {

                        if ($tipodecirugia == "Plicatura Gastrica Laparoscopico") {

                            echo "<div align='center'><img src='./assets/images/plicatura.jpg' border='0'></div>";
                        } else {

                            if ($tipodecirugia == "Colecistectomia Laparoscopica") {

                                echo "<div align='center'><img src='./assets/images/vesicula.jpg' border='0'></div>";
                            } else {

                                echo "<br /><br /><br /><br /><br /><br /><br />";
                            }
                        }
                    }
                }

                echo "</div>";



                echo "<table><td valign='top'><img src='./assets/images/logomini.jpg' border='0'></td><td valign='top' align='center' width='500'></td></table>";



                echo "<b>Nombre del paciente: </b> $nombre1 $nombre2 $apellido1 $apellido2 - <b>No. de habitación:</b> $habitacion<br /><b>Fecha del Reporte:</b> " . fechaok($fecha_reporte) . "<b> - Hora del Reporte: </b>" . $hora_reporte . " - <b>No. de registro:</b> $registro<br /><br />";



                $IMPRESION = <<<IMPRESION

                        <div align="center">

                            <input type="button" name="btnImprimir" id="btnImprimir" value="Imprimir" onclick="imprime_reporte_op()">

                        </div>

                    IMPRESION;

                echo $IMPRESION;
            }
        }
    } else {
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

    ?>



    <script>
        minutosanestesia3();

        minutosoperatorio3();
    </script>

</div>