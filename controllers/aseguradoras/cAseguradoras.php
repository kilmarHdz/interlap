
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

    require_once("./models/aseguradoras/mAseguradoras.php");

    require_once("./controllers/functions.php");



    $obj = new Aseguradoras();

    switch ($ac_aseguradoras) {

        case 1: //Mostrar la vista de Aseguradoras.

            $resultado1 = $obj->ObtenerAseguradoras($conx);

            require("./views/aseguradoras/vAseguradoras.php");

            break;

        case 2: //Formulario para agregar Aseguradora.

            require("./views/aseguradoras/vFormAddAseguradora.php");

            break;

        case 3: //Agregar la Asegurado en la BD.

            $nombre_aseguradora = trim($_POST['nombre_aseguradora']);

            $nombre_contacto = trim($_POST['nombre_contacto']);

            $tel_habiles = trim($_POST['tel_habiles']);

            $tel_nohabiles = trim($_POST['tel_nohabiles']);

            $email = trim($_POST['email']);

            $direccion = trim($_POST['direccion']);

            $num_reg_fiscal = trim($_POST['num_reg_fiscal']);

            $nit = trim($_POST['nit']);



            try {

                $obj->IngresarAseguradora($conx, $nombre_aseguradora, $nombre_contacto, $tel_habiles, $tel_nohabiles, $email, $direccion, $num_reg_fiscal, $nit);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Aseguradora agregada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vAseguradoras'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Aseguradora.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vAseguradoras'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Formulario para modificar Aseguradora.

            $id = $_GET['id'];

            $resultado1 = $obj->ObtenerAseguradoraID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $nombre_aseguradora = $datos['nombre_aseguradora'];

                $nombre_contacto = $datos['nombre_contacto'];

                $telefono_habiles = $datos['telefono_habiles'];

                $telefono_nohabiles = $datos['telefono_nohabiles'];

                $email = $datos['email'];

                $direccion = $datos['direccion'];

                $num_reg_fiscal = $datos['num_reg_fiscal'];

                $nit = $datos['nit'];

            }

            require("./views/aseguradoras/vFormModAseguradora.php");

            break;

        case 5: //Modificar la Aseguradora del formulario en la BD.

            $nombre_aseguradora = trim($_POST['nombre_aseguradora']);

            $nombre_contacto = trim($_POST['nombre_contacto']);

            $tel_habiles = trim($_POST['tel_habiles']);

            $tel_nohabiles = trim($_POST['tel_nohabiles']);

            $email = trim($_POST['email']);

            $direccion = trim($_POST['direccion']);

            $num_reg_fiscal = trim($_POST['num_reg_fiscal']);

            $nit = trim($_POST['nit']);

            $id = trim($_POST['id']);



            try {

                $obj->ModificarAseguradora($conx, $nombre_aseguradora, $nombre_contacto, $tel_habiles, $tel_nohabiles, $email, $direccion, $num_reg_fiscal, $nit, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Aseguradora modificada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vAseguradoras'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Aseguradora.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vAseguradoras'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 6: //Eliminar Aseguradora del sistema.

            $id = $_GET['id'];

            $obj->EliminarAseguradora($conx, $id);



            echo "<script>"."window.location.replace('index.php?acc=vAseguradoras');"."</script>";

            break;

        case 7: //Ver toda la información de la Aseguradora.

            $id = $_GET['id'];

            $resultado1 = $obj->ObtenerAseguradoraID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $nombre_aseguradora = $datos['nombre_aseguradora'];

                $nombre_contacto = $datos['nombre_contacto'];

                $telefono_habiles = $datos['telefono_habiles'];

                $telefono_nohabiles = $datos['telefono_nohabiles'];

                $email = $datos['email'];

                $direccion = $datos['direccion'];

                $num_reg_fiscal = $datos['num_reg_fiscal'];

                $nit = $datos['nit'];

            }

            require("./views/aseguradoras/vVerAseguradora.php");

            break;

        default:

            # code...

            break;

    }

?>