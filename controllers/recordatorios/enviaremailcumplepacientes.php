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



    $cumplemedicos = "select nombre1,nombre2,apellido1,apellido2,email from pacientes where month(fechanac)=month(now()) and dayofmonth(fechanac)=dayofmonth(now())";

    $cumplemedicos2 = mysqli_query($conx,$cumplemedicos);

    $rescumplemedicos = mysqli_num_rows($cumplemedicos2);



    if($rescumplemedicos > 0){

        $subject = "Muchas Felicidades";



        while($infostaff = mysqli_fetch_array($cumplemedicos2)){

            $nombre1 = $infostaff['nombre1'];

            $nombre2 = $infostaff['nombre2'];

            $apellido1 = $infostaff['apellido1'];

            $apellido2 = $infostaff['apellido2'];

            $email = $infostaff['email'];



            $mensaje = <<<MEN

                <font face='arial'>

                    Respetable $nombre1 $nombre2 $apellido1 $apellido2<br />

                    En este día, el personal de enfermería y administrativo del Centro Internacional de Cirugía Laparoscópica (INTERLAP) queremos desearle un feliz aniversario de su natalicio. Aprovechamos la ocasión para agradecerle su preferencia por nuestra clínica y le recordamos que contamos con el servicio de cirugía abierta y de mínima invasión de todas las especialidades. Si a futuro podemos ayudarle será un placer atenderle.<br />

                    Reiteramos nuestras felicitaciones, que lo pase de lo mejor. 

                    <br /><br />



                    Muchas felicidades!!! <br /><br /> 



                    <b>El personal médico y administrativo de INTERLAP (Centro Internacional de Cirugía Laparoscópica Avanzada) y sus marcas OBESITY EL SALVADOR y HERNIAES</b>

                </font>

            MEN;



            if($email != ""){

                //SEND E-MAIL -----------------------------



                $to = $email;

                $replyemail = "info@intercirugia.com";



                $from = "info@intercirugia.com";

                //$mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$replyemail\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");



                // ----------------------------------------

            }

        }

        echo "1";

    }

?>