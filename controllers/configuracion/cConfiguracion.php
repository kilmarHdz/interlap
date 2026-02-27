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
    require_once("./models/configuracion/mConfiguracion.php");

    $obj = new Configuracion();
    switch ($ac_configuracion) {
        case 1: //Mostrar la vista de Configuración del sistema.
            $rol = $_SESSION["vsRol"];
            if($rol == 1 || $rol == 9){
                require("./views/configuracion/vConfiguracion.php");
            }
            break;
        case 2: //Mostrar el listado de usuarios del sistema.

            //Usuarios Gerencial y Administradores.
            $resultado1 = $obj->ObtenerUsuarios($conx);
            $cant_users = $obj->CantObtenerUsuarios($conx);

            //Usuarios Médicos.
            $resultado2 = $obj->ObtenerUsuariosMedicos($conx);
            $cant_meds = $obj->CantObtenerUsuariosMedicos($conx);

            //Usuarios Técnicos Institucionales.
            $resultado3 = $obj->ObtenerUsuariosTecnicos($conx);
            $cant_tecs = $obj->CantObtenerUsuariosTecnicos($conx);

            //Usuarios Personal.
            $resultado4 = $obj->ObtenerUsuariosPersonal($conx);
            $cant_personal = $obj->CantObtenerUsuariosPersonal($conx);

            require("./views/configuracion/vListadoUsuarios.php");
            break;
        case 3: //Mostrar formulario para agregar usuarios.
            $resultado1 = $obj->ObtenerRoles($conx);
            require("./views/configuracion/vFormAddUsuario.php");
            break;
        case 4: //Mostrar formulario para modificar usuarios.
            $resultado1 = $obj->ObtenerRoles($conx);
            $resultado2 = $obj->ObtenerUsuarioID($conx, $id);

            while ($datos = $resultado2->fetch_array()) {
                $apellidos = $datos['apellido'];
                $nombres = $datos['nombre'];
                $login = $datos['login'];
                $email = $datos['email'];
                $rol = $datos['id_rol'];
                $fechanac = $datos['fechanac'];
                $email2 = $datos['email2'];
                $telefono = $datos['telefono'];
                $cel1 = $datos['cel1'];
                $cel2 = $datos['cel2'];
                $direccion = $datos['direccion'];
                $departamento = $datos['departamento'];
                $municipio = $datos['municipio'];
                $pais = $datos['pais'];
                $numdoc = $datos['numdoc'];
                $nit = $datos['nit'];
                $afp = $datos['afp'];
                $isss = $datos['isss'];
                $salario = $datos['salario'];
                $descuentos = $datos['descuentos'];
                $vacaciones = $datos['vacaciones'];
                $id_medico = $datos['id_medico'];
                $limite = $datos['limite'];
                $plazo = $datos['plazo'];
            }

            $resultado9 = $obj->ObtenerUsuarioMedico($conx, $id_medico);
            while ($data = $resultado9->fetch_array()) {
                $user = $data['login'];
                $medico = $data['nombre'];
            }

            $id_roles = array();
            $roles = array();

            $i = 0;

            while ($datos2 = $resultado1->fetch_array()) {
                $id_roles[$i] = $datos2['id_rol'];
                $roles[$i] = $datos2['nombre_rol'];
                $i++;
            }

            $plazo_maximo = array();
            $plazo_maximo[0] = "";
            $plazo_maximo[1] = "30";
            $plazo_maximo[2] = "60";
            $plazo_maximo[3] = "90";

            $plazo_max = "<select name='plazo' id='plazo' class='form-select'>";
                for ($i = 0; $i < 4; $i++) {
                    if ($plazo == $plazo_maximo[$i]) {
                        $plazo_max = $plazo_max . "<option value='" . $plazo_maximo[$i] . "' selected>" . $plazo_maximo[$i] . "</option>";
                    } else {
                        $plazo_max = $plazo_max . "<option value='" . $plazo_maximo[$i] . "'>" . $plazo_maximo[$i] . "</option>";
                    }
                }
            $plazo_max = $plazo_max . "</select>";

            require("./views/configuracion/vFormModUsuario.php");
            break;
        case 5: //Eliminar usuarios del sistema.
            $id = $_GET['id'];
            $id = (int)($id);

            $obj->EliminarUsuario($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vListadoUsuarios');"."</script>";
            break;
        case 6: //Marcar como inactivo usuarios.
            $id_user = $id;

            $obj->UsuarioInactivo($conx, $id_user);

            echo "<script>"."window.location.replace('index.php?acc=vListadoUsuarios');"."</script>";
            break;
        case 7: //Marcar como activo usuarios.
            $id_user = $id;

            $obj->UsuarioActivo($conx, $id_user);

            echo "<script>"."window.location.replace('index.php?acc=vListadoUsuariosInactivos');"."</script>";
            break;
        case 8: //Vista de usuarios inactivos.
            //Usuarios Gerencial y Administradores.
            $resultado1 = $obj->ObtenerUsuariosInactivos($conx);
            $cant_users = $obj->CantObtenerUsuariosInactivos($conx);

            //Usuarios Médicos.
            $resultado2 = $obj->ObtenerUsuariosMedicosInactivos($conx);
            $cant_meds = $obj->CantObtenerUsuariosMedicosInactivos($conx);

            //Usuarios Técnicos Institucionales.
            $resultado3 = $obj->ObtenerUsuariosTecnicosInactivos($conx);
            $cant_tecs = $obj->CantObtenerUsuariosTecnicosInactivos($conx);

            //Usuarios Personal.
            $resultado4 = $obj->ObtenerUsuariosPersonalInactivos($conx);
            $cant_personal = $obj->CantObtenerUsuariosPersonalInactivos($conx);

            require("./views/configuracion/vListadoUsuariosInactivos.php");
            break;
        default:
            # code...
            break;
    }

?>