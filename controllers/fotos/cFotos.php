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

    require_once("./models/fotos/mFotos.php");

    require_once("./controllers/functions.php");



    $obj = new Fotos();

    switch ($ac_fotos) {

        case 1: //Mostar la vista de las Fotos o Imágenes del PTE.

            $pid= $_GET['pid'];

            $pid = (int)($pid);



            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



            $resultado2 = $obj->ObtenerFotosPID($conx, $pid);



            require("./views/fotos/vFotos.php");

            break;

        case 2: //Vista de la opción para agregar Fotos.

            require("./views/fotos/img.php");

            break;

        case 3: //Eliminar Foto del PTE.

            $id = $_GET['id'];

            $id = (int)($id);



            $pid = unresmas(mysqli_query($conx,"select pid from fotos where id='$id'"),0);

            $nombrefoto = unresmas(mysqli_query($conx,"select nombre from fotos where id='$id'"),0);



            // $rutaArchivo = 'fotos/'.$nombrefoto;

            // $rutaCompleta = __DIR__ . '/' . $rutaArchivo;



            // unlink($rutaCompleta);



            $obj->EliminarFoto($conx, $id);



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vImagenes&pid=$pid";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        default:

            # code...

            break;

    }

?>