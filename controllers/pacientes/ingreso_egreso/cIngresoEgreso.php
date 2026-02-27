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

    require_once('./models/conexion-latin1.php');

    require_once('./models/pacientes/ingreso_egreso/mIngresoEgreso.php');



    $ingresoEgreso = new IngresoEgreso();



    function fechanice($fecha){

        list($a, $m, $d) = explode("-", $fecha);

        $fecha = $d."-".$m."-".$a;

        return $fecha; 

    }



    function unresmas($queryfull) {

        $estaquery = $queryfull;

        $resultado = null;

        while($esteresultado = mysqli_fetch_array($estaquery)) {

            $resultado = $esteresultado[0];

        }

        

        if($resultado === null) {

            return null;

        }

        return $resultado;

    }



    function fechaok($estafecha) {



        $result_day = substr($estafecha,8,2);

        $result_month = substr($estafecha,5,2);

        $result_year = substr($estafecha,0,4);

        

        if ($result_month == "01") {

            $monthinletters = "Enero";

        }

        if ($result_month == "02"){

            $monthinletters = "Febrero";

        }

        if ($result_month == "03"){

            $monthinletters = "Marzo";

        }

        if ($result_month == "04"){

            $monthinletters = "Abril";

        }

        if ($result_month == "05"){

            $monthinletters = "Mayo";

        }

        if ($result_month == "06"){

            $monthinletters = "Junio";

        }

        if ($result_month == "07"){

            $monthinletters = "Julio";

        }

        if ($result_month == "08"){

            $monthinletters = "Agosto";

        }

        if ($result_month == "09"){

            $monthinletters = "Septiembre";

        }

        if ($result_month == "10"){

            $monthinletters = "Octubre";

        }

        if ($result_month == "11"){

            $monthinletters = "Noviembre";

        }

        if ($result_month == "12"){

            $monthinletters = "Diciembre";

        }

        

        return $result_day." de ".$monthinletters." de ".$result_year; 

    }



    switch($acIngresoEgreso) {

        //Vista principal de hojas de ingreso/egreso

        case 1:

            $pid = $_GET['pid'];

            $pid = (int)($pid);



            //Variables para vista ingreso egreso

            $pexistencia = $ingresoEgreso->ExistenciaPacientes($conx, $pid);

            $respexistencia = $ingresoEgreso->CantidadExistencias($conx, $pid);

            $ver = $ingresoEgreso->ObtenerIngresosEgresos($conx, $pid);

            $resver = $ingresoEgreso->CantidadIngresosEgresos($conx, $pid);



            require('./views/pacientes/ingreso_egreso/vIngresoEgreso.php');

            break;

        //Agregar una nueva hoja de ingreso

        case 2:

            $pid = $_GET['pid'];

            $pid = (int)($pid);



            //Variables de datos del formulario

            $pexistencia = $ingresoEgreso->ExistenciaPacientes($conx, $pid);

            $respexistencia = $ingresoEgreso->CantidadExistencias($conx, $pid);

            $getmedicos2 = $ingresoEgreso->ObtenerMedicos($conx);

            $getCirugias = $ingresoEgreso->ObtenerNomCirugias($conx);

            $ultimaCirugia1 = $ingresoEgreso->ObtenerUltimaCirugia($conx, $pid);

            $ultimacirugia = unresmas($ultimaCirugia1,0);

            $getMedicosAnestesista = $ingresoEgreso->ObtenerMedicos2($conx);

            $ultimoAnestesiologo1 = $ingresoEgreso->ObtenerUltimoAnestesiologo($conx, $pid);

            $ultimoanestesiologo = unresmas($ultimoAnestesiologo1,0);

            $getEnfermeras = $ingresoEgreso->ObtenerEnfermeras($conx);

            $getMedicosAnestesista2 = $ingresoEgreso->ObtenerMedicos2($conx);

            $habitacionesDispo = $ingresoEgreso->obtenerHabitacionesDispo($conx);



            require_once('./views/pacientes/ingreso_egreso/vAgregarHoja2.php');

            break;

        case 3:

            $pid = trim($_POST['pid']);

            $familiar = trim($_POST['familiar']);

            $medico = trim($_POST['medico']);

            $tipodeservicio = trim($_POST['tipodeservicio']);

            $seguro = trim($_POST['seguro']);

            $poliza = trim($_POST['poliza']);

            $diagnostico = trim($_POST['diagnostico']);

            $cirugiaprogramada  = trim($_POST['cirugiaprogramada']);

            $tipodecirugia = trim($_POST['tipodecirugia']);

            $anestesiologo = trim($_POST['anestesiologo']);

            $fecha = trim($_POST['fecha']);

            $hora = trim($_POST['hora']);

            $fechaegreso = trim($_POST['fechaegreso']);

            $horaegreso = trim($_POST['horaegreso']);

            $diagnosticoegreso = trim($_POST['diagnosticoegreso']);

            $codigoegreso = trim($_POST['codigoegreso']);

            $tuvocirugia = trim($_POST['tuvocirugia']);

            $cirugiaegreso = trim($_POST['cirugiaegreso']);

            $condicionegreso = trim($_POST['condicionegreso']);

            $observacionesegreso = trim($_POST['observacionesegreso']);

            $medicoegreso = trim($_POST['medicoegreso']);

            $enfermeraegreso = trim($_POST['enfermeraegreso']);

            $habitacion = trim($_POST['habitacion']);

            $usuario = $_SESSION['vsUser'];



            if($familiar == "") {

                echo "alert('Familiar responsable es obligatorio');";

                exit();

            }



            if($medico == ""){

                echo "alert('Médico a cargo es obligatorio');";

                exit();

            }



            if($diagnostico == ""){

                echo "alert('Diagnóstico de ingreso es obligatorio');";

                exit();

            }



            /* $check = $ingresoEgreso->ObtenerHabitacionDispo($conx, $habitacion);

            $rescheck = mysqli_num_rows($check);



            if($rescheck > 0){

                echo "alert('Esta habitación está ocupada');";

                exit();

            } */



            if($habitacion == "") {

                echo "alert('Sin habitaciones disponibles');";

                exit();

            }



            if($tipodeservicio != "Seguro Medico") {

                $seguro = "";

                $poliza = "";

            }



            if($cirugiaprogramada = "NO") {

                $tipodecirugia = "";

                $anestesiologo = "";

            }

            

            $ingresoEgreso->agregarGrupoSignos($conx, $pid, $diagnostico, $habitacion, $fecha, $fecha, $hora, $usuario);



            $ingresoEgreso->AgregarHojaIngresoEgreso($conx, $pid, $familiar, $medico, $tipodeservicio, $seguro, $poliza, $diagnostico, $cirugiaprogramada, $tipodecirugia, $anestesiologo, $fecha, $hora, $fechaegreso, $horaegreso, $diagnosticoegreso, $codigoegreso, $tuvocirugia, $cirugiaegreso, $condicionegreso, $observacionesegreso, $medicoegreso, $enfermeraegreso, $usuario, $habitacion);





            //Actualizar estado de la habitacion seleccionada

            $estadoHabitacion = "Ocupado";

            $ingresoEgreso->actualizarEstadoHabitaciones($conx, $estadoHabitacion, $habitacion);



            echo "<script>"."Swal.fire({

                icon: 'success',

                title: 'Hoja agregada exitosamente.',

                text: '',

                confirmButtonText: 'Aceptar',

                allowOutsideClick: false,

                allowEscapeKey: false,

                allowEnterKey: false,

                stopKeydownPropagation: false,

                showConfirmButton: false,

                html: '<br><a href='+'index.php?acc=vIngresoEgreso&pid=$pid'+'>ACEPTAR</a>',

            })"."</script>";

            break;

        case 4:

            //Vista Modificar hoja de ingreso-egreso

            $id = $_GET['id'];

            $id = (int)($id);



            //Variables de datos del formulario

            //$pexistencia = $ingresoEgreso->ExistenciaPacientes($conx, $pid);

            //$respexistencia = $ingresoEgreso->CantidadExistencias($conx, $pid);

            $getmedicos2 = $ingresoEgreso->ObtenerMedicos($conx);

            $getCirugias = $ingresoEgreso->ObtenerNomCirugias($conx);

            //$ultimaCirugia1 = $ingresoEgreso->ObtenerUltimaCirugia($conx, $pid);

            //$ultimacirugia = unresmas($ultimaCirugia1,0);

            $getMedicosAnestesista = $ingresoEgreso->obtenerAnestesiologoSelect($conx);

            //$ultimoAnestesiologo1 = $ingresoEgreso->ObtenerUltimoAnestesiologo($conx, $pid);

            //$ultimoanestesiologo = unresmas($ultimoAnestesiologo1,0);

            $getEnfermeras = $ingresoEgreso->ObtenerEnfermeras($conx);

            $getMedicosEgreso = $ingresoEgreso->ObtenerMedicos2($conx);

            $datos2 = $ingresoEgreso->obtenerHojaIngresoPaciente($conx, $id);

            $resdatos = $ingresoEgreso->obtenerFilasHojaIngresoPaciente($conx, $id);



            require('./views/pacientes/ingreso_egreso/vModHoja2.php');

            break;

        case 5:

            //Modificar Hoja de ingreso-egreso

            $id = trim($_POST['id']);

            $id = (int)($id);



            //Datos formulario

            $familiar = trim($_POST['familiar']);

            $medico = trim($_POST['medico']);

            $tipodeservicio = trim($_POST['tipodeservicio']);

            $seguro = trim($_POST['seguro']);

            $poliza = trim($_POST['poliza']);

            $diagnostico = trim($_POST['diagnostico']);

            $cirugiaprogramada  = trim($_POST['cirugiaprogramada']);

            $tipodecirugia = trim($_POST['tipodecirugia']);

            $anestesiologo = trim($_POST['anestesiologo']);

            $fecha = trim($_POST['fecha']);

            $hora = trim($_POST['hora']);

            $fechaegreso = trim($_POST['fechaegreso']);

            $horaegreso = trim($_POST['horaegreso']);

            $diagnosticoegreso = trim($_POST['diagnosticoegreso']);

            $codigoegreso = trim($_POST['codigoegreso']);

            $tuvocirugia = trim($_POST['tuvocirugia']);

            $cirugiaegreso = trim($_POST['cirugiaegreso']);

            $condicionegreso = trim($_POST['condicionegreso']);

            $observacionesegreso = trim($_POST['observacionesegreso']);

            $medicoegreso = trim($_POST['medicoegreso']);

            $enfermeraegreso = trim($_POST['enfermeraegreso']);

            $habitacion = trim($_POST['habitacion']);



            if($familiar == "") {

                echo "alert('Familiar responsable es obligatorio');";

                exit();

            }



            if($medico == ""){

                echo "alert('Médico a cargo es obligatorio');";

                exit();

            }



            if($diagnostico == ""){

                echo "alert('Diagnóstico de ingreso es obligatorio');";

                exit();

            }



            if($tipodeservicio != "Seguro Medico") {

                $seguro = "";

                $poliza = "";

            }



            if($cirugiaprogramada = "NO") {

                $tipodecirugia = "";

                $anestesiologo = "";

            }



            $ingresoEgreso->modificarHojaIngresoEgreso($conx, $fecha, $hora, $familiar, $medico, $tipodeservicio, $seguro, $poliza, $diagnostico, $cirugiaprogramada, $tipodecirugia, $anestesiologo, $fechaegreso, $horaegreso, $diagnosticoegreso, $codigoegreso, $tuvocirugia, $cirugiaegreso, $condicionegreso, $observacionesegreso, $medicoegreso, $enfermeraegreso, $habitacion, $id);



            $getPid = $ingresoEgreso->obtenerPidIngresoEgreso($conx, $id);

            $pid = unresmas($getPid, 0);



            echo "<script>"."Swal.fire({

                icon: 'success',

                title: 'Hoja modificada exitosamente.',

                text: '',

                confirmButtonText: 'Aceptar',

                allowOutsideClick: false,

                allowEscapeKey: false,

                allowEnterKey: false,

                stopKeydownPropagation: false,

                showConfirmButton: false,

                html: '<br><a href='+'index.php?acc=vIngresoEgreso&pid=$pid'+'>ACEPTAR</a>',

            })"."</script>";

            break;

        case 6:

            //Eliminar Hoja de ingreso-egreso

            $id = $_GET['id'];

            $idHabitacion = $_GET['idHabitacion'];

            $estado = "Disponible";



            $getPid = $ingresoEgreso->obtenerPidIngresoEgreso($conx, $id);

            $pid = unresmas($getPid, 0);

            $ingresoEgreso->eliminarHojaIngresoEgreso($conx, $id);

            $ingresoEgreso->eliminarHojaEnHonorarios($conx, $id);

            $ingresoEgreso->actualizarEstadoHabitaciones($conx, $estado, $idHabitacion);

            $CUATRO = <<<CUATROO

                <script language="javascript" type="text/javascript">

                <!--

                    window.location="index.php?acc=vIngresoEgreso&pid=$pid";

                -->

                </script>

            CUATROO;

            echo $CUATRO; 

            break;

        //Ventana desplegable de honorarios medicos

        case 7:



            require_once('./views/pacientes/ingreso_egreso/medicoHonorarios2.php');

            break;

        case 8:

            $idHojaIngreso = $_POST['id'];

            $idHabitacion = $_POST['idHabitacion'];

            $ingresoEgreso->actualizarEstadoHabitaciones($conx, "Disponible", $idHabitacion);

            $ingresoEgreso->darAltaHojaIngreso($conx, $idHojaIngreso, "s");

            $getPid = $ingresoEgreso->obtenerPidIngresoEgreso($conx, $idHojaIngreso);

            $pid = unresmas($getPid, $idHojaIngreso);



            $CUATRO = <<<CUATROO

                <script language="javascript" type="text/javascript">

                <!--

                    window.location="index.php?acc=vIngresoEgreso&pid=$pid";

                -->

                </script>

            CUATROO;

            echo $CUATRO; 

            break;

        default:

         # code...

            break;

    }

?>