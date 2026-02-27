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
    <title>INTERLAP | Modificar Grupos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/notas_enfermeria/mod_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                if ($resdatos < 1) {
                    echo <<<text
                        <div class='form-title'>No existe este grupo</div>
                    text;
                    exit();
                } else {
                    while ($data = $resultado1->fetch_array()) {

                        $fechacirugia = $data['fechacirugia'];
                        $tipodecirugia = $data['tipodecirugia'];
                        $habitacion = $data['habitacion'];
                        $pid = $data['pid'];
                        $usuarioqueagrego = $data['usuario'];

                        $resultado2 = $obj->ObtenerPacienteID($conx, $pid);

                        while ($info = $resultado2->fetch_array()) {
                            $nombre1 = $info['nombre1'];
                            $nombre2 = $info['nombre2'];
                            $apellido1 = $info['apellido1'];
                            $apellido2 = $info['apellido2'];
                        }
            ?>
                        <div class="form-title">
                            <label> Modificar Grupo de Notas para <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></label>
                        </div>
                        <div class="action-buttons">
                            <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                            <a href="index.php?acc=vFormAddGrupoNotas&pid=<?php echo $pid ?>" class="btn-secondary">NUEVO GRUPO</a>
                            <a href="index.php?acc=vNotas&pid=<?php echo $pid ?>" class="btn-primary">INDICE DE GRUPOS</a>
                        </div>
                        <div class="quiencreo" align='center'>
                            <label class="form-label">Grupo creado por <b><?php echo $usuarioqueagrego ?></b></label>
                        </div>
                        <div class="contenedor-form">
                            <form name='mod_grupo_notas_pte' id='mod_grupo_notas_pte' action='index.php?acc=update_grupo_notas_pte' method='POST' class="formulario">

                                <label class="form-label">Fecha</label>
                                <input id="fechacirugia" name="fechacirugia" type="text" class="form-input" onclick='scwShow(this,event);'
                                    value="<?php echo $fechacirugia ?>" readonly />

                                <label classs="form-label">Motivo</label>
                                <input type='text' name='tipodecirugia' id='tipodecirugia' class="form-input" value="<?php echo $tipodecirugia ?>">

                                <label classs="form-label">Habitación</label>
                                <input type="text" name="habitacion" id="habitacion" class="form-input" value="<?php echo $habitacion ?>">

                                <br>
                                <input type='hidden' name='id' id='id' value='<?php echo $id ?>'>
                                <input type='hidden' name='pid' id='pid' value='<?php echo $pid ?>'>
                                <input type="submit" value="Modificar Grupo" name="modboton" id="modboton" class="submit-button">
                            </form>
                            <div id="grupodiv"></div>
                        </div>
            <?php
                    }
                }
            }
            ?>
        </div>
        <script type="text/javascript" src="./assets/js/notas_enfermeria/validar_addGrupoNotas.js"></script>
    </div>

</body>

</html>