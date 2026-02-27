<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    if(array_key_exists('correo', $_POST)){

        $correo = trim($_POST['correo']);

        $event_id = trim($_POST['event_id']);



        $pacientepid = unresmas(mysqli_query($conx,"select pid from events where event_id='$event_id'"),0);

        $nombre1 = unresmas(mysqli_query($conx,"select nombre1 from pacientes where pid='$pacientepid'"),0);

        $apellido1 = unresmas(mysqli_query($conx,"select apellido1 from pacientes where pid='$pacientepid'"),0);



        $nombre = $nombre1." ".$apellido1;



        $horacita = unresmas(mysqli_query($conx,"select start_date from events where event_id='$event_id'"),0);

        $verhoracita = substr($horacita,11,5);



        $estafecha = substr($horacita,0,10);

        $estafecha = fechanice($estafecha);



        $estetipo = unresmas(mysqli_query($conx,"select tipo from events where event_id='$event_id'"),0);



        if($estetipo == "Cirugia"){

            $subject = "Recordatorio de Cirugia";



            $tipodecirugia = unresmas(mysqli_query($conx,"select tipodecirugia from cirugias where event_id='$event_id'"),0);



            $hospital = unresmas(mysqli_query($conx,"select hospital from cirugias where event_id='$event_id'"),0);



            $mensaje = <<<MEN

                <font face='arial'>

                    Estimado Especialista, le recordamos que el dia $estafecha tiene Cirugia de $tipodecirugia con $nombre a las $verhoracita Hrs. en Hospital $hospital. <br /><br />



                    Le agradecemos presentarse con 15 minutos de anticipacion al personal medico y con 30 minutos de anticipacion al personal de enfermeria, gracias. <br /><br /> 



                    <b>El Staff de INTERLAP</b>



                </font>

            MEN;



        }else{

            $subject = "Recordatorio de Cita";



            $mensaje = <<<MEN

                <font face='arial'>

                    Estimado Especialista, le recordamos que el dia $estafecha tiene Cita con $nombre a las $verhoracita Hrs. en INTERLAP. <br /><br />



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



        echo "1";

        exit();

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>