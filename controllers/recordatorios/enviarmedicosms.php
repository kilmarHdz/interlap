<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    if(array_key_exists('celular', $_POST) && array_key_exists('empresa', $_POST)){

        $celular = trim($_POST['celular']);

        $empresa = trim($_POST['empresa']);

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





        mysqli_close($conx);



        $mensaje = "Le recordamos tiene ".$estetipo." el ".$estafecha." con ".$nombre." - ".$verhoracita." Hrs. en INTERLAP";



        if($empresa == "Digicel"){

            //SEND E-MAIL -----------------------------



            $to = "503".$celular."@digimensajes.com";

            $from = "info@intercirugia.com";

            $subject = "";

            $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$from\r\nReturn-Path: $from\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8","-f $from");



            // ----------------------------------------

            echo "1";

            exit();

        }



        if($empresa == "Tigo"){

            //SEND E-MAIL -----------------------------



            $to = $celular."@tigo.com.sv";

            $from = "info@intercirugia.com";

            $subject = "";

            $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$from\r\nReturn-Path: $from\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8","-f $from");



            // ----------------------------------------



            echo "1";

            exit();

        }







        if($empresa == "Claro"){

            //SEND E-MAIL -----------------------------



            $to = $celular."@sms.claro.com.sv";

            $from = "info@intercirugia.com";

            $mailsend = mail("$to","$mensaje","$mensaje","From:$from\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8","-f $from");



            // ----------------------------------------



        echo "1";

        exit();

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>