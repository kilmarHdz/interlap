<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    //require_once("conexion.php");

    require_once(__DIR__."/../../models/conexion-latin1.php");



    $estemed = $_POST['estemed'];



    $listado = mysqli_query($conx,"select * from cotizar where usuario = '$estemed' and programada = '' order by fecha desc, id desc");

    $reslistado = mysqli_num_rows($listado);



    if($reslistado > 0){

        echo "<select name='cotizacion' id='cotizacion'>";

            echo "<option value=''></option>";



            while($data = mysqli_fetch_array($listado)){

                $id_cotizacion = $data['id'];

                $nom_cotizacion = $data['cirugia'];

                $fecha_cotizacion = $data['fecha'];

                $fecha = date("d-m-Y", strtotime($fecha_cotizacion));

                echo "<option value='".$id_cotizacion."'>".$id_cotizacion." | ".$nom_cotizacion." - ".$fecha."</option>";

            } // del while

        echo "</select>";

    }else{ // del if $reslistado

        echo "<select name='cotizacion' id='cotizacion'><option value='' selected></option></select>";

    } // del if $reslistado

?>



