<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Producto</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title"><span>Agregar Producto</span></div>
            <div class="action-buttons" align='center'>
                <a href="index.php?acc=vProductosFacturacionMedicos" class="btn-primary">Regresar</a>
            </div>
            <form action="./controllers/facturacion_medicos/cAgregarProducto.php" method="post" class="form-principal">
                <label for="codigo" class="form-label">Código</label>
                <input type="text" id="codigo" name="codigo" class="form-input" required>
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" id="nombre" name="nombre" class="form-input" required>
                <label for="proveedor" class="form-label">Proveedor</label>
                <input type="text" id="proveedor" name="proveedor" class="form-input" required>
                <div class="flex">
                    <div class="parte1">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" class="form-input" required>
                    </div>
                    <div class="parte1">
                        <label for="stockminimo" class="form-label">Stock Mínimo</label>
                        <input type="number" id="stockminimo" name="stockminimo" class="form-input" required>
                    </div>
                </div>
                <div class="flex">
                    <div class="parte1">
                        <label for="costo" class="form-label">Costo</label>
                        <input type="number" id="costo" name="costo" class="form-input" required min="0" step="0.01">
                    </div>
                    <div class="parte1">
                        <label for="ventaconiva" class="form-label">Venta con IVA</label>
                        <input type="number" id="ventaconiva" name="ventaconiva" class="form-input" required min="0" step="0.01">
                    </div>
                </div>
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea id="descripcion" name="descripcion" class="form-input" rows="4" required></textarea>
                <!-- <label for="activo" class="form-label">Activo</label> f-->
                <br>
                <button type="submit" class="submit-button">Agregar Producto</button>
            </form>
        </div>
    </div>
</body>

</html>