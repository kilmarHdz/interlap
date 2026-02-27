<style>
    .mensajeerror {
        background-color: #ffadad;
        border: 1px solid red;
        padding: 10px;
        border-radius: 10px;
        position: absolute;
        left: 50%;
        top: 20px;
        transform: translateX(-50%);
    }
</style>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    require("./views/fotos/img.php");
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once("../../models/fotos/mImagen.php");
    require_once("../../models/conexion-latin1.php");
    $obj = new imagen($conx);

    $pid = isset($_POST['pid']) ? intval($_POST['pid']) : 0;

    if ($pid <= 0) {
        echo "Error: Identificador de paciente no válido.";
        exit;
    }

    $resultado = $obj->subirImagen($_FILES['imagen'], $pid);

    if ($resultado['success']) {
        echo "exitoso";
        echo "<script>
            setTimeout(function() {
                window.parent.location.href = '../../index.php?acc=vImagenes&pid=" . $pid . "';
            });
          </script>";
    } else {
        echo "<span class='mensajeerror'>Error al subir imagen: " . $resultado['error'] . "</span>";
        echo "<script>
            setTimeout(function() {
                window.parent.location.href = '../../index.php?acc=vImagenes&pid=" . $pid . "';
            },3000);
          </script>";
    }
}
?>