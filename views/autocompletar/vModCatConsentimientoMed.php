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
    <title>INTERLAP | Modificar Categoria Consentimiento</title>
    <link rel="stylesheet" href="./assets/css/autocompletar/vernew.css">
</head>

<body>
    <div class="contenido">
        <div class="contenido2">
            <?php
            $resultado = $obj->ObtenerconsentimientoID($conx, $id);

            $resdatos = $obj->ObtenerCantConsentimientoID($conx, $id);
            if ($resdatos < 1) {
                echo "<div class='form-title'>No existe este Consentimiento</div>";
            } else {
                while ($data2 = $resultado->fetch_array()) {

                    $nombre = $data2['nombre'];

                    $especialidad = $data2['especialidad'];
                }
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">
                        <span>Editar Especialidad de Consentimiento</span>
                    </div>
                    <div class="form-label" align='center'>
                        <span>Nombre: <?php echo $nombre; ?></span>
                    </div>
                </div>
                <div class="cuadrodetalle">
                    <form name='modcat_consentimiento' id='modcat_consentimiento' action='index.php?acc=update_cat_consentimiento' method='POST'>
                        <label for="" class="form-label">Especialidad</label>
                        <select name="categoria" id="categoria" class="form-select">
                            <?php
                            $resultado2 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);

                            while ($datos2 = $resultado2->fetch_array()) {

                                $id_especialidad = $datos2['id_especialidad'];



                                $resultado3 = $obj->ObtenerEspecialidadesID($conx, $id_especialidad);

                                while ($datos3 = $resultado3->fetch_array()) {

                                    $id_categoria = $datos3['id'];

                                    $nom_categoria = $datos3['nom_especialidad'];

                                    if ($id_categoria == $especialidad) {

                                        echo "<option value='" . $id_categoria . "' selected>" . $nom_categoria . "</option>";
                                    } else {

                                        echo "<option value='" . $id_categoria . "'>" . $nom_categoria . "</option>";
                                    }
                                }
                            }
                            ?>
                        </select>
                        <input type='hidden' name='id' id='id' value='<?php echo $id ?>'>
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