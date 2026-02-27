<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Ver Detalles</title>
    <link rel="stylesheet" href="./assets/css/pacientes/verEnfnew.css">
</head>

<body>
    <div class="contenedor">

        <?php
        $proced = $_GET['proced'];
        $pid = $_GET['pid'];
        $indicacionesImpimir = $obj->indicacionesInd($conx, $proced);
        $nombrepaciente = $obj->ObtenerPacientesId($conx, $pid);
        while ($datoss = $nombrepaciente->fetch_array()) {
            $nombre1 = $datoss['nombre1'];
            $nombre2 = $datoss['nombre2'];
            $apellido1 = $datoss['apellido1'];
            $apellido2 = $datoss['apellido2'];
        }
        if (!empty($indicacionesImpimir)) {
        ?>
            <div class="contenedorarriba">
                <div class="form-title">Indicaciones de <b><?php echo "$nombre1 $apellido1"; ?></b></div>
            </div>
            <?php
            //     $contador = 1;
            //     foreach ($indicacionesImpimir as $prueba2) {
            //         $indicacion = $prueba2['indicacion'];
            //     
            ?>
            <!-- //         <div class="contenidonota"><?php echo "$contador - $indicacion <br>"; ?></div> -->
            <?php
            //         $contador++;
            //     }
            // medidas generales y terapia
            ?>
            <div class="contenidonota">
                <?php
                    $generales = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'medidas');
                    
                    echo '<div class="nota">';
                    echo '  <h4 align="center">Medidas generales y terapias</h4>';
                        while ($datoss = $generales->fetch_array()) {
                            $indicaciones_imp = $datoss['indicacion'];
                            echo " $indicaciones_imp </br>";
                            
                        }
                    echo '</div>';
                    $liquidos = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'medicamento');
                    echo '<div class="nota">';
                    echo '  <h4 align="center">Liquidos IV, Medicamentos y Transfusiones</h4>';
                        while ($datoss = $liquidos->fetch_array()) {
                            $indicaciones_liquidos = $datoss['indicacion'];
                            
                            echo "  $indicaciones_liquidos </br>";
                            
                        }
                    echo '</div>';
                    $examenes = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'examen');
                    echo '<div class="nota">';
                    echo '  <h4 align="center">Examenes de Laboratorio</h4>';
                        while ($datoss = $examenes->fetch_array()) {
                            $indicaciones_examenes = $datoss['indicacion'];
                            
                            echo "  $indicaciones_examenes </br>";
                            
                        }
                    echo '</div>';
                    $examenes_gabinete = $obj->ObtenerIndicacionesGrupoTipo($conx, $proced, 'gabinete');
                    echo '<div class="nota">';
                    echo '  <h4 align="center">Examenes de Gabinete</h4>';
                        while ($datoss = $examenes_gabinete->fetch_array()) {
                            $indicaciones_gabinete = $datoss['indicacion'];
                            
                            echo "  $indicaciones_gabinete </br>";
                            
                        }
                    echo '</div>';
                ?>
            </div>
        <?php



















        } else {
            echo '<div align="center">No hay registro de indicaciones</div>';
        }

        ?>
    </div>
</body>

</html>