<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    if(array_key_exists('nombre', $_POST) && array_key_exists('apellido', $_POST) && array_key_exists('id', $_POST) && $_POST['id'] != ""){
        $id = trim($_POST['id']);
        $id = (int)($id);
        $apellido = trim($_POST['apellido']);
        $nombre = trim($_POST['nombre']);
        $login = trim($_POST['login']);
        $fechanac = trim($_POST['fechanac']);
        $npwd = trim($_POST['npwd']);
        $rnpwd = trim($_POST['rnpwd']);
        $email = trim($_POST['email']);
        $email2 = trim($_POST['email2']);
        $telefono = trim($_POST['telefono']);
        $cel1 = trim($_POST['cel1']);
        $cel2 = trim($_POST['cel2']);
        $direccion = trim($_POST['direccion']);
        $numdoc = trim($_POST['numdoc']);
        $nit = trim($_POST['nit']);
        $afp = trim($_POST['afp']);
        $isss = trim($_POST['isss']);
        $rol = trim($_POST['rol']);
        $medico_nombre = trim($_POST['medico_nombre']);
        $medico_id = trim($_POST['medico_id']);
        $limite = trim($_POST['limite']);
        $plazo = trim($_POST['plazo']);

        if($apellido == ""){
            echo "<div class='mensajeerror'>Los apellidos son obligatorios.</div>";
            exit();
        }

        if($nombre == ""){
            echo "<div class='mensajeerror'>Los nombres son obligatorio.</div>";
            exit();
        }

        if($login == ""){
            echo "<div class='mensajeerror'>El usuario es obligatorio.</div>";
            exit();
        }

        if(!ctype_alnum($login)){
            echo "<div class='mensajeerror'>Usuario mal escrito</div>";
            exit();
        }

        if($npwd != "" && $rnpwd == ""){
            echo "<div class='mensajeerror'>Si va a cambiar la contraseña, ambas son obligatorias</div>";
            exit();
        }

        if($npwd == "" && $rnpwd != ""){
            echo "<div class='mensajeerror'>Si va a cambiar la contraseña, ambas son obligatorias</div>";
            exit();
        }

        if($npwd != "" && $rnpwd != ""){
            if($npwd != $rnpwd){
                echo "<div class='mensajeerror'>Ambas contraseñas deben ser iguales</div>";
                exit();
            }else{
                $nueva = $npwd;
            }
        }else{
            $nueva = "";
        }

        if($email != ""){
            if(!preg_match("/^[A-Za-z0-9_\-\.]+\@[A-Za-z0-9_\-\.]+\.[A-Za-z]{2,4}$/", $email)){
                echo "<div class='mensajeerror'>Formato de Correo Institucional inválido. Utilice el formato: nombre@dominio.com</div>";
                exit();
            }
        }

        if($email2 != ""){
            if(!preg_match("/^[A-Za-z0-9_\-\.]+\@[A-Za-z0-9_\-\.]+\.[A-Za-z]{2,4}$/", $email2)){
                echo "<div class='mensajeerror'>Formato de Correo Personal inválido. Utilice el formato: nombre@dominio.com</div>";
                exit();
            }
        }

        if($limite == ""){
            echo "<div class='mensajeerror'>Limite de Crédito es obligatorio.</div>";
            exit();
        }

        if($limite !== ""){
            if(!is_numeric($limite)){
                echo "<div class='mensajeerror'>Limite de Crédito debe ser cantidad numérica.</div>";
                exit();
            }
        }

        if($plazo == ""){
            echo "<div class='mensajeerror'>Plazo Máximo (Días) es obligatorio.</div>";
            exit();
        }

        if($rol == ""){
            echo "<div class='mensajeerror'>Debe seleccionar un rol.</div>";
            exit();
        }

        if($medico_nombre != ""){
            $id_medico = $medico_id;
        }else{
            $id_medico = 0;
        }

        if($nueva != ""){
            $tablamedicos = $nueva;
            $nueva = md5($nueva);

            $actualizar = "UPDATE usuarios SET nombre='$nombre', apellido='$apellido', pwd='$nueva', email='$email', fechanac='$fechanac', email2='$email2', telefono='$telefono', cel1='$cel1', cel2='$cel2', direccion='$direccion', numdoc='$numdoc', nit='$nit', afp='$afp', isss='$isss', id_rol='$rol', id_medico = '$id_medico', limite = '$limite', plazo = '$plazo' WHERE id='$id'";
            $actualizar2 = mysqli_query($conx,$actualizar) or die("No se pudo");

            if($rol == 3 || $rol == 4 || $rol == 5 || $rol == 6 || $rol == 14){
                $loginentablausuarios = unresmas(mysqli_query($conx,"select login from usuarios where id='$id'"),0);
                mysqli_query($conx,"UPDATE medicos SET nombre='$nombrecompleto', pwd='$tablamedicos' WHERE login='$loginentablausuarios'") or die("No se pudo");
            }
        }else{
            $actualizar = "UPDATE usuarios SET nombre='$nombre', apellido='$apellido', email='$email', fechanac='$fechanac', email2='$email2', telefono='$telefono', cel1='$cel1', cel2='$cel2', direccion='$direccion', numdoc='$numdoc', nit='$nit', afp='$afp', isss='$isss', id_rol='$rol', id_medico = '$id_medico', limite = '$limite', plazo = '$plazo' WHERE id='$id'";
            $actualizar2 = mysqli_query($conx,$actualizar) or die("No se pudo");
            
            if($rol == 3 || $rol == 4 || $rol == 5 || $rol == 6 || $rol == 14){
                $loginentablausuarios = unresmas(mysqli_query($conx,"select login from usuarios where id='$id'"),0);
                mysqli_query($conx,"UPDATE medicos SET nombre='$nombrecompleto' WHERE login='$loginentablausuarios'") or die("No se pudo");
            }
        }

        echo "100";
        exit();
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>