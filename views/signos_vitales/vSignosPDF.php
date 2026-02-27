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

        <title>Imprimir Signos Vitales</title>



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



        $info = mysqli_query($conx,"SELECT a.id AS id, a.pid AS pid, a.tipodecirugia AS tipodecirugia, b.numero AS habitacion, a.fechacirugia AS fechacirugia FROM signosindex AS a INNER JOIN habitaciones AS b ON a.habitacion = b.id WHERE a.id ='$proced'");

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



            $contenido .= "<div align='center'>Grupo de Signos de <b>".$nombrepaciente."</b></div><div align='center'><b>Grupo del $fechayabuena</b></div>";

            $contenido .= "<div align='center'><span>Habitación:</span> $habitacion</div>";

            $contenido .= "<br/><br/>";



            $getsignos = "select * from signos where procedimiento='$proced' order by fecha asc,id asc";

            $getsignos2 = mysqli_query($conx,$getsignos);

            $ressignos = mysqli_num_rows($getsignos2);



            if($ressignos < 1){

                $contenido .= "Sin Registros de Signos Vitales <br /><br />";

            }else{

                $contenido .= <<<ENCABEZADO

                    <br />

                    <table border="0" cellpadding="0" cellspacing="0" width="691">

                        <tr>

                            <td width="1" align="center" style="color:#000;">&nbsp;</td>

                            <td width="80" valign="top"><div align="center" class="textoazul"><b>Pulso</b></div></td>

                            <td width="150" valign="top"><div align="center" class="textoazul"><b>TA</b></div></td>

                            <td width="80" valign="top"><div align="center" class="textoazul"><b>FR</b></div></td>

                            <td width="100" valign="top"><div align="center" class="textoazul"><b>SAT 02</b></div></td>

                            <td width="80" valign="top"><div align="center" class="textoazul"><b>TEMP</b></div></td>

                            <td width="80" valign="top"><div align="center" class="textoazul"><b>DRENO</b></div></td>

                            <td width="70" valign="top"><div align="center" class="textoazul"><b>DIURESIS</b></div></td>

                            <td width="60" valign="top"><div align="center" class="textoazul"><b>HGT</b></div></td>

                        </tr>

                        <tr>

                            <td colspan="9"><hr /></td>

                        </tr>

                ENCABEZADO;



                        $counter = 1;

                        while ($mostrarsignos = mysqli_fetch_array($getsignos2)){

                            $signoid = $mostrarsignos['id'];

                            $estafecha = $mostrarsignos['fecha'];

                            $estahora = $mostrarsignos['hora'];

                            $estepulso = $mostrarsignos['pulso'];

                            $estata = $mostrarsignos['ta'];

                            $estata2 = $mostrarsignos['ta2'];

                            $estafr = $mostrarsignos['fr'];

                            $estasat = $mostrarsignos['sat02'];

                            $estatemp = $mostrarsignos['temp'];

                            $estedreno = $mostrarsignos['dreno'];

                            $estadiuresis = $mostrarsignos['diuresis'];

                            $hgt = $mostrarsignos['hgt'];

                            $otro1 = $mostrarsignos['otro1'];

                            $otro2 = $mostrarsignos['otro2'];

                            $otro3 = $mostrarsignos['otro3'];



                            $esteusuario = $mostrarsignos['usuario'];

                            $mostrarestafechaa = fechaok($estafecha);

                            $mostrarestahoraa = substr($estahora,0,5);



                            $contenido .= <<<printestesignoo

                                <tr><td colspan="8"><span style="color: #990000;">$counter- Signos Vitales del $mostrarestafechaa a las $mostrarestahoraa Hrs. por $esteusuario</span></td></tr>

                                <tr>

                                <td style="color:#000;" width="1">&nbsp;</td>

                                <td valign="top" class="estatabla" width="80"><div align="center" class="textoazul2">$estepulso lpm</div></td>

                                <td valign="top" class="estatabla" width="150"><div align="center" class="textoazul2">$estata/$estata2 mm. Hg.</div></td>

                                <td valign="top" class="estatabla" width="80"><div align="center" class="textoazul2">$estafr rpm</div></td>

                                <td valign="top" class="estatabla" width="100"><div align="center" class="textoazul2">$estasat %</div></td>

                                <td valign="top" class="estatabla" width="80"><div align="center" class="textoazul2">$estatemp °C</div></td>

                                <td valign="top" class="estatabla" width="80"><div align="center" class="textoazul2">$estedreno ml</div></td>

                                <td valign="top" class="estatabla" width="70"><div align="center" class="textoazul2">$estadiuresis ml</div></td>

                                <td valign="top" class="estatabla" width="60"><div align="center" class="textoazul2">$hgt mg/dL</div></td>

                            printestesignoo;



                            



                            $contenido .= <<<printestesignoo

                                    

                                </tr>

                            printestesignoo;



                            $counter++;

                        }



                $contenido .= "</table>";





                $contenido .= "<br /><br />";

            }

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }



    $contenido .= <<<CONT

            </body>

        </html>

    CONT;



    require_once('html2pdf.class.php');

    $html2pdf = new HTML2PDF('P','A4','es',true,'UTF-8',array(5,40,5,40));

    $html2pdf->WriteHTML($contenido);

    $html2pdf->Output('signosvitales.pdf');

?>