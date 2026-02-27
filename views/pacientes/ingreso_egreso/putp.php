<?php
    session_start();
    $usuario = $_SESSION['vsUser'];

    date_default_timezone_set("America/El_Salvador");

    $fecha = date("Y-m-d");
    $hora = date("H:i:s");

    if(array_key_exists('medico', $_POST) && array_key_exists('hoja', $_POST)){
        $medicoid = trim($_POST['medico']);
        $hoja = trim($_POST['hoja']);

        //include("../functions/functionsmin.php");
        require_once(__DIR__ . '/../../../models/conexion-latin1.php');
        require_once(__DIR__ . '/../../../controllers/functions.php');
        //$con = connectt();

        $infomedico = mysqli_query($conx,"select login,nombre,direccion,telefono1,jvpm,email,cat,especialidad from medicos where id='$medicoid'");

        while($data = mysqli_fetch_array($infomedico)){
            $login = $data['login'];
            $nombre = $data['nombre'];
            $direccion = $data['direccion'];
            $telefono1 = $data['telefono1'];
            $jvpm = $data['jvpm'];
            $email = $data['email'];
            $cat = $data['cat'];
            $especialidad = $data['especialidad'];
        }

        mysqli_query($conx,"INSERT INTO hono_medicos_ingresoegreso (fecha, hojaid, login, medicoid, source, usuario, hora, telefono, email, jvpm, nombre, especialidad, direccion, cat) VALUES ('$fecha','$hoja','$login','$medicoid','INTERLAP','$usuario','$hora','$telefono1','$email','$jvpm','$nombre','$especialidad','$direccion','$cat')");

        echo "document.getElementById('infodiv').innerHTML = '';";
        echo "showticketactual('$hoja');";

        exit();
    }
?>