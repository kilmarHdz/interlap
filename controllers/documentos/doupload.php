<?php
    require_once(__DIR__ . "/../../models/conexion-latin1.php");

    if (array_key_exists('login', $_POST)) {
        session_start();
        $login = $_POST['login'];
        $agregado_por = $_SESSION['vsUser'];

        if (is_uploaded_file($_FILES['Filedata']['tmp_name'])) {
            if ($_FILES['Filedata']['size'] > 4194304) {
                exit();
            } else {
                $fileRand = md5(rand(100000, 999999));

                $ext = pathinfo($_FILES["Filedata"]["name"])['extension'];
                $ext = strtolower($ext);

                $nombreoriginal = $_FILES['Filedata']['name'];

                //move the uploaded file
                move_uploaded_file($_FILES['Filedata']['tmp_name'], "./documentos/pid-" . $login . "-" . $fileRand . "." . $ext);
                $userlogoname = "pid-" . $login . "-" . $fileRand . "." . $ext;
                chmod("documentos/" . $userlogoname, 0777);

                $destination = "documentos/" . $userlogoname;

                if (filesize($destination) != $_FILES['Filedata']['size']) {
                    unlink($destination);
                    exit();
                } else {
                    $fecha = date("Y-m-d");
                    $hora = date("H:i");

                    $insertfirst = "INSERT INTO documentos (pid, nombre, fecha, hora, original, agregado_por) VALUES ('$login','$userlogoname','$fecha','$hora','$nombreoriginal','$agregado_por')";
                    $insertfirst2 = mysqli_query($conx, $insertfirst);

                    echo "top.location.href='index.php?acc=vDocumentos&pid=$login';";
                }
            }
        }
    } else {
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>