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
    <title>INTERLAP | Listado de tecnicos Institucionales</title>
    <script type='text/javascript' src='./assets/js/especialidades/dataTableConfig_esp.js'></script>
    <script type="text/javascript" src="./assets/js/tipos_tecnicos_ins/eliminar_tipo_tecnico_ins.js"></script>
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">Listado de Tipos de Técnicos Institucionales</h2>
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vFormAddTiposTecnicos" class="btn-primary">Agregar Nuevo</a>
            </div>
            <?php
            $contador = 1;
            ?>
            <table class="crud display">
                <thead>
                    <tr>
                        <th>ID</th>

                        <th>Nombre del Tipo</th>

                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($datos1 = $resultado1->fetch_array()) {

                        $id = $datos1['id'];

                        $nombre = $datos1['nom_tipo_tecnico'];



                        echo "<tr>";

                            echo "<td>" . $contador . "</td>";

                            echo "<td>";

                                echo $nombre;

                            echo "</td>";

                            echo "<td>";

                                echo "<a href='index.php?acc=vFormModTiposTecnicos&id=" . $datos1['id'] . "'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_tipo_tecnico_ins('" . $contador . "','" . $datos1['id'] . "')><img src='./assets/images/trash.png'/></a> ";

                            echo "</td>";

                        echo "</tr>";



                        $contador++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>