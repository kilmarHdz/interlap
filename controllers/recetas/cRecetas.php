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

    require_once("./models/recetas/mRecetas.php");

    require_once("./controllers/functions.php");



    $obj = new Recetas();

    switch ($ac_recetas) {

        case 1: //Mostrar la vista de Recetas en Expediente.

            $user = $_SESSION["vsUser"];



            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



            $resultado2 = $obj->ObtenerRecetas($conx, $pid);

            $resver = $obj->ObtenerCantRecetas($conx, $pid);



            require("./views/recetas/vRecetas.php");

            break;

        case 2: //Formulario para agregar Recetas a Paciente.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];



            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



            $resultado2 = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado2->fetch_array()) {

                $id_medico = $datos['id'];

            }



            require("./views/recetas/vFormAddRecetaPte.php");

            break;

        case 3: //Agregar Receta en el sistema y en la BD.

            $pid = trim($_POST['pid']);

            $detalle = trim($_POST['detalle']);

            $fecha = date("Y-m-d");

            $hora = date("H:i");

            $user = $_SESSION["vsUser"];



            try {

                $obj->IngresarReceta($conx, $pid, $detalle, $fecha, $hora, $user);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Receta agregada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vRecetasExp&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Receta.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vRecetasExp&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Formulario para modificar Recetas.

            $id = $_GET['id'];

            require("./views/recetas/vFormModRecetaPte.php");

            break;

        case 5: //Modificar la Receta en la BD.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $detalle = trim($_POST['detalle']);

            $pid = trim($_POST['pid']);



            try {

                $obj->ModificarReceta($conx, $detalle, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Receta modificada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vRecetasExp&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Receta.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vRecetasExp&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 6: //Eliminar Receta del sistema.

            $pid = unresmas(mysqli_query($conx,"select pid from recetas where id = '$id'"),0);



            $obj->EliminarReceta($conx, $id);



            echo "<script>"."window.location.replace('index.php?acc=vRecetasExp&pid=$pid');"."</script>";

            break;

        case 7: //Imprimir Receta.

            require("./views/recetas/vImprimirReceta.php");

            break;

        default:

            # code...

            break;

    }

?>