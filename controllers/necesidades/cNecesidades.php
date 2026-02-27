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

    require_once("./models/necesidades/mNecesidades.php");

    require_once("./controllers/functions.php");



    $obj = new Necesidades();

    switch ($ac_necesidades) {

        case 1: //Mostrar la vista de Necesidades No Cubiertas.

            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



            $resultado2 = $obj->ObtenerNecesidades($conx, $pid);

            $count_data = $obj->ObtenerCantNecesidades($conx, $pid);



            $resultado3 = $obj->ObtenerNecesidades($conx, $pid);



            require("./views/necesidades/vNecesidades.php");

            break;

        case 2: //Formulario para agregar Necesidades.

            $user = $_SESSION["vsUser"];



            $resultado1 = $obj->ObtenerPacienteID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacienteID($conx, $pid);



            require("./views/necesidades/vFormAddNecesidad.php");

            break;

        case 3: //Agregar Necesidad en el sistema y en la BD.

            $pid = trim($_POST['pid']);

            $usuario = trim($_POST['usuario']);

            $fechacita = trim($_POST['fechacita']);

            $medico = trim($_POST['medico_necesidad']);

            $nom_equipo = trim($_POST['nom_equipo']);

            $cant_equipo = trim($_POST['cant_equipo']);

            $descripcion_equipo = trim($_POST['descripcion_equipo']);

            $codigo = trim($_POST['codigo']);

            $insumo = trim($_POST['med_ins_necesidad']);

            $cant_insumo = trim($_POST['cant_insumo']);

            $proveedor = trim($_POST['proveedor']);

            $descripcion_insumo = trim($_POST['descripcion_insumo']);



            $infopaciente = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");



            while($info = mysqli_fetch_array($infopaciente)){

                $nombre = $info['nombre1']." ".$info['nombre2']." ".$info['apellido1']." ".$info['apellido2'];

            }



            try {

                $obj->IngresarNecesidad($conx, $pid, $fechacita, $nombre, $medico, $codigo, $insumo, $cant_insumo, $proveedor, $descripcion_insumo, $nom_equipo, $cant_equipo, $descripcion_equipo, $usuario);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Necesidad agregada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vNecesidades&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Necesidad.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vNecesidades&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        /*case 4: //Formulario para modificar Recetas.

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

            break;*/

        default:

            # code...

            break;

    }

?>