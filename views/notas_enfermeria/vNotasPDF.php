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
    require_once(__DIR__."/../../controllers/functions.php");

    $contenido = <<<CONT
        <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
        <html xmlns="http://www.w3.org/1999/xhtml">
        <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>Imprimir Notas de Enfermería</title>

        <style type="text/css">
            body{
                font-family:Arial, Helvetica, sans-serif;
                color:#000000; 
                font-size:12px; 
            }

            .alto{
                width:auto;
            }

            .bajo{
                width:auto;
                height:42px;
                overflow:hidden;
            }

            .recuadrogris {
                background-color:#f6f9ca;
                border: solid 1px #95cc0e;
                padding:10px 10px 10px 10px;
                width:670px;
            }

            .estatabla{
                border: solid 1px #0387d1;
                
            }
            hr{
                border: 0;
                height: 2px;
                color: #229df1;
                background-color:#229df1;
            }

            .hrdos{
                border: 0;
                height: 1px;
                color: #990000;
                background-color:#990000;
            }

            .recuadrogriss {
                background-color:#efefef;
                border: solid 1px #8f8f8f;
                padding:5px 5px 5px 5px;
                border-radius: 8px;
            width:670px;
            }

            .textoazul2{
                color: #000000;
            }
        </style>

        </head>
        <body>
    CONT;

    if(array_key_exists('proced',$_POST) && $_POST['proced']!=""){
        $proced = $_POST['proced'];
        $proced = (int)($proced);

        $info = mysqli_query($conx,"select * from notasindex where id='$proced'");
        $numinfo = mysqli_num_rows($info);

        if($numinfo == 0){

        }else{
            while($datoss = mysqli_fetch_array($info)){
                $pid = $datoss['pid'];
                $fechacirugia = $datoss['fechacirugia'];
                $tipodecirugia = $datoss['tipodecirugia'];
                $fechayabuena = fechaok($fechacirugia);
                $habitacion = $datoss['habitacion'];
            }

            $pexistencia = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2,fechanac from pacientes where pid='$pid'");
            while($info = mysqli_fetch_array($pexistencia)){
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

            $contenido .= "<div align='center'>Grupo de Notas de Enf. de <b>".$nombrepaciente."</b></div><div align='center'><b>Grupo del $fechayabuena</b></div>";
            $contenido .= "<div align='center'><span>Habitación:</span> $habitacion</div>";
            $contenido .= "<br/><br/>";

            $getsignos = "select * from notas where procedimiento='$proced' order by fecha_manual asc, hora_manual asc";
            $getsignos2 = mysqli_query($conx,$getsignos);
            $ressignos = mysqli_num_rows($getsignos2);

            if($ressignos < 1){

            }else{
                $contenido .= <<<ENCABEZADO
                    <table border="0" cellpadding="0" cellspacing="0" width="751">
                        <tr>
                            <td width="1" align="center" style="color:#000;">&nbsp;</td>
                            <td width="70"><div align="center" class="textoazul"><b>Fecha</b></div></td>
                            <td width="70"><div align="center" class="textoazul"><b>Hora</b></div></td>
                            <td width="400"><div align="center" class="textoazul"><b>Nota de Enfermería</b></div></td>
                            <td width="180"><div align="center" class="textoazul"><b>Usuario</b></div></td>
                        </tr>
                        <tr>
                            <td colspan="5"><hr /></td>
                        </tr>
                ENCABEZADO;

                $counter = 1;
                while ($mostrarsignos = mysqli_fetch_array($getsignos2)){
                    $notaid = $mostrarsignos['id'];
                    $estafecha = $mostrarsignos['fecha_manual'];
                    $estahora = $mostrarsignos['hora_manual'];
                    $estecontenido = $mostrarsignos['contenido'];

                    $esteusuario = $mostrarsignos['usuario'];
                    $estafechabuena = fechanice($estafecha);
                    $mostrarestahoraa = substr($estahora,0,5);

                    //Obtener datos de la enfermera/o que hizo la nota.
                    $resultado = mysqli_query($conx,"select * from medicos where login = '$esteusuario'");
                    while ($data = mysqli_fetch_array($resultado)) {
                        $nombre_enf = $data['nombre'];
                        $tipo = $data['tipo'];
                        $jvpm = $data['jvpm'];
                    }

                    if($tipo == "1"){
                        $tipoo = "Técnico en Enfermería";
                    }else if($tipo == "2"){
                        $tipoo = "Tecnólogo en Enfermería";
                    }else if($tipo == "3"){
                        $tipoo = "Licenciado en Enfermería";
                    }else{
                        $tipoo = "-";
                    }

                    $contenido .= <<<printestesignoo
                        <tr>
                            <td colspan="5">
                                <span style="color: #990000;">Nota #$counter</span>
                            </td>
                        </tr>
                        <tr>
                            <td width="1" align="center" style="color:#000;" width="1">&nbsp;</td>
                            <td valign="top" class="estatabla" width="70"><div align="center" class="textoazul2">$estafechabuena</div></td>
                            <td valign="top" class="estatabla" width="70"><div align="center" class="textoazul2">$mostrarestahoraa</div></td>
                            <td valign="top" class="estatabla" width="400"><div align="center" class="textoazul2">$estecontenido</div></td>
                            <td valign="top" class="estatabla" width="70">
                                <div align="center" class="textoazul2">
                                    $nombre_enf<br />
                                    $tipoo<br />
                                    JVPM: $jvpm
                                </div>
                            </td>
                        </tr>
                    printestesignoo;

                    $counter++;
                }

                $contenido .= "</table>";

                $contenido .= "<br /><br />";
            }
        }
    }

    $contenido .= <<<CONT
            </body>
        </html>
    CONT;

    require_once('html2pdf.class.php');
    $html2pdf = new HTML2PDF('P','A4','es',true,'UTF-8',array(5,20,5,20));
    $html2pdf->WriteHTML($contenido);
    $html2pdf->Output('NotasDeEnfermeria.pdf');
?>