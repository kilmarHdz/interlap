<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Gestionar Publicidad</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/publicidad/vPublicidadnew.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/medicos/medicosnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">Creación de códigos QR</div>
                <div align="center">
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddCreateQR" class="btn-primary">GENERADOR DE QR</a>
                    </div>
                </div><br /><br />
                <div class="form-title">Gestionar Publicidad en Sistema</div>
                <div class="action-buttons">
                    <form class="inline-form">
                        <a href='index.php?acc=vFormPublicidad' class="btn-edit">Agregar Imgs Publicidad</a>
                    </form>
                </div><br />
                <table class="crud">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Activo</th>
                            <th>Accion</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        foreach ($imagen as $imagenes2) {
                            $ruta = $imagenes2['ruta_imagen'];
                            $activo = $imagenes2['activo'];
                            $id = $imagenes2['id'];
                            echo <<<tabla
                            <tr>
                                <td>
                                    <img src="$ruta" alt="Slide 1" width='200px' onclick="window.open('$ruta', '_blank')" style='cursor:pointer;'>
                                </td>
                                <td>
                                    $activo
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <form class="inline-form">
                                            <a href='index.php?acc=vFormModActivoPublicidad&id=$id' class="btn-edit">
                                                <i class="fas fa-edit"></i>
                                                Modificar
                                            </a>
                                            <a href='index.php?acc=vEliminarActivoPublicidad&id=$id' class="btn-delete">
                                                <i class="fas fa-trash"></i>
                                                Eliminar
                                            </a>
                                        </form>
                                    </div>

                                </td>
                            </tr>
                            tabla;
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>