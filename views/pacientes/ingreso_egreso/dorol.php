<?php
    if(array_key_exists('id', $_POST)){
        require_once(__DIR__ . '/../../../models/conexion-latin1.php');
        require_once(__DIR__ . '/../../../controllers/functions.php');

        $id = trim($_POST['id']);
        $rol = trim($_POST['rol']);

        $do = mysqli_query($conx,"UPDATE hono_medicos_ingresoegreso SET rol = '$rol' WHERE id = '$id';");
        
        disconnectt($conx);
        exit();
    }
?>