<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Ver mi Perfil</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/perfilusuario/perfilnew.css">
    <!-- para los iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="contenedor-perfil">
                    <div class="header-perfil"></div>
                    <?php
                    $imagen = $obj->getImagen($conx, $login);
                    if (!empty($imagen)) {
                        $imagen_mostrar = '<img src="' . $imagen . '" alt="IMAGEN DE PERFIL3" class="img-perfil">';
                    } else {
                        $imagen_mostrar = '<img src="./assets/images/unknown.jpg" alt="IMAGEN DE PERFIL2" class="img-perfil">';
                    }
                    while ($perfil = $resultado->fetch_array()) {
                        $id = $perfil['id'];
                        $nombres = $perfil['nombre'];
                        $apellidos = $perfil['apellido'];
                        $completo = $nombres . " " . $apellidos;
                        $usuario = $perfil['login'];
                        $fechanac = $perfil['fechanac'];
                        $email = $perfil['email'];
                        $telefono = $perfil['telefono'];
                        $numdoc = $perfil['numdoc'];
                        $direccion = $perfil['direccion'];
                    ?>
                        <div class="img-perfil-contenedor">
                            <?php echo $imagen_mostrar; ?>
                            <a href="./views/perfilusuario/img.php?login=<?php echo $login ?>" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })">
                                <img src='./assets/img/camara.png' width='25px' class='img-iconos'>
                            </a>
                        </div>
                        <div class="informacion-contenedor">
                            <div class="contenido">
                                <div class="info-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span class="form-label">Nombre Completo: <span class="text"><?php echo $completo; ?></span></span>
                            </div>
                            <div class="contenido">
                                <div class="info-icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span class="form-label">Usuario: <span class="text"><?php echo $usuario; ?></span></span>
                            </div>
                            <div class="contenido">
                                <div class="info-icon">
                                    <i class="fas fa-calendar"></i>
                                </div>
                                <span class="form-label">Fecha de Nacimiento: <span class="text"><?php echo $fechanac; ?></span></span>
                            </div>
                            <div class="contenido">
                                <div class="info-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <span class="form-label">Correo Institucional: <span class="text"><?php echo $email; ?></span></span>
                            </div>
                            <div class="contenido">
                                <div class="info-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <span class="form-label">Teléfono: <span class="text"><?php echo $telefono; ?></span></span>
                            </div>
                            <div class="contenido">
                                <div class="info-icon">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <span class="form-label">DUI: <span class="text"><?php echo $numdoc; ?></span></span>
                            </div>
                            <div class="contenido">
                                <div class="info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <span class="form-label">Dirección: <span class="text"><?php echo $direccion ?></span></span>
                            </div>
                            <div class="contenido">
                                <a href="./index.php?acc=vFormModPerfil&id=<?php echo $id ?>" class="submit-button">Modificar Datos</a>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Función para abrir un iframe responsivo con highslide
        function openResponsiveHighslide(element, options) {
            // Calcular tamaño basado en la ventana actual
            const screenWidth = window.innerWidth;
            const screenHeight = window.innerHeight;

            // Ajustar el tamaño a porcentajes de la pantalla
            const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
            const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

            // Abrir el iframe con los nuevos valores
            return hs.htmlExpand(element, {
                objectType: options.objectType || 'iframe',
                width: width,
                height: height
            });
        }
    </script>
</body>


</html>