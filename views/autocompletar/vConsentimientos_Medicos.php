<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Consetimientos Medicos</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type='text/javascript' src='./assets/js/autocompletar/dataTableConfig_auto.js'></script>
    <script type="text/javascript" src="./assets/js/autocompletar/eliminar_consentimiento.js"></script>
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>
<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">Vista General de Consentimientos</h2>
            </div>
            <div class='action-buttons'>
                <a href="index.php?acc=vFormAddConsentimiento" class="btn-primary">Agregar Nuevo</a>
            </div>
            <div align='center' class="form-title"><b>Creados por Médico</b></div>
            
            <?php
            $contador = 1;
            $resultado2 = $obj->ObtenerConsentimientos($conx, $user);
            ?>

            <table class="crud">
                <thead>
                    <tr>
                        <th class='no'>No.</th>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Creado por</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($datos = $resultado2->fetch_array()): 
                        $esteid = $datos['id_consentimiento'];
                        $especialidad = $datos['nom_especialidad'];
                    ?>
                        <tr>
                            <td class='no'><?php echo $contador; ?></td>
                            <td><?php echo $datos['nombre']; ?></td>
                            <td>
                                <b>
                                    <a href="index.php?acc=vDetalles_Consentimiento&id=<?php echo $esteid; ?>" 
                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 400, minHeight: 330 })">
                                        <?php echo $especialidad; ?>
                                    </a>
                                </b>
                            </td>
                            <td>
                                <?php
                                $user = $datos['creado_por'];
                                $medicoimp = $obj->ObtenerMedicoID($conx, $user);
                                while($resulta = $medicoimp->fetch_array()){
                                    $nombreimp = $resulta['nombre'];
                                }
                                $medicoimp2 = explode(" ",$nombreimp);
                                echo "Dr. $medicoimp2[0] $medicoimp2[2]";
                                ?>
                                </td>
                            <td>
                                <a href="index.php?acc=vVerConsentimiento&id=<?php echo $esteid; ?>" 
                                   onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 300 })">
                                    <img src='./assets/images/search.png'/>
                                </a>
                                <a href='index.php?acc=vFormModConsentimiento&id=<?php echo $datos['id_consentimiento']; ?>'>
                                    <img src='./assets/images/editmini.png'/>
                                </a>
                                <a href='javascript:void(0);' onclick="borrar_consentimiento('<?php echo $contador; ?>', '<?php echo $datos['id_consentimiento']; ?>')">
                                    <img src='./assets/images/trash.png'/>
                                </a>
                            </td>
                        </tr>
                    <?php 
                        $contador++;
                    endwhile; ?>
                </tbody>
            </table>

            <div align='center' class="form-title"><b>Especialidad del Médico</b></div>
            
            <?php
            $resultado3 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);
            $contador2 = 1;
            ?>

            <table class="crud">
                <thead>
                    <tr>
                        <th class='no'>No.</th>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($datos2 = $resultado3->fetch_array()): 
                        $id_especialidad = $datos2['id_especialidad'];
                        $resultado4 = $obj->ObtenerConsentimientosGeneralesCat($conx, $id_especialidad);
                        
                        while ($datos3 = $resultado4->fetch_array()):
                            $esteid = $datos3['id_consentimiento'];
                            $especialidad = $datos3['nom_especialidad'];
                    ?>
                        <tr>
                            <td class='no'><?php echo $contador2; ?></td>
                            <td><?php echo $datos3['nombre']; ?></td>
                            <td><b><?php echo $especialidad; ?></b></td>
                            <td>
                                <a href="index.php?acc=vVerConsentimiento&id=<?php echo $esteid; ?>" 
                                   onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 450 })">
                                    <img src='./assets/images/search.png'/>
                                </a>
                            </td>
                        </tr>
                    <?php
                            $contador2++;
                        endwhile;
                    endwhile; ?>
                </tbody>
            </table>

            <div align='center' class="form-title"><b>Generales</b></div>
            
            <?php
            $contador3 = 1;
            $resultado5 = $obj->ObtenerConsentimientosGenerales($conx);
            ?>

            <table class="crud">
                <thead>
                    <tr>
                        <th class='no'>No.</th>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($datos4 = $resultado5->fetch_array()): 
                        $esteid = $datos4['id_consentimiento'];
                        $especialidad = $datos4['nom_especialidad'];
                    ?>
                        <tr>
                            <td class='no'><?php echo $contador3; ?></td>
                            <td><?php echo $datos4['nombre']; ?></td>
                            <td>
                                <?php if ($datos4['especialidad'] == ""): ?>
                                    <b>TODOS</b>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?acc=vVerConsentimiento&id=<?php echo $esteid; ?>" 
                                   onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 450 })">
                                    <img src='./assets/images/search.png'/>
                                </a>
                            </td>
                        </tr>
                    <?php
                        $contador3++;
                    endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function openResponsiveHighslide(element, options) {
            const screenWidth = window.innerWidth;
            const screenHeight = window.innerHeight;
            const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
            const height = Math.min(options.minHeight || 375, screenHeight * 0.8);
            
            return hs.htmlExpand(element, {
                objectType: options.objectType || 'iframe',
                width: width,
                height: height
            });
        }
    </script>
</body>
</html>