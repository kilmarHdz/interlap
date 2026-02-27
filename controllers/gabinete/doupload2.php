<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(array_key_exists('ordenid',$_POST)){

        $ordenid = $_POST['ordenid'];

        $pid = $_POST['pid'];



        if (is_uploaded_file($_FILES['Filedata']['tmp_name'])) {

            if (getimagesize($_FILES['Filedata']['tmp_name'])) {

                if($_FILES['Filedata']['size'] > 104857600){

                    exit();

                }else{

                    $fileRand = md5(rand(100000,999999));



                    $ext = pathinfo($_FILES["Filedata"]["name"])['extension'];

                    $ext = strtolower($ext);



                    //move the uploaded file

                    move_uploaded_file($_FILES['Filedata']['tmp_name'], "./gabinete/pid-".$pid."-cabinetid-".$ordenid."-".$fileRand.".".$ext);

                    $userlogoname = "pid-".$pid."-cabinetid-".$ordenid."-".$fileRand.".".$ext;

                    chmod("gabinete/".$userlogoname, 0777);



                    $destination = "gabinete/".$userlogoname;

                    //$dest = "./thumbnails/".$userlogoname;



                    if (filesize($destination) != $_FILES['Filedata']['size']) {

                        unlink($destination);

                        exit();

                    }else{

                        $fecha = date("Y-m-d");

                        $hora = date("H:i");



                        $insertfirst = "INSERT INTO imgs_gabinete (pid,ordenid,nombre,fecha,hora) VALUES ('$pid','$ordenid','$userlogoname','$fecha','$hora')";

                        $insertfirst2 = mysqli_query($conx,$insertfirst);



                        echo "top.location.href='index.php?acc=vVerInfoEstudio&id=$ordenid';";



                    }

                }

            }

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        
    }

?>