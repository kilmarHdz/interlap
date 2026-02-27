<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    $lafechadehoy = date("Y-m-d");



    $cumplemedicos = "select celular from pacientes where month(fechanac)=month(now()) and dayofmonth(fechanac)=dayofmonth(now())";

    $cumplemedicos2 = mysqli_query($conx,$cumplemedicos);

    $rescumplemedicos = mysqli_num_rows($cumplemedicos2);



    if($rescumplemedicos > 0){

        $mensaje = <<<MEN

            El personal administrativo y clinico de INTERLAP le deseamos feliz cumpleanos

        MEN;



        while($infostaff = mysqli_fetch_array($cumplemedicos2)){

            $telefono1 = $infostaff['celular'];



            $primernumero = substr($telefono1,0,1);



            if($telefono1 != "" && is_numeric($telefono1) && $primernumero == "7"){

                $estecelularinicio = substr($telefono1,0,4);



                $getempresa = mysqli_query($conx,"select empresa from celulares where '$estecelularinicio' between desde and hasta");

                $empresa = unresmas($getempresa,0);



                if($empresa == "Digicel"){

                    //SEND E-MAIL -----------------------------



                    $to = "503".$telefono1."@digimensajes.com";

                    $from = "info@intercirugia.com";

                    $subject = "";

                    //$mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$from\r\nReturn-Path: $from\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8","-f $from");



                    // ----------------------------------------

                }



                if($empresa == "Tigo"){

                    //SEND E-MAIL -----------------------------



                    $to = $telefono1."@tigo.com.sv";

                    $from = "info@intercirugia.com";

                    $subject = "";

                    //$mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$from\r\nReturn-Path: $from\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8","-f $from");



                    // ----------------------------------------



                }



                if($empresa == "Claro"){

                    //SEND E-MAIL -----------------------------



                    $to = $telefono1."@sms.claro.com.sv";

                    $from = "info@intercirugia.com";

                    //$mailsend = mail("$to","$mensaje","$mensaje","From:$from\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8","-f $from");



                    // ----------------------------------------

                }

            }

        } 

        echo "1";

    }

?>