<?php
    require_once(__DIR__ . "/../../models/conexion-latin1_ob.php");
    $id = trim($_POST['id']);

    if (array_key_exists('id', $_POST)) {
        $id = (int)($id);



        $id = ($id);







        $verser = "SELECT nombre1, nombre2, apellido1, apellido2, pais, email FROM pacientes WHERE pid = '$id'";

        $verser2 = mysqli_query($conx2, $verser) or die("No se pudo");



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



    mysqli_close($conx2);
?>
