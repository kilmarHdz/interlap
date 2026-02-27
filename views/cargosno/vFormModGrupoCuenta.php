<?php
    // session_start();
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
    <title>INTERLAP | Modificar Cuenta</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/modnew.css">
</head>
<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if($resdatos < 1){

            }else{
                while($data = $resultado1->fetch_array()){
                    $fechacirugia = $data['fechacirugia'];
                    $tipodecirugia = $data['tipodecirugia'];
                    $habitacion = $data['habitacion'];
                    $pid = $data['pid'];
                    $usuarioqueagrego = $data['usuario'];
                    $resultado2 = $obj->ObtenerPacienteSinExpID($conx, $pid);
                    while($info = $resultado2->fetch_array()){
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
                    ?>
                    <div class="contenidoarriba">
                        <div class="form-title">Modificar cuenta de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2"; ?></b></div>
                        <div class="action-buttons">
                            <a href="index.php?acc=vExpediente_Pte_Sin_Exp&pid=<?php echo $pid; ?>" class="btn-primary">VER EXPEDIENTE</a>
                            <a href="index.php?acc=vFormAddGrupoCuenta&pid=<?php echo $pid; ?>" class='btn-secondary'>NUEVA CUENTA</a>
                            <a href="index.php?acc=vCargosNo&pid=<?php echo $pid; ?>" class='btn-primary'>CUENTAS</a>
                        </div>
                        <div class="label" align='center'>Cuenta creada por <b><?php echo $usuarioqueagrego; ?></b></div>
                    </div>
                    <div class="contenidobajo">
                        <form name="mod_grupo_cuenta" id="mod_grupo_cuenta" action='index.php?acc=update_grupo_cuenta' method='POST'>

                            <div class="primero">
                            <label  class="form-label">Fecha</label> 
                            <input id="fechacirugia" name="fechacirugia" type="text" size="9" value="<?php echo $fechacirugia; ?>" readonly class='form-input'/>
                            </div> 
                           <div class="primero">
                           <label  class="form-label">Detalle</label> 
                           <input type='text' name='tipodecirugia' id='tipodecirugia' size="35" value="<?php echo $tipodecirugia; ?>"  class='form-input'> 
                           </div>
                            <div class="primero">
                            <label  class="form-label">Habitación</label> 
                            <input type="text" name="habitacion" id="habitacion" size="5" value="<?php echo $habitacion; ?>" class='form-input'>
                            </div>
                            <input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>
                            <input type='hidden' name='pid' id='pid' value='<?php echo $pid; ?>'>
                            <div class="primero">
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
    <script type="text/javascript" src="./assets/js/cargosno/validar_modCuentaPteSinExp.js"></script>
</body>
</html>