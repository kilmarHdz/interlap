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

        $mensaje = "Le recordamos tiene Cirugia el ".$estafecha." con ".$nombre." - ".$verhoracita." Hrs. en INTERLAP";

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

        for($i=0;$i<6;$i++){
            $estestaff = $delstaff[$i];

            if($estestaff != ""){
                $estecelular = unresmas(mysqli_query($conx,"select telefono1 from medicos where login='$estestaff'"),0);
                $primernumero = substr($estecelular,0,1);

                if($estecelular != "" && is_numeric($estecelular) && $primernumero == "7"){
                    $estecelularinicio = substr($estecelular,0,4);

                    $getempresa = mysqli_query($conx,"select empresa from celulares where '$estecelularinicio' between desde and hasta");
                    $empresa = unresmas($getempresa,0);

                    if($empresa == "Digicel"){
                        //SEND E-MAIL -----------------------------
                        $to = "503".$estecelular."@digimensajes.com";
                        $from = "info@intercirugia.com";
                        $subject = "";
                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$from\r\nReturn-Path: $from\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8","-f $from");
                        // ----------------------------------------
                    }

                    if($empresa == "Tigo"){
                        //SEND E-MAIL -----------------------------
                        $to = $estecelular."@tigo.com.sv";
                        $from = "info@intercirugia.com";
                        $subject = "";
                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$from\r\nReturn-Path: $from\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8","-f $from");
                        // ----------------------------------------
                    }

                    if($empresa == "Claro"){
                        //SEND E-MAIL -----------------------------
                        $to = $estecelular."@sms.claro.com.sv";
                        $from = "info@intercirugia.com";
                        $mailsend = mail("$to","$mensaje","$mensaje","From:$from\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8","-f $from");
                        // ----------------------------------------
                    }
                }
            }
        }

        echo "1";
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>