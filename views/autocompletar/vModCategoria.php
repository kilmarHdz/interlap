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
    <title>INTERLAP | Modificar Categoria</title>
    <link rel="stylesheet" href="assets/css/autocompletar/vernew.css">
</head>

<body>
    <div class="contenido">
        <div class="contenido2">
            <?php
            $resultado = $obj->ObtenerHallazgosID($conx, $id);

            $resdatos = $obj->ObtenerCantHallazgosID($conx, $id);
            if ($resdatos < 1) {
                echo "No existe este Hallazgo<br /><br />";
            } else {
                while ($data2 = $resultado->fetch_array()) {

                    $nombre = $data2['nombre'];

                    $categoria = $data2['categoria'];
                }
            ?>
                <div class="form-title">
                    <span>Editar Especialidad de Hallazgo</span>
                </div>
                <div class="form-label" align='center'>Nombre: <?php echo $nombre; ?></div>
                <div class="cuadrodetalle">
                    <form name='modcat_hallazgo' id='modcat_hallazgo' action='index.php?acc=update_cat_hallazgo' method='POST'>
                        <labe class="form-label">Especialidad</labe>
                        <select name="categoria" id="categoria" class="form-select">
                            <?php
                            echo "<option value=''>TODOS</option>";

                            $resultado3 = $obj->ObtenerEspecialidadesGeneral($conx);

                            while ($datos = $resultado3->fetch_array()) {

                                $id_categoria = $datos['id'];

                                $nom_categoria = $datos['nom_especialidad'];

                                if ($id_categoria == $categoria) {

                                    echo "<option value='" . $id_categoria . "' selected>" . $nom_categoria . "</option>";
                                } else {

                                    echo "<option value='" . $id_categoria . "'>" . $nom_categoria . "</option>";
                                }
                            }
                            ?>
                        </select>
                        <input type='hidden' name='id' id='id' value='<?php echo $id; ?>'><br>
                        <input type='submit' name='domodnum' id='domodnum' value='Modificar' class='submit-button'>
                    </form>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>