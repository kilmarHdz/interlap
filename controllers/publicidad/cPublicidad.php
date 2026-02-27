<?php
require('./models/conexion-latin1.php');
require('./models/publicidad/mPublicidad.php');
$obj = new Publicidad($conx);
switch ($action_publicidad) {
    case 1:
        $imagen = $obj->getPublicidad($conx);
        require("./views/publicidad/vFormPublicidad.php");
        break;
    case 2:
        $imagen = $obj->getPublicidad2($conx);
        require("./views/publicidad/vPublicidad.php");
        break;
    case 3:
        $id = $_GET['id'];
        $update = $obj->modEstadoPublicidad($conx, $id);
        // require("./views/publicidad/vPublicidad.php");
        echo "<script>window.location.href='index.php?acc=vGestionPublicidad';</script>";
        break;
    case 4:
        $id = $_GET['id'];
        $update = $obj->eliminarImagenPublicidad($conx, $id);
        // require("./views/publicidad/vPublicidad.php");
        echo "<script>window.location.href='index.php?acc=vGestionPublicidad';</script>";
        break;
    default:
        "accion no disponible";
        break;
}
