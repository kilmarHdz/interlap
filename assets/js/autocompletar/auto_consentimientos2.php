<?php
    require_once(__DIR__."/../../../models/conexion-latin1.php");
    $user = $_POST['user'];

    $getrecs = ("SELECT id, nombre FROM consentimientos_auto WHERE creado_por = '$user' ORDER BY nombre ASC");
    $getrecs2 = mysqli_query($conx,$getrecs);
    $resgetrecs = mysqli_num_rows($getrecs2);

    if($resgetrecs > 0){
        while($datos = mysqli_fetch_array($getrecs2)){
            $id = $datos['id'];
            $titulo = $datos['nombre'];
            $titulo = substr($titulo,0,29);

            echo "- ".$titulo. " <a href='index.php?acc=vFormModConsentimiento&id=".$id."'><img src='./assets/images/recetas_modif.png' border='none' width='17px' height='17px'/></a><br />";
        } // del while
    }else{
        echo "No hay Item de Consiste En";
    } 
?>