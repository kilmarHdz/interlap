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

    require_once("./models/indicaciones_auto/mIndicacionesAuto.php");

    require_once("./controllers/functions.php");



    $obj = new IndicacionesAuto();

    switch ($ac_indicacionesAuto) {

        case 1: //Mostrar la vista de Indicaciones Conjuntas.

            $user = $_SESSION['vsUser'];

            $rol = $_SESSION['vsRol'];

            $medico_asoc = $_SESSION['vsIdMedico'];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 10 || $rol == 12){

                require("./views/indicaciones_auto/vIndicacionesAuto.php");

            }else if($rol == 5 || $rol == 6){

                require("./views/indicaciones_auto/vIndicacionesAutoMedicos.php");

            }else if(($rol == 11 && ($medico_asoc == 0 || $medico_asoc == "")) || $rol == 16){
                require("./views/indicaciones_auto/vIndicacionesAutoSecretarial.php");
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
                while ($data = $resultado9->fetch_array()) {
                    $user = $data['login'];
                }
                
                $id_medico = $medico_asoc;

                require("./views/indicaciones_auto/vIndicacionesAutoSecretarial2.php");
            }

            break;

        case 2: //Formulario para agregar Grupo de Indicación Médica.

            $user = $_SESSION['vsUser'];

            $rol = $_SESSION['vsRol'];



            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            require("./views/indicaciones_auto/vFormAddGrupoIndicacion.php");

            break;

        case 3: //Agregar Grupo de Indicaciones Conjuntas en el sistema y en la BD.

            $nombre_conjuntas = $_POST['nombre_conjuntas'];

            $categoria = $_POST['categoria'];

            date_default_timezone_set('America/El_Salvador');

            $fecha = date("Y-m-d");

            $user = $_SESSION['vsUser'];

            $rol = $_SESSION['vsRol'];



            try {

                $obj->IngresarGrupoIndicaciones($conx, $nombre_conjuntas, $fecha, $user, $categoria, $rol);

                $getid = unresmas(mysqli_query($conx,"select max(id) from combos"),0);

    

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

                    html: '<br><a href='+'index.php?acc=vGrupoIndicaciondesConjuntas&id=$getid'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                $getid = unresmas(mysqli_query($conx,"select max(id) from combos"),0);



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

                    html: '<br><a href='+'index.php?acc=vGrupoIndicaciondesConjuntas&id=$getid'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Eliminar Grupo de Indicaciones Conjuntas.

            $id = $_GET['id'];

            $id = (int)($id);



            $obj->EliminarIndicacionesConjuntas($conx, $id);

            $obj->EliminarGrupoIndicacionesConjuntas($conx, $id);



            echo "<script>"."window.location.replace('index.php?acc=vIndicacionesConjuntas');"."</script>";

            break;

        case 5: //Modificar Grupo de Indicaciones Conjuntas.

            $id = $_GET['id'];

            $id = (int)($id);



            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id_grupo = $datos['id'];

                $nombre = $datos['nombre'];

            }



            require("./views/indicaciones_auto/vFormModGrupoIndicacion.php");

            break;

        case 6: //Modificar el Grupo de Indicaciones Conjuntas.

            $id = trim($_POST['id_grupo']);

            $nombre = trim($_POST['nombre_conjuntas']);



            try {

                $obj->ModificarGrupoIndicaciones($conx, $nombre, $id);

    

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

                    html: '<br><a href='+'index.php?acc=vIndicacionesConjuntas'+'>ACEPTAR</a>',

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

                    html: '<br><a href='+'index.php?acc=vIndicacionesConjuntas'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 7: //Ver Indicaciones del Grupo.

            $id = $_GET['id'];

            $id = (int)($id);



            $user = $_SESSION['vsUser'];

            $rol = $_SESSION['vsRol'];



            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $id);

            $numinfo = $obj->ObtenerCantGrupoIndicacionesID($conx, $id);



            require("./views/indicaciones_auto/vGrupoIndicaciondesConjuntas.php");

            break;

        case 8: //Formulario para agregar indicaciones al grupo de indiciaciones conjuntas.

            $id = $_GET['id'];

            $id = (int)($id);



            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $id);

            $numinfo = $obj->ObtenerCantGrupoIndicacionesID($conx, $id);



            require("./views/indicaciones_auto/vFormAddIndicacionesCon.php");

            break;

        case 9: //Eliminar Indicación.

            $id = $_GET['id'];

            $id = (int)($id);



            $proced = unresmas(mysqli_query($conx,"select comboid from combos2 where id='$id'"),0);



            $obj->EliminarIndicacionGrupo($conx, $id);



            echo "<script>"."window.location.replace('index.php?acc=vGrupoIndicaciondesConjuntas&id=$proced');"."</script>";

            break;

        case 10: //Formulario para modificar indicación conjunta.

            $id = $_GET['id'];

            $id = (int)($id);



            $resultado1 = $obj->ObtenerIndicacionID($conx, $id);



            require("./views/indicaciones_auto/vFormModIndicacionConjunta.php");

            break;

        case 11: //Agregar la indicación conjunta modificada en la base de datos.

            $indicacion = $_POST['indicacion'];

            $id_indicacion = $_POST['id_indicacion'];

            $proced = $_POST['id_grupo'];



            try {

                $obj->ModificarIndicacionConjunta($conx, $indicacion, $id_indicacion);

    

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

                    html: '<br><a href='+'index.php?acc=vGrupoIndicaciondesConjuntas&id=$proced'+'>ACEPTAR</a>',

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

                    html: '<br><a href='+'index.php?acc=vGrupoIndicaciondesConjuntas&id=$proced'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 12: //Ver las indicaciones dentro del grupo conjunto.

            $id = $_GET['id'];

            $id = (int)($id);



            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $id);

            $numinfo = $obj->ObtenerCantGrupoIndicacionesID($conx, $id);



            require("./views/indicaciones_auto/vVerGrupoIndicaciones.php");

            break;

        case 13: //Formulario para modificar la especialidad del grupo de indicaciones conjuntas.

            $id = $_GET['id'];

            $id = (int)($id);



            $user = $_SESSION['vsUser'];

            $rol = $_SESSION['vsRol'];



            $resultado1 = $obj->ObtenerGrupoIndicacionesID($conx, $id);

            $numinfo = $obj->ObtenerCantGrupoIndicacionesID($conx, $id);



            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 10){

                require("./views/indicaciones_auto/vFormModEspecialidadGrupo.php");

            }else if($rol == 5 || $rol == 6){

                require("./views/indicaciones_auto/vFormModEspecialidadGrupoMed.php");

            }

            break;

        case 14: //Modificar la especialidad del grupo de indicaciones conjuntas.

            $categoria = $_POST['categoria'];

            $id = $_POST['id'];



            try {

                $obj->ModificarCatGrupoIndicaciones($conx, $categoria, $id);

    

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vIndicacionesConjuntas";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vIndicacionesConjuntas";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        default:

            # code...

            break;

    }

?>