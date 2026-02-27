<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    if(array_key_exists('correo', $_POST)){

        $correo = trim($_POST['correo']);

        $event_id = trim($_POST['event_id']);



        $estetimestamp = unresmas(mysqli_query($conx,"select start_date from events where event_id='$event_id'"),0);

        $verhoracita = substr($estetimestamp,11,5);



        $estafecha = substr($estetimestamp,0,10);

        $estafecha = fechanice($estafecha);



        $estetipo = unresmas(mysqli_query($conx,"select tipo from events where event_id='$event_id'"),0);



        if($estetipo == "Cirugia"){

            $subject = "Recordatorio de Cirugia";

            $tipodecirugia = unresmas(mysqli_query($conx,"select tipodecirugia from cirugias where event_id='$event_id'"),0);

            $hospital = unresmas(mysqli_query($conx,"select hospital from cirugias where event_id='$event_id'"),0);



            $mensaje = <<<MEN

                <font face='arial'>

                    Estimado usuario, le recordamos que el dia $estafecha a las $verhoracita Hrs. tiene cirugia de $tipodecirugia en Hospital $hospital.<br /><br />





                    Le recordamos que tome 4 onzas de jugo de frutas 6 horas antes de la hora de cirugia por favor, despues de eso no debe ingerir nada, ni agua, ademas recuerde que su ingreso al hospital debe hacerse con 3 horas de anticipacion.<br /><br />



                    Saludos cordiales,<br /><br />



                    <b>El Staff de INTERLAP</b>

                </font>

            MEN;

        }else{

            $subject = "Recordatorio de Cita";



            $mensaje = <<<MEN

                <font face='arial'>

                    Estimado usuario, le recordamos que tiene cita en INTERLAP el dia $estafecha a las $verhoracita Hrs. Le rogamos confirmar su asistencia.<br /><br />

                    Cualquier duda por favor llamenos al (503)2263-3300 o escribanos a <a href='mailto:info@intercirugia.com'>info@intercirugia.com</a><br /><br />

                    Saludos cordiales<br /><br />



                    <b>El Staff de INTERLAP</b>

                </font>

            MEN;

        }



        //SEND E-MAIL -----------------------------



        $to = $correo;

        $replyemail = "info@intercirugia.com";

        $from = "info@intercirugia.com";

        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$replyemail\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");



        // ----------------------------------------

        $actreminder = "update events set email='s' where event_id='$event_id'";

        $actreminder2 = mysqli_query($conx,$actreminder) or die(mysqli_error());



        echo "1";

        exit();

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>