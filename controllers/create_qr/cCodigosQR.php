<?php
    require('./models/conexion-latin1.php');
    //require('./models/publicidad/mPublicidad.php');
    //$obj = new Publicidad($conx);

    switch ($action_cod_qr) {
        case 1:
            require("./views/create_qr/vFormAddCreateQR.php");
            break;
        default:
            "accion no disponible";
            break;
    }
?>