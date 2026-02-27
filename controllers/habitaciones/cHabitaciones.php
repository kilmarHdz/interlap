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

require_once("./models/habitaciones/mHabitaciones.php");



$obj = new Habitaciones();

switch ($ac_habitaciones) {

    case 1: //Mostrar la vista de Habitaciones.

        $resultado1 = $obj->ObtenerHabitaciones($conx);

        require("./views/habitaciones/vHabitaciones.php");

        break;

    case 2: //Formulario para agregar habitaciones.

        $resultado1 = $obj->ObtenerUbicacionesHabitaciones($conx);

        require("./views/habitaciones/vFormAddHabitacion.php");

        break;

    case 3: //Agregar la habitación del formulario a la BD.

        $numero_habitacion = trim($_POST['numero_habitacion']);

        $ubicacion_habitacion = trim($_POST['ubicacion_habitacion']);

        $tiposervicio = trim($_POST['tiposervicio']);

        try {

            $obj->IngresarHabitacion($conx, $numero_habitacion, $ubicacion_habitacion, $tiposervicio);



            echo "<script>" . "Swal.fire({

                    icon: 'success',

                    title: 'Habitación agregada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHabitaciones'+'>ACEPTAR</a>',

                })" . "</script>";
        } catch (Exception $e) {

            echo "<script>" . "Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Habitación.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHabitaciones'+'>ACEPTAR</a>',

                })" . "</script>";



            $e->getMessage();
        }

        break;

    case 4: //Formulario para modificar habitación.

        $resultado = $obj->ObtenerHabitacionID($conx, $id);

        while ($datos = $resultado->fetch_array()) {

            $id_habitacion = $datos['id'];

            $numero_habitacion = $datos['numero'];

            $ubicacion = $datos['ubicacion_id'];

            $tiposervicio = $datos['tipo'];
        }



        $resultado2 = $obj->ObtenerUbicacionesHabitaciones($conx);



        $id_ubicacion = array();

        $ubicaciones = array();

        $i = 0;

        while ($data = $resultado2->fetch_array()) {

            $id_ubicacion[$i] = $data['id'];

            $ubicaciones[$i] = $data['ubicacion'];

            $i++;
        }



        $select_ubicaciones = "<select name='ubicacion_habitacion' id='ubicacion_habitacion' style='width: 300px;' class='form-select'>";



        for ($i = 0; $i < count($id_ubicacion); $i++) {

            if ($ubicacion == $id_ubicacion[$i]) {

                $select_ubicaciones = $select_ubicaciones . "<option value='" . $id_ubicacion[$i] . "' selected>" . $ubicaciones[$i] . "</option>";
            } else {

                $select_ubicaciones = $select_ubicaciones . "<option value='" . $id_ubicacion[$i] . "'>" . $ubicaciones[$i] . "</option>";
            }
        }



        $select_ubicaciones = $select_ubicaciones . "</select>";



        require("./views/habitaciones/vFormModHabitacion.php");

        break;

    case 5: //Modificar la habitación del formulario en la BD.

        $id = trim($_POST['id_habitacion']);

        $id = (int)($id);

        $numero_habitacion = trim($_POST['numero_habitacion']);

        $ubicacion_habitacion = trim($_POST['ubicacion_habitacion']);

        $tiposervicio = trim($_POST['tiposervicio']);

        try {

            $obj->ModificarHabitacion($conx, $numero_habitacion, $ubicacion_habitacion, $tiposervicio, $id);

            echo "<script>" . "Swal.fire({

                    icon: 'success',

                    title: 'Habitación modificada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHabitaciones'+'>ACEPTAR</a>',

                })" . "</script>";
        } catch (Exception $e) {

            echo "<script>" . "Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Habitación.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHabitaciones'+'>ACEPTAR</a>',

                })" . "</script>";



            $e->getMessage();
        }

        break;

    case 6: //Eliminar habitación.

        $obj->EliminarHabitacion($conx, $id);

        echo "<script>" . "window.location.replace('index.php?acc=vHabitaciones');" . "</script>";

        break;

    case 7: //Mostrar la vista de ubicaciones de habitaciones.

        $resultado1 = $obj->ObtenerUbicacionesHabitaciones($conx);



        require("./views/habitaciones/vUbicacionesHabitaciones.php");

        break;

    case 8: //Formulario para agregar ubicación de habitaciones.

        require("./views/habitaciones/vFormAddUbicacion.php");

        break;

    case 9: //Agregar la ubicación dehabitación del formulario a la BD.

        $nombre_ubicacion = trim($_POST['nombre_ubicacion']);



        try {

            $obj->IngresarUbicacionHabitacion($conx, $nombre_ubicacion);



            echo "<script>" . "Swal.fire({

                    icon: 'success',

                    title: 'Ubicación agregada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vUbicacionesHabitaciones'+'>ACEPTAR</a>',

                })" . "</script>";
        } catch (Exception $e) {

            echo "<script>" . "Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Ubicación.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vUbicacionesHabitaciones'+'>ACEPTAR</a>',

                })" . "</script>";



            $e->getMessage();
        }

        break;

    case 10: //Formulario para modificar ubicación de habitaciones.

        $resultado = $obj->ObtenerUbicacionesID($conx, $id);

        while ($datos = $resultado->fetch_array()) {

            $id_ubicacion = $datos['id'];

            $ubicacion = $datos['ubicacion'];
        }

        require("./views/habitaciones/vFormModUbicacion.php");

        break;

    case 11: //Modificar la ubicación de habitación del formulario en la BD.

        $id = trim($_POST['id_ubicacion']);

        $id = (int)($id);

        $nombre_ubicacion = trim($_POST['nombre_ubicacion']);



        try {

            $obj->ModificarUbicacionHabitacion($conx, $nombre_ubicacion, $id);



            echo "<script>" . "Swal.fire({

                    icon: 'success',

                    title: 'Ubicación modificada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vUbicacionesHabitaciones'+'>ACEPTAR</a>',

                })" . "</script>";
        } catch (Exception $e) {

            echo "<script>" . "Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Ubicación.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vUbicacionesHabitaciones'+'>ACEPTAR</a>',

                })" . "</script>";



            $e->getMessage();
        }

        break;

    case 12: //Eliminar ubicación de habitación.

        $id = $_GET['id'];

        $id = (int)($id);



        $obj->EliminarUbicacion($conx, $id);

        echo "<script>" . "window.location.replace('index.php?acc=vUbicacionesHabitaciones');" . "</script>";

        break;

    default:

        # code...

        break;
}

?>