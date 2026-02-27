<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");

    if(array_key_exists('nombre', $_POST) && array_key_exists('pwd', $_POST) && array_key_exists('login', $_POST)){

        // Campos obligatorios
        $apellido = trim($_POST['apellido']);
        $nombre = trim($_POST['nombre']);
        $login = trim($_POST['login']);
        $pwd = trim($_POST['pwd']);
        $rpwd = trim($_POST['rpwd']);
        $email = trim($_POST['email']);
        $rol = trim($_POST['rol']);
        $fechanac = trim($_POST['fechanac']);
        $email2 = trim($_POST['email2']);
        $telefono = trim($_POST['telefono']);
        $cel1 = trim($_POST['cel1']);
        $cel2 = trim($_POST['cel2']);
        $direccion = trim($_POST['direccion']);
        $municipio = trim($_POST['municipio']);
        $departamento = trim($_POST['departamento']);
        $pais = trim($_POST['pais']);
        $numdoc = trim($_POST['numdoc']);
        $nit = trim($_POST['nit']);
        $afp = trim($_POST['afp']);
        $isss = trim($_POST['isss']);
        $salario = trim($_POST['salario']);
        $descuentos = trim($_POST['descuentos']);
        $vacaciones = trim($_POST['vacaciones']);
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

        $verlogin = mysqli_query($conx,"select id from usuarios where login='$login'");
        $checklogin = mysqli_num_rows($verlogin);

        if($checklogin > 0){
            echo "<div class='mensajeerror'>Ya existe este usuario</div>";
            exit();
        }

        if($pwd == "" || $rpwd == ""){
            echo "<div class='mensajeerror'>Contraseña y Repetir Contraseña obligatorias.</div>";
            exit();
        }

        if($pwd != $rpwd){
            echo "<div class='mensajeerror'>Contraseña y Repetir Contraseña deben ser iguales.</div>";
            exit();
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

        if($salario != ""){
            if(!is_numeric($salario)){
                echo "<div class='mensajeerror'>Salario debe ser cantidad numérica.</div>";
                exit();
            }
        }

        if($descuentos != ""){
            if(!is_numeric($descuentos)){
                echo "<div class='mensajeerror'>Descuentos debe ser cantidad numérica.</div>";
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

        mysqli_query($conx,"INSERT INTO usuarios (nombre, apellido, login, pwd, email, fechanac, email2, telefono, cel1, cel2, direccion, municipio, departamento, pais, numdoc, nit, afp, isss, salario, descuentos, vacaciones, id_rol, id_medico, limite, plazo, estado) VALUES ('$nombre', '$apellido', '$login', '$pwd', '$email', '$fechanac', '$email2', '$telefono', '$cel1', '$cel2', '$direccion', '$municipio', '$departamento', '$pais', '$numdoc', '$nit', '$afp', '$isss', '$salario', '$descuentos', '$vacaciones', '$rol', '$id_medico', '$limite', '$plazo', 's')");

        echo "100";

        exit();
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>