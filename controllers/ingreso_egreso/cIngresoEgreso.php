<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

require_once("./models/conexion-latin1.php");

require_once("./models/ingreso_egreso/mIngresoEgreso.php");

require_once("./controllers/functions.php");



$obj = new Ingreso_Egreso();

switch ($ac_ingreso_egreso) {

    case 1: //Mostrar la vista principal de Ingreso Egreso.

        $pid = $_GET['pid'];

        $pid = (int)($pid);

        $user = $_SESSION['vsUser'];



        $ver = $obj->ObtenerIngresosEgresos($conx, $pid);

        $resver = $obj->CantidadIngresosEgresos($conx, $pid);



        $pexistencia = $obj->ExistenciaPacientes($conx, $pid);

        $respexistencia = $obj->CantidadExistencias($conx, $pid);



        while ($info = mysqli_fetch_array($pexistencia)) {

            $nombre1 = $info['nombre1'];

            $nombre2 = $info['nombre2'];

            $apellido1 = $info['apellido1'];

            $apellido2 = $info['apellido2'];
        }

        require("./views/ingreso_egreso/vIngresoEgreso.php");

        break;

    case 2: //Formulario para agregar Ingreso Egreso.

        $pid = $_GET['pid'];

        $pid = (int)($pid);



        $pexistencia = $obj->ExistenciaPacientes($conx, $pid);

        $respexistencia = $obj->CantidadExistencias($conx, $pid);



        $resultado1 = $obj->ObtenerHabitacionesDisponibles($conx);

        $resultado2 = $obj->ObtenerAseguradoras($conx);



        while ($info = mysqli_fetch_array($pexistencia)) {

            $nombre1 = $info['nombre1'];

            $nombre2 = $info['nombre2'];

            $apellido1 = $info['apellido1'];

            $apellido2 = $info['apellido2'];
        }



        require("./views/ingreso_egreso/vFormAddIngresoEgreso.php");

        break;
    case 3: //Agregar el ingreso del paciente del formulario a la BD.
        $pid = trim($_POST['pid']);
        $fecha_ingreso = trim($_POST['fecha']);
        $hora_ingreso = trim($_POST['hora']);
        $habitacion_id = strtolower(trim($_POST['habitacion'])); // Tipo de habitación: economica, estandar, presidencial
        $familiar = trim($_POST['familiar']);
        $medico_name = trim($_POST['medico_a_cargo']);
        $medico_user = trim($_POST['medico_a_cargo_user']);
        $tipodeservicio = trim($_POST['tipodeservicio']);
        $tipodeservicio2 = trim(str_replace('particular', '', strtolower($tipodeservicio)));
        $seguro = trim($_POST['seguro']);
        $poliza = trim($_POST['poliza']);
        $diagnostico = trim($_POST['diagnostico']);
        $cirugiaprogramada = trim($_POST['cirugiaprogramada']);
        $cirugia_programada = trim($_POST['cirugia_programada']);
        $anestesiologo = trim($_POST['anestesiologo']);
        $anestesiologo_user = trim($_POST['anestesiologo_user']);
        $user = $_SESSION['vsUser'];
        $tieneseguro = trim($_POST['tieneseguro']);
        // echo 'tipo de servicio '. $tipodeservicio2;
        // exit();
        // Dias de estancia
        $dias_estancia = trim($_POST['dias']);
        $estafecha = new DateTime($fecha_ingreso);
        $estafecha->add(new DateInterval('P' . $dias_estancia . 'D'));
        $estafechahasta = $estafecha->format('Y-m-d');
        if ($tipodeservicio2 == 'economico') {
            $tipodeservicio2 = 'economica';
        }
        try {
            //Contar cuántas reservaciones del tipo ya existen en el rango
            $sqlOcupadas = "SELECT COUNT(*) AS ocupadas 
            FROM reservacion_habitaciones
            WHERE tipo_servicio = ? 
            AND fecha_desde <= ? 
            AND fecha_hasta >= ?";
            $stmt = $conx->prepare($sqlOcupadas);
            $stmt->bind_param("sss", $tipodeservicio2, $estafechahasta, $fecha_ingreso);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $ocupadas = $row['ocupadas'];

            //Contar el total de habitaciones disponibles de ese tipo

            $sqlTotal = "SELECT COUNT(*) AS total 
            FROM habitaciones 
            WHERE tipo = ? 
            AND estado = 'Disponible'";
            $stmtTotal = $conx->prepare($sqlTotal);
            $stmtTotal->bind_param("s", $tipodeservicio2);
            $stmtTotal->execute();
            $resultTotal = $stmtTotal->get_result();
            $rowTotal = $resultTotal->fetch_assoc();
            $total_habitaciones = $rowTotal['total'];

            //Validar disponibilidad
            //if ($ocupadas < $total_habitaciones) {
                //Hay habitaciones disponibles, se realiza el ingreso
                $obj->IngresarIngresoPaciente(
                    $conx,
                    $pid,
                    $fecha_ingreso,
                    $hora_ingreso,
                    $estafechahasta,
                    $habitacion_id,
                    $familiar,
                    $medico_user,
                    $medico_name,
                    $tipodeservicio,
                    $tieneseguro,
                    $seguro,
                    $poliza,
                    $diagnostico,
                    $cirugiaprogramada,
                    $cirugia_programada,
                    $anestesiologo_user,
                    $anestesiologo,
                    $user
                );

                $obj->agregarGrupoSignos(
                    $conx,
                    $pid,
                    $diagnostico,
                    $habitacion_id,
                    $fecha_ingreso,
                    $fecha_ingreso,
                    $hora_ingreso,
                    $user
                );

                $obj->CambiarEstadoHabitacion($conx, $habitacion_id);

                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Ingreso realizado exitosamente.',
                        showConfirmButton: false,
                        html: '<br><a href=\"index.php?acc=vIngresoEgreso&pid=$pid\">ACEPTAR</a>'
                    });
                </script>";
            /*} else {
                //No hay disponibilidad
                echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'No hay habitaciones disponibles de este tipo en esas fechas.',
                    showConfirmButton: false,
                    html: '<br><a href=\"index.php?acc=vIngresoEgreso&pid=$pid\">ACEPTAR</a>'
                });
            </script>";
            }*/
        } catch (Exception $e) {
            echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error al realizar Ingreso.',
                showConfirmButton: false,
                html: '<br><a href=\"index.php?acc=vIngresoEgreso&pid=$pid\">ACEPTAR</a>'
            });
            </script>";

            error_log($e->getMessage()); // Guardar el error en el log para depuración
        }

        break;

    case 4: //Formulario para modificar Ingreso-Egreso.

        $pid = $_GET['pid'];

        $pid = (int)($pid);

        $id = $_GET['id'];

        $id = (int)($id);



        $pexistencia = $obj->ExistenciaPacientes($conx, $pid);

        $respexistencia = $obj->CantidadExistencias($conx, $pid);



        $resultado1 = $obj->ObtenerHabitacionesAll($conx);

        $resultado2 = $obj->ObtenerAseguradoras($conx);



        while ($info = mysqli_fetch_array($pexistencia)) {

            $nombre1 = $info['nombre1'];

            $nombre2 = $info['nombre2'];

            $apellido1 = $info['apellido1'];

            $apellido2 = $info['apellido2'];
        }



        $resultado3 = $obj->ObtenerHojaIngresoEgreso($conx, $id);

        while ($data = $resultado3->fetch_array()) {

            $pid = $data['pid'];

            $fecha_ingreso = $data['fecha'];

            $hora_ingreso = $data['hora'];

            $habitacion = $data['habitacion'];

            $familiar = $data['familiar'];

            $medico_name = $data['medico_nombre'];

            $medico_user = $data['medico'];

            $tipodeservicio = $data['tipodeservicio'];

            $seguro = $data['seguro'];

            $poliza = $data['poliza'];

            $diagnostico = $data['diagnostico'];

            $cirugiaprogramada = $data['cirugiaprogramada'];

            $tipodecirugia = $data['tipodecirugia'];

            $anestesiologo = $data['anestesiologo_nombre'];

            $anestesiologo_user = $data['anestesiologo'];

            $fecha_egreso = $data['fechaegreso'];

            $hora_egreso = $data['horaegreso'];

            $diagnostico_egreso = $data['diagnosticoegreso'];

            $codigo_egreso = $data['codigoegreso'];

            $tuvocirugia = $data['tuvocirugia'];

            $cirugiaegreso = $data['cirugiaegreso'];

            $condicionegreso = $data['condicionegreso'];

            $observacionesegreso = $data['observacionesegreso'];

            $medico_egreso_name = $data['medicoegreso_nombre'];

            $medico_egreso_user = $data['medicoegreso'];

            $enfermeria_name = $data['enfermeraegreso_nombre'];

            $enfermeria_user = $data['enfermeraegreso'];
            $tieneseguro = $data['tieneseguro'];
            //Calulcar los dias de estancia en base a la fecha de ingreso y fecha de egreso
            $fechaIngresoObj = new DateTime($fecha_ingreso);
            if ($fecha_egreso == null || $fecha_egreso == '0000-00-00') {
                $fechaEgresoObj = new DateTime(); // Fecha actual si no hay fecha de egreso
            } else {
                $fechaEgresoObj = new DateTime($fecha_egreso);
            }
            $interval = $fechaIngresoObj->diff($fechaEgresoObj);
            $dias_estancia = $interval->days;
        }



        $resultado4 = $obj->ObtenerHabitacion($conx, $habitacion);

        while ($data2 = $resultado4->fetch_array()) {

            $nombre_habitacion = $data2['numero'];
        }



        require("./views/ingreso_egreso/vFormModIngresoEgreso.php");

        break;

    case 5: //Modificar el Ingreso-Egreso del formulario en la BD.

        $id = trim($_POST['id']);
        $pid = trim($_POST['pid']);
        $fecha_ingreso = trim($_POST['fecha']);
        $hora_ingreso = trim($_POST['hora']);
        $habitacion = trim($_POST['habitacion']);
        $familiar = trim($_POST['familiar']);
        $medico_name = trim($_POST['medico_a_cargo']);
        $medico_user = trim($_POST['medico_a_cargo_user']);
        $tipodeservicio = trim($_POST['tipodeservicio']);
        $esteservicio = '';
        if ($tipodeservicio == "Particular Economico") {
            $esteservicio = 'economica';
        }
        $tipodeservicio2 = strtolower(trim(str_replace('particular', '', strtolower($tipodeservicio))));
        $tipodeservicio3 = 'Particular ' . ucfirst($tipodeservicio2);
        $seguro = trim($_POST['seguro']);
        $poliza = trim($_POST['poliza']);
        $diagnostico = trim($_POST['diagnostico']);
        $cirugiaprogramada = trim($_POST['cirugiaprogramada']);
        $cirugia_programada = trim($_POST['cirugia_programada']);
        $anestesiologo = trim($_POST['anestesiologo']);
        $anestesiologo_user = trim($_POST['anestesiologo_user']);
        $fecha_egreso = trim($_POST['fechaegreso']);
        $hora_egreso = trim($_POST['horaegreso']);
        $diagnostico_egreso = trim($_POST['diagnosticoegreso']);
        $codigo_egreso = trim($_POST['codigoegreso']);
        $tuvocirugia = trim($_POST['tuvocirugia']);
        $cirugia_egreso = trim($_POST['cirugia_egreso']);
        $condicionegreso = trim($_POST['condicionegreso']);
        $observacionesegreso = trim($_POST['observacionesegreso']);
        $medico_egreso_name = trim($_POST['medico_egreso']);
        $medico_egreso_user = trim($_POST['medico_egreso_user']);
        $enfermeria_name = trim($_POST['enfermeria_responsable']);
        $enfermeria_user = trim($_POST['enfermeria_responsable_user']);
        $id_habitacion_actual = trim($_POST['id_habitacion']);
        $dias_estancia = trim($_POST['dias']);
        $tieneseguro = trim($_POST['tieneseguro']);
        /*===========================================================================================*/
        /*================== VALIDACIÓN DE DISPONIBILIDAD Y SOLAPAMIENTO ===========================*/
        // $sqlOcupadasIE = "SELECT COUNT(*) AS ocupadas FROM ingresoegreso WHERE id != ? AND tipodeservicio = ? AND alta = 'n' AND fecha < ? AND fechaegreso > ?";
        // $stmtIE = $conx->prepare($sqlOcupadasIE);
        // $stmtIE->bind_param("isss", $id, $tipodeservicio3, $fecha_egreso, $fecha_ingreso);
        // $stmtIE->execute();
        // $resultIE = $stmtIE->get_result();
        // $rowIE = $resultIE->fetch_assoc();
        // $ocupadasIE = $rowIE['ocupadas'];
        $ocupadasIE = $obj->ocupadasIngresoEgreso($conx, $id, $tipodeservicio3, $fecha_egreso, $fecha_ingreso);

        // $sqlOcupadasRes = "SELECT COUNT(*) AS ocupadas FROM reservacion_habitaciones WHERE tipo_servicio = ? AND fecha_desde < ? AND fecha_hasta > ?";
        // $stmtRes = $conx->prepare($sqlOcupadasRes);
        // $stmtRes->bind_param("sss", $esteservicio, $fecha_egreso, $fecha_ingreso);
        // $stmtRes->execute();
        // $resultRes = $stmtRes->get_result();
        // $rowRes = $resultRes->fetch_assoc();
        // $ocupadasRes = $rowRes['ocupadas'];
        $ocupadasRes = $obj->ocupadasReservaciones($conx, $esteservicio, $fecha_egreso, $fecha_ingreso);
        //Traer fecha de egreso actual.
        $sqlFechaEgresoActual = mysqli_query($conx, "SELECT fechaegreso FROM ingresoegreso WHERE id = $id");
        $row = mysqli_fetch_assoc($sqlFechaEgresoActual);
        $fechaEgreso = $row['fechaegreso'];
        if ($fecha_egreso != $fechaEgreso) {
            if (($ocupadasIE + $ocupadasRes) > 0) {
                echo "<script>Swal.fire({
                icon: 'error',
                title: 'No hay habitaciones disponibles de este tipo en esas fechas.',
                showConfirmButton: false,
                html: '<br><a href=\"index.php?acc=vIngresoEgreso&pid=$pid\">ACEPTAR</a>'
                });</script>";
                break;
            }
        }
        try {
            $obj->ModificarIngresoEgresoPaciente($conx, $pid, $fecha_ingreso, $hora_ingreso, $habitacion, $familiar, $medico_user, $medico_name, $tipodeservicio, $seguro, $poliza, $diagnostico, $cirugiaprogramada, $cirugia_programada, $anestesiologo_user, $anestesiologo, $fecha_egreso, $hora_egreso, $diagnostico_egreso, $codigo_egreso, $tuvocirugia, $cirugia_egreso, $condicionegreso, $observacionesegreso, $medico_egreso_name, $medico_egreso_user, $enfermeria_name, $enfermeria_user, $tieneseguro, $id);
            //$obj->CambiarEstadoHabitacion($conx, $habitacion);
            if ($habitacion != $id_habitacion_actual) {

                $obj->CambiarEstadoHabitacion($conx, $habitacion);

                $obj->CambiarEstadoHabitacion2($conx, $id_habitacion_actual);
            }



            echo "<script>" . "Swal.fire({

                    icon: 'success',

                    title: 'Ingreso-Egreso modificado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vIngresoEgreso&pid=$pid'+'>ACEPTAR</a>',

                })" . "</script>";
        } catch (Exception $e) {

            echo "<script>" . "Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Ingreso-Egreso.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vIngresoEgreso&pid=$pid'+'>ACEPTAR</a>',

                })" . "</script>";



            $e->getMessage();
        }

        break;

    case 6: //Eliminar Hoja de Ingreso-Egreso.

        $resultado1 = $obj->ObtenerHojaIngresoEgreso($conx, $id);

        while ($data = $resultado1->fetch_array()) {

            $pid = $data['pid'];

            $alta = $data['alta'];

            $id_habitacion = $data['habitacion'];
        }



        if ($alta == "n") {

            $obj->CambiarEstadoHabitacion2($conx, $id_habitacion);
        }



        $obj->EliminarIngresoEgreso($conx, $id);

        $obj->EliminarHonorarioMedico($conx, $id);

        echo "<script>" . "window.location.replace('index.php?acc=vIngresoEgreso&pid=$pid');" . "</script>";

        break;

    case 7: //Dar de Alta al paciente.

        $id = trim($_POST['id']);



        $resultado1 = $obj->ObtenerHojaIngresoEgreso($conx, $id);

        while ($data = $resultado1->fetch_array()) {

            $pid = $data['pid'];

            $alta = $data['alta'];

            $id_habitacion = $data['habitacion'];
        }



        $obj->CambiarEstadoHabitacion2($conx, $id_habitacion);

        $obj->DarAltaPaciente($conx, $id);



        echo "<script>" . "window.location.replace('index.php?acc=vIngresoEgreso&pid=$pid');" . "</script>";

        break;

    default:
        break;
}

?>