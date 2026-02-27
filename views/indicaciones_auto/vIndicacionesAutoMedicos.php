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
    <title>INTERLAP | Indicaciones Conjuntas</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type='text/javascript' src='./assets/js/autocompletar/dataTableConfig_auto.js'></script>
    <script type="text/javascript" src="./assets/js/indicaciones_auto/borrar_indicaciones_auto.js"></script>
    <link rel="stylesheet" href="assets/css/indicaciones_auto/new_indicacionesauto.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">Vista General de Consentimientos</h2>
            </div>
            <div class='action-buttons'>
                <a href="index.php?acc=vFormAddGrupoIndicacion" class="btn-primary">Agregar Nuevo</a>
            </div>
            <div align='center' class="form-title"><b>Creados por Médico</b></div>

            <?php
            $contador = 1;
            $resultado1 = $obj->ObtenerGruposIndicacionesMeds($conx, $user);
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
                    <?php while ($datos1 = $resultado1->fetch_array()):
                        $esteid = $datos1['id_indicacion'];
                        $especialidad = $datos1['nom_especialidad'];
                        $nombre = $datos1['nombre'];
                    ?>
                        <tr>
                            <td class='no'><?php echo $contador; ?></td>
                            <td>
                                <a href="index.php?acc=vGrupoIndicaciondesConjuntas&id=<?php echo $esteid; ?>">
                                    <?php echo $nombre; ?>
                                </a>
                            </td>
                            <td>
                                <b>
                                    <a href="index.php?acc=vFormModEspecialidadGrupo&id=<?php echo $esteid; ?>"
                                        onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500 , minHeight: 350 })">
                                        <?php echo $especialidad; ?>
                                    </a>
                                </b>
                            </td>
                            <td>
                                <?php
                                $user = $datos1['creado_por'];
                                $medicoimp = $obj->ObtenerMedicoID($conx, $user);
                                while ($resultados = $medicoimp->fetch_array()) {
                                    $nombremedico = $resultados['nombre'];
                                }
                                $medicomostrar = explode(" ", $nombremedico);
                                echo "Dr. $medicomostrar[0] $medicomostrar[2]";
                                ?>
                            </td>
                            <td>
                                <a href="index.php?acc=vVerGrupoIndicaciones&id=<?php echo $esteid; ?>"
                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700 , minHeight: 560 })">
                                    <img src='./assets/images/search.png' />
                                </a>
                                <a href='index.php?acc=vFormModGrupoIndicacionesConjuntas&id=<?php echo $datos1['id_indicacion']; ?>'>
                                    <img src='./assets/images/editmini.png' />
                                </a>
                                <a href='javascript:void(0);' onclick="borrar_grupo_indicaciones_con('<?php echo $contador; ?>', '<?php echo $datos1['id_indicacion']; ?>')">
                                    <img src='./assets/images/trash.png' />
                                </a>
                            </td>
                        </tr>
                    <?php
                        $contador++;
                    endwhile; ?>
                </tbody>
            </table>

            <div align='center' class="form-title"><b>Especialidad del Médico</b></div>
            <div class="tablas">
                <?php
                $resultado3 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);
                $contador2 = 1;
                ?>

                <table class="crud">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nombre</th>
                            <th>Especialidad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($datos2 = $resultado3->fetch_array()):
                            $id_especialidad = $datos2['id_especialidad'];
                            $resultado5 = $obj->ObtenerGruposIndicacionesCat($conx, $id_especialidad);

                            while ($datos3 = $resultado5->fetch_array()):
                                $esteid = $datos3['id_indicacion'];
                                $especialidad = $datos3['nom_especialidad'];
                        ?>
                                <tr>
                                    <td><?php echo $contador2; ?></td>
                                    <td><?php echo $datos3['nombre']; ?></td>
                                    <td><b><?php echo $especialidad; ?></b></td>
                                    <td>
                                        <a href="index.php?acc=vVerGrupoIndicaciones&id=<?php echo $esteid; ?>"
                                            onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700 , minHeight: 560 })">
                                            <img src='./assets/images/search.png' />
                                        </a>
                                    </td>
                                </tr>
                        <?php
                                $contador2++;
                            endwhile;
                        endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div align='center' class="form-title"><b>Generales</b></div>

            <?php
            $contador4 = 1;
            $resultado4 = $obj->ObtenerGruposIndicacionesGenerales($conx);
            ?>

            <table class="crud">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($datos4 = $resultado4->fetch_array()):
                        $esteid = $datos4['id_indicacion'];
                        $especialidad = $datos4['nom_especialidad'];
                    ?>
                        <tr>
                            <td><?php echo $contador4; ?></td>
                            <td><?php echo $datos4['nombre']; ?></td>
                            <td>
                                <?php if ($datos4['categoria'] == ""): ?>
                                    <b>TODOS</b>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?acc=vVerGrupoIndicaciones&id=<?php echo $esteid; ?>"
                                    onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700 , minHeight: 560 })">
                                    <img src='./assets/images/search.png' />
                                </a>
                            </td>
                        </tr>
                    <?php
                        $contador4++;
                    endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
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