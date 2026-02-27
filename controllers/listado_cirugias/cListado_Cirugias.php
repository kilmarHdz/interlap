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

    require_once("./models/listado_cirugias/mListado_Cirugias.php");



    $obj = new ListadoCirugias();

    switch ($ac_listado_cir) {

        case 1: //Mostrar la vista de Listado General de Cirugías.

            require("./views/listado_cirugias/vListado_Cirugias.php");

            break;

        case 2: //Formulario para agregar cirugía al listado.

            $user = $_SESSION["vsUser"];

            require("./views/listado_cirugias/vFormAddListadoCirugia.php");

            break;

        case 3: //Agregar la cirugía del formulario a la BD.

            $nombre_cirugia = trim($_POST['nombre_cirugia']);

            $creado_por = trim($_POST['creado_por']);



            try {

                $obj->IngresarListadoCirugia($conx, $nombre_cirugia, $creado_por);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Cirugía agregada al listado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vListadoGeneralCirugias'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Cirugía al listado.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vListadoGeneralCirugias'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Formulario para modificar cirugía del listado.

            $user = $_SESSION["vsUser"];

            $resultado = $obj->ObtenerCirugiaListado($conx, $id);

            require("./views/listado_cirugias/vFormModListadoCirugia.php");

            break;

        case 5: //Modificar la cirugía del formulario en la BD.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $nombre_cirugia = trim($_POST['nombre_cirugia']);

            $modificado_por = trim($_POST['modificado_por']);



            try {

                $obj->ModificarListadoCirugia($conx, $nombre_cirugia, $modificado_por, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Cirugía del listado modificada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vListadoGeneralCirugias'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Cirugía del listado.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vListadoGeneralCirugias'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 6: //Eliminar cirugía del listado general.

            $obj->EliminarCirugiaListado($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vListadoGeneralCirugias');"."</script>";

            break;

        default:

            # code...

            break;

    }

?>