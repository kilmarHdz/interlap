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

    require_once("./models/tipos_tecnicos_ins/mTipos_Tecnicos_Ins.php");



    $obj = new Tipos_Tecnicos();

    switch ($ac_tipos_tecnicos_ins) {

        case 1: //Mostrar la vista de tipos técnico.

            $resultado1 = $obj->ObtenerTiposTecnicosIns($conx);

            require("./views/tipos_tecnicos_ins/vTipos_Tecnicos_Ins.php");

            break;

        case 2: //Formulario para agregar tipo técnico.

            require("./views/tipos_tecnicos_ins/vFormAddTiposTecnicos.php");

            break;

        case 3: //Agregar el tipo técnico del formulario a la BD.

            $nom_tipo_tecnico = trim($_POST['nom_tipo_tecnico']);



            try {

                $obj->IngresarTiposTecnicosIns($conx, $nom_tipo_tecnico);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Tipo de Técnico agregado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vTiposTecnicosIns'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Tipo de Técnico.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vTiposTecnicosIns'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Formulario para modificar tipo técnico.

            $resultado = $obj->ObtenerTiposTecnicosInsID($conx, $id);

            require("./views/tipos_tecnicos_ins/vFormModTiposTecnicos.php");

            break;

        case 5: //Modificar el tipo técnico del formulario en la BD.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $nom_tipo_tecnico = trim($_POST['nom_tipo_tecnico']);



            try {

                $obj->ModificarTiposTecnicosIns($conx, $nom_tipo_tecnico, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Tipo de Técnico modificado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vTiposTecnicosIns'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Tipo de Técnico.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vTiposTecnicosIns'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 6: //Eliminar tipo técnico.

            $obj->EliminarTiposTecnicosIns($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vTiposTecnicosIns');"."</script>";

            break;

        default:

            # code...

            break;

    }

?>