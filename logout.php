<?php
    unset($_SESSION['vsUserName']);
    unset($_SESSION['vsRol']);
    $_SESSION = array();
    session_destroy(); //Elimino las variables de sesion
    echo '<script>'.'window.location.replace("index.php?acc=vlogin");'.'</script>';
?>