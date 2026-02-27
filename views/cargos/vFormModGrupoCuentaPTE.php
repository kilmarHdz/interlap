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
    <title>INTERLAP | Modificar cuenta</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/modnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if ($resdatos < 1) {
            } else {
                while ($data = $resultado1->fetch_array()) {
                    $fechacirugia = $data['fechacirugia'];
                    $tipodecirugia = $data['tipodecirugia'];
                    $habitacion = $data['habitacion'];
                    $pid = $data['pid'];
                    $usuarioqueagrego = $data['usuario'];
                    $resultado2 = $obj->ObtenerPacienteExpID($conx, $pid);
                    while ($info = $resultado2->fetch_array()) {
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
                        <?php
                        $nombre_medico = $obj->ObtenerMedicoID($conx, $usuarioqueagrego);
                        while ($data = $nombre_medico->fetch_array()) {
                            //nombre completo
                            $nombre_completo = trim($data['nombre']); //quitar espacios vacios/blancos
                            //dividir en partes el nombre
                            $partes = explode(" ", $nombre_completo);
                            //inicializar variables
                            $primer_nombre = '';
                            $primer_apellido = '';
                            //asignar primer nombre si existe
                            if (isset($partes[0])) {
                                $primer_nombre = $partes[0];
                            }
                            //asignar primer apellido si existe
                            if (isset($partes[1])) {
                                $primer_apellido = $partes[1];
                            }
                        }
                        ?>
                        <div class="form-label" align='center'>
                            Cuenta creada por <b>
                                <?php
                                echo $primer_nombre;
                                if (!empty($primer_apellido)) {
                                    echo " " . $primer_apellido;
                                }
                                ?>
                            </b>
                        </div>
                    </div>
                    <div class="contenidobajo">
                        <form name="mod_grupo_cuenta_pte" id="mod_grupo_cuenta_pte" action='index.php?acc=update_grupo_cuenta_pte' method='POST'>
                            <div class="primero">
                                <label for="" class="form-label">Fecha</label>
                                <input id="fechacirugia" name="fechacirugia" type="text" size="9" value="<?php echo $fechacirugia; ?>" readonly class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Detalle</label>
                                <input type='text' name='tipodecirugia' id='tipodecirugia' size="35" value="<?php echo $tipodecirugia; ?>" class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Habitación</label>
                                <input type="text" name="habitacion" id="habitacion" size="5" value="<?php echo $habitacion; ?>" class="form-input">
                            </div>
                            <div class="primero">
                                <input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>

                                <input type='hidden' name='pid' id='pid' value='<?php echo $pid; ?>'>
                                <input type="submit" value="Modificar Cuenta" name="modboton" id="modboton" class="submit-button">
                            </div>
                        </form>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</body>

</html>