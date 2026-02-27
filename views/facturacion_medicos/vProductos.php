<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Productos medicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="assets/css/pacientes/vListado.css">
    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background-color: #287dadff;
            text-align: left;
            color: white;
        }

        .principal {
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Productos medicos</div>
            <div class="action-buttons">
                <a href="index.php?acc=AgregarProductoMedico" class="btn-primary">Agregar Producto</a>
            </div>
            <div align='center' style="color:brown;">
                <span>Mostrando <?php echo $resultadoscont; ?> Productos en el Sistema</span>
            </div>
            <table class="display">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Codigo</th>
                        <th>Producto</th>
                        <th>Descripcion</th>
                        <th>Precio</th>
                        <th>Existencia</th>
                        <th>Activo</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultadoscont > 0) {
                        foreach ($productos as $producto) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($producto['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($producto['codigo']) . "</td>";
                            echo "<td>" . htmlspecialchars($producto['nombre']) . "</td>";
                            echo "<td>" . htmlspecialchars($producto['descripcion']) . "</td>";
                            echo "<td>$" . htmlspecialchars(number_format($producto['precio'], 2)) . "</td>";
                            echo "<td>" . htmlspecialchars($producto['cantidad']) . "</td>";
                            if ($producto['activo'] == 'y')
                                $producto['activo'] = 'Sí';
                            else
                                $producto['activo'] = 'No';
                            echo "<td>" . $producto['activo'] . "</td>";

                            if ($producto['activo'] == 'Sí') {
                                $enlace = "index.php?acc=DesactivarProductoMedico&id=" . $producto['id'];
                                $imagen = "<img src='./assets/images/inactivo.png' width='15'>";
                            } else if ($producto['activo'] == 'No') {
                                $enlace = "index.php?acc=ActivarProductoMedico&id=" . $producto['id'];
                                $imagen = "<img src='./assets/images/activo.png' width='15'>";
                            }
                            echo "<td align='center'>
                                <a href='index.php?acc=vModificarProductoMedicos&id=" . $producto['id'] . "'><img src='./assets/images/editmini.png'></a>
                                <a href='index.php?acc=EliminarProductoMedico&id=" . $producto['id'] . "' onclick=\"return confirm('¿Está seguro de eliminar este producto?');\"><img src='./assets/images/trash.png'></a>
                                <a href='" . $enlace . "'>" . $imagen . "</a>
                            </td>";
                            echo "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>