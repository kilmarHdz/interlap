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
    <title>INTERLAP | Modificar Recetas</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/recetas/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                $id = trim($_GET['id']);
                $id = (int)($id);
                // consulta
                $datos = "select * from recetas where id='$id'";
                $datos2 = mysqli_query($conx, $datos);
                $resdatos = mysqli_num_rows($datos2);
                if ($resdatos < 1) {
                    echo "<div class='form-title><span>No existe esta Receta</span></div";
                    exit();
                } else {
                    while ($data = mysqli_fetch_array($datos2)) {
                        $costoconsulta = $data['costoconsulta'];
                        $detalle = $data['detalle'];
                        $fecha = $data['fecha'];
                        $hora = $data['hora'];
                        $pid = $data['pid'];
                        $usuarioqueagrego = $data['usuario'];

                        $mostrarfecha = fechaok($data['fecha']);
                        $mostrarhora = substr($data['hora'], 0, 5);

                        $elpaciente = mysqli_query($conx, "select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");

                        while ($info = mysqli_fetch_array($elpaciente)) {
                            $nombre1 = $info['nombre1'];
                            $nombre2 = $info['nombre2'];
                            $apellido1 = $info['apellido1'];
                            $apellido2 = $info['apellido2'];
                        }
            ?>
                        <div class="contenidoarriba">
                            <div class="form-title">
                                <span>Modificar Receta de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                            </div>
                            <div class="action-buttons">
                                <a href="index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>
                                <a href="index.php?acc=vFormAddRecetaPte&pid=<?php echo $pid ?>" class="btn-secondary">AGREGAR RECETA</a>
                                <a href="index.php?acc=vRecetasExp&pid=<?php echo $pid ?>" class="btn-primary">VER TODAS LAS RECETAS</a>
                            </div>
                            <div class="form-label" align='center'>
                                <span>Receta del <?php echo $mostrarfecha ?></span> <br>
                                <span>Creada Por <?php echo $usuarioqueagrego ?></span>
                            </div>
                        </div>
                        <div class="contenidoform">
                            <form name='mod_receta_paciente' id='mod_receta_paciente' action='index.php?acc=update_receta_paciente' method='POST' class="formulario">
                                <div class="primero">
                                    <label for="" class="form-label">Detalle de la Receta</label>
                                    <textarea name="detalle" id="detalle" class="form-input textarea"><?php echo $detalle ?></textarea>
                                </div>
                                <input type="hidden" name="id" id="id" value="<?php echo $id ?>">
                                <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">

                                <input type="submit" value="Modificar" name="modboton" id="modboton" class="submit-button">
                            </form>
                        </div>
            <?php
                    }
                }
            }
            ?>
        </div>
    </div>
</body>
<script type="text/javascript" src="./assets/js/recetas/validar_modReceta.js"></script>

</html>