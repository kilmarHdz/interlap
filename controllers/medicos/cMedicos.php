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
    require_once("./models/medicos/mMedicos.php");

    $obj = new Medicos();

    switch ($ac_medicos) {
        case 1: //Ver los Médicos.
            $rol = $_SESSION["vsRol"];
            $user = $_SESSION["vsUser"];

            $resultado1 = $obj->ObtenerMedicos($conx);
            $resultado2 = $obj->ObtenerCantidadMedicos($conx);

            require("./views/medicos/vMedicos.php");
            break;
        case 2://Ver detalles.
            $resultado1 = $obj->DetallesMedico($conx, $id);
            $resultado2 = $obj->DetallesCategoria($conx, $id);

            require("./views/medicos/vDetalles.php");
            break;
        case 3: //Ver form de Add Medico.
            function generarContrasenaRandom() {
                $contrasenarandom = "";
                $contra = array("a","b","c","d","e","f","g","h","j","k","m","n","p","q","r","s","t","w","x","y","z");
                $contras = array_rand($contra, 6);

                foreach($contras as $n=>$v){
                    $contrasenarandom .= $contra[$v];
                }

                return $contrasenarandom;
            }

            // Llamada a la función.
            $contrasenaGenerada = generarContrasenaRandom();

            $resultado1 = $obj->ObtenerCategorias($conx);

            require("./views/medicos/vFormAddMedico.php");
            break;
        case 4: //Insertar info del form a la BD.
            $apellidos = trim($_POST['apellidos']);
            $nombres = trim($_POST['nombres']);
            $nombre_completo = $nombres . " " . $apellidos;
            $usuariorandom = trim($_POST['usuariorandom']);
            $contrasenarandom = trim($_POST['contrasenarandom']);
            $contrasenarandommd5 = md5($contrasenarandom);
            $fechanac = trim($_POST['fechanac']);
            $dui = trim($_POST['dui']);
            $nit = trim($_POST['nit']);
            $direccion = trim($_POST['direccion']);
            $telefono1 = trim($_POST['telefono1']);
            $telefono2 = trim($_POST['telefono2']);
            $email = trim($_POST['email']);
            $jvpm = trim($_POST['jvpm']);
            $cat = $_POST['cat'];
            $inst_bancaria = trim($_POST['inst_bancaria']);
            $num_cuenta = trim($_POST['num_cuenta']);
            $tipo_cuenta = trim($_POST['tipo_cuenta']);

            $obj->AgregarMedico($conx, $nombre_completo, $direccion, $telefono1, $telefono2, $email, $jvpm, $usuariorandom, $contrasenarandom, $fechanac, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta);

            //Obtener el ID del médico recien agreado.
            $resultado1 = $obj->ObtenerMedicoAdd($conx);
            while ($dato = $resultado1->fetch_array()) {
                $id_medico = $dato['id'];
            }

            //Guardar especialidades asociadas al ID del médico.
            foreach ($cat as $especialidad) {
                $obj->AgregarEspecialidades($conx, $id_medico, $especialidad);
            }

            $obj->AgregarUsuario($conx, $nombres, $apellidos, $usuariorandom, $contrasenarandommd5, $email, $fechanac, $telefono2, $telefono1, $direccion, $dui, $nit);

            echo "<script>"."Swal.fire({
                icon: 'success',
                title: 'Médico agregado exitosamente.',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: false,
                html: '<br><a href='+'index.php?acc=vMedicos'+'>ACEPTAR</a>',
            })"."</script>";
            break;
        case 5: //Ver form de Mod Medico.
            $rol = $_SESSION["vsRol"];
            $user = $_SESSION["vsUser"];

            $resultado1 = $obj->DetallesMedico($conx, $id);
            $resultado2 = $obj->ObtenerCategorias($conx);
            $resultado3 = $obj->DetallesCategoria($conx, $id);

            $resgetcat = $resultado3;

            if($rol == 1 || $rol == 9){
                require("./views/medicos/vFormModMedico.php");
            }else if($rol == 2 || $rol == 15 || ($rol == 3 && $user == "griselb")){
                require("./views/medicos/vFormModMedico2.php");   
            }else if($rol == 11 && ($user == "marinac" || $user == "ocastillo")){
                require("./views/medicos/vFormModMedico2.php");   
            }
            break;
        case 6: //Modificar registro del médico.
            $id = trim($_POST['id']);
            $id = (int)($id);

            $nombre = trim($_POST['nombre']);
            $direccion = trim($_POST['direccion']);
            $telefono1 = trim($_POST['telefono1']);
            $telefono2 = trim($_POST['telefono2']);
            $email = trim($_POST['email']);
            $jvpm = trim($_POST['jvpm']);
            $fechanac = trim($_POST['fechanac']);
            $login = trim($_POST['login']);
            $nit = trim($_POST['nit']);
            $dui = trim($_POST['dui']);
            $inst_bancaria = trim($_POST['inst_bancaria']);
            $num_cuenta = trim($_POST['num_cuenta']);
            $tipo_cuenta = trim($_POST['tipo_cuenta']);

            if (isset($_POST['cat']) && !empty($_POST['cat'])) {
                $cat = $_POST['cat'];

                $obj->ModificarMedico($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta, $id);

                //Guardar especialidades asociadas al ID del médico.
                foreach ($cat as $especialidad) {
                    $obj->AgregarEspecialidades($conx, $id, $especialidad);
                }

                $obj->ModificarUsuario($conx, $email, $fechanac, $telefono2, $telefono1, $direccion, $dui, $nit, $login);

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Médico modificado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vMedicos'+'>ACEPTAR</a>',
                })"."</script>";
            }else{
                $obj->ModificarMedico($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta, $id);

                $obj->ModificarUsuario($conx, $email, $fechanac, $telefono2, $telefono1, $direccion, $dui, $nit, $login);

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Médico modificado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vMedicos'+'>ACEPTAR</a>',
                })"."</script>";
            }
            break;
        case 7: //Eliminar registro.
            $obj->EliminarMedico($conx, $login);
            $obj->EliminarMedico2($conx, $login);

            echo '<script>'.'window.location.replace("index.php?acc=vMedicos");'.'</script>';
            break;
        case 8:
            $obj->EliminarEspecialidad($conx, $id_esp);

            echo '<script>'.'window.location.replace("index.php?acc=vFormModMedico&id='.$id_med.'");'.'</script>';
            break;
        case 9: //Modificar registro del médico para roles administrador y lic de rayos x.
            $id = trim($_POST['id']);
            $id = (int)($id);

            $nombre = trim($_POST['nombre']);
            $direccion = trim($_POST['direccion']);
            $telefono1 = trim($_POST['telefono1']);
            $telefono2 = trim($_POST['telefono2']);
            $email = trim($_POST['email']);
            $jvpm = trim($_POST['jvpm']);
            $fechanac = trim($_POST['fechanac']);
            $login = trim($_POST['login']);
            $nit = trim($_POST['nit']);
            $dui = trim($_POST['dui']);

            if (isset($_POST['cat']) && !empty($_POST['cat'])) {
                $cat = $_POST['cat'];

                $obj->ModificarMedico2($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $nit, $dui, $id);

                //Guardar especialidades asociadas al ID del médico.
                foreach ($cat as $especialidad) {
                    $obj->AgregarEspecialidades($conx, $id, $especialidad);
                }

                $obj->ModificarUsuario($conx, $email, $fechanac, $telefono2, $telefono1, $direccion, $dui, $nit, $login);

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Médico modificado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vMedicos'+'>ACEPTAR</a>',
                })"."</script>";
            }else{
                $obj->ModificarMedico2($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $nit, $dui, $id);

                $obj->ModificarUsuario($conx, $email, $fechanac, $telefono2, $telefono1, $direccion, $dui, $nit, $login);

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Médico modificado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vMedicos'+'>ACEPTAR</a>',
                })"."</script>";
            }
            break;
        default:
            # code...
            break;
    }
?>