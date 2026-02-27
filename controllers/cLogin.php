<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
    // Llamar la conexion
    require('models/conexion.php');

    // Verifica si se ha enviado un formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Obtiene los datos del formulario y los valida
        $usuario = $_POST["usuario"] ?? "";
        $clave = $_POST["password"] ?? "";
        $datosValidados = $con->validarDatos($usuario, $clave);
        $errores = $datosValidados["errores"];
        $usuario = $datosValidados["usuario"];
        $clave = md5($datosValidados["clave"]);

        // Si no hay errores, intenta autenticar al usuario
        if (empty($errores)) {
            $resultado = $con->Autenticar($usuario, $clave);
            if (mysqli_num_rows($resultado) == 1) {
                $datosUsuario = $con->buscarUsuario($usuario);
                if ($datosUsuario) {
                    $nom_user = strstr($datosUsuario["nombre"], ' ', true);
                    $_SESSION["vsUserName"] = $nom_user;
                    $_SESSION["vsRol"] = $datosUsuario['id_rol'];
                    $_SESSION["vsIdMedico"] = $datosUsuario['id_medico'];
                    $_SESSION["vsUser"] = $datosUsuario['login'];
                    $_SESSION["vsUserId"] = $datosUsuario['id'];
                    // Resto de tus operaciones con los datos de usuario
                } else {
                    // El usuario no fue encontrado en la base de datos
                }
                echo '<script>'.'window.location.replace("index.php?acc=inicio");'.'</script>';
                exit();
            } else {
                // El usuario y/o contraseña son incorrectos, muestra un mensaje de error
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Usuario o Contraseña incorrectos.',
                    text: 'Usuario o Contraseña incorrectos.',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vlogin'+'>ACEPTAR</a>',
                    })"."</script>";
            }
        }
    }
?>