<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Listado General de Cirugías</title>
    <script type='text/javascript' src='./assets/js/listado_cirugias/dataTableConfig_lista.js'></script>
    <script type="text/javascript" src="./assets/js/listado_cirugias/eliminar_cirugia_listado.js"></script>
    
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">Listado General de Cirugías</h2>
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vFormAddListadoCirugia" class="btn-primary">Agregar Cirugía</a>
            </div>
            <?php
            $contador = 1;

            $resultado1 = $obj->ObtenerListadoCirugias($conx);
            ?>
            <table class="crud alineacion display">
                <thead>
                    <tr>
                        <th>ID</th>

                        <th>Nombre de la Cirugía/Procedimiento</th>

                        <th width="50px">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($datos1 = $resultado1->fetch_array()) {

                        $id = $datos1['id'];

                        $nombre = $datos1['nombre'];



                        echo "<tr>";

                        echo "<td>" . $contador . "</td>";

                        echo "<td>";

                        echo $nombre;

                        echo "</td>";

                        echo "<td>";

                        echo "<a href='index.php?acc=vFormModListadoCirugia&id=" . $datos1['id'] . "'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_cirugia_listado('" . $contador . "','" . $datos1['id'] . "')><img src='./assets/images/trash.png'/></a> ";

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