
<?php

    require_once(__DIR__ . "/../../models/conexion-latin1.php");



    $id = trim($_POST['id']);
    $id = (int)($id);
    $id = ($id);
    if (array_key_exists('id', $_POST)) {

        $verser = "select nombre1,nombre2,apellido1,apellido2,pais,email from pacientes where pid='$id'";

        $verser2 = mysqli_query($conx, $verser) or die("No se pudo");



        while ($data = mysqli_fetch_array($verser2)) {



            $nombre1 = $data['nombre1'];

            $nombre2 = $data['nombre2'];

            $apellido1 = $data['apellido1'];

            $apellido2 = $data['apellido2'];

            $email = $data['email'];

            $pais = substr($data['pais'], 0, 2);



            $estainfo = <<<ESTAINFOO

            <b>Nombre:</b> $nombre1 $nombre2 $apellido1 $apellido2<br />

            <b>Email:</b> $email<br />

            <b>País: </b> $pais <br />

            <input type="hidden" name="id_pac" id="id_pac" value="$id">

            ESTAINFOO;



            echo $estainfo;
        } // del while
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>