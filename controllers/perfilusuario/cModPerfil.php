<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once("./models/conexion-latin1.php");

    require("./models/perfilusuario/mModPerfil.php");



    require("./views/perfilusuario/vModPerfil.php");

?>