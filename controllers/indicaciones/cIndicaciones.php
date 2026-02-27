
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
    require_once("./models/indicaciones/mIndicaciones.php");
    require_once("./controllers/functions.php");

    $obj = new Indicaciones();
    switch ($ac_indicaciones) {
        case 1: //Mostrar la vista de Indicaciones Médicas.
            $pid = $_GET['pid'];
            $pid = (int)($pid);
            $rol = $_SESSION['vsRol'];

            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);

            $resultado2 = $obj->ObtenerIndicaciones($conx, $pid);
            $resgetcuestionarios = $obj->ObtenerCantIndicaciones($conx, $pid);

            require("./views/indicaciones/vIndicaciones.php");
            break;
        case 2: //Formulario para agregar Grupo de Indicaciones Médicas.
            $pid = $_GET['pid'];
            $pid = (int)($pid);

            $rol = $_SESSION['vsRol'];
            $user = $_SESSION['vsUser'];

            $medico = unresmas(mysqli_query($conx,"select nombre from medicos where login = '$user'"),0);

            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);

            $resultado2 = $obj->ObtenerUltimiaCirugiaPID($conx, $pid);
            $resget = $obj->ObtenerCantUltimiaCirugiaPID($conx, $pid);

            require("./views/indicaciones/vFormAddGrupoIndicaciones.php");
            break;
        case 3: //Agregar Grupo de Indicaciones en el sistema y en la BD.
            $rol = $_SESSION['vsRol'];
            $pid = trim($_POST['pid']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $tipodecirugia = trim($_POST['tipodecirugia']);
            $cirujano_nombre = trim($_POST['medico_indicaciones']);
            $habitacion = trim($_POST['habitacion']);
            date_default_timezone_set('America/El_Salvador');
            $fecha = date("Y-m-d");
            $hora = date("H:i");
            $user = $_SESSION['vsUser'];

            $cirujanoprincipal = unresmas(mysqli_query($conx,"select login from medicos where nombre = '$cirujano_nombre'"),0);

            try {
                $obj->IngresarGrupoIndicaciones($conx, $pid, $tipodecirugia, $cirujanoprincipal, $habitacion, $fechacirugia, $fecha, $hora, $user);
                $nuevogrupoid = unresmas(mysqli_query($conx,"select max(id) from indicindex where pid='$pid'"),0);
    
                if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 5 || $rol == 6){
                    echo "<script>"."Swal.fire({
                        icon: 'success',
                        title: 'Grupo de Indicaciones agregado exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vFormAddIndicaciones&proced=$nuevogrupoid'+'>ACEPTAR</a>',
                    })"."</script>";
                }else if($rol == 3){
                    echo "<script>"."Swal.fire({
                        icon: 'success',
                        title: 'Grupo de Indicaciones agregado exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vGrupoIndicaciones&proced=$nuevogrupoid'+'>ACEPTAR</a>',
                    })"."</script>";
                }
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al agregar Grupo de Indicaciones.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vIndicaciones&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;
        case 4: //Formulario para modificar Grupo de Indicaciones Médicas.
            $id = $_GET['id'];
            $id = (int)($id);

            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $id);
            $resdatos = $obj->ObtenerCantGrupoIndicacionesID($conx, $id);

            require("./views/indicaciones/vFormModGrupoIndicaciones.php");
            break;
        case 5: //Modificar el Grupo de Indicaciones Médicas.
            $id = trim($_POST['id']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $tipodecirugia = trim($_POST['tipodecirugia']);
            $cirujanoprincipal = trim($_POST['medico_indicaciones_user']);
            $habitacion = trim($_POST['habitacion']);
            $pid = trim($_POST['pid']);

            try {
                $obj->ModificarGrupoIndicaciones($conx, $tipodecirugia, $cirujanoprincipal, $habitacion, $fechacirugia, $id);
    
                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Grupo de Indicaciones modificado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vIndicaciones&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al modificar Grupo de Indicaciones.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vIndicaciones&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;
        case 6: //Ver las Indicaciones del Grupo.
            $proced = trim($_GET['proced']);
            $proced = (int)($proced);

            $rol = $_SESSION['vsRol'];

            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $proced);
            $numinfo = $obj->ObtenerCantGrupoIndicacionesID($conx, $proced);

            function extraerNombreApellido($nombreCompleto) {

                if(is_null($nombreCompleto)){
                    $nombreCompleto = '';
                };

                $partes = explode(" ", $nombreCompleto);
                if (count($partes) >= 2) {
                    $nombre = $partes[0];
                    $apellido = $partes[count($partes) - 2];
                } else {
                    $nombre = $partes[0];
                    $apellido = '';
                }
                
                return array($nombre, $apellido);
            }

            require("./views/indicaciones/vGrupoIndicaciones.php");
            break;
        case 7: //Agregar Indicaciones al Grupo.
            $proced = trim($_GET['proced']);
            $proced = (int)($proced);

            $user = $_SESSION['vsUser'];

            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $proced);
            $numinfo = $obj->ObtenerCantGrupoIndicacionesID($conx, $proced);

            require("./views/indicaciones/vFormAddIndicaciones.php");
            break;
        case 8: //Acceder al formulario para modificar Indicación (Solo usuarios Gerencial y Médico).
            $id = $_GET['id'];
            $id = (int)($id);

            $proced = $_GET['proced'];
            $proced = (int)($proced);

            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $proced);
            $numinfo = $obj->ObtenerCantGrupoIndicacionesID($conx, $proced);

            $resultado3 = $obj->ObtenerIndicacionID($conx, $id);
            while ($datos = $resultado3->fetch_array()) {
                $id_indicacion = $datos['id'];
                $indicacion = $datos['indicacion'];
            }

            require("./views/indicaciones/vFormModIndicacion.php");
            break;
        case 9: //Agregar la indicación modificada en la base de datos.
            $indicacion = $_POST['indicacion'];
            $id_indicacion = $_POST['id_indicacion'];
            $proced = $_POST['id_grupo'];

            try {
                $obj->ModificarIndicacion($conx, $indicacion, $id_indicacion);
    
                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Indicación modificada exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vGrupoIndicaciones&proced=$proced'+'>ACEPTAR</a>',
                })"."</script>";
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al modificar Indicación.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vGrupoIndicaciones&proced=$proced'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;
        case 10: //Eliminar Indicación.
            $id = $_GET['id'];
            $id = (int)($id);

            $proced = unresmas(mysqli_query($conx,"select procedimiento from indicaciones where id='$id'"),0);

            $obj->EliminarIndicacionGrupo($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vGrupoIndicaciones&proced=$proced');"."</script>";
            break;
        case 11: //Ver Grupos de Indicaciones Conjuntas.
            $proced = $_GET['proced'];
            $proced = (int)($proced);

            $pid = $_GET['pid'];
            $pid = (int)($pid);

            $resultado1 = $obj->ObtenerIndicacionesConjuntas($conx);

            require("./views/indicaciones/vVerIndicacionesConjuntas.php");
            break;
        case 12: //Asignar indicaciones conjuntas a paciente.
            $proced = trim($_POST['proced']);
            $pid = trim($_POST['pid']);
            $id = trim($_POST['id']);
            date_default_timezone_set('America/El_Salvador');
            $fecha = date("Y-m-d");
            $hora = date("H:i");
            $user = $_SESSION['vsUser'];

            $laboratorios = array();
            $gabinete = array();
            $i = 0;

            $resultado1 = $obj->ObtenerIndicacionesConjuntasAuto($conx, $id);
            // Inicializar el array fuera del while
            $indicacionesData = [];
            //try {
                while($data = $resultado1->fetch_array()){
                    $nombre = $data['nombre'];
                    $tipo = $data['tipo_indicacion'];
    
                    $proced = mysqli_real_escape_string($conx, $proced);
                    $fecha = mysqli_real_escape_string($conx, $fecha);
                    $hora = mysqli_real_escape_string($conx, $hora);
                    $nombre = mysqli_real_escape_string($conx, $nombre);
                    //$tipo = mysqli_real_escape_string($conx, $tipo);
                    $esteusuario = mysqli_real_escape_string($conx, $user);

                    if($tipo == "examen"){
                        $laboratorios[$i] = $nombre;
                    }else if($tipo == "gabinete"){
                        $gabinete[$i] = $nombre;
                    }

                    $indicacionesData[] = [
                        'indicacion' => $data['nombre'],
                        'tipo' => $data['tipo_indicacion'],  
                        'proced' => $proced,
                        'fecha' => $fecha,
                        'hora' => $hora,
                        'usuario' => $user
                    ];

                    //$obj->IngresarIndicaciones($conx, $proced, $fecha, $hora, $nombre, $tipo, $esteusuario);
                    $i++;
                } 
                // Codificar los datos a JSON
                $jsonData = json_encode($indicacionesData); 
                // Crear formulario oculto
                echo "<form id='redirectForm' method='POST' action='index.php?acc=vEditarIndicacionesConjuntas'>";
                echo "<input type='hidden' name='grupo' value='" . htmlspecialchars($proced, ENT_QUOTES) . "'>";  
                echo "<input type='hidden' name='datos' value='" . htmlspecialchars($jsonData, ENT_QUOTES) . "'>";
                echo "</form>";

                // Script para enviar el formulario automáticamente
                echo "<script>
                // Enviar automáticamente el formulario asegurando salir del modal
                window.top.document.body.appendChild(document.getElementById('redirectForm'));
                window.top.document.getElementById('redirectForm').submit();
                </script>";
            break;
        case 13: //Clonar ultimo grupo de indicaciones médicas.
            $pid = $_GET['pid'];
            $pid = (int)($pid);
            $user = $_SESSION['vsUser'];

            $resultado1 = $obj->ObtenerIndicacionLimitada($conx, $pid);
            $resgetcuestionarios = $obj->ObtenerCantIndicacionLimitada($conx, $pid);

            if($resgetcuestionarios < 1){
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vIndicaciones&pid=$pid";
                    </script>
                REDIRECT;
                echo $redirect;
            }else{
                while($datoss = $resultado1->fetch_array()){
                    $tipodecirugia = $datoss['tipodecirugia'];
                    $estecirujano = $datoss['cirujanoprincipal'];
                    $habitacion = $datoss['cirujanoprincipal'];
                    $estegrupoid = $datoss['id'];
                }

                date_default_timezone_set('America/El_Salvador');
                $fecha = date("Y-m-d");
                $hora = date("H:i");
                $fechacirugia = $fecha;

                $obj->IngresarGrupoIndicaciones($conx, $pid, $tipodecirugia, $estecirujano, $habitacion, $fechacirugia, $fecha, $hora, $user);

                $nuevogrupoid = unresmas(mysqli_query($conx,"select max(id) from indicindex where pid='$pid'"),0);

                //-------------AGREGAR CONTENIDO DE GRUPO------------------

                $resultado2 = $obj->ObtenerIndicacionesGrupoID($conx, $estegrupoid);
                $indicacionesData = [];

                while ($mostrarindics = $resultado2->fetch_array()){
                    $indicacionesData[] = [
                        'h1' => $mostrarindics['h1'],
                        'h2' => $mostrarindics['h2'],
                        'h3' => $mostrarindics['h3'],
                        'h4' => $mostrarindics['h4'],
                        'cumplimiento' => $mostrarindics['cumplimiento'],
                        'cumplimiento2' => $mostrarindics['cumplimiento2'],
                        'cumplimiento3' => $mostrarindics['cumplimiento3'],
                        'cumplimiento4' => $mostrarindics['cumplimiento4'],
                        'indicacion' => $mostrarindics['indicacion'],
                        'tipo' => $mostrarindics['tipo']
                    ];
                
                    //guardar si es necesario 

                   /* $obj->IngresarIndicacionesCopia(
                        $conx, 
                        $nuevogrupoid, 
                        $mostrarindics['h1'], 
                        $mostrarindics['h2'],  $mostrarindics['h3'], 
                        $mostrarindics['h4'], 
                        $mostrarindics['cumplimiento'], 
                        $mostrarindics['cumplimiento2'], 
                        $mostrarindics['cumplimiento3'], 
                        $mostrarindics['cumplimiento4'], 
                        $fecha, 
                        $hora, 
                        $mostrarindics['indicacion'], 
                        $mostrarindics['tipo'], 
                        $user
                    );*/

                }
                // Codificar los datos a JSON
                $jsonData = json_encode($indicacionesData);
                
                // Crear formulario oculto
                echo "<form id='redirectForm' method='POST' action='index.php?acc=vEditarIndicaciones'>";
                echo "<input type='hidden' name='grupo' value='" . htmlspecialchars($nuevogrupoid, ENT_QUOTES) . "'>"; // Grupo nuevo
                echo "<input type='hidden' name='grupo_original' value='" . htmlspecialchars($estegrupoid, ENT_QUOTES) . "'>"; // Grupo original
                echo "<input type='hidden' name='datos' value='" . htmlspecialchars($jsonData, ENT_QUOTES) . "'>";
                echo "</form>";

                // Script para enviar el formulario automáticamente
                echo "<script>document.getElementById('redirectForm').submit();</script>";


            }
            break;
        case 14: //Borrar grupo de indicaciones médicas.
            $id = $_GET['id'];
            $id = (int)($id);

            $pid = unresmas(mysqli_query($conx,"select pid from indicindex where id='$id'"),0);

            $obj->EliminarIndicacionesMedicas($conx, $id);
            $obj->EliminarGrupoIndicacionesMedicas($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vIndicaciones&pid=$pid');"."</script>";
            break;
        case 15: //Indicación completada por usuario enfermería.
            $id = $_GET['id'];
            $id = (int)($id);

            $proced = $_GET['proced'];
            $proced = (int)($proced);

            $user = $_SESSION['vsUser'];
            date_default_timezone_set('America/El_Salvador');
            $fecha = date("d-m-Y");
            $hora = date("H:i");
            $date = $hora." Hrs, el día ".$fecha;

            $obj->IndicacionCompletada($conx, $date, $user, $id);

            echo "<script>"."window.location.replace('index.php?acc=vGrupoIndicaciones&proced=$proced');"."</script>";
            break;
        case 16: //Completar todas las indicaciones de Medidas Generales por usuario enfermería.
            $proced = $_GET['proced'];
            $proced = (int)($proced);

            $user = $_SESSION['vsUser'];
            date_default_timezone_set('America/El_Salvador');
            $fecha = date("d-m-Y");
            $hora = date("H:i");
            $date = $hora." Hrs, el día ".$fecha;

            $obj->IndicacionesCompletadasMedidasGenerales($conx, $date, $user, $proced);

            echo "<script>"."window.location.replace('index.php?acc=vGrupoIndicaciones&proced=$proced');"."</script>";
            break;
        case 17: //Completar todas las indicaciones de Medicamentos por usuario enfermería.
            $proced = $_GET['proced'];
            $proced = (int)($proced);

            $user = $_SESSION['vsUser'];
            date_default_timezone_set('America/El_Salvador');
            $fecha = date("d-m-Y");
            $hora = date("H:i");
            $date = $hora." Hrs, el día ".$fecha;

            $obj->IndicacionesCompletadasMedicamentos($conx, $date, $user, $proced);

            echo "<script>"."window.location.replace('index.php?acc=vGrupoIndicaciones&proced=$proced');"."</script>";
            break;
        case 18: //Completar todas las indicaciones de Exámenes de Laboratorio por usuario enfermería.
            $proced = $_GET['proced'];
            $proced = (int)($proced);

            $user = $_SESSION['vsUser'];
            date_default_timezone_set('America/El_Salvador');
            $fecha = date("d-m-Y");
            $hora = date("H:i");
            $date = $hora." Hrs, el día ".$fecha;

            $obj->IndicacionesCompletadasLaboratorio($conx, $date, $user, $proced);

            echo "<script>"."window.location.replace('index.php?acc=vGrupoIndicaciones&proced=$proced');"."</script>";
            break;
        case 19: //Completar todas las indicaciones de Exámenes de Gabinete por usuario enfermería.
            $proced = $_GET['proced'];
            $proced = (int)($proced);

            $user = $_SESSION['vsUser'];
            date_default_timezone_set('America/El_Salvador');
            $fecha = date("d-m-Y");
            $hora = date("H:i");
            $date = $hora." Hrs, el día ".$fecha;

            $obj->IndicacionesCompletadasGabinete($conx, $date, $user, $proced);

            echo "<script>"."window.location.replace('index.php?acc=vGrupoIndicaciones&proced=$proced');"."</script>";
            break;
        default:
            # code...
            break;
    }
?>