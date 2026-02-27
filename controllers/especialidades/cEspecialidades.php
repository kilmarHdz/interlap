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

    require_once("./models/especialidades/mEspecialidades.php");



    $obj = new Especialidades();

    switch ($ac_especialidades) {

        case 1: //Mostrar la vista de Especialidades.

            $resultado1 = $obj->ObtenerEspecialidades($conx);

            require("./views/especialidades/vEspecialidades.php");

            break;

        case 2: //Formulario para agregar especialidades.

            require("./views/especialidades/vFormAddEspecialidad.php");

            break;

        case 3: //Agregar la especialidad del formulario a la BD.

            $nombre_especialidad = trim($_POST['nombre_especialidad']);



            try {

                $obj->IngresarEspecialidad($conx, $nombre_especialidad);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Especialidad agregada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vEspecialidades'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Especialidad.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vEspecialidades'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Formulario para modificar especialidad.

            $resultado = $obj->ObtenerEspecialidadID($conx, $id);

            require("./views/especialidades/vFormModEspecialidad.php");

            break;

        case 5: //Modificar la especialidad del formulario en la BD.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $nombre_especialidad = trim($_POST['nombre_especialidad']);



            try {

                $obj->ModificarEspecialidad($conx, $nombre_especialidad, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Especialidad modificada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vEspecialidades'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Especialidad.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vEspecialidades'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 6: //Eliminar especialidad.

            $obj->EliminarEspecialidad($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vEspecialidades');"."</script>";

            break;

        default:

            # code...

            break;

    }

?>