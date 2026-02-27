<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Servicios de medicos</title>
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
            <div class="form-title"><span>Servicios de Médicos</span></div>
            <div class="action-buttons">
                <a href="index.php?acc=AgregarServicioMedico" class="btn-primary">Agregar Servicio</a>
                <!-- <a href="#" class="btn-secondary"></a> -->
            </div>
            <div align='center' style="color:brown;">
                <span>Mostrando <?php echo $resultadoscont; ?> Servicios en el Sistema</span>
            </div>
            <!-- <div class="principal"> -->
            <table class="display">
                <thead>
                    <tr>
                        <th width="100">Codigo</th>
                        <th>Servicio</th>
                        <!-- <th>Descripcion</th> -->
                        <th width="55">Precio</th>
                        <th width="55">Accion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultadoscont > 0) {
                        foreach ($servicios as $servicio) {
                            echo "<tr>";
                            echo "<td align='center'>" . htmlspecialchars($servicio['codigo']) . "</td>";
                            echo "<td>" . htmlspecialchars($servicio['nombre']) . "</td>";
                            // echo "<td>" . htmlspecialchars($servicio['descripcion']) . "</td>";  
                            echo "<td style='text-align: center;'>$" . htmlspecialchars(number_format($servicio['precio'], 2, '.', '')) . "</td>";
                            echo "<td align='center'>";

                            if ($puedeModificar || $servicio['usuario'] == $usuario_conectado) {
                                echo "<a href='index.php?acc=vModificarServicioMedicos&id=" . htmlspecialchars($servicio['id']) . "'>
                                    <img src='./assets/images/editmini.png'>
                                </a>";
                            }

                            if ($puedeModificar || $servicio['usuario'] == $usuario_conectado) {
                                echo "<a href='index.php?acc=EliminarServicioMedico&id=" . htmlspecialchars($servicio['id']) . "' 
                                    onclick='return confirm(\"¿Estás seguro de eliminar este servicio?\");'>
                                    <img src='./assets/images/trash.png'>
                                </a>";
                            }

                            echo "</td>";
                            echo "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
            <!-- </div> -->
        </div>
    </div>
</body>

</html>