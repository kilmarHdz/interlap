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
    <title>INTERLAP | Agregar Nuevo Grupo</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/notas_enfermeria/add_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($respexistencia == 0) {
                    echo "<div class='form-title'>
                        Lo sentimos, no existe este paciente. Intente una <a href='../pacientes/buscarexp.php'>Nueva Búsqueda</a>
                    </div>";
                } else {
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div class="form-title">
                        Agregar Grupo de Notas de Enf. para <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b>
                    </div>
                    <div class="action-buttons">
                        <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                        <a href="index.php?acc=vNotas&pid=<?php echo $pid ?>" class="btn-secondary">INDICE DE GRUPOS</a>
                    </div>
                    <?php
                    $fechahoy = date("Y-m-d");
                    if ($resget < 1) {
                        $estacirugia = "";
                    } else {
                        $estacirugia = unresmas($resultado2, 0);
                    }
                    ?>
                    <div class="contenedorform">
                        <form name='add_grupo_notas_pte' id='add_grupo_notas_pte' action='index.php?acc=insert_grupo_notas_pte' method='POST' class="formulario">

                            <label class="form-label">Fecha</label>
                            <input id="fechacirugia" name="fechacirugia" type="text" onclick='scwShow(this,event);' value="<?php echo $fechahoy ?>"
                            readonly class="form-input" />

                            <label class="form-label">Motivo</label>
                            <input type='text' name='tipodecirugia' id='tipodecirugia' value="<?php echo $estacirugia ?>" class="form-input">

                            <label class="form-label">Habitación</label>
                            <input type="text" name="habitacion" id="habitacion" class="form-input">

                            <input type='hidden' name='pid' id='pid' value='<?php echo $pid ?>'>
                            <input type="submit" value="Agregar Grupo" name="addboton" id="addboton" class="submit-button">
                        </form>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/notas_enfermeria/validar_addGrupoNotas.js"></script>
</body>

</html>