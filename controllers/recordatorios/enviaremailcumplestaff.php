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



    $cumplemedicos = "(select nombre,email from medicos where month(fechanac)=month(now()) and

    dayofmonth(fechanac)=dayofmonth(now())) UNION (select nombre,email from usuarios where month(fechanac)=month(now()) and dayofmonth(fechanac)=dayofmonth(now()) and (admin='s' or admin='n'))";

    $cumplemedicos2 = mysqli_query($conx,$cumplemedicos);

    $rescumplemedicos = mysqli_num_rows($cumplemedicos2);



    if($rescumplemedicos > 0){

        $subject = "Muchas Felicidades";



        while($infostaff = mysqli_fetch_array($cumplemedicos2)){

            $nombre = $infostaff['nombre'];

            $email = $infostaff['email'];



            $mensaje = <<<MEN

                <font face='arial'>

                    Respetable Dr. $nombre<br />

                    El personal de enfermería y administrativo del Centro Internacional de Cirugía Laparoscópica (INTERLAP) queremos desearle un feliz cumpleaños, a la vez aprovechamos para agradecerle el elegir nuestro centro para atender a sus pacientes.<br />

                    Muchas felicidades, que lo pase de lo mejor.<br /><br />





                    <b>El Personal administrativo y clínico de INTERLAP</b>

                </font>

            MEN;



            if($email != ""){

                //SEND E-MAIL -----------------------------



                $to = $email;

                $replyemail = "info@intercirugia.com";



                $from = "info@intercirugia.com";

                $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$replyemail\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");



                // ----------------------------------------

            }

        }

        echo "1";

    }

?>