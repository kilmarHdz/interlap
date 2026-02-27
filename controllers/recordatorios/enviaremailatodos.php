<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");
    require_once(__DIR__."/../../controllers/functions.php");

    if(array_key_exists('event_id', $_POST)){
        $event_id = trim($_POST['event_id']);

        $pacientepid = unresmas(mysqli_query($conx,"select pid from events where event_id='$event_id'"),0);

        $nombre1 = unresmas(mysqli_query($conx,"select nombre1 from pacientes where pid='$pacientepid'"),0);
        $apellido1 = unresmas(mysqli_query($conx,"select apellido1 from pacientes where pid='$pacientepid'"),0);
        $nombre = $nombre1." ".$apellido1;

        $horacita = unresmas(mysqli_query($conx,"select start_date from events where event_id='$event_id'"),0);
        $verhoracita = substr($horacita,11,5);

        $estafecha = substr($horacita,0,10);
        $estafecha = fechanice($estafecha);

        $hospital = unresmas(mysqli_query($conx,"select hospital from cirugias where event_id='$event_id'"),0);

        $tipodecirugia = unresmas(mysqli_query($conx,"select tipodecirugia from cirugias where event_id='$event_id'"),0);

        $subject = "Recordatorio de Cirugia";

        $mensaje = <<<MEN
            <font face='arial'>
                Estimado Especialista, le recordamos que el dia $estafecha tiene Cirugia de $tipodecirugia con $nombre a las $verhoracita Hrs. en Hospital $hospital. <br /><br />
                Le agradecemos presentarse con 15 minutos de anticipacion al personal medico y con 30 minutos de anticipacion al personal de enfermeria, gracias. <br /><br /> 
                Se les agradece revisar el expediente clinico, examenes de laboratorio y gabinete antes de la cirugia en el sistema INTERLAP segun intrucciones dadas previamente, pues eso le dara mayor calidad a la atencion brindada. <br /><br /> 

                <b>El Staff de INTERLAP</b>
            </font>
        MEN;

        $staff = mysqli_query($conx,"select cirujanoprincipal, primerayudante, segundoayudante, anestesiologo, enfermera, circulante from cirugias where event_id='$event_id'");
        $delstaff = array();

        while($infostaff = mysqli_fetch_array($staff)){
            $delstaff[0] = $infostaff['cirujanoprincipal'];
            $delstaff[1] = $infostaff['primerayudante'];
            $delstaff[2] = $infostaff['segundoayudante'];
            $delstaff[3] = $infostaff['anestesiologo'];
            $delstaff[4] = $infostaff['enfermera'];
            $delstaff[5] = $infostaff['circulante'];
        }

        for($i=0; $i<6; $i++){
            $estestaff = $delstaff[$i];

            if($estestaff != ""){
                $esteemail = unresmas(mysqli_query($conx,"select email from medicos where login='$estestaff'"),0);

                if($esteemail != ""){
                    //SEND E-MAIL -----------------------------
                    $to = $esteemail;
                    $replyemail = "info@intercirugia.com";
                    $from = "info@intercirugia.com";
                    $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$replyemail\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");
                    // ----------------------------------------
                }
            }
        }

        echo "1";
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>