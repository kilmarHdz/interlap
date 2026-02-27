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
    <title>INTERLAP | Agregar peso y altura</title>
    <script type="text/javascript" src="./assets/js/peso_altura/peso_altura.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/peso_altura/addnew.css">
</head>

<body>
    <div class="contenido">
        <div class="contenido2">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
            ?>
                <div class='form-title'>Nuevo Registro de Peso y Altura</div>

                <div class="contenidoform">
                    <form name='add_peso_altura' id='add_peso_altura' action='index.php?acc=insert_peso_altura' method='POST'>

                        <label class="form-label">Estatura y Peso</label>

                        <select name="sistemanum" class="form-select" id="sistemanum" onchange="d1_peso_altura(); limpiar_peso_altura();">
                            <option value="sistnum0">Libras - Centímetros</option>
                            <option value="sistnum1">Libras - Pies/Pulgadas</option>
                            <option value="sistnum2">Kilogramos-Centímetros</option>
                        </select>



                        <label class="form-label">Estatura</label>
                        <input type="text" id="estatura1" name="estatura1" class="form-input" value="">

                        <label id="cm1" class="form-label"> cm.</label>
                        <input type="text" id="estatura2" name="estatura2" value="" class="form-input" style="display:none;">

                        <label id="pies" class="form-label" style="display:none;"> Pies.</label>
                        <input type="text" id="estatura3" name="estatura3" value="" class="form-input" style="display:none;">

                        <label id="pulgadas" class="form-label" style="display:none;"> Pulgadas.</label>


                        <label class="form-label">Peso Actual</label>
                        <input type="text" id="peso1" name="peso1" value="" class="form-input" style="display: inline;">
                        <label id="lbs1" class="form-label"> Lbs.</label>

                        <input type="text" id="peso2" name="peso2" value="" class="form-label" style="display:none;">
                        <label id="kg1" class="form-input" style="display:none;"> Kg.</label>


                        <label class="form-label">Peso Ideal ()</label>
                        <input type="text" id="peso_ideal" name="peso_ideal" value="" class="form-input">
                        


                        <label class="form-label">Porcentaje de Grasa (%)</label>
                        <input type="text" id="porcentaje" name="porcentaje" class="form-input" value="">

                        <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">

                        <input type="hidden" name="proced" id="proced" value="<?php echo $proced ?>">
                        <div align="center"><input type="submit" class="submit-button" name="addpeso" id="addpeso" value="Guardar Peso y Altura"></div>
                    </form>
                </div>
            <?php
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
</body>

</html>