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
    <title>INTERLAP | Devoluciones</title>
    <script type="text/javascript" src="./assets/js/cargos/autoload_devoluciones.js"></script>
    <script type="text/javascript" src="./assets/js/cargos/buscar_item.js"></script>
    <script type="text/javascript" src="./assets/js/cargos/add_devolucion.js"></script>
    <script type="text/javascript" src="./assets/js/cargos/borrar_item_devolucion.js"></script>
    <link rel="stylesheet" href="./assets/css/cargos/devolucionesnew.css">
</head>

<body onload="autodevoluciones_exp('<?php echo $id ?>')">
    <div class="cotenedor">
        <?php
        if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
            $id = (int)$_GET['id'];
        ?>
            <div class="form-title">DEVOLUCIONES EN ESTA CUENTA</div>
            <div id="auto_devoluciones_exp" class="pedido"></div>
            <div class="estecontenido">
                <div class="form-label" align='center'>Seleccione item de esta cuenta a devolver</div>
                <div class="cont" align='center'>
                    <label for="buscarprodnombre" class="form-label">Nombre o Codigo:</label>
                    
                    <input type='text' id='buscarprodnombre' name='buscarprodnombre' class="form-input">

                    <input type="hidden" id="user" name="user" value="<?php echo $user; ?>"><br>

                    <input type='button' id='buscarprodboton' value='Buscar' onclick='buscarprodfunc_exp(<?php echo $id; ?>);' class="submit-button">

                    <div id='buscarproddiv'></div>
                </div>

            </div>
        <?php
        }
        ?>
    </div>
</body>

</html>