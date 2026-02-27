<?php
$id = $_GET['id'];
$monto_factura = $_GET['montoRecibido'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Descontar Notas de Credito</title>
    <script src="../../assets/js/facturacion_medicos/dte_notacredito.js"></script>
    <link rel="stylesheet" href="../../assets/css/general.css">
    <script>
        function descargarJSON() {
            const monto = parseFloat(document.getElementById('monto1').value);
            const monto_factura = parseFloat(document.getElementById('montofactura').value);
            if (isNaN(monto) || monto <= 0) {
                alert('Por favor, ingrese un monto válido mayor que cero.');
                return;
            }
            if (monto > monto_factura) {
                alert('El monto de la nota de crédito no puede ser mayor al monto de la factura.');
                return;
            }
            const id = <?php echo json_encode($id); ?>;
            const url = `../../controllers/facturacion_medicos/cNotasCredito.php?id=${id}&download=true&monto=${monto}`;
            window.location.href = url;

        }
    </script>
</head>

<body>
    <div class='recuadrogris' align='center'>
        <h1>Nota de Credito Factura <?php echo "ID: $id"; ?></h1>
        <p>INDICACIÓN: Para modificar campos de la nota de credito para casos especificos, por favor de clic en Personalizar.</p>
        <!-- <button type="button" onclick="descargarJSON()">Descargar JSON</button><br /><br /> -->
        <form>
            <input type="hidden" name="montofactura" id="montofactura" value="<?php echo $monto_factura; ?>" />
            <input type="hidden" id="id" name="id" value="<?php echo $id; ?>" />
            <label for="monto1">Monto</label>
            <input type="number" name="monto1" id="monto1" placeholder="Monto en USD">
        </form>
        <table>
            <tr>
                <td>
                    <input type='button' name='dosendfact' id='dosendfact' value='Procesar nota de crédito' class='botonazul' onclick='enviarJSON();'>
                </td>
                <td>
                    <!-- <input type='button' name='domoddte' id='domoddte' value='Personalizar Nota de crédito' class='botonazul'> -->
                </td>
            </tr>
        </table><br />
        <div id="divmessageerror"></div><br />
    </div>
</body>

</html>