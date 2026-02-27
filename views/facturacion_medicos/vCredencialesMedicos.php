<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Credenciales de API</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">
                Credenciales de API para Médicos
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vAddCredencialesMedicos" class="btn-primary">Agregar Credenciales</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Médico</th>
                        <th>Usuario</th>
                        <!-- <th>Contraseña</th> -->
                        <?php
                        if ($acceso === true) {
                            echo "<th>Acciones</th>";
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($credenciales): ?>
                        <?php foreach ($credenciales as $credencial):
                            $login_medico = $credencial['medico'];
                            $nombre_medico = $obj->seleccionarNombreMedico($conx, $login_medico);
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($credencial['id']); ?></td>
                                <td><?php echo htmlspecialchars($nombre_medico); ?></td>
                                <td><?php echo htmlspecialchars($credencial['usuario']); ?></td>
                                <!-- <td><?php echo htmlspecialchars($credencial['pwd']); ?></td> -->
                                <?php if ($acceso === true) { ?>
                                    <td align='center'>
                                        <a href="index.php?acc=vModificarCredenciales&id=<?php echo htmlspecialchars($credencial['id']); ?>"><img src="./assets/images/editmini.png" alt="Modificar"></a>
                                        <a href="index.php?acc=EliminarCredenciales&id=<?php echo htmlspecialchars($credencial['id']); ?>"><img src="./assets/images/trash.png" alt="Eliminar"></a>
                                    </td>
                                <?php } ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" align='center'>No se encontraron credenciales</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>