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

    require_once("./models/documentos/mDocumentos.php");

    require_once("./controllers/functions.php");



    $obj = new Documentos();

    switch ($ac_documentos) {

        case 1: //Mostrar la vista para acceder a Imagenes y Documentos del PTE.

            $pid = $_GET['pid'];

            $pid = (int)($pid);



            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



            $rescantidaddocs = $obj->ObtenerCantDocumentosPte($conx, $pid);

            $rescantidadfotos = $obj->ObtenerCantFotosPte($conx, $pid);



            require("./views/documentos/vImgsDocs.php");

            break;

        case 2: //Mostar la vista de los Documentos del PTE.
            $rol = $_SESSION['vsRol'];

            $pid= $_GET['pid'];

            $pid = (int)($pid);



            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



            $resultado2 = $obj->ObtenerDocumentosPID($conx, $pid);

            $cantidadpdfs = $obj->ObtenerCantDocumentosPID($conx, $pid);



            require("./views/documentos/vDocumentos.php");

            break;

        case 3: //Vista de la opción para agregar Documentos.

            require("./views/documentos/vFormAddDocumento.php");

            break;

        case 4: //Eliminar Documento del PTE.

            $id = $_GET['id'];

            $id = (int)($id);



            $pid = unresmas(mysqli_query($conx,"select pid from documentos where id='$id'"),0);

            $nombredoc = unresmas(mysqli_query($conx,"select nombre from documentos where id='$id'"),0);



            $rutaArchivo = 'documentos/'.$nombredoc;

            $rutaCompleta = __DIR__ . '/' . $rutaArchivo;



            unlink($rutaCompleta);



            mysqli_query($conx,"delete from documentos where id='$id'");



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vDocumentos&pid=$pid";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        default:

            # code...

            break;

    }

?>