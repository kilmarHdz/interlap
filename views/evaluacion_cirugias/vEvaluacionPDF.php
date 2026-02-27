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

        <title>Generar PDF - Evaluación de Cirugía</title>



        <style type="text/css">

            body

            {

            font-family:Arial;

            font-size:13px;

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

                border: 1px solid #707070;

                padding:1px 1px 1px 1px;

            }



            .tituloverde{

            color:#a4bf40; font-size:18px;

            }



            .tituloazul{

            color:#0387d1; font-size:22px; text-decoration:none;

            }



            .tituloazul a img{

            color:#0387d1; font-size:22px; text-decoration:none; border:none;

            }



            .textoazul{

            color:#0387d1;

            }



            .textoverdepeq{

            color:#a4bf40; font-size:14px;

            }



        </style>



        </head>

        <body>

    CONT;



    if(array_key_exists('id',$_POST) && $_POST['id']!=""){

        $id = $_POST['id'];



        $check = mysqli_query($conx,"select * from cirugias where id='$id'");

        $rescheck = mysqli_num_rows($check);



        if($rescheck < 1){

            $contenido .= "Lo sentimos, esta Cirugía no está registrada<br />";

        }else{

            $check2 = mysqli_query($conx,"select * from evaluacion where cirugia='$id'");

            $rescheck2 = mysqli_num_rows($check2);



            if($rescheck2 < 1){

                $contenido .= "Esta Evaluación ya no existe";

            }else{

                while($datos = mysqli_fetch_array($check)){

                    $fechacirugia = $datos['fechacirugia'];

                    $fechabuena = fechaok($fechacirugia);



                    $desde = $datos['desde'];

                    $hasta = $datos['hasta'];



                    $pid = $datos['pid'];



                    $tipodecirugia = $datos['tipodecirugia'];

                    $cirujanoprincipal = $datos['cirujanoprincipal'];

                    $primerayudante = $datos['primerayudante'];

                    $segundoayudante = $datos['segundoayudante'];

                    $anestesiologo = $datos['anestesiologo'];

                    $enfermera = $datos['enfermera'];

                    $hospital = $datos['hospital'];

                }



                $nombrecirujano = unresmas(mysqli_query($conx,"select nombre from medicos where login='$cirujanoprincipal'"),0);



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



                $infopaciente = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2,email,pais from pacientes where pid='$pid'");



                while($info = mysqli_fetch_array($infopaciente)){

                    $nombrepaciente = $info['nombre1']." ".$info['nombre2']." ".$info['apellido1']." ".$info['apellido2'];

                    $emailpaciente = $info['email'];

                    $pais = $info['pais'];

                    $paispaciente = substr($pais,0,2);

                }



                while($data = mysqli_fetch_array($check2)){

                    $b1 = $data['b1'];

                    $b2 = $data['b2'];

                    $b3 = $data['b3'];

                    $b4 = $data['b4'];

                    $b5 = $data['b5'];

                    $b6 = $data['b6'];

                    $b7 = $data['b7'];

                    $b8 = $data['b8'];

                    $b9 = $data['b9'];

                    $b10 = $data['b10'];

                    $b11 = $data['b11'];

                    $b12 = $data['b12'];

                    $b13 = $data['b13'];

                    $b14 = $data['b14'];

                    $b15 = $data['b15'];

                    $b16 = $data['b16'];

                    $b17 = $data['b17'];

                    $b18 = $data['b18'];





                    $b33 = $data['b33'];

                    $b55 = $data['b55'];

                    $b66 = $data['b66'];

                    $b77 = $data['b77'];

                    $b88 = $data['b88'];

                    $b99 = $data['b99'];



                    $c1 = $data['c1'];

                }



                if($b33 != ""){

                    $mostrarb33 = unresmas(mysqli_query($conx,"select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b33'"),0);

                }else{

                    $mostrarb33 = "";

                }



                if($b55 != ""){

                    $mostrarb55 = unresmas(mysqli_query($conx,"select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b55'"),0);

                }else{

                    $mostrarb55 = "";

                }



                if($b66 != ""){

                    $mostrarb66 = unresmas(mysqli_query($conx,"select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b66'"),0);

                }else{

                    $mostrarb66 = "";

                }



                if($b77 != ""){

                    $mostrarb77 = unresmas(mysqli_query($conx,"select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b77'"),0);

                }else{

                    $mostrarb77 = "";

                }



                if($b88 != ""){

                    $mostrarb88 = unresmas(mysqli_query($conx,"select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b88'"),0);

                }else{

                    $mostrarb88 = "";

                }



                if($b99 != ""){

                    $mostrarb99 = unresmas(mysqli_query($conx,"select concat(nombre, ' ',apellido) as estenombre from usuarios where id='$b99'"),0);

                }else{

                    $mostrarb99 = "";

                }



                $contenido .= <<<ESTAINFO

                    <div align="center"><img src="https://huespedelsalvador.com/INTERLAP-MVC/sistema/assets/images/logoms2.png" border="0"></div>

                    <div align="center" class="tituloverde">EVALUACION DE PROCEDIMIENTOS</div><br />



                    <div class="recuadrogris">

                        <div><b>PACIENTE:</b> <span class="textoazul">$nombrepaciente</span></div>

                        <b>Fecha de Cirugía:</b> $fechabuena<br /> 

                        <b>Procedimiento:</b> $tipodecirugia<br />

                        <b>Médico Principal:</b> $nombrecirujano<br />

                        <b>Hospital:</b> $hospital<br />

                    </div><br />

                ESTAINFO;



                $contenido .= <<<ESTEFORM

                    <div align="center" class="tituloverde">EVALUACIONES</div><br />

                    <table cellpadding="0" cellspacing="0" width="600">

                        <tr>

                            <td width="240"></td><td width="225" align="center"></td><td width="135" align="center"><b>Evaluación</b></td>

                        </tr>

                        <tr>

                            <td class="establa">Servicio de Enfermería:</td><td style="background-color:#cccccc;" class="establa"></td><td align="center" class="establa">$b5</td>

                        </tr>

                        <tr>

                            <td class="establa">Personal Administrativo:</td><td style="background-color:#cccccc;" class="establa"></td><td align="center" class="establa">$b7</td>

                        </tr>

                        <tr>

                            <td class="establa">Limpieza del centro:</td><td style="background-color:#cccccc;" class="establa"></td><td align="center" class="establa">$b6</td>

                        </tr>

                        <tr>

                            <td class="establa">¿Qué le parecieron los costos de servicios hospitalarios?</td><td style="background-color:#cccccc;" class="establa"></td><td align="center" class="establa">$b8</td>

                        </tr>

                        <tr>

                            <td class="establa">Servicios de Cafetería y alimentos:</td><td style="background-color:#cccccc;" class="establa"></td><td align="center" class="establa">$b9</td>

                        </tr>

                        <tr>

                            <td class="establa">Médico Responsable:</td><td class="establa"><b>Dr.</b> $nombrecirujano</td><td align="center" class="establa">$b4</td>

                        </tr>

                        <tr>

                            <td class="establa">Resultado de la Cirugía:</td><td class="establa" style="background-color:#cccccc;"></td><td align="center" class="establa">$b10</td>

                        </tr>

                        <tr>

                            <td class="establa">Instalaciones del Hospital:</td><td class="establa" style="background-color:#cccccc;"></td><td align="center" class="establa">$b11</td>

                        </tr>

                        <tr>

                            <td class="establa">Atención al usuario:</td><td class="establa" style="background-color:#cccccc;"></td><td align="center" class="establa">$b12</td>

                        </tr>

                        <tr>

                            <td class="establa">Transporte local y conductor:</td><td class="establa" style="background-color:#cccccc;"></td><td align="center" class="establa">$b17</td>

                        </tr>

                        <tr>

                            <td class="establa">Hotel alojamiento/local:</td><td class="establa" style="background-color:#cccccc;"></td><td align="center" class="establa">$b18</td>

                        </tr>

                    </table><br />

                    <div>

                        <b>Comentarios y/o Sugerencias:</b><br />

                        $c1

                    </div><br /><br /><br />

                ESTEFORM;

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

    $html2pdf->Output('evaluacion.pdf');

?>