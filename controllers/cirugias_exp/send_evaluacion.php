<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(array_key_exists('id', $_POST) && array_key_exists('pid', $_POST)){

        $pid = trim($_POST['pid']);

        $id = trim($_POST['id']);

        $email = trim($_POST['email']);



        $infopaciente = mysqli_query($conx,"SELECT nombre1, nombre2, apellido1, apellido2, email FROM pacientes WHERE pid = '$pid'");



        while($info = mysqli_fetch_array($infopaciente)){

            $nombrepaciente = $info['nombre1']." ".$info['nombre2']." ".$info['apellido1']." ".$info['apellido2'];

        }



        $token = "A339435717UB39101342356122D40452W1423M4257821";



        $mensaje = <<<MEN

            <font face='arial'>

                Saludos Cordiales $nombrepaciente.<br /><br />

                

                En el CENTRO INTERNACIONAL DE CIRUGIA LAPAROSCOPICA AVANZADA (INTERLAP) nos empeñamos en brindar una atención medica de calidad con calidez humana, persiguiendo la excelencia en todo lo que hacemos.<br /><br />



                Queremos pedirle de favor nos ayude a mejorar la calidad de los servicios que brindamos haciendo una evaluación de su reciente procedimiento realizado por el personal de nuestra clínica.<br /><br />

                Por favor haga clic en el siguiente link <a href="https://www.intercirugia.com/pacientes/evaluacion/calificar.php?id=$id$token">VER EVALUACIÓN</a><br /><br />



                También puede escribirnos de manera directa a <a href="mailto:info@intercirugia.com">info@intercirugia.com</a><br /><br />

                Gracias de antemano,<br /><br />

                

                <b>Gerencia INTERLAP</b>

            </font>

        MEN;



        /*$estereply = "info@intercirugia.com";

        $to = "$email";

        $subject = "Evaluacion de Procedimiento";

        $from = "INTERLAP <info@intercirugia.com>";

        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$estereply\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");*/

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>