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
    <title>INTERLAP | Técnicos Institucionales</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/tecnicos/eliminar_tecnico.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script type='text/javascript' src='./assets/js/tecnicos/dataTableConfig_auto_tecnicos.js'></script>
    <script type='text/javascript' src='./assets/js/tecnicos/activo_inactivo.js'></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/medicos/medicosnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Técnicos Institucionales Inactivos INTERLAP</span>
                </div>
                <div class="action-buttons">
                    <a href="index.php?acc=vFormAddTecnico" class="btn-primary">AGREGAR TÉCNICO</a>
                    <a href="index.php?acc=vTecnicosIns" class="btn-secondary">VER ACTIVOS</a>
                </div>
                <div class="form-label" align='center'>
                    <span>Mostrando un total de <?php echo $resultado2 ?> Técnicos Institucionales Inactivos</span>
                </div>
            </div>
            <div class="contenedortabla">
                <table class="crud display">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Técnico</th>
                            <th>Usuario</th>
                            <th>Contacto</th>
                            <th>Email</th>
                            <th>Especialidad</th>
                            <th>Dui</th>
                            <th>JVPM</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            while ($datos = $resultado1->fetch_array()) {
                                $id = $datos['id'];
                                $nombre = $datos['nombre'];
                                $telefono1 = $datos['telefono1'];
                                $telefono2 = $datos['telefono2'];
                                $email = $datos['email'];
                                $jvpm = $datos['jvpm'];
                                $login = $datos['login'];
                                $nit = $datos['nit'];
                                $dui = $datos['dui'];
                                $cat = $datos['cat'];
                                $subcat1 = $datos['subcat1'];
                                $subcat2 = $datos['subcat2'];
                                $subcat3 = $datos['subcat3'];

                                echo "<tr>
                                    <td><font color='#000000'>$id</font><br /></td>
                                    <td><font color='#000000'>$nombre</font><br /></td>
                                    <td>$login</td>
                                    <td align='center'>$telefono1<br />$telefono2</td>
                                    <td>$email</td>
                                    <td>$cat</td>
                                    <td align='center'>$dui</td>
                                    <td align='center'>$jvpm</td>
                                    <td>";

                                        /*if ($rol == 1 || $rol == 2 || $rol == 9) {
                                            echo "<a href='index.php?acc=vFormModTecnico&id=$id'><img src='./assets/images/editmini.png' /></a>";
                                        }*/
                                        echo <<<print
                                            <a href="index.php?acc=vDetalles_Tecnicos&id=$id" 
                                                onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })">
                                                <img src="./assets/images/search.png" border="0">
                                            </a>
                                            <a href='javascript:void(0);' onclick='doactivotec($id)'><img src='assets/images/inactivo.png' width="15px" height="15px"/></a>
                                        print;

                                        /*if ($rol == 1 || $rol == 2 || $rol == 9) {
                                            echo "<a href='javascript: void(0);' onclick=borrar_tecnico('$login')><img src='./assets/images/trash.png'/></a>";
                                        }*/
                                    echo "</td>
                                </tr>";
                            }
                        ?>
                    </tbody>
                </table>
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