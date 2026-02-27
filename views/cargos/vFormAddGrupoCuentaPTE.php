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
    <title>INTERLAP | Crear Cuenta</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/modnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if ($respexistencia == 0) {
                echo '<div class="form-title">Lo sentimos, no existe este paciente</div>';
            } else {
                while ($info = $resultado1->fetch_array()) {
                    $nombre1 = $info['nombre1'];
                    $nombre2 = $info['nombre2'];
                    $apellido1 = $info['apellido1'];
                    $apellido2 = $info['apellido2'];
                }
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">Modificar cuenta de <b><?php echo "$nombre1 $apellido1"; ?></b></div>
                    <div class="action-buttons">
                        <a href="index.php?acc=exp&pid=<?php echo $pid; ?>" class="btn-primary">VER EXPEDIENTE</a>
                        <a href="index.php?acc=vFormAddGrupoCuentaPTE&pid=<?php echo $pid; ?>" class="btn-secondary">CREAR CUENTA</a>
                        <a href="index.php?acc=vCargos&pid=<?php echo $pid; ?>" class="btn-primary">INDICE DE CUENTAS</a>
                    </div>
                </div>
                <?php
                $fechahoy = date("Y-m-d");
                $estacirugia = "";
                ?>
                <div class="contenidobajo">
                    <form name="add_grupo_cuenta_pte" id="add_grupo_cuenta_pte" action='index.php?acc=insert_grupo_cuenta_pte' method='POST'>
                        <div class="primero">
                            <label for="" class="form-label">Fecha</label>
                            <input id="fechacirugia" name="fechacirugia" type="text" size="9" onclick='scwShow(this,event);' value="<?php echo $fechahoy; ?>" readonly class="form-input">
                        </div>

                        <div class="primero">
                            <label for="" class="form-label">Detalle</label>
                            <input type='text' name='tipodecirugia' id='tipodecirugia' size="35" value="<?php echo $estacirugia; ?>" class="form-input">
                        </div>

                        <div class="primero">
                            <label for="" class="form-label">Habitación</label>
                            <input type="text" name="habitacion" id="habitacion" size="5" class="form-input">
                        </div>
                        <div class="primero">
                            <input type='hidden' name='pid' id='pid' value='<?php echo $pid; ?>'>
                            <input type="submit" value="Agregar Cuenta" name="addboton" id="addboton" class="submit-button">
                        </div>
                    </form>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>