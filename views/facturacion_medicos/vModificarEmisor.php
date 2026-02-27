<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Modificar Emisor</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script src="./assets/js/facturacion_medicos/buscarMunicipio.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar Emisor de facturas</div>
            <div align="center">
                <span style="color:brown;">INDICACIÓN: Los campos marcados con (*) son obligatorios.</span>
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vEmisorFacturacionMedicos" class="btn-primary">Regresar</a>
            </div>
            <form action="./controllers/facturacion_medicos/cModificarEmisorMedicos.php" method="POST" class="form-principal">
                <input type="hidden" name="id" value="<?php echo $id; ?>">

                <label for="nombre" class="form-label">Nombre: <span style="color:red">*</span></label>
                <?php
                if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                    if ($facturacion_permiso === true) {
                ?>
                        <input type="text" id="nombre" name="nombre" class="form-input" value="<?php echo htmlspecialchars($nombre); ?>" required readonly><br>
                    <?php
                    } else {
                    ?>
                        <input type="text" id="nombre" name="nombre" class="form-input" value="<?php echo htmlspecialchars($nombre); ?>" required><br>
                    <?php
                    }
                } else {
                    ?>
                    <input type="text" id="nombre" name="nombre" class="form-input" value="<?php echo htmlspecialchars($nombre); ?>" required readonly><br>
                <?php
                }
                ?>
                <div class="flex">
                    <div class="parte1">
                        <label for="nit" class="form-label">NIT: <span style="color:red">*</span></label>
                        <?php
                        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                            if ($facturacion_permiso === true) {
                        ?>
                                <input type="text" id="nit" name="nit" class="form-input" value="<?php echo htmlspecialchars($nit); ?>" required readonly><br>
                            <?php
                            } else {
                            ?>
                                <input type="text" id="nit" name="nit" class="form-input" value="<?php echo htmlspecialchars($nit); ?>" required><br>
                            <?php
                            }
                        } else {
                            ?>
                            <input type="text" id="nit" name="nit" class="form-input" value="<?php echo htmlspecialchars($nit); ?>" required readonly><br>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="parte1">
                        <label for="nrc" class="form-label">NRC: <span style="color:red">*</span></label>

                        <?php
                        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                            if ($facturacion_permiso === true) {
                        ?>
                                <input type="text" id="nrc" name="nrc" class="form-input" value="<?php echo htmlspecialchars($nrc); ?>" required readonly><br>
                            <?php
                            } else {
                            ?>
                                <input type="text" id="nrc" name="nrc" class="form-input" value="<?php echo htmlspecialchars($nrc); ?>" required><br>
                            <?php
                            }
                        } else {
                            ?>
                            <input type="text" id="nrc" name="nrc" class="form-input" value="<?php echo htmlspecialchars($nrc); ?>" required readonly><br>
                        <?php
                        }
                        ?>
                    </div>
                </div>

                <label for="codigo_actividad" class="form-label">Código Actividad: <span style="color:red">*</span></label>
                <input type="text" id="codigo_actividad" name="codigo_actividad" class="form-input" value="<?php echo htmlspecialchars($codigo_actividad); ?>" required><br>

                <label for="descripcion_actividad" class="form-label">Descripción Actividad: <span style="color:red">*</span></label>
                <input type="text" id="descripcion_actividad" name="descripcion_actividad" class="form-input" value="<?php echo htmlspecialchars($descripcion_actividad); ?>" required><br>

                <div class="flex">
                    <div class="parte1">
                        <label for="telefono" class="form-label">Teléfono: <span style="color:red">*</span></label>
                        <input type="text" id="telefono" name="telefono" class="form-input" value="<?php echo htmlspecialchars($telefono); ?>" required><br>
                    </div>
                    <div class="parte1">
                        <label for="correo" class="form-label">Correo: <span style="color:red">*</span></label>
                        <input type="email" id="correo" name="correo" class="form-input" value="<?php echo htmlspecialchars($correo); ?>" required><br>
                    </div>
                </div>

                <label for="nombre_comercial" class="form-label">Nombre Comercial: <span style="color:red">*</span></label>
                <input type="text" id="nombre_comercial" name="nombre_comercial" class="form-input" value="<?php echo htmlspecialchars($nombre_comercial); ?>" required><br>

                <label for="tipo_establecimiento" class="form-label">Tipo Establecimiento: <span style="color:red">*</span></label>
                <?php
                if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                    if ($facturacion_permiso === true) {
                        foreach ($tipos_establecimientos as $tipo_est) {
                            if ($tipo_est['codigo'] == $tipo_establecimiento) {
                                $nombre = $tipo_est['nombre'];
                                break;
                            }
                        }
                ?>
                        <select name="tipo_establecimiento" id="tipo_establecimiento" class="form-select" required readonly disabled>
                            <option value="<?php echo htmlspecialchars($tipo_establecimiento); ?>" selected><?php echo htmlspecialchars($nombre); ?></option>
                        </select>
                        <input type="hidden" name="tipo_establecimiento" value="<?php echo htmlspecialchars($tipo_establecimiento); ?>">
                    <?php
                    } else {
                    ?>
                        <select name="tipo_establecimiento" id="tipo_establecimiento" class="form-select" required>
                            <?php
                            foreach ($tipos_establecimientos as $tipo_est) {
                                $id = $tipo_est['id'];
                                $codigo = $tipo_est['codigo'];
                                $nombre = $tipo_est['nombre'];
                                if ($codigo == $tipo_establecimiento) {
                                    echo "<option value='$codigo' selected>$nombre</option>";
                                } else {
                                    echo "<option value='$codigo'>$nombre</option>";
                                }
                            }
                            ?>
                        </select>
                    <?php
                    }
                } else {
                    foreach ($tipos_establecimientos as $tipo_est) {
                        if ($tipo_est['codigo'] == $tipo_establecimiento) {
                            $nombre = $tipo_est['nombre'];
                            break;
                        }
                    }
                    ?>
                    <select name="tipo_establecimiento" id="tipo_establecimiento" class="form-select" required readonly disabled>
                        <option value="<?php echo htmlspecialchars($tipo_establecimiento); ?>" selected><?php echo htmlspecialchars($nombre); ?></option>
                    </select>
                    <input type="hidden" name="tipo_establecimiento" value="<?php echo htmlspecialchars($tipo_establecimiento); ?>">
                <?php
                }
                ?>
                <label for="complemento" class="form-label">Dirección: <span style="color:red">*</span></label>
                <input type="text" id="complemento" name="complemento" class="form-input" value="<?php echo htmlspecialchars($complemento); ?>" required><br>

                <label for="departamento" class="form-label">Departamento: <span style="color:red">*</span></label>
                <select name="departamento" id="departamento" class="form-select" onchange="buscarMunicipios(this.value);" required>
                    <?php
                    foreach ($departamentos as $departamentos2) {
                        $codigo = $departamentos2['codigo'];
                        $nombre = $departamentos2['nombre'];
                        if ($codigo == $departamento) {
                            echo "<option value='$codigo' selected>$nombre</option>";
                        } else {
                            echo "<option value='$codigo'>$nombre</option>";
                        }
                    }
                    ?>
                </select>

                <label for="municipio" class="form-label">Municipio: <span style="color:red">*</span></label>
                <select name="municipio" id="municipio" class="form-select" required>
                    <?php
                    foreach ($municipios as $municipios2) {
                        $codigo = $municipios2['codigo'];
                        $nombre = $municipios2['nombre'];
                        if ($codigo == $municipio) {
                            echo "<option value='$codigo' selected>$nombre</option>";
                        } else {
                            echo "<option value='$codigo'>$nombre</option>";
                        }
                    }
                    ?>
                </select>

                <div id="municipios"></div>

                <div class="flex">
                    <div class="parte1">
                        <label for="codigoestablecimientomh" class="form-label">Código establecimiento MH</label>
                        <?php
                        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                            if ($facturacion_permiso === true) {
                        ?>
                                <input type="text" id="codigoestablecimientomh" name="codigoestablecimientomh" value="<?php echo htmlspecialchars($codigo_est_mh); ?>" class="form-input" readonly>
                            <?php
                            } else {
                            ?>
                                <input type="text" id="codigoestablecimientomh" name="codigoestablecimientomh" value="<?php echo htmlspecialchars($codigo_est_mh); ?>" class="form-input">
                            <?php
                            }
                        } else {
                            ?>
                            <input type="text" id="codigoestablecimientomh" name="codigoestablecimientomh" value="<?php echo htmlspecialchars($codigo_est_mh); ?>" class="form-input" readonly>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="parte1">
                        <label for="codigoestablecimiento" class="form-label">Código establecimiento</label>
                        <?php
                        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                            if ($facturacion_permiso === true) {
                        ?>
                                <input type="text" id="codigoestablecimiento" name="codigoestablecimiento" value="<?php echo htmlspecialchars($codigo_est); ?>" class="form-input" readonly>
                            <?php
                            } else {
                            ?>
                                <input type="text" id="codigoestablecimiento" name="codigoestablecimiento" value="<?php echo htmlspecialchars($codigo_est); ?>" class="form-input">
                            <?php
                            }
                        } else {
                            ?>
                            <input type="text" id="codigoestablecimiento" name="codigoestablecimiento" value="<?php echo htmlspecialchars($codigo_est); ?>" class="form-input" readonly>

                        <?php
                        }
                        ?>
                    </div>
                </div>

                <div class="flex">
                    <div class="parte1">
                        <label for="codigopuntodeventamh" class="form-label">Código punto de venta MH</label>
                        <?php
                        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                            if ($facturacion_permiso === true) {
                        ?>
                                <input type="text" id="codigopuntodeventamh" name="codigopuntodeventamh" value="<?php echo htmlspecialchars($codigo_punto_venta_mh); ?>" class="form-input" readonly>
                            <?php
                            } else {
                            ?>
                                <input type="text" id="codigopuntodeventamh" name="codigopuntodeventamh" value="<?php echo htmlspecialchars($codigo_punto_venta_mh); ?>" class="form-input">
                            <?php
                            }
                        } else {
                            ?>
                            <input type="text" id="codigopuntodeventamh" name="codigopuntodeventamh" value="<?php echo htmlspecialchars($codigo_punto_venta_mh); ?>" class="form-input" readonly>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="parte1">
                        <label for="codigopuntodeventa" class="form-label">Código punto de venta</label>
                        <?php
                        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                            if ($facturacion_permiso === true) {
                        ?>
                                <input type="text" id="codigopuntodeventa" name="codigopuntodeventa" value="<?php echo htmlspecialchars($codigo_punto_venta); ?>" class="form-input" readonly>
                            <?php
                            } else {
                            ?>
                                <input type="text" id="codigopuntodeventa" name="codigopuntodeventa" value="<?php echo htmlspecialchars($codigo_punto_venta); ?>" class="form-input">
                            <?php
                            }
                        } else {
                            ?>
                            <input type="text" id="codigopuntodeventa" name="codigopuntodeventa" value="<?php echo htmlspecialchars($codigo_punto_venta); ?>" class="form-input" readonly>
                        <?php
                        }
                        ?>
                    </div>
                </div>
                <?php
                if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                    if (!$facturacion_permiso) {
                ?>
                        <label for="ambiente" class="form-label">Ambiente: <span style="color:red">*</span></label>
                        <select name="ambiente" id="ambiente" class="form-select">
                            <option value="0" <?php if ($ambiente == 0) echo 'selected'; ?>>Pruebas</option>
                            <option value="1" <?php if ($ambiente == 1) echo 'selected'; ?>>Producción</option>
                        </select>
                <?php
                    }
                }
                ?>
                <br>
                <input type="submit" value="Guardar Cambios" class="submit-button">
            </form>
        </div>
    </div>
</body>

</html>