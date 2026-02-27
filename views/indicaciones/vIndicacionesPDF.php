<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");
    require_once(__DIR__."/../../models/indicaciones/mIndicaciones.php");
    require_once(__DIR__."/../../controllers/functions.php");

    $margenes = mysqli_query($conx,"select * from indicacionesmargenes");

    while($mar = mysqli_fetch_array($margenes)){
        $padarriba = $mar['padarriba'];
        $padabajo = $mar['padabajo'];
        $altodelinea = $mar['altodelinea'];
        $izquierda = $mar['izquierda'];
        $arriba = 10;
        $derecha = $mar['derecha'];
        $abajo = 10;
    }

    $contenido = <<<CONT
        <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
        <html xmlns="http://www.w3.org/1999/xhtml">
        <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Imprimir Indicaciones Médicas</title>
            <style type="text/css">
                .tituloazul_asignacion_auto{
                    color:#0387d1;
                    font-size:16px;
                    text-decoration:none;
                }

                .asignacion_auto{
                    background-color:#efefef;
                    border: solid 1px #8f8f8f;
                    padding:5px 5px 5px 5px;
                    border-radius: 8px;
                }

                .medidas_generales{
                    width: 665px;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 13px;
                    border: solid 1px #0387d1;
                    border-collapse: collapse;
                    border-spacing: 0;
                }

                .td_indicaciones1{
                    width: 690px;
                    background-color:#ffffff;
                    font-weight: bold;
                    border: 1px solid black;
                }

                .td_content{
                    background-color: #ffffff;
                    border: 1px solid black;
                    padding: 5px;
                }
            </style>
        </head>
        <body>
    CONT;

        if(array_key_exists('proced',$_POST) && $_POST['proced']!=""){
            $obj = new Indicaciones();

            $proced = trim($_POST['proced']);
            $proced = (int)($proced);

            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $proced);
            $numinfo = $obj->ObtenerCantGrupoIndicacionesID($conx, $proced);

            if($numinfo == 0){
                $contenido .= "No existe este Grupo de Indicaciones<br /><br />";
            }else{
                while($datoss = $resultado1->fetch_array()){
                    $pid = $datoss['pid'];
                    $fechacirugia = $datoss['fechacirugia'];
                    $tipodecirugia = $datoss['tipodecirugia'];
                    $fechayabuena = fechaok($fechacirugia);
                    $estecirujano = $datoss['cirujanoprincipal'];
                    $habitacion = $datoss['habitacion'];
                    $hora = $datoss['hora'];
                }

                $resultado2 = $obj->ObtenerPacienteID($conx, $pid);
                while($info = $resultado2->fetch_array()){
                    $nombre1 = $info['nombre1'];
                    $nombre2 = $info['nombre2'];
                    $apellido1 = $info['apellido1'];
                    $apellido2 = $info['apellido2'];
                    $fechanac = $info['fechanac'];
                }

                $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";

                $edad = calcage($fechanac);
                if($edad == 0){
                    $mostraredad = "Menos de un año";
                }else{
                    if($edad < 0){
                        $mostraredad = "No definida";
                    }else{
                        $mostraredad = $edad." Años";
                    }
                }

                if($estecirujano != ""){
                    $mostrarcirujano = unresmas(mysqli_query($conx,"select nombre from medicos where login='$estecirujano'"),0);
                }else{
                    $mostrarcirujano = "";
                }

                $fecha_formateada = date("d/m/Y", strtotime($fechacirugia));

                $contenido .= <<<TITLE
                    <div align='center' class='tituloverde'>Indicaciones de <b>$nombrepaciente</b></div>
                    <div align='center'><b>Fecha: $fecha_formateada</b></div>
                    <div align='center'><b>Hora: $hora</b></div>
                    <br /><br />
                TITLE;

                $resultado3 = $obj->ObtenerIndicacionesGrupoID($conx, $proced);
                $resindicaciones = $obj->ObtenerCantIndicacionesGrupoID($conx, $proced);

                if($resindicaciones < 1){
                    $contenido .= <<<CONTENT
                        <div align="center">No se han ingresado Indicaciones Médicas para este Grupo.</div><br />
                    CONTENT;
                }else{
                    $contenido .= <<<CONTENT
                        <div class="recuadrogris">
                            <div class="textoazul"><b>MEDIDAS GENERALES Y TERAPIAS</b></div><br />
                            <table class="medidas_generales">
                                <tr>
                                    <td class="td_indicaciones1">&nbsp;</td>
                                </tr>
                    CONTENT;

                        $resultado4 = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'medidas');
                        while ($datos = $resultado4->fetch_array()) {
                            $id = $datos['id'];
                            $indicacion = $datos['indicacion'];
                            $creado_por = $datos['usuario'];
                            $fecha = $datos['fecha'];
                            $hora = $datos['hora'];

                            $contenido .= "<tr>";
                                $contenido .= "<td class='td_content'>";
                                    $contenido .= $indicacion;
                                $contenido .= "</td>";
                            $contenido .= "</tr>";
                        }      

                    $contenido .= <<<CONTENT
                            </table><br />
                        </div><br />
                        <div class="recuadrogris">
                            <div class="textoazul"><b>LIQUIDOS IV, MEDICAMENTOS, TRANSFUSIONES</b></div><br />
                            <table class="medidas_generales">
                                <tr>
                                    <td class="td_indicaciones1">&nbsp;</td>
                                </tr>
                    CONTENT;

                                $resultado4 = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'medicamento');
                                while ($datos = $resultado4->fetch_array()) {
                                    $id = $datos['id'];
                                    $indicacion = $datos['indicacion'];
                                    $creado_por = $datos['usuario'];
                                    $fecha = $datos['fecha'];
                                    $hora = $datos['hora'];

                                    $contenido .= "<tr>";
                                        $contenido .= "<td class='td_content'>";
                                            $contenido .= htmlspecialchars($indicacion, ENT_QUOTES, 'UTF-8');
                                        $contenido .= "</td>";
                                    $contenido .= "</tr>";
                                }

                    $contenido .= <<<CONTENT
                            </table><br />
                        </div><br />
                        <div class="recuadrogris">
                            <div class="textoazul"><b>EXAMENES DE LABORATORIO</b></div><br />
                            <table class="medidas_generales">
                                <tr>
                                    <td class="td_indicaciones1">&nbsp;</td>
                                </tr>
                    CONTENT;
                                $resultado5 = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'examen');
                                while ($datos = $resultado5->fetch_array()) {
                                    $id = $datos['id'];
                                    $indicacion = $datos['indicacion'];
                                    $creado_por = $datos['usuario'];
                                    $fecha = $datos['fecha'];
                                    $hora = $datos['hora'];

                                    $contenido .= "<tr>";
                                        $contenido .= "<td class='td_content'>";
                                            $contenido .= $indicacion;
                                        $contenido .= "</td>";
                                    $contenido .= "</tr>";
                                } 

                    $contenido .= <<<CONTENT
                        </table><br />
                        </div><br />
                        <div class="recuadrogris">
                            <div class="textoazul"><b>EXAMENES DE GABINETE</b></div><br />
                            <table class="medidas_generales">
                                <tr>
                                    <td class="td_indicaciones1">&nbsp;</td>
                                </tr>
                    CONTENT;
                                $resultado6 = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'gabinete');
                                while ($datos = $resultado6->fetch_array()) {
                                    $id = $datos['id'];
                                    $indicacion = $datos['indicacion'];
                                    $creado_por = $datos['usuario'];
                                    $fecha = $datos['fecha'];
                                    $hora = $datos['hora'];

                                    $contenido .= "<tr>";
                                        $contenido .= "<td class='td_content'>";
                                            $contenido .= $indicacion;
                                        $contenido .= "</td>";
                                    $contenido .= "</tr>";
                                }

                    $resultado7 = $obj->ObtenerUsuarioLogin($conx, $creado_por);
                    while ($data = $resultado7->fetch_array()) {
                        $nombre_medico = $data['nombre'];
                    }

                    $contenido .= <<<CONTENT
                        </table><br />
                        </div><br />
                        <br /><br /><br /><br /><br />

                        <table>
                            <tr>
                                <td style="width: 226px;" align="center"></td>
                                <td style="width: 226px;" align="left">F.</td>
                                <td style="width: 226px;" align="center"></td>
                            </tr>
                            <tr>
                                <td style="width: 226px;" align="center"></td>
                                <td style="width: 226px;" align="left">$nombre_medico</td>
                                <td style="width: 226px;" align="center"></td>
                            </tr>
                        </table>
                    CONTENT;
                }
            }
        }

    $contenido .= <<<CONT
            </body>
        </html>
    CONT;

    require_once('html2pdf.class.php');
    $html2pdf = new HTML2PDF('P','A4','es',true,'UTF-8',array($izquierda,$arriba,$derecha,$abajo));
    $html2pdf->WriteHTML($contenido);
    $html2pdf->Output('indicaciones.pdf');
?>