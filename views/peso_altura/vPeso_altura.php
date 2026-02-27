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
    <title>INTERLAP | Peso y Altura</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/peso_altura/peso_altura.js"></script>

    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/peso_altura/peso_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                while ($info = $resultado1->fetch_array()) {
                    $nombre1 = $info['nombre1'];
                    $nombre2 = $info['nombre2'];
                    $apellido1 = $info['apellido1'];
                    $apellido2 = $info['apellido2'];
                    $fechanac = $info['fechanac'];
                }
                $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";
            ?>
                <div class="form-title">Registro de peso de <b><?php echo $nombrepaciente ?></b></div>
                <div class="action-buttons">
                    <?php
                    if ($proced != 0) {
                        echo "<a href='index.php?acc=vDetalleGrupoSignos&proced=$proced' class='btn-primary'>GRUPO DE SIGNOS</a>";
                    } else {
                        echo "<a href='index.php?acc=vGruposSignos&pid=$pid' class='btn-primary'>INDICE DE GRUPOS</a>";
                    }
                    ?>
                    <a href="index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-secondary">VER EXPEDIENTE</a>
                    <a href="index.php?acc=vFormAddPesoAltura&pid=<?php echo $pid ?>&proced=<?php echo $proced ?>" class='btn-primary'
                        onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })">NUEVO REGISTRO</a>
                </div>
                <?php
                if ($numinfo == 0) {
                    echo "<div class='form-title'>No existen datos de Peso, Altura e IMC para este paciente.<br /></div>";
                } else {
                ?>
                    <div class="contenedor-crud">
                        <table class="crud">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Peso</th>
                                    <th>Altura</th>
                                    <th>IMC</th>
                                    <th>Categoria</th>
                                    <th>Peso Ideal</th>
                                    <th>% de Grasa</th>
                                    <th>Exceso de peso</th>
                                    <?php
                                    if ($rol == 1 || $rol == 2 || ($user == "wpacheco" || $user == "smunos")) {
                                        echo "<th><b>Acc</b></th>";
                                    }
                                    ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $counter = 1;

                                while ($altura_peso = $resultado2->fetch_array()) {
                                    $id = $altura_peso['id'];
                                    $fecha = $altura_peso['fecha'];
                                    $peso_libras1 = $altura_peso['peso_libras1'];
                                    $altura_cm1 = $altura_peso['altura_cm1'];
                                    $peso_libras2 = $altura_peso['peso_libras2'];
                                    $altura_pies2 = $altura_peso['altura_pies2'];
                                    $altura_pulgadas2 = $altura_peso['altura_pulgadas2'];
                                    $peso_kg3 = $altura_peso['peso_kg3'];
                                    $altura_cm3 = $altura_peso['altura_cm3'];
                                    $imc = $altura_peso['imc'];
                                    $categoria = $altura_peso['categoria'];
                                    $peso_ideal = $altura_peso['peso_ideal'];
                                    $porcentaje_grasa = $altura_peso['porcentaje_grasa'];
                                    $exceso_peso = $altura_peso['exceso_peso'];

                                    if ($user == "admin" || $user == "drarias") {
                                        echo <<<estooo
                                        <tr>
                                            <td>
                                                <a href='javascript: void(0);' onclick=borrar('$counter','$signoid')><img src='../images/trash.png' border='0'></a>
                                            </td>
                                        <tr>
                                    estooo;
                                    }
                                    $fecha_reg = date("d-m-Y", strtotime($fecha));
                                    echo "<tr>";

                                    echo "<td>$fecha_reg</td>";
                                    while ($selector = $resultado3->fetch_array()) {
                                        $selector2 = $selector['sistemanum'];
                                    }
                                    if ($selector2 == "sistnum0") {
                                        echo "<td>$peso_libras1 Lbs.</td>";
                                        echo "<td>$altura_cm1 cm.</td>";
                                    } else if ($selector2 == "sistnum1") {
                                        echo "<td>$peso_libras1 Lbs.</td>";
                                        echo "<td>$altura_pies2 Pies y $altura_pulgadas2 Pul.</td>";
                                    } else if ($selector2 == "sistnum2") {
                                        echo "<td>$peso_kg3 Kg.</td>";
                                        echo "<td>$altura_cm3 cm.</td>";
                                    }
                                    echo <<<tabla
                                    <td>$imc</td>

                                    <td>$categoria</td>

                                    <td>$peso_ideal Lbs.</td>

                                    <td>$porcentaje_grasa%.</td>

                                    <td>$exceso_peso Lbs.</td>
                                    tabla;
                                    if ($rol == 1 || $rol == 2  || ($user == "wpacheco" || $user == "smunos")) {
                                        echo <<<printestee
                                            <td>
                                                <a href='javascript:void(0);' onclick=borrar_peso_altura('$id','$proced','$pid')><img src='./assets//images/trash.png'></a>
                                            </td>
                                        printestee;
                                    }
                                    echo "</tr>";
                                    $counter++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                <?php
                }
                ?>
            <?php
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
    <script>
        // Función para abrir un iframe responsivo con highslide
        function openResponsiveHighslide(element, options) {
            // Calcular tamaño basado en la ventana actual
            const screenWidth = window.innerWidth;
            const screenHeight = window.innerHeight;

            // Ajustar el tamaño a porcentajes de la pantalla
            const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
            const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

            // Abrir el iframe con los nuevos valores
            return hs.htmlExpand(element, {
                objectType: options.objectType || 'iframe',
                width: width,
                height: height
            });
        }
    </script>
</body>

</html>