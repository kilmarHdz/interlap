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
    require_once("./models/tecnicos/mTecnicos.php");

    $obj = new Tecnicos();

    switch ($ac_tecnicos) {
        case 1: //Ver los Técnicos Institucionales.
            $rol = $_SESSION["vsRol"];
            $resultado1 = $obj->ObtenerTecnicos($conx);
            $resultado2 = $obj->ObtenerCantidadTecnicos($conx);

            require("./views/tecnicos/vTecnicos.php");
            break;
        case 2://Ver detalles.
            $resultado1 = $obj->DetallesTecnico($conx, $id);

            require("./views/tecnicos/vDetalles.php");
            break;
        case 3: //Ver form de Add Técnico.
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

            require("./views/tecnicos/vFormAddTecnico.php");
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
            $cat = trim($_POST['cat']);
            if ($cat != "Enfermería" || trim($_POST['tipo']) === "") {
                $tipo = null; 
            } else {
                $tipo = (int)$_POST['tipo'];
            }
            $inst_bancaria = trim($_POST['inst_bancaria']);
            $num_cuenta = trim($_POST['num_cuenta']);
            $tipo_cuenta = trim($_POST['tipo_cuenta']);

            if($cat == "Laboratorio clínico"){
                $id_rol = "4";
            }else if($cat == "Botiquín"){
                $id_rol = "15";
            }else{
                $id_rol = "3";
            }

            $obj->AgregarTecnico($conx, $nombre_completo, $direccion, $telefono1, $telefono2, $email, $jvpm, $usuariorandom, $contrasenarandom, $fechanac, $cat, $tipo, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta);

            $obj->AgregarUsuario($conx, $nombres, $apellidos, $usuariorandom, $contrasenarandommd5, $email, $cat, $fechanac, $telefono2, $telefono1, $direccion, $dui, $nit, $id_rol);

            echo "<script>"."Swal.fire({
                icon: 'success',
                title: 'Técnico agregado exitosamente.',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: false,
                html: '<br><a href='+'index.php?acc=vTecnicosIns'+'>ACEPTAR</a>',
            })"."</script>";
            break;
        case 5: //Ver form de Mod Técnico.
            $resultado1 = $obj->DetallesTecnico($conx, $id);
            $resultado2 = $obj->ObtenerCategorias($conx);
            $resultado3 = $obj->ObtenerCantCategorias($conx);

            $resgetcat = $resultado3;

            require("./views/tecnicos/vFormModTecnico.php");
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
            $cat = trim($_POST['cat']);
            if ($cat != "Enfermería" || trim($_POST['tipo']) === "") {
                $tipo = null; 
            } else {
                $tipo = (int)$_POST['tipo'];
            }
            $nit = trim($_POST['nit']);
            $dui = trim($_POST['dui']);
            $inst_bancaria = trim($_POST['inst_bancaria']);
            $num_cuenta = trim($_POST['num_cuenta']);
            $tipo_cuenta = trim($_POST['tipo_cuenta']);

            $obj->ModificarTecnico($conx, $nombre, $direccion, $telefono1, $telefono2, $email, $jvpm, $fechanac, $cat, $tipo, $nit, $dui, $inst_bancaria, $num_cuenta, $tipo_cuenta, $id);

            $obj->ModificarUsuario($conx, $email, $fechanac, $telefono2, $telefono1, $direccion, $dui, $nit, $login);

            echo "<script>"."Swal.fire({
                icon: 'success',
                title: 'Técnico modificado exitosamente.',
                text: '',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                allowEscapeKey: false,
                allowEnterKey: false,
                stopKeydownPropagation: false,
                showConfirmButton: false,
                html: '<br><a href='+'index.php?acc=vTecnicosIns'+'>ACEPTAR</a>',
            })"."</script>";
            break;
        case 7: //Eliminar registro.
            $obj->EliminarTecnico($conx, $login);
            $obj->EliminarTecnico2($conx, $login);

            echo '<script>'.'window.location.replace("index.php?acc=vTecnicosIns");'.'</script>';
            break;
        case 8: //Ver los Técnicos Institucionales Inactivos.
            $rol = $_SESSION["vsRol"];
            $resultado1 = $obj->ObtenerTecnicosInactivos($conx);
            $resultado2 = $obj->ObtenerCantidadTecnicosInactivos($conx);

            require("./views/tecnicos/vTecnicosInactivos.php");
            break;
        case 9:
            $id_tec = $id;

            $obj->TecnicosInsActivo($conx, $id_tec);

            echo "<script>"."window.location.replace('index.php?acc=vTecnicosInsInactivos');"."</script>";
            break;
        case 10:
            $id_tec = $id;

            $obj->TecnicosInsInactivo($conx, $id_tec);

            echo "<script>"."window.location.replace('index.php?acc=vTecnicosIns');"."</script>";
            break;
        default:
            # code...
            break;
    }
?>