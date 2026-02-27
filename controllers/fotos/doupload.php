<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(array_key_exists('login',$_POST)){

        $login = $_POST['login'];



        if (is_uploaded_file($_FILES['Filedata']['tmp_name'])) {

            if (getimagesize($_FILES['Filedata']['tmp_name'])) {

                if($_FILES['Filedata']['size'] > 104857600){

                    exit();

                }else{

                    $fileRand = md5(rand(100000,999999));



                    $ext = pathinfo($_FILES["Filedata"]["name"])['extension'];

                    $ext = strtolower($ext);



                    //move the uploaded file

                    move_uploaded_file($_FILES['Filedata']['tmp_name'], "./fotos/pid-".$login."-".$fileRand.".".$ext);

                    $userlogoname = "pid-".$login."-".$fileRand.".".$ext;

                    chmod("fotos/".$userlogoname, 0777);



                    $destination = "fotos/".$userlogoname;

                    //$dest = "./thumbnails/".$userlogoname;



                    if (filesize($destination) != $_FILES['Filedata']['size']) {

                        unlink($destination);

                        exit();

                    }else{

                        $fecha = date("Y-m-d");

                        $hora = date("H:i");



                        $insertfirst = "INSERT INTO fotos (pid,nombre,fecha,hora) VALUES ('$login','$userlogoname','$fecha','$hora')";

                        $insertfirst2 = mysqli_query($conx,$insertfirst);



                        echo "top.location.href='index.php?acc=vImagenes&pid=$login';";



                    }

                }

            }

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>