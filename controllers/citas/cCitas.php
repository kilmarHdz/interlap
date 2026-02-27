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

require_once("./models/citas/mCitas.php");

require_once("./controllers/functions.php");



$obj = new Citas();

switch ($ac_citas) {

    case 1: //Mostrar la vista de Citas.

        $user = $_SESSION["vsUser"];

        $rol = $_SESSION["vsRol"];



        $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

        $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



        $resultado2 = $obj->ObtenerCitas($conx, $pid);

        $resver = $obj->ObtenerCantCitas($conx, $pid);



        $resultado3 = $obj->ObtenerCirugias($conx, $pid);

        $cantcirugias = $obj->ObtenerCantCirugias($conx, $pid);

        require("./views/citas/vCitas.php");

        break;

    case 2: //Formulario para agregar Citas.

        $user = $_SESSION["vsUser"];

        $rol = $_SESSION["vsRol"];



        $resultado1 = $obj->ObtenerMedicoID($conx, $user);

        while ($info = $resultado1->fetch_array()) {

            $nombre_medico = $info['nombre'];
        }



        if ($rol == 5) {

            require("./views/citas/vFormAddCitaMed.php");
        } else {

            require("./views/citas/vFormAddCita.php");
        }

        break;

    case 3: //Agregar la Cita en la tabla Evetns de la BD.

        $pid = trim($_POST['pid']);

        $user_conectado = trim($_POST['user_conectado']);

        $fechacita = trim($_POST['fechacita']);

        $horadesde = trim($_POST['desde']);

        $duracion_cita = trim($_POST['duracion_cita']);

        $medico_user = trim($_POST['medico_cita_user']);

        $medico_nombre = trim($_POST['medico_cita']);

        $modo = trim($_POST['modo']);

        $motivo = trim($_POST['motivo']);

        $fecha = date("Y-m-d");



        function calcularHoraHasta($hora, $sumar)
        {

            // Obtener las horas y minutos de la hora ingresada

            list($horaBase, $minutoBase) = explode(':', $hora);



            // Convertir las horas y minutos a enteros

            $horaBase = intval($horaBase);

            $minutoBase = intval($minutoBase);



            // Calcular la cantidad total de minutos

            $minutosTotales = $horaBase * 60 + $minutoBase + $sumar;



            // Calcular la hora hasta

            $horaHasta = floor($minutosTotales / 60) % 24;

            $minutoHasta = $minutosTotales % 60;



            // Formatear la hora hasta en el formato HH:MM

            $horaHasta = sprintf('%02d:%02d', $horaHasta, $minutoHasta);



            return $horaHasta;
        }



        $horahasta = calcularHoraHasta($horadesde, $duracion_cita);



        $timestampdesde = $fechacita . " " . $horadesde . ":00";

        $timestamphasta = $fechacita . " " . $horahasta . ":00";



        $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

        while ($info = $resultado1->fetch_array()) {

            $nombre = $info['nombre1'] . " " . $info['nombre2'] . " " . $info['apellido1'] . " " . $info['apellido2'];
        }



        $medico_id = unresmas(mysqli_query($conx, "select id from medicos where login='$medico_user'"), 0);

        $especialidad = unresmas(mysqli_query($conx, "select cat from medicos where login='$medico_user'"), 0);

        $telefono = unresmas(mysqli_query($conx, "select telefono1 from medicos where login='$medico_user'"), 0);



        $event_name = "Especialista: " . $medico_nombre;



        if ($modo == "A Distancia") {

            try {

                $obj->IngresarCita($conx, $nombre, $timestampdesde, $timestamphasta, $duracion_cita, $event_name, $pid, $fecha, $medico_user, $modo, $motivo);



                echo "<script>" . "Swal.fire({

                        icon: 'success',

                        title: 'Cita agregada exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCitas&pid=$pid'+'>ACEPTAR</a>',

                    })" . "</script>";
            } catch (Exception $e) {

                echo "<script>" . "Swal.fire({

                        icon: 'error',

                        title: 'Error al agregar Cita.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCitas&pid=$pid'+'>ACEPTAR</a>',

                    })" . "</script>";



                $e->getMessage();
            }
        } else {

            try {

                $obj->IngresarCita($conx, $nombre, $timestampdesde, $timestamphasta, $duracion_cita, $event_name, $pid, $fecha, $medico_user, $modo, $motivo);



                echo "<script>" . "Swal.fire({

                        icon: 'success',

                        title: 'Cita agregada exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCitas&pid=$pid'+'>ACEPTAR</a>',

                    })" . "</script>";
            } catch (Exception $e) {

                echo "<script>" . "Swal.fire({

                        icon: 'error',

                        title: 'Error al agregar Cita.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCitas&pid=$pid'+'>ACEPTAR</a>',

                    })" . "</script>";



                $e->getMessage();
            }
        }

        break;

    case 4: //Eliminar Cita del sistema.

        $pid = unresmas(mysqli_query($conx, "select pid from events where event_id='$id'"), 0);



        $obj->EliminarCita($conx, $id);



        echo "<script>" . "window.location.replace('index.php?acc=vCitas&pid=$pid');" . "</script>";

        break;

    case 5: //Formulario para modificar Citas.

        $user = $_SESSION["vsUser"];

        $id = $_GET['event_id'];

        $opcionesduracion = ["", "15", "30", "45", "60"];

        $resultado1 = $obj->ObtenerCitaID($conx, $id);

        require("./views/citas/vFormModCita.php");

        break;

    case 6: //Modificar la Cita del formulario en la BD.

        $pid = trim($_POST['pid']);

        $fechacita = trim($_POST['fechacita']);

        $horadesde = trim($_POST['desde']);

        $duracion_cita = trim($_POST['duracion_cita']);

        $medico_user = trim($_POST['medico_cita_user']);

        $medico_nombre = trim($_POST['medico_cita']);

        $modo = trim($_POST['modo']);

        $motivo = trim($_POST['motivo']);

        $event_id = trim($_POST['event_id']);

        $user_conectado = trim($_POST['user_conectado']);



        $fecha = date("Y-m-d");



        function calcularHoraHasta($hora, $sumar)
        {

            // Obtener las horas y minutos de la hora ingresada

            list($horaBase, $minutoBase) = explode(':', $hora);



            // Convertir las horas y minutos a enteros

            $horaBase = intval($horaBase);

            $minutoBase = intval($minutoBase);



            // Calcular la cantidad total de minutos

            $minutosTotales = $horaBase * 60 + $minutoBase + $sumar;



            // Calcular la hora hasta

            $horaHasta = floor($minutosTotales / 60) % 24;

            $minutoHasta = $minutosTotales % 60;



            // Formatear la hora hasta en el formato HH:MM

            $horaHasta = sprintf('%02d:%02d', $horaHasta, $minutoHasta);



            return $horaHasta;
        }



        $horahasta = calcularHoraHasta($horadesde, $duracion_cita);



        $timestampdesde = $fechacita . " " . $horadesde . ":00";

        $timestamphasta = $fechacita . " " . $horahasta . ":00";



        $medico_id = unresmas(mysqli_query($conx, "select id from medicos where login='$medico_user'"), 0);

        $especialidad = unresmas(mysqli_query($conx, "select cat from medicos where login='$medico_user'"), 0);

        $telefono = unresmas(mysqli_query($conx, "select telefono1 from medicos where login='$medico_user'"), 0);



        $event_name = "Especialista: " . $medico_nombre;



        if ($modo == "A Distancia") {

            try {

                $obj->ModificarCita($conx, $timestampdesde, $timestamphasta, $duracion_cita, $event_name, $fecha, $medico_user, $modo, $motivo, $event_id);



                $obj->ModificarHonorarioCita($conx, $fechacita, $medico_id, $medico_nombre, $especialidad, $telefono, $event_id);



                echo "<script>" . "Swal.fire({

                        icon: 'success',

                        title: 'Cita modificada exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCitas&pid=$pid'+'>ACEPTAR</a>',

                    })" . "</script>";
            } catch (Exception $e) {

                echo "<script>" . "Swal.fire({

                        icon: 'error',

                        title: 'Error al modificar Cita.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCitas&pid=$pid'+'>ACEPTAR</a>',

                    })" . "</script>";



                $e->getMessage();
            }
        } else {

            try {

                $obj->ModificarCita($conx, $timestampdesde, $timestamphasta, $duracion_cita, $event_name, $fecha, $medico_user, $modo, $motivo, $event_id);



                $obj->ModificarHonorarioCita($conx, $fechacita, $medico_id, $medico_nombre, $especialidad, $telefono, $event_id);



                echo "<script>" . "Swal.fire({

                        icon: 'success',

                        title: 'Cita modificada exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCitas&pid=$pid'+'>ACEPTAR</a>',

                    })" . "</script>";
            } catch (Exception $e) {

                echo "<script>" . "Swal.fire({

                        icon: 'error',

                        title: 'Error al modificar Cita.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vCitas&pid=$pid'+'>ACEPTAR</a>',

                    })" . "</script>";



                $e->getMessage();
            }
        }

        break;

    case 7: //Mostrar los honorarios de la Cita.

        $resultado1 = $obj->ObtenerHonorarioCitaID($conx, $event_id);

        $countHonorarios = $obj->ObtenerCantHonorarioCitaID($conx, $event_id);

        $resultado2 = $obj->ObtenerPacienteID($conx, $pid);

        $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);

        require("./views/citas/vHonorarioCita.php");

        break;

    case 8: //Mostrar el formulario para modificar el Honorario de la Cita.

        $resultado1 = $obj->ObtenerHonorarioCitaID2($conx, $idregistro);

        require("./views/citas/vFormModHonorarioCita.php");

        break;

    case 9: //Actualizar la információn del registro de Honorario de la Cita.

        $monto = trim($_POST['monto']);

        $idhonorario = trim($_POST['idhonorario']);

        $idhonorario = (int)($idhonorario);



        $pid = trim($_POST['pid']);

        $event_id = trim($_POST['event_id']);



        try {

            $obj->ModificarHonorarioCitaID($conx, $monto, $idhonorario);



            echo "<script>" . "Swal.fire({

                    icon: 'success',

                    title: 'Honorario modificado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHonorarioCita&id=0&pid=$pid&id_evento=$event_id'+'>ACEPTAR</a>',

                })" . "</script>";
        } catch (Exception $e) {

            echo "<script>" . "Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Honorario.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHonorarioCita&id=0&pid=$pid&id_evento=$event_id'+'>ACEPTAR</a>',

                })" . "</script>";



            $e->getMessage();
        }

        break;

    case 10: //Ver formulario para agregar honorarios de la Cita.
        $cita = $_GET['cita'];
        $cita = (int)($cita);
        $user = $_SESSION["vsUser"];

        $resultado1 = $obj->ObtenerCitaID($conx, $cita);

        $por = array('0', '5', '10', '15', '20', '25', '30', '35', '40', '45', '50', '55', '60', '65', '70', '75', '80', '85', '90', '95', '100');

        while ($datos = $resultado1->fetch_array()) {
            $pid = $datos['pid'];
            $fecha = date('Y-m-d');
            $medico_user = $datos['medico'];
        }

        $resultado2 = $obj->ObtenerPacienteID($conx, $pid);
        while ($nombrepaciente = $resultado2->fetch_array()) {
            $nombre1 = $nombrepaciente['nombre1'];
            $nombre2 = $nombrepaciente['nombre2'];
            $apellido1 = $nombrepaciente['apellido1'];
            $apellido2 = $nombrepaciente['apellido2'];
        }

        $nombre_completo = $nombre1 . " " . $nombre2 . " " . $apellido1 . " " . $apellido2;

        $nombredeestemedico = unresmas(mysqli_query($conx, "select nombre from medicos where login='$medico_user'"), 0);

        $medico_id = unresmas(mysqli_query($conx, "select id from medicos where login='$medico_user'"), 0);

        $especialidad = unresmas(mysqli_query($conx, "select cat from medicos where login='$medico_user'"), 0);

        $telefono = unresmas(mysqli_query($conx, "select telefono1 from medicos where login='$medico_user'"), 0);

        $resultado3 = $obj->ObtenerAseguradoras($conx);

        require("./views/citas/vFormAddHonorarioCita.php");

        break;

    case 11: //Guardar el honorario de la Cita.
        $pid = trim($_POST['pid']);
        $fecha = trim($_POST['fecha']);
        $medico_id = trim($_POST['medico_id']);
        $nombre_medico = trim($_POST['nombre_medico']);
        $especialidad = trim($_POST['especialidad']);
        $user = trim($_POST['user']);
        $cita_id = trim($_POST['cita']);
        $monto = trim($_POST['monto']);
        $seguro_medico = trim($_POST['seguro_medico']);
        $paciente1 = trim($_POST['paciente1']);
        $aseguradora2 = trim($_POST['aseguradora2']);
        $id_aseguradora = $_POST['nombre_aseguradora'];
        $telefono = trim($_POST['telefono']);
        $nombre_paciente = trim($_POST['nombre_pte']);
        //Codigo de servicio
        $cod_servicio = trim($_POST['codigo_servicio']);
        if ($id_aseguradora == "") {
            $nombre_aseguradora = "";
        } else {
            $resultado1 = $obj->ObtenerAseguradoraID($conx, $id_aseguradora);
            while ($d = $resultado1->fetch_array()) {
                $nombre_aseguradora = $d['nombre_aseguradora'];
            }
        }

        if ($seguro_medico == "Si") {
            if ($paciente1 == 0) {
                $obj->IngresarHonorarioCita2($conx, $pid, $fecha, $medico_id, $nombre_medico, $especialidad, $telefono, $nombre_paciente, $monto, $user, $seguro_medico, $aseguradora2, $nombre_aseguradora, $id_aseguradora, $cita_id, $cod_servicio);
            } else {
                $veces = 2;

                $cant_porcentaje1 = 0;
                $cant_porcentaje1 = ($monto * $paciente1) / 100;

                $cant_aseguradora = 0;
                $cant_aseguradora = ($monto - $cant_porcentaje1);

                for ($i = 0; $i < $veces; $i++) {
                    if ($i == 0) {
                        //$obj->AgregarHonorarioReal2($conx, $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $tipodoc, $cant_aseguradora, $cobrado, $agregado_por, $seguro_medico, $aseguradora2, $nombre_aseguradora, $id_aseguradora);
                        $obj->IngresarHonorarioCita2($conx, $pid, $fecha, $medico_id, $nombre_medico, $especialidad, $telefono, $nombre_paciente, $cant_aseguradora, $user, $seguro_medico, $aseguradora2, $nombre_aseguradora, $id_aseguradora, $cita_id, $cod_servicio);
                    } else if ($i == 1) {
                        //$obj->AgregarHonorarioReal3($conx, $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $formapago, $tipodoc, $cant_porcentaje1, $cobrado, $agregado_por, $paciente1);
                        $obj->IngresarHonorarioCita3($conx, $pid, $fecha, $medico_id, $nombre_medico, $especialidad, $telefono, $nombre_paciente, $cant_porcentaje1, $user, $paciente1, $cita_id, $cod_servicio);
                    }
                }
            }
        } else if ($seguro_medico == "No") {
            $obj->IngresarHonorarioCita1($conx, $pid, $fecha, $medico_id, $nombre_medico, $especialidad, $telefono, $nombre_paciente, $monto, $user, $seguro_medico, $paciente1, $aseguradora2, $cita_id, $cod_servicio);
        }

        //$obj->IngresarHonorarioCita($conx, $pid, $fecha, $medico_id, $nombre_medico, $especialidad, $telefono, $nombre_paciente, $monto, $user, $seguro_medico, $paciente1, $aseguradora2, $cita_id);

        $obj->ModificarEstadoCita($conx, $cita_id);

        $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vCitas&pid=$pid";
                    </script>
            REDIRECT;

        echo $redirect;
        break;
    case 12: //ver detalles de citas, (lupa index roles 5 y 6)
        $pid = $_GET['pid'];
        $consultaPrincipal = $obj->ObtenerCitas2($conx, $pid);
        require('./views/citas/vVerCitas.php');
        break;

    default:

        # code...

        break;
}

?>