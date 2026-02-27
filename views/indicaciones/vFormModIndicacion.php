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
    <title>INTERLAP | Modificar Indicaciones</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones/modInd_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($datoss = $resultado1->fetch_array()) {
                $pid = $datoss['pid'];
                $fechacirugia = $datoss['fechacirugia'];
                $tipodecirugia = $datoss['tipodecirugia'];
                $fechayabuena = fechaok($fechacirugia);
                $estecirujano = $datoss['cirujanoprincipal'];
                $habitacion = $datoss['habitacion'];
            }
            $resultado2 = $obj->ObtenerPacienteID($conx, $pid);
            while ($info = $resultado2->fetch_array()) {
                $nombre1 = $info['nombre1'];
                $nombre2 = $info['nombre2'];
                $apellido1 = $info['apellido1'];
                $apellido2 = $info['apellido2'];
                $fechanac = $info['fechanac'];
            }
            $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";
            ?>
            <div class="contenidoarriba">
                <div class="form-title">Modificar Indicación del PTE <b><?php echo $nombrepaciente ?></b></div>
                <div class="action-buttons">
                    <a href='index.php?acc=vGrupoIndicaciones&proced=<?php echo $proced ?>' class="btn-primary">Regresar al Grupo</a>
                </div>
            </div>
            <div class="contenidoform">
                <form name='mod_indicacion' id='mod_indicacion' action='index.php?acc=update_indicacion' method='POST'>

                    <label class="form-label">Indicación</label>
                    <textarea id="indicacion" name="indicacion" style="resize: vertical;" class="form-input"><?php echo $indicacion ?></textarea>

                    <input type="hidden" name="id_indicacion" id="id_indicacion" value="<?php echo $id_indicacion ?>">
                    <input type="hidden" name="id_grupo" id="id_grupo" value="<?php echo $proced ?>">
                    <input type="submit" value="Modificar" name="addboton" id="addboton" class="submit-button">
                    
                    <br />
                    <div id="indicaciondiv"></div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>