<?php
    require('./models/mMenu.php');
    require('./models/conexion.php');
    $obj = new Menu();

    $id_rol = $_SESSION['vsRol'];

    $resultado = $obj->ObtenerMenu($conx, $id_rol);
    require('./views/vMenu.php');
?>