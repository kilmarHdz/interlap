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

    require_once("./models/quirofanos/mQuirofanos.php");



    $obj = new Quirofanos();

    switch ($ac_quirofanos) {

        case 1: //Mostrar la vista de Quirofanos.

            $resultado1 = $obj->ObtenerQuirofanos($conx);

            require("./views/quirofanos/vQuirofanos.php");

            break;

        case 2: //Formulario para agregar Quirófanos..

            require("./views/quirofanos/vFormAddQuirofano.php");

            break;

        case 3: //Agregar el quirófano del formulario a la BD.

            $nombre_quirofano = trim($_POST['nombre_quirofano']);



            try {

                $obj->IngresarQuirofano($conx, $nombre_quirofano);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Quirófano agregado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vQuirofanos'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Quirófano.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vQuirofanos'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Formulario para modificar quirofano.

            $resultado = $obj->ObtenerQuirofanoID($conx, $id);

            while ($datos = $resultado->fetch_array()) {

                $id_quirofano = $datos['id'];

                $nombre_quirofano = $datos['nombre'];

            }

            require("./views/quirofanos/vFormModQuirofano.php");

            break;

        case 5: //Modificar el quirofano del formulario en la BD.

            $id = trim($_POST['id_quirofano']);

            $id = (int)($id);

            $nombre_quirofano = trim($_POST['nombre_quirofano']);



            try {

                $obj->ModificarQuirofano($conx, $nombre_quirofano, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Quirófano modificado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vQuirofanos'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Quirófano.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vQuirofanos'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 6: //Eliminar quirófano.

            $obj->EliminarQuirofano($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vQuirofanos');"."</script>";

            break;

        default:

            # code...

            break;

    }

?>