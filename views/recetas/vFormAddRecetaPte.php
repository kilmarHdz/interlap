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
    <title>INTERLAP | Agregar Receta</title>
    <script type="text/javascript" src="./assets/js/recetas/recetas_rapidas.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/recetas/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                $pid = $_GET['pid'];
                $pid = (int)($pid);
                if ($respexistencia == 0) {
                    echo "<div class='form-title'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></div>";
                } else {
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">
                            <span>Agregar Receta al Expediente de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                        </div>
                        <div class="action-buttons">
                            <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                            <a href='index.php?acc=vRecetasExp&pid=<?php echo $pid ?>' class="btn-secondary">VER RECETAS</a>
                        </div>
                    </div>
                    <div class="contenidoform">
                        <form name='add_receta_paciente' id='add_receta_paciente' action='index.php?acc=insert_receta_paciente' method='POST' class="formulario">
                            <div class="primero">
                                <label for="" class="form-label">Detalle de la Receta:</label>
                                <textarea name="detalle" id="detalle" class="form-input textarea"></textarea>
                            </div>
                            <div class="primero estilo">
                                <label for="" class="form-label">Recetas Rápidas</label>
                                <span id='autofilldiv'></span>
                                <!--  -->
                                <?php
                                if ($rol == 1 || $rol == 2 || $rol == 10) {
                                    $resultado3 = $obj->ObtenerRecetasRapidasAll($conx);
                                    $resverrap = $obj->ObtenerCantRecetasRapidasAll($conx);
                                    if ($resverrap == 0) {
                                        echo "Sin Recetas Rápidas ";
                                    } else {
                                        while ($datoss = $resultado3->fetch_array()) {
                                            $numero = $datoss['id'];
                                            $nombre = $datoss['nombre'];
                                            echo "<a href=javascript:autofill('" . $numero . "') class='sobree'>" . $nombre . "</a><br />";
                                        }
                                    }
                                } else {
                                    $resultado4 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);
                                    while ($datos = $resultado4->fetch_array()) {
                                        $id_especialidad = $datos['id_especialidad'];
                                        $resultado3 = $obj->ObtenerRecetasRapidasUser($conx, $user, $id_especialidad);
                                        $resverrap = $obj->ObtenerCantRecetasRapidasUser($conx, $user, $id_especialidad);
                                        if ($resverrap == 0) {
                                            echo "Sin Recetas Rápidas ";
                                        } else {
                                            while ($datoss = $resultado3->fetch_array()) {
                                                $numero = $datoss['id'];
                                                $nombre = $datoss['nombre'];
                                                echo "<a href=javascript:autofill('" . $numero . "') class='sobree'>" . $nombre . "</a><br />";
                                            }
                                        }
                                    }
                                }
                                ?>
                            </div>
                            <input type='hidden' name='pid' id='id' value='<?php echo $pid ?>'>
                            <div class="btns">
                                <input type="submit" value="Agregar" name="addboton" id="addboton" class="btn-primary finals">
                                <input type="reset" value="Limpiar" class="btn-secondary finals" name="limpiarboton" id="limpiarboton">
                            </div>
                        </form>
                        <div id="recetadiv"></div>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</body>
<script type="text/javascript" src="./assets/js/recetas/validar_addReceta.js"></script>

</html>