<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

    require_once("./models/conexion-latin1.php");

    require_once("./models/recepcion/mRecepcion.php");

    require_once("./controllers/functions.php");



    $obj = new Recepcion();

    switch ($ac_recepcion) {

        case 1: //Mostrar la vista de Recepción.

            $estado = mysqli_query($conx,"select valor from pantalla where id='1'");



            require("./views/recepcion/vRecepcion.php");

            break;

        case 2: //Mostar la vista de los datos en Pantalla (Ver Proyector).

            require("./views/recepcion/vVerProyector.php");

            break;

        case 3: //Reproducir o detener los datos mostrados en Pantalla de Recepción.

            $goto = trim($_GET['goto']);



            if($goto == 'play'){

                $obj->ModificarScreen4Reporducir($conx);

            }else{

                if($goto == 'stop'){

                    $obj->ModificarScreen4Detener($conx);

                }

            }



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vRecepcion";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        default:

            # code...

            break;

    }

?>