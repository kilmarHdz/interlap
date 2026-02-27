<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    if(array_key_exists('pid',$_POST) && $_POST['pid'] != ""){	

        $pid = $_POST['pid'];

        $fecha = date("Y-m-d");



        $rx = array();

        $rx = $_POST['r'];

        $texto = array();

        $texto = $_POST['texto'];

        $rxnum = count($rx);



        $datosclinicos = $_POST['datosclinicos'];



        $inforden = mysqli_query($conx,"select max(ordenid) from rayosx2");

        $resinforden = unresmas($inforden,0);



        if ($resinforden == ""){

            $ordenid = 1;

        }else{

            $ordenid = $resinforden+1;

        }





        // Agregar a rayosx2

        mysqli_query($conx,"insert into rayosx2 (pid,ordenid,fecha,datosclinicos,usuario) values ('$pid','$ordenid','$fecha','$datosclinicos','$user')");





        //Agregar a rayosx

        for($i=0;$i<$rxnum;$i++){

            $esterx = $rx[$i];

            $estetexto = $texto[$i];

            mysqli_query($conx,"insert into rayosx (ordenid,examen,texto) values ('$ordenid','$esterx','$estetexto')");

        }



        $CUATRO = <<<CUATRO

            <script language="javascript" type="text/javascript">

                <!--

                    window.location="index.php?acc=vGabineteExams&pid=$pid";

                -->

            </script>

        CUATRO;

        echo $CUATRO;

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>