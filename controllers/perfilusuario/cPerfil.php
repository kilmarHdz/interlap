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

    require("./models/perfilusuario/mPerfil.php");



    $obj = new PerfilUsuario();

    $obj2 = new Autenticar();



    switch ($ac_perfilusuario) {

        case 1: //Mostrar la vista del Perfil de Usuario.

            $login = $_SESSION['vsUser'];

            $user_id = $_SESSION['vsUserId'];



            $resultado2 = $obj2->autenticar_nivel2();

            $resultado = $obj->ObtenerPerfil($conx, $login);
            
            require("./views/perfilusuario/vPerfil.php");

            break;

        case 2: //Mostar la vista del formulario para modificar los datos del Perfil de Usuario.

            $id = $_GET['id'];

            $user = $_SESSION['vsUser'];

            $resultado = $obj->ObtenerPerfil($conx, $user);



            while($perfil = $resultado->fetch_array()){

                $nombres = $perfil['nombre'];

                $apellidos = $perfil['apellido'];

                $completo = $nombres." ".$apellidos;

                $usuario = $perfil['login'];

                $fechanac = $perfil['fechanac'];

                $email = $perfil['email'];

                $telefono = $perfil['telefono'];

                $numdoc = $perfil['numdoc'];

                $direccion = $perfil['direccion'];

            }

            require("./views/perfilusuario/vFormModPerfil.php");

            break;

        case 3: //Modificar la Información del Usuario.

            $id = $_POST['id_user'];

            $apellidos = $_POST['apellidos_user'];

            $nombres = $_POST['nombres_user'];

            $npwd = trim($_POST['npwd']);

            $rnpwd = trim($_POST['rnpwd']);

            $fechanac = $_POST['fechanac_user'];

            $email = $_POST['email_inst_user'];

            $telefono = $_POST['telefono_user'];

            $numdoc = $_POST['dui_user'];

            $direccion = $_POST['direccion_user'];



            $nueva = $npwd;

            $nueva = md5($nueva);



            try {

                if($npwd == "" && $rnpwd == ""){

                    $obj->ModificarUsuarioID1($conx, $nombres, $apellidos, $email, $fechanac, $telefono, $direccion, $numdoc, $id);

                }else{

                    $obj->ModificarUsuarioID2($conx, $nombres, $apellidos, $nueva, $email, $fechanac, $telefono, $direccion, $numdoc, $id);

                }

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Usuario modificado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=perfil_usuario'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Usuario.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=perfil_usuario'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        default:

            # code...

            break;

    }

?>