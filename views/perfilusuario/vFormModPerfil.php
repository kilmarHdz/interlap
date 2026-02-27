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
    <title>INTERLAP | Modificar Perfil</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/perfilusuario/modnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Modificar Perfil de Usuario</span>
                </div>
                <div class="action-buttons">
                    <a href='index.php?acc=perfil_usuario' class="btn-primary">VOLVER</a>
                </div>
            </div>
            <div class="contenedorform">
                <form name='mod_perfil_usuario' id='mod_perfil_usuario' action='index.php?acc=update_perfil_usuario' method='POST'>
                    <label for="" class="form-label">Apellidos</label>
                    <input type="text" name="apellidos_user" id="apellidos_user" size="25" value="<?php echo $apellidos; ?>" class="form-input">

                    <label for="" class="form-label">Nombres</label>
                    <input type="text" name="nombres_user" id="nombres_user" size="25" value="<?php echo $nombres; ?>" class="form-input">

                    <label for="" class="form-label">Nueva Contraseña</label>
                    <input type="password" name="npwd" id="npwd" size="25" value="" class="form-input">

                    <label for="" class="form-label">Repetir Contraseña</label>
                    <input type="password" name="rnpwd" id="rnpwd" size="25" value="" class="form-input">

                    <label for="" class="form-label">Fecha de Nacimiento</label>
                    <input id="fechanac_user" name="fechanac_user" type="text" size="9" onclick='scwShow(this,event);' value="<?php echo $fechanac; ?>" readonly class="form-input" />

                    <label for="" class="form-label">Correo Institucional</label>
                    <input type="text" name="email_inst_user" id="email_inst_user" size="25" value="<?php echo $email; ?>" class="form-input">

                    <label for="" class="form-label">Teléfono</label>
                    <input type="text" name="telefono_user" id="telefono_user" size="15" value="<?php echo $telefono; ?>" class="form-input">

                    <label for="" class="form-label">DUI</label>
                    <input type="text" name="dui_user" id="dui_user" size="15" value="<?php echo $numdoc; ?>" class="form-input">

                    <label for="" class="form-label">Dirección</label>
                    <textarea name="direccion_user" id="direccion_user" cols="30" rows="5" class="form-input textarea"><?php echo $direccion; ?></textarea>

                    <input type="hidden" name="id_user" id="id_user" value="<?php echo $id; ?>">

                    <input type="submit" value="Modificar" name="addboton" id="addboton" class="submit-button">
                    <div id="perfildiv"></div>
                </form>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/perfilusuario/validar_modPerfilUser.js"></script>
</body>

</html>