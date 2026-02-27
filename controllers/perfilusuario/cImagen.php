<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    require("../../views/perfilusuario/img.php");
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once("../../models/perfilusuario/mImagen.php");
    require_once("../../models/conexion-latin1.php");
    $obj = new imagen2($conx);
    
    $login = isset($_POST['login']) ? htmlspecialchars(trim($_POST['login'])) : '';
    $resultado = $obj->subirImagen($_FILES['imagen'], $login);
    
    if ($resultado['success']) {
        echo "<script>
            setTimeout(function() {
                window.parent.location.href = '../../index.php?acc=perfil_usuario';
            });
          </script>";
    } else {
        echo "Error al subir imagen: " . $resultado['error'];
        echo "<script>
            setTimeout(function() {
                window.parent.location.href = '../../index.php?acc=perfil_usuario';
            } 2000);
          </script>";
    }
}
?>
