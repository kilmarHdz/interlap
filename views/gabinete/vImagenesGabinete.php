<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}

$usuariologged = $_SESSION['vsUser'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/gabinete/borrar_foto_pte.js"></script>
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

                        while($datos = $resultado3->fetch_array()){
                            $ExamenNombre = $datos['examen'];
                        
            ?>
                        <div class="contenidoarriba">
                            <div class="form-title">
                                Fotos de <?php echo "$ExamenNombre" ?>
                            </div>
                            <div class="form-title">
                                De <?php echo "$nombre1 $nombre2 $apellido1 $apellido2"; ?>
                            </div>
                            <div class="action-buttons">
                            <a href='index.php?acc=vGabineteExams&pid=<?php echo $pid ?>' class="btn-primary">VER ORDENES DE GABINETE</a>
                            <?php echo '<a href="./views/gabinete/img.php?pid=' . $pid . '&ordenid='.$ordenid.'" onclick="return openResponsiveHighslide(this, { objectType: \'iframe\', minWidth: 850, minHeight: 500 })" class="btn-secondary">AGREGAR FOTO</a>';?>
                            </div>
                        </div>

                        <?php
                        // Obtener las imágenes del paciente
                        $imagenes = $obj->getImagenes($conx, $ordenid);

                        if (!empty($imagenes)): ?>
                            <div class="image-grid">
                                <?php foreach ($imagenes as $imagen): 
                                    $imagen2 = $imagen['nombre'];?>
                                    <div class="image-card">
                                        <div class="image-container">
                                            <img src="<?php echo htmlspecialchars($imagen2); ?>" alt="Resultados">
                                        </div>
                                        <div class="image-info">
                                            <p class="image-name"><?php echo htmlspecialchars(basename($imagen2)); ?></p>
                                            <div class="actions">
                                                <a href="<?php echo htmlspecialchars($imagen2); ?>"
                                                    target="_blank"
                                                    class="btn btn-view">Ver</a>
                                                <a href="<?php echo htmlspecialchars($imagen2); ?>"
                                                    download="<?php echo htmlspecialchars(basename($imagen2)); ?>"
                                                    class="btn btn-download">Descargar</a>
                                                <?php
                                                if($imagen['usuario'] === $usuariologged){
                                                    echo "<button onclick=\"borrar_foto_pte({$imagen['ordenid']}, '{$imagen['id']}')
                                                    \" class='btn btn-delete'>Eliminar</button>";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p style="text-align: center; padding: 2rem;">No hay imágenes disponibles para este paciente.</p>
                        <?php endif; ?>
            <?php
                        }
                    }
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