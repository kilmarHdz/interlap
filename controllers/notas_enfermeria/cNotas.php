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
    require_once("./controllers/functions.php");
    require_once("./models/notas_enfermeria/mNotas.php");

    $obj = new Notas();

    switch ($ac_notas) {
        case 1: //Mostrar la vista de Notas de Enfermería. 
            $pid = $_GET['pid'];
            $pid = (int)($pid);

            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);

            $resultado2 = $obj->ObtenerNotasPacienteID($conx, $pid);
            $resgetcuestionarios = $obj->ObtenerCantNotasPacienteID($conx, $pid);

            require("./views/notas_enfermeria/vNotas.php");
            break;

        case 2: //Mostrar el formulario para crear un nuevo grupo de Notas.
            $pid = $_GET['pid'];
            $pid = (int)($pid);

            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);

            $resultado2 = $obj->ObtenerTipoCirugiaPacienteID($conx, $pid);
            $resget = $obj->ObtenerCantTipoCirugiaPacienteID($conx, $pid);

            require("./views/notas_enfermeria/vFormAddGrupoNotas.php");
            break;

        case 3: //Crear el grupo de Notas de Enfermería.
            $pid = trim($_POST['pid']);

            $fechacirugia = trim($_POST['fechacirugia']);
            $tipodecirugia = trim($_POST['tipodecirugia']);
            $habitacion = trim($_POST['habitacion']);
            $fecha = date("Y-m-d");
            $hora = date("H:i");
            $usuario = $_SESSION['vsUser'];

            try {
                $obj->AgregarGrupoNotas($conx, $tipodecirugia, $habitacion, $fechacirugia, $fecha, $hora, $usuario, $pid);

                $resultado1 = $obj->ObtenerUltimoGrupo($conx);
                $getid = unresmas($resultado1,0);

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Grupo agregado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vGrupoNotas&proced=$getid'+'>ACEPTAR</a>',
                })"."</script>";
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al agregar Grupo.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vGrupoNotas&proced=$getid'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;

        case 4: //Mostrar formulario para modificar usuarios.
            $proced = trim($_GET['proced']);
            $proced = (int)($proced);
            $user = $_SESSION['vsUser'];
            $rol = $_SESSION['vsRol'];

            $resultado1 = $obj->ObtenerNotasID($conx, $proced);
            $numinfo = $obj->ObtenerCantNotasID($conx, $proced);

            $resultado3 = $obj->ObtenerNotasProce($conx, $proced);
            $ressignos = $obj->ObtenerCantNotasProce($conx, $proced);

            require("./views/notas_enfermeria/vGrupoNotas.php");
            break;
        case 5: //Mostrar el formulario para modificar el Grupo de Notas de Enfermería.
            $id = $_GET['id'];
            $id = (int)($id);

            $resultado1 = $obj->ObtenerNotasID($conx, $id);
            $resdatos = $obj->ObtenerCantNotasID($conx, $id);

            require("./views/notas_enfermeria/vFormModGrupoNotas.php");
            break;

        case 6: //Modificar la información del Grupo de Notas de Enfermería.
            $id = trim($_POST['id']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $tipodecirugia = trim($_POST['tipodecirugia']);
            $habitacion = trim($_POST['habitacion']);
            $pid = trim($_POST['pid']);

            try {
                $obj->ModificarGrupoNotas($conx, $tipodecirugia, $habitacion, $fechacirugia, $id);

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Grupo modificado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vNotas&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al modificar Grupo.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vNotas&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;

        case 7: //Borrar Grupo de Notas de Enfermería.
            $id = $_GET['id'];
            $id = (int)($id);

            $resultado1 = $obj->ObtenerPIDNotas($conx, $id);
            $pid = unresmas($resultado1,0);

            $obj->EliminarNotas($conx, $id);

            $obj->EliminarGrupoNotas($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vNotas&pid=$pid');"."</script>";
            break;

        case 8: //Formulario para agregar Nota de Enfermería.
            $id = (int)$_GET['id'];

            $rol = $_SESSION['vsRol'];

            $resultado1 = $obj->ObtenerNotasID($conx, $id);
            $resgetinfo = $obj->ObtenerCantNotasID($conx, $id);

            require("./views/notas_enfermeria/vFormAddNota.php");
            break;

        case 9: //Agregar la Nota de Enfermería.
            $id = trim($_POST['esteid']);
            $fecha_manual = trim($_POST['fecha']);
            $hora_manual = trim($_POST['hora']);
            date_default_timezone_set('America/El_Salvador');
            $fecha_auto = date("Y-m-d");
            $hora_auto = date("H:i:s");
            $contenido = trim($_POST['contenido']);
            $user = $_SESSION['vsUser'];

            try {
                $obj->AgregarNotas($conx, $id, $fecha_auto, $hora_auto, $fecha_manual, $hora_manual, $contenido, $user);

                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vGrupoNotas&proced=$id";
                    </script>
                REDIRECT;

                echo $redirect;
            } catch (Exception $e) {
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vGrupoNotas&proced=$id";
                    </script>
                REDIRECT;

                echo $redirect;

                $e->getMessage();
            }
            break;

        case 10: //Formulario para modificar Nota de Enfermería.
            $notaid = (int)$_GET['id'];
            $proced = (int)$_GET['proced'];

            $rol = $_SESSION['vsRol'];
            
            $resultado1 = $obj->ObtenerNotasID($conx, $proced);
            $resgetinfo = $obj->ObtenerCantNotasID($conx, $proced);

            $resultado3 = $obj->ObtenerNotasProceID($conx, $proced, $notaid);
            $rescheckindicaciones = $obj->ObtenerCantNotasProceID($conx, $proced, $notaid);

            require("./views/notas_enfermeria/vFormModNota.php");
            break;

        case 11: //Modificar la Nota de Enfermería.
            $esteid = trim($_POST['esteid']);
            $esteproced = trim($_POST['esteproced']);

            $fecha_manual = trim($_POST['fecha']);
            $hora_manual = trim($_POST['hora']);
            $contenido = trim($_POST['contenido']);

            try {
                $obj->ModificarNota($conx, $fecha_manual, $hora_manual, $contenido, $esteid);

                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vGrupoNotas&proced=$esteproced";
                    </script>
                REDIRECT;

                echo $redirect;
            } catch (Exception $e) {
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vGrupoNotas&proced=$esteproced";
                    </script>
                REDIRECT;

                echo $redirect;

                $e->getMessage();
            }
            break;

        case 12: //Borrar Nota de Enfermería.
            $id = $_GET['id'];
            $id = (int)($id);

            $resultado1 = $obj->ObtenerProcedimientoNotas($conx, $id);

            $proced = unresmas($resultado1,0);

            $obj->EliminarNotaID($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vGrupoNotas&proced=$proced');"."</script>";
            break;

        case 13:
            $proced = $_POST['proced'];
            $proced = (int)($proced);

            require("./views/notas_enfermeria/vNotasPDF.php");
            break;
        default:
            # code...
            break;
    }
?>