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
    <title>INTERLAP | Modificar Monto</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vernew.css">
</head>

<body>
    <div class="contenedor">
        <?php
        if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
            $id = trim($_GET['id']);
            $datos = "select monto from cotizar where id='$id'";
            $datos2 = mysqli_query($conx, $datos);
            $resdatos = mysqli_num_rows($datos2);
            if ($resdatos < 1) {

                echo "<div class='form-label'>No existe esta cotización</div>";
            } else {
                while ($data = mysqli_fetch_array($datos2)) {

                    $monto = $data['monto'];
                }
        ?>
                <div class="contenedorarriba">
                    <div class="form-title">Editar Presupuesto dado en Cotización ID #<?php echo $id; ?></div>
                    <!-- <div class="action-buttons">
                        <a href="index.php?acc=vListadoCotizaciones" class="btn-primary">VOLVER AL LISTADO</a>
                    </div> -->
                </div>
                <div class="contenedorabajo">
                    <form name='mod_presupuesto_dado' id='mod_presupuesto_dado' action='index.php?acc=update_presupuesto_dado' method='POST'>
                        <label for="" class="form-label">Presupuesto dado</label>
                        <input type='text' id='monto_presupuesto_dado' name='monto_presupuesto_dado' value='<?php echo $monto; ?>' size='15' class="form-input large">
                        <input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>
                        <input type='submit' name='domodnum' id='domodnum' value='Modificar' class='submit-button'>
                    </form>
                </div>
        <?php
            }
        }
        ?>
    </div>
</body>

</html>