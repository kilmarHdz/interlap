<?php
    //-------VALIDACION PARA ACCIONES DEL INDEX-------//
    function validar_session()
    {
        // session_start();
        if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
            // header("Location: index.php?acc=vlogin");
            echo "<script>top.location.replace('index.php?acc=vlogin');</script>";
            exit;
        }
    }
    //-------VALIDACION PARA VISTAS-------//
    function validar_session2()
    {
        // session_start();
        if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
            // header("Location: index.php?acc=vlogin");
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            exit;
        }
    }
    function validar_session3()
    {
        session_start();
        if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
            // header("Location: index.php?acc=vlogin");
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            exit;
        }
    }
?>
