<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Imagenes</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/fotos/borrar_foto_pte.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/fotos/fotosnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($respexistencia == "0") {
                    echo "<div align='form-title'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></div><br />";
                } else {
                    while ($tema = $resultado1->fetch_array()) {
                        $nombre1 = $tema['nombre1'];
                        $nombre2 = $tema['nombre2'];
                        $apellido1 = $tema['apellido1'];
                        $apellido2 = $tema['apellido2'];
            ?>
                        <div class="contenidoarriba">
                            <div class="form-title">
                                Fotos de <?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?>
                            </div>
                            <div class="action-buttons">
                                <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class='btn-primary'>VER EXPEDIENTE</a>
                                <a href="index.php?acc=vFormAddFotos&pid=<?php echo $pid ?>"
                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 500 })"
                                    class="btn-secondary">AGREGAR FOTO</a>
                            </div>
                        </div>
                        <div class="image-grid">
                            <?php
                            while ($datos = $resultado2->fetch_array()) {
                                $estaestafoto_nombre = $datos['nombre'];
                            ?>

                                <div class="image-card">
                                    <div class="image-container">
                                        <img src="controllers/fotos/fotos/<?php echo htmlspecialchars($estaestafoto_nombre); ?>"
                                            alt="Imagen del paciente" style='text-align: center;'>
                                    </div>
                                    <div class="image-info">
                                        <p class="image-name"><?php echo htmlspecialchars(basename($estaestafoto_nombre)); ?></p>
                                        <div class="actions">
                                            <a href="controllers/fotos/fotos/<?php echo htmlspecialchars($estaestafoto_nombre); ?>"
                                                target="_blank"
                                                class="btn btn-view">Ver</a>
                                            <a href="controllers/fotos/fotos/<?php echo htmlspecialchars($estaestafoto_nombre); ?>"
                                                download="<?php echo htmlspecialchars(basename($estaestafoto_nombre)); ?>"
                                                class="btn btn-download">Descargar</a>
                                            <?php
                                            $rol = $_SESSION['vsRol'];
                                            $user = $_SESSION['vsUser'];
                                            if (($rol == 1 || $rol == 2 || $rol == 9) || ($user == 'griselb')) {
                                            ?>
                                                <button onclick="borrar_foto_pte('<?php echo $datos['id']; ?>')"
                                                    class="btn btn-delete">Eliminar</button>
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>

                            <?php
                            }
                            ?>
                        </div>
            <?php
                    } //fin while
                }
            }
            ?>
        </div>
    </div>
</body>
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

</html>