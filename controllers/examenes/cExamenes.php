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
require_once("./models/examenes/mExamenes.php");
require_once("./controllers/functions.php");
$obj = new Examenes();
switch ($ac_examenes) {
    case 1: //Mostrar a vista de Exámenes de Laboratorio.
        $pid = $_GET['pid'];
        $pid = (int)($pid);
        $user = $_SESSION['vsUser'];
        $rol = $_SESSION['vsRol'];
        $resultado1 = $obj->ObtenerPacienteID($conx, $pid);
        $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);
        $resultado2 = $obj->ObtenerOrdenesLaboratorio($conx, $pid);
        $resver = $obj->ObtenerCantOrdenesLaboratorio($conx, $pid);
        require("./views/examenes/vExamenes.php");
        break;
    case 2: //Ir a la vista de Agregar Orden de Laboratoio.
        $pid = $_GET['pid'];
        $pid = (int)($pid);
        $resultado1 = $obj->ObtenerPacienteID($conx, $pid);
        require("./views/examenes/vAddOrden.php");
        break;
    case 3: //Ver el formulario para agregar examenes a la orden de laboratorio.
        $pid = $_GET['pid'];
        $pid = (int)($pid);
        $ordenid = isset($_GET['ordenid']) ? $_GET['ordenid'] : '0';

        $getusuarios = "select login,nombre from medicos where cat='Cirujano' and login != 'jportillo' order by nombre asc";
        $getusuarios2 = mysqli_query($conx, $getusuarios);
        $doctores_noms = array();

        if ($_SESSION['vsRol'] === 5 || $_SESSION['vsRol'] === 6) {
            $GetMedico = "SELECT login, nombre FROM medicos WHERE login = '" . $_SESSION['vsUser'] . "' ORDER BY nombre ASC";
            $GetMedico2 = mysqli_query($conx, $GetMedico);
            $Nombredoctor_actual = "";

            while ($nombre_completo = mysqli_fetch_array($GetMedico2)) {
                $Nombredoctor_actual = $nombre_completo['nombre'];
                $NombreLogin = $nombre_completo['login'];
            }
        } else {
            $Nombredoctor_actual = ""; // Valor por defecto
        }
        $i = 1;
        while ($nombre_completo = mysqli_fetch_array($getusuarios2)) {
            $doctores_noms[$i] = $nombre_completo['nombre'];
            $i = $i + 1;
        }
        $getexamenes = "SELECT e.nombre AS examen_nombre, g.nombre AS grupo_nombre, grupo
            FROM examenes_laboratorio e 
            INNER JOIN grup_exam_laboratorio g 
            ON e.grupo = g.id 
            ORDER BY g.id ASC;";
        $getexamenes2 = mysqli_query($conx, $getexamenes);
        // Array de números en palabras
        $numerosEnLetras = [
            "uno",
            "dos",
            "tres",
            "cuatro",
            "cinco",
            "seis",
            "siete",
            "ocho",
            "nueve",
            "diez",
            "once",
            "doce",
            "trece",
            "catorce",
            "quince",
            "dieciséis",
            "diecisiete",
            "dieciocho",
            "diecinueve",
            "veinte",
            "veintiuno",
            "veintidos",
            "veintitres",
            "veinticuatro",
            "veinticinco",
            "veintiseis",
            "veintisiete",
            "veintiocho",
            "veintinueve",
            "treinta",
            "treintaiuno",
            "treintaidos",
            "treintaitres",
            "treintaicuatro",
            "treintaicinco"
            // Puedes seguir agregando según necesites
        ];
        // Arrays para almacenar los exámenes de cada grupo
        $grupo1 = [];
        $grupo2 = [];
        $grupo3 = [];
        $grupo4 = [];
        $grupo5 = [];
        $grupo6 = [];
        $grupo7 = [];
        $grupo8 = [];
        $grupo9 = [];
        $grupo10 = [];
        $grupo11 = [];
        $grupo12 = [];
        $grupo13 = [];
        $grupo14 = [];
        $grupo15 = [];
        $grupo16 = [];
        $grupo17 = [];
        $grupo18 = [];
        $grupo19 = [];
        $grupo20 = [];
        $grupo12 = [];
        $grupo22 = [];
        $grupo23 = [];
        $grupo24 = [];
        $grupo25 = [];
        $grupo26 = [];
        $grupo27 = [];
        $grupo28 = [];
        $grupo29 = [];
        $grupo30 = [];
        $grupo31 = [];
        $grupo32 = [];
        $grupo33 = [];
        $grupo34 = [];
        $grupo35 = [];
        $grupo36 = [];
        $grupo37 = [];
        $grupo38 = [];
        $grupo39 = [];
        $grupo40 = [];
        $grupo41 = [];
        $grupo42 = [];
        $grupo43 = [];
        $grupo44 = [];
        $grupo45 = [];
        $grupo46 = [];
        while ($datos_examenes = mysqli_fetch_array($getexamenes2)) {
            $grupo_nombre = $datos_examenes['grupo_nombre'];
            $examen_nombre = $datos_examenes['examen_nombre'];
            // Distribuimos según el grupo
            switch ($grupo_nombre) {
                case 'PERFIL METABOLICO 1':
                    $grupo1[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL METABOLICO 2':
                    $grupo2[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL METABOLICO 3':
                    $grupo3[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'BACTEROLOGIA':
                    $grupo4[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'HEMATOLOGIA':
                    $grupo5[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'HEMATOSIS-COAGULACION':
                    $grupo6[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'INMUNO-HEMATOLOGIA':
                    $grupo7[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'QUIMICA SANGUINEA':
                    $grupo8[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'HORMONAS':
                    $grupo9[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'ENZIMAS':
                    $grupo10[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'MARCADORES TUMORALES':
                    $grupo11[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'CITO PATOLOGIA':
                    $grupo12[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'VIROLOGIA':
                    $grupo13[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'BACTERIOLOGIA':
                    $grupo14[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'URIANALISIS':
                    $grupo15[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'COPROLOGIA':
                    $grupo16[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'HONGOS':
                    $grupo17[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'ELECTROFORESIS':
                    $grupo18[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'DROGAS DE ABUSO':
                    $grupo19[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'DROGAS TERAPEUTICAS':
                    $grupo20[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PRUEBA DE PATERNIDAD':
                    $grupo21[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'METALES Y VENENOS':
                    $grupo22[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'VARIOS':
                    $grupo23[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL ECONOMICO DE RUTINA':
                    $grupo24[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL HEMATOLOGIA 1':
                    $grupo25[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'FROTIS/COLORACION DE GRAM':
                    $grupo26[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL DE RUTINA':
                    $grupo27[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL EJECUTIVO':
                    $grupo28[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL COMPLETO':
                    $grupo29[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL LIPIDOS TOTALES':
                    $grupo30[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL FEBRIL':
                    $grupo31[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL PRE-NATAL':
                    $grupo32[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL PRENATAL PARCIAL':
                    $grupo33[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL CARDIACO':
                    $grupo34[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL REUMATOIDEO':
                    $grupo35[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL HEPATICO':
                    $grupo36[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL RENAL':
                    $grupo37[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL QUIMICO':
                    $grupo38[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL HEMATOLOGICO':
                    $grupo39[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL DE COAGULACION':
                    $grupo40[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL PRE-OPERATORIO':
                    $grupo41[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL DROGAS DE ABUSO':
                    $grupo42[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL TIROIDEO':
                    $grupo43[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL ELECTROLITOS':
                    $grupo44[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'PERFIL TOLERANCIA GLUCOSA':
                    $grupo45[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                case 'FROTIS DE SANGRE PERIFERICA':
                    $grupo46[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
                default:
                    $otros[] = [
                        'nombregrupo' => $grupo_nombre,
                        'examen' => $examen_nombre
                    ];
                    break;
            }
        }
        require("./views/examenes/vFormAddExamenes.php");
        break;
    case 4: //Imprimir la orden de exámenes de laboratorio.
        $ordenid = $_GET['ordenid'];
        $ordenid = (int)($ordenid);
        $resultado1 = $obj->ObtenerExamenesOrdenID2($conx, $ordenid);
        $resinfo = $obj->ObtenerCantExamenesOrdenID2($conx, $ordenid);
        require("./views/examenes/vImprimirOrden.php");
        break;
    case 5: //Eliminar orden de laboratorio.
        $ordenid = $_GET['ordenid'];
        $ordenid = (int)($ordenid);
        $pid = unresmas(mysqli_query($conx, "select pid from laboratorio2 where ordenid='$ordenid'"), 0);
        $obj->EliminarOrdenLab($conx, $ordenid);
        $obj->EliminarExamenesOrden($conx, $ordenid);
        $obj->EliminarExamenesEnResultadosExamenes($conx, $ordenid);

        echo "<script>" . "window.location.replace('index.php?acc=vExamenes&pid=$pid');" . "</script>";
        break;
    case 92: //Eliminar examen individual
        $ordenid = $_GET['ordenid'];
        $examen = $_GET['examen'];
        $ordenid = (int)($ordenid);
        $pid = unresmas(mysqli_query($conx, "select pid from laboratorio2 where ordenid='$ordenid'"), 0);
        $obj->EliminarExamenIndividual($conx, $ordenid, $examen);
        echo "<script>" . "window.location.replace('index.php?acc=vExamenes&pid=$pid');" . "</script>";
        break;
    case 6: //Agregar examenes en la orden de laboratorio.
        $ordenid = $_GET['ordenid'];
        $ordenid = (int)($ordenid);
        $user = $_SESSION['vsUser'];
        $rol = $_SESSION['vsRol'];
        $datos2 = $obj->ObtenerExamenesOrdenID2($conx, $ordenid);
        require("./views/examenes/vAddExamenes.php");
        break;
    case 7: //Seleccionar los examenes para agregar resultados.
        $ordenid = $_GET['ordenid'];
        $ordenid = (int)($ordenid);
        $resultado1 = $obj->ObtenerExamenesOrdenID($conx, $ordenid);
        $pid = $_GET['pid'];
        $pid = (int)($pid);
        require("./views/examenes/vSelect_exams.php");
        break;
    case 8:
        $pid = $_POST['pid'];
        $ordenid = $_POST['ordenid'];
        $examenes = $_POST['examenes'];
        foreach ($examenes as $examen) {
            $ConsultaGrupo = mysqli_query($conx, "SELECT grupoid FROM laboratorio where ordenid = '$ordenid' AND 
        examen = '$examen' ");
            $grupoid = unresmas($ConsultaGrupo, 0);
            $ConsultaResultados = mysqli_query($conx, "INSERT INTO resultados_exams (ordenid, pid, 
        grupoid, examen1) values('$ordenid', '$pid', '$grupoid', '$examen')");
        }
        $redirect = <<<REDIRECT
                <script language="javascript" type="text/javascript">
                    <!--
                        top.location.href = "index.php?acc=vAddExamenes&ordenid=$ordenid&pid=$pid";
                    -->
                </script>
            REDIRECT;
        echo $redirect;
        break;
    case 90: //Modificar respuestas de los examenes
        $ordenid = $_GET['ordenid'];
        $ordenid = (int)($ordenid);
        $grupoid = trim($_GET['grupoid']);
        $grupoid = (int)($grupoid);
        $res1 = $obj->ObtenerExamenesOrdenID2($conx, $ordenid);
        $resdatos = $obj->ObtenerCantExamenesOrdenID2($conx, $ordenid);
        require("./views/examenes/FuncionesExamenes.php");
        require("./views/examenes/vModificarRespuestas.php");
        break;
    case 91: //Guardar las respuestas de los examenes
        $examenes = $_POST['examen']; // Este es un array con todos los resultados
        $pid = $_POST['pid'];
        $ordenid = $_POST['ordenid'];
        $sensible = isset($_POST['sensible']) ? $_POST['sensible'] : null;
        $resistente = isset($_POST['resistente']) ? $_POST['resistente'] : null;
        $antibiograma = isset($_POST['antibiograma']) ? $_POST['antibiograma'] : null;
        $antibiotico = isset($_POST['antibiotico']) ? $_POST['antibiotico'] : null;
        $cim = isset($_POST['cim']) ? $_POST['cim'] : null;
        $microorganismo = isset($_POST['microorganismo']) ? $_POST['microorganismo'] : null;
        $isi = isset($_POST['isi']) ? $_POST['isi'] : null;
        $inr = isset($_POST['inr']) ? $_POST['inr'] : null;
        $componente = isset($_POST['componente']) ? $_POST['componente'] : null;
        $tipo = isset($_POST['tipo']) ? $_POST['tipo'] : null;
        $donante = isset($_POST['donante']) ? $_POST['donante'] : null;
        $fecha_prueba_cruzada = isset($_POST['fecha_prueba_cruzada']) ? $_POST['fecha_prueba_cruzada'] : null;

        try {
            if ($microorganismo !== null) {
                foreach ($microorganismo as $resultadoId => $resultado) {
                    $sql = "UPDATE resultados_exams 
                        SET microorganismo_aislado = '$resultado' 
                        WHERE id = '$resultadoId'";
                    mysqli_query($conx, $sql);

                    // Extraer el valor para usarlo después
                    $microAislado = $resultado;
                }
            }
            if ($antibiograma !== null) {
                foreach ($antibiograma as $id => $valores) {
                    if (is_numeric($id)) {  // Asegurar que el ID sea válido
                        // Limpiar valores para evitar inyección SQL
                        $valorSensible = !empty($valores['sensible']) ? "'" . mysqli_real_escape_string($conx, $valores['sensible']) . "'" : "NULL";
                        $valorResistente = !empty($valores['resistente']) ? "'" . mysqli_real_escape_string($conx, $valores['resistente']) . "'" : "NULL";
                        $valorAntibiotico = !empty($valores['antibiotico']) ? "'" . mysqli_real_escape_string($conx, $valores['antibiotico']) . "'" : "NULL";
                        $valorCIM = !empty($valores['cim']) ? "'" . mysqli_real_escape_string($conx, $valores['cim']) . "'" : "NULL";

                        if (empty($valores['sensible']) && empty($valores['resistente']) && empty($valores['antibiotico']) && empty($valores['cim'])) {
                            if (is_numeric($id)) {  // Asegurar que el ID sea válido antes de eliminar
                                $sql = "DELETE FROM resultados_exams WHERE id = $id";
                                mysqli_query($conx, $sql);
                            }
                        } else {
                            // Actualizar el registro en la BD
                            $sql = "UPDATE resultados_exams 
                    SET antibiotico = $valorAntibiotico, 
                        microorganismo_aislado = '$microAislado', 
                        cim = $valorCIM, 
                        sensible = $valorSensible, 
                        resistente = $valorResistente
                    WHERE id = $id";

                            mysqli_query($conx, $sql);
                        }
                    }
                }
            }
            if ($sensible !== null || $resistente !== null || $antibiotico !== null || $cim !== null) {
                // Asegurar que los arrays tengan la misma cantidad de elementos
                $maxCount = max(count($sensible), count($resistente), count($antibiotico),  count($cim));
                for ($i = 0; $i < $maxCount; $i++) {
                    $valorSensible = isset($sensible[$i]) ? "'" . mysqli_real_escape_string($conx, $sensible[$i]) . "'" : "NULL";
                    $valorResistente = isset($resistente[$i]) ? "'" . mysqli_real_escape_string($conx, $resistente[$i]) . "'" : "NULL";
                    $valorAntibiotico = isset($antibiotico[$i]) ? "'" . mysqli_real_escape_string($conx, $antibiotico[$i]) . "'" : "NULL";
                    $valorCIM = isset($cim[$i]) ? "'" . mysqli_real_escape_string($conx, $cim[$i]) . "'" : "NULL";
                    $sql = "INSERT INTO resultados_exams (ordenid, pid, grupoid, examen1, microorganismo_aislado,  antibiotico, cim, sensible, resistente)
                        VALUES ($ordenid, $pid, '4', 'Antibiograma', '$microAislado', $valorAntibiotico, $valorCIM, $valorSensible, $valorResistente)";
                    mysqli_query($conx, $sql);
                }
            }

            if ($isi) {
                // Recorremos el array de resultados
                foreach ($isi as $resultadoId => $resultado) {
                    $sql = "UPDATE resultados_exams 
                    SET isi = '$resultado' 
                    WHERE id = '$resultadoId'";
                    mysqli_query($conx, $sql);
                }
            }
            if ($inr) {
                foreach ($inr as $resultadoId => $resultado) {
                    $sql = "UPDATE resultados_exams 
                    SET inr = '$resultado' 
                    WHERE id = '$resultadoId'";
                    mysqli_query($conx, $sql);
                }
            }
            
            if ($componente) {
                foreach ($componente as $resultadoId => $resultado) {
                    $sql = "UPDATE resultados_exams 
                    SET componente = '$resultado' 
                    WHERE id = '$resultadoId'";
                    mysqli_query($conx, $sql);
                }
            }
            if ($tipo) {
                foreach ($tipo as $resultadoId => $resultado) {
                    $sql = "UPDATE resultados_exams 
                    SET tipo = '$resultado' 
                    WHERE id = '$resultadoId'";
                    mysqli_query($conx, $sql);
                }
            }
            if ($donante) {
                foreach ($donante as $resultadoId => $resultado) {
                    $sql = "UPDATE resultados_exams 
                    SET donante = '$resultado' 
                    WHERE id = '$resultadoId'";
                    mysqli_query($conx, $sql);
                }
            }
            if ($fecha_prueba_cruzada) {
                foreach ($fecha_prueba_cruzada as $resultadoId => $resultado) {
                    $sql = "UPDATE resultados_exams 
                    SET fecha_prueba_cruzada = '$resultado' 
                    WHERE id = '$resultadoId'";
                    mysqli_query($conx, $sql);
                }
            }
            foreach ($examenes as $resultadoId => $resultado) {
                $sql = "UPDATE resultados_exams 
                    SET resultado1 = '$resultado' 
                    WHERE id = '$resultadoId'";
                mysqli_query($conx, $sql);
            }
            echo "<script>" . "Swal.fire({
                    icon: 'success',
                    title: 'Resultados de Examen agregados exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vAddExamenes&ordenid=$ordenid&pid=$pid'+'>ACEPTAR</a>',
                })" . "</script>";
        } catch (Exception $e) {
            echo "<script>" . "Swal.fire({
                    icon: 'error',
                    title: 'Error al agregar resultados de Examen.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vAddExamenes&ordenid=$ordenid&pid=$pid'+'>ACEPTAR</a>',
                })" . "</script>";
            echo $e->getMessage();
        }
        break;
    case 12: //Eliminar Resultados de Exámenes.
        $grupoid = $_GET['id'];
        $grupoid = (int)($grupoid);
        $ordenid = $_GET['ordenid'];
        $ordenid = (int)($ordenid);
        $pid = $_GET['pid'];
        $pid = (int)($pid);
        $exam = mysqli_query($conx, "select  * from resultados_exams where ordenid='$ordenid' and pid='$pid'  and grupoid='$grupoid' order by id desc");
        foreach ($exam as $resultados) {
            $obj->EliminarResultadosExamenes($conx, $resultados['id']);
        }
        echo "<script>" . "window.location.replace('index.php?acc=vAddExamenes&ordenid=$ordenid&pid=$pid');" . "</script>";
        break;

    default:

        # code...

        break;
}

?>