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
    <title>INTERLAP | Documentos</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/documentos/borrar_documento_pte.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/documentos/documentosnew2.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {

                if ($respexistencia == "0") {
                    echo "<div align='form-title'>
                    Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a>
                    </div>";
                } else {
                    while ($tema = $resultado1->fetch_array()) {
                        $nombre1 = $tema['nombre1'];
                        $nombre2 = $tema['nombre2'];
                        $apellido1 = $tema['apellido1'];
                        $apellido2 = $tema['apellido2'];
            ?>
                        <div class="contenidoarriba">
                            <div class="form-title">
                                <span>Documentos de <?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></span>
                            </div>
                            <div class="action-buttons">
                                <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                                <a href="index.php?acc=vFormAddDocumento&pid=<?php echo $pid ?>" class='btn-secondary' 
                                onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 500 })">AGREGAR DOCUMENTO</a>
                                <!-- <a href='index.php?acc=vImgsDocs&pid=<?php echo $pid ?>' class="btn-primary">REGRESAR</a> -->
                            </div>
                        </div>
                        <?php
                        if ($cantidadpdfs == 0) {
                            echo "<div class='form-title'>No se han encontrado Documentos para este paciente</div>";
                        } else {
                        ?>
                            <div class="contenedor-tabla-movil">
                                <table class="crud">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Fecha de Carga</th>
                                            <?php if($rol == 1 || $rol == 2 || $rol == 9){ ?>
                                                <th>Agregado por</th>
                                            <?php } ?>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            while ($datos = $resultado2->fetch_array()) {
                                                $id = $datos['id'];
                                                $nombre = $datos['nombre'];
                                                $original = $datos['original'];
                                                $fecha = fechaok($datos['fecha']);
                                                $quien_agrego = $datos['agregado_por'];

                                                if($quien_agrego == ""){
                                                    $agregado_por = "-";
                                                }else{
                                                    $agregado_por = $quien_agrego;
                                                }

                                                echo <<<printestee
                                                    <tr>
                                                        <td align="center" style="color:#000;" class="establa">
                                                            <a href='./controllers/documentos/documentos/$nombre' target='_blank' style='text-decoration:none;'>
                                                                <b>$original</b>
                                                            </a>
                                                        </td>
                                                        <td align="center" style="color:#000;" class="establa">$fecha</td>
                                                printestee;
                                                        if($rol == 1 || $rol == 2 || $rol == 9){
                                                            echo <<<printestee
                                                                <td align="center" style="color:#000;" class="establa">$agregado_por</td>
                                                            printestee;
                                                        }
                                                echo <<<printestee
                                                        <td align="center" class="establa"><a href='#' onclick=borrar_documento_pte('$id')><img src='./assets/images/trash.png'/></a></td>
                                                    </tr>
                                                printestee;
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php
                        }
                        ?>
            <?php
                    } //fin while
                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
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