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
    <title>INTERLAP | Descuentos</title>
    <script type="text/javascript" src="./assets/js/pacientes/apprise-1.5.full.js"></script>
    <link rel="stylesheet" href="./assets/css/cargos/modestadonew.css">
</head>

<body>
    <div class="principal">
        <?php
        $fechadehoy = date("d-m-Y");
        $id = trim($_GET['id']);
        $id = (int)($id);
        if ($resdatos < 1) {
            echo "<div class='form-label>No existe esta Cuenta</div>";
        } else {
        ?>
            <div class="header">
                <h2 style="margin: 0;">Editar Descuentos de Cuenta</h2>
                <h3 style="margin: 0;">Paciente: <?php echo $nombre; ?></h3>
            </div>
            <div class="contenidobajo" align="center">
                <form name='add_desc_cuenta_cargos' id='add_desc_cuenta_cargos' action='index.php?acc=insert_desc_cuenta_cargos' method='POST'>
                    
                                <div class="primero">
                                    <label class="fomr-label">Medicamentos Descuentos</label>
                                    <div class="segundo">
                                        <?php
                                        // array de elementos
                                        $opcionintentobajar = ["", "Cantidad", "Porcentaje"];
                                        ?>
                                        <select name='des1' id='des1' onchange='manejardescuento_exp();' class='form-select'>
                                            <?php
                                            for ($i = 0; $i < count($opcionintentobajar); $i++) {
                                                if ($des1 == $opcionintentobajar[$i]) {
                                                    echo "<option value='$opcionintentobajar[$i]' selected>$opcionintentobajar[$i]</option>";
                                                } else {
                                                    echo "<option value='$opcionintentobajar[$i]'>$opcionintentobajar[$i]</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <span id="descuentosimbolo1"></span>
                                        <?php
                                        if ($rol == "1" || $rol == "2" || $rol == "9") {
                                            echo "<span id='descant1' style='display:none;'>
                                            <input type='text' name='desval1' id='desval1' size='5' value='$desval1'  class='form-input'></span>";
                                        } else {
                                            echo "<span id='descant1' style='display:none;'><input type='text' name='desval1' id='desval1' size='5' value='$desval1' readonly  class='form-input'>
                                        </span>";
                                        }
                                        ?>
                                    </div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Insumos Descuentos</label>
                                    <div class="segundo">
                                        <select name='des2' id='des2' onchange='manejardescuento_exp();' class='form-select'>
                                            <?php
                                            for ($i = 0; $i < count($opcionintentobajar); $i++) {
                                                if ($des2 == $opcionintentobajar[$i]) {
                                                    echo "<option value='$opcionintentobajar[$i]' selected>$opcionintentobajar[$i]</option>";
                                                } else {
                                                    echo "<option value='$opcionintentobajar[$i]'>$opcionintentobajar[$i]</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <span id="descuentosimbolo2"></span>
                                        <?php
                                        if ($rol == "1" || $rol == "2" || $rol == "9") {
                                            echo "<span id='descant2' style='display:none;'>
                                            <input type='text' name='desval2' id='desval2' size='5' value='$desval2' class='form-input'>
                                        </span>";
                                        } else {
                                            echo "<span id='descant2' style='display:none;'>
                                            <input type='text' name='desval2' id='desval2' size='5' value='$desval2' readonly  class='form-input'>
                                        </span>";
                                        }
                                        ?>
                                    </div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Insumos para Prestación Descuentos</label>
                                    <div class="segundo">
                                        <select name='des7' id='des7' onchange='manejardescuento_exp();' class='form-select'>
                                            <?php
                                            for ($i = 0; $i < count($opcionintentobajar); $i++) {
                                                if ($des7 == $opcionintentobajar[$i]) {
                                                    echo "<option value='$opcionintentobajar[$i]' selected>$opcionintentobajar[$i]</option>";
                                                } else {
                                                    echo "<option value='$opcionintentobajar[$i]'>$opcionintentobajar[$i]</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <span id="descuentosimbolo7"></span>
                                        <?php
                                        if ($rol == "1" || $rol == "2" || $rol == "9") {
                                            echo "<span id='descant7' style='display:none;'>
                                            <input type='text' name='desval7' id='desval7' size='5' value='$desval7' class='form-input'>
                                        </span>";
                                        } else {
                                            echo "<span id='descant7' style='display:none;'>
                                            <input type='text' name='desval7' id='desval7' size='5' value='$desval7' readonly  class='form-input'>
                                        </span>";
                                        }
                                        ?>
                                    </div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Alimentos Descuentos</label>
                                    <div class="segundo">
                                        <select name='des3' id='des3' onchange='manejardescuento_exp();' class='form-select'>
                                            <?php
                                            for ($i = 0; $i < count($opcionintentobajar); $i++) {
                                                if ($des3 == $opcionintentobajar[$i]) {
                                                    echo "<option value='$opcionintentobajar[$i]' selected>$opcionintentobajar[$i]</option>";
                                                } else {
                                                    echo "<option value='$opcionintentobajar[$i]'>$opcionintentobajar[$i]</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <span id="descuentosimbolo3"></span>
                                        <span id="descant3" style="display:none;">
                                            <input type="text" name="desval3" id="desval3" size="5" value="<?php echo $desval3; ?>" class='form-input'>
                                        </span>
                                    </div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Renta de Equipos Descuentos</label>
                                    <div class="segundo">
                                        <select name='des4' id='des4' onchange='manejardescuento_exp();' class='form-select'>
                                            <?php
                                            for ($i = 0; $i < count($opcionintentobajar); $i++) {
                                                if ($des4 == $opcionintentobajar[$i]) {
                                                    echo "<option value='$opcionintentobajar[$i]' selected>$opcionintentobajar[$i]</option>";
                                                } else {
                                                    echo "<option value='$opcionintentobajar[$i]'>$opcionintentobajar[$i]</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <span id="descuentosimbolo4"></span>
                                        <span id="descant4" style="display:none;">
                                            <input type="text" name="desval4" id="desval4" size="5" value="<?php echo $desval4; ?>" class='form-input'>
                                        </span>
                                    </div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Servicios Descuentos</label>
                                    <div class="segundo">
                                        <select name='des5' id='des5' onchange='manejardescuento_exp();' class='form-select'>
                                            <?php
                                            for ($i = 0; $i < count($opcionintentobajar); $i++) {
                                                if ($des5 == $opcionintentobajar[$i]) {
                                                    echo "<option value='$opcionintentobajar[$i]' selected>$opcionintentobajar[$i]</option>";
                                                } else {
                                                    echo "<option value='$opcionintentobajar[$i]'>$opcionintentobajar[$i]</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <span id="descuentosimbolo5"></span>
                                        <span id="descant5" style="display:none;"><input type="text" name="desval5" id="desval5" size="5" value="<?php echo $desval5; ?>" class='form-input'></span>
                                    </div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Examenes Descuentos</label>
                                    <div class="segundo">
                                        <select name='des6' id='des6' onchange='manejardescuento_exp();' class='form-select'>
                                            <?php
                                            for ($i = 0; $i < count($opcionintentobajar); $i++) {
                                                if ($des6 == $opcionintentobajar[$i]) {
                                                    echo "<option value='$opcionintentobajar[$i]' selected>$opcionintentobajar[$i]</option>";
                                                } else {
                                                    echo "<option value='$opcionintentobajar[$i]'>$opcionintentobajar[$i]</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <span id="descuentosimbolo6"></span>
                                        <span id="descant6" style="display:none;"><input type="text" name="desval6" id="desval6" size="5" value="<?php echo $desval6; ?>" class='form-input'></span>
                                    </div>
                                </div><br />

                    
                                <div class="primero">
                                    <label class="form-label">Otros Examanes de Lab</label>
                                    <div>US$<input type='text' name='exlab' id='exlab' size='5' value='<?php echo $exlab; ?>' class='form-input'></div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Otros Examanes de Gab</label>
                                    <div>US$<input type='text' name='exgab' id='exgab' size='5' value='<?php echo $exgab; ?>' class='form-input'></div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Honorarios Medicos</label>
                                    <div>US$<input type='text' name='honorarios' id='honorarios' size='5' value='<?php echo $honorarios; ?>' class='form-input'></div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Otros Cargos</label>
                                    <div>US$<input type='text' name='otroscargos' id='otroscargos' size='5' value='<?php echo $otroscargos; ?>' class='form-input'></div>
                                </div>
                    
                    <hr>
                    <div class="header">
                        <h5 style="margin: 0;">Los siguientes valores se sumarán a su respectiva sección</h5>
                    </div>

                    
                                <div class="primero">
                                    <label class="form-label">Sumar a Medicamentos</label>
                                    <div>US$<input type='text' name='sumar1' id='sumar1' size='5' value='<?php echo $sumar1; ?>' class="form-input"></div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Sumar a Insumos</label>
                                    <div>US$<input type='text' name='sumar2' id='sumar2' size='5' value='<?php echo $sumar2; ?>' class="form-input"></div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Sumar a Insumos para Prestación</label>
                                    <div>US$<input type='text' name='sumar7' id='sumar7' size='5' value='<?php echo $sumar7; ?>' class="form-input"></div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Sumar a Alimentos</label>
                                    <div>US$<input type='text' name='sumar3' id='sumar3' size='5' value='<?php echo $sumar3; ?>' class="form-input"></div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Sumar a Renta de Equipo</label>
                                    <div>US$<input type='text' name='sumar4' id='sumar4' size='5' value='<?php echo $sumar4; ?>' class="form-input"></div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Sumar a Servicios</label>
                                    <div>US$<input type='text' name='sumar5' id='sumar5' size='5' value='<?php echo $sumar5; ?>' class="form-input"></div>
                                </div>
                            
                                <div class="primero">
                                    <label class="form-label">Sumar a Examenes</label>
                                    <div>US$<input type='text' name='sumar6' id='sumar6' size='5' value='<?php echo $sumar6; ?>' class="form-input"></div>
                                </div>
                            
                    
                    <div class="primero" align='center'>
                        <input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>
                        <input type='hidden' name='rol' id='rol' value='<?php echo $rol; ?>'>
                        <input type='submit' name='mod_descuentos' id='mod_descuentos' value='Modificar' class='botonazul'>
                    </div>
                </form>
            </div>
        <?php
        }
        ?>
    </div>
    <script type="text/javascript" src="./assets/js/cargos/descuentos.js"></script>

    <script type="text/javascript" src="./assets/js/cargos/validar_addDescuentosCuenta.js"></script>

    <script type="text/javascript" language="javascript">
        manejardescuento_exp();
    </script>
    <script>
        function openResponsiveHighslide(element, options) {
            const screenWidth = window.innerWidth;
            const screenHeight = window.innerHeight;
            const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
            const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

            return hs.htmlExpand(element, {
                objectType: options.objectType || 'iframe',
                width: width,
                height: height
            });
        }
    </script>
</body>

</html>