<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once("../../models/principal/mImagen.php");
    require_once("../../models/conexion-latin1.php");
    $obj = new imagen($conx);

    // $pid = isset($_POST['pid']) ? intval($_POST['pid']) : 0;

    // if ($pid <= 0) {
    //     echo "Error: Identificador de paciente no válido.";
    //     exit;
    // }

    $resultado = $obj->subirImagen($_FILES['imagen']);

    if ($resultado['success']) {
        echo "<script>
            setTimeout(function() {
                window.parent.location.href = '../../index.php?acc=vFormPublicidad';
            });
            alert('Imagen Enviada con exito');
          </script>";
    } else {
        echo "Error al subir imagen: " . $resultado['error'];
        echo "<script>
            setTimeout(function() {
                window.parent.location.href = '../../index.php?acc=vFormPublicidad';
            },2000);
          </script>";
    }
}
