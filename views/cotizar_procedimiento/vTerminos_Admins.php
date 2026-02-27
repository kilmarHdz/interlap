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
    <title>INTERLAP | Cotización de Procedimiento/Cirugía</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/condiciones.js"></script>
    <link rel="stylesheet" href="assets/css/cotizar_procedimiento/new_noadmins.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Cotización de Procedimiento/Cirugía</span>
                </div>
                <div class="form-label" align='center'>
                    <span>Gracias por Utilizar nuestra plataforma de cotización automática de cirugías INTERLAP, por favor seleccione una de las siguientes opciones.</span>
                </div>
            </div>
            <div class="contenidoabajo">
                <div class="contenido">
                    <input type="radio" name="opcion1" id="opcion1" value='Cotizacion Habitual de Cirugia'> <label>COTIZACIÓN HABITUAL DE CIRUGÍA</label>
                    <label for="" class="form-label">
                        <p>Pedir cotización de cualquier tipo de cirugía, ingresando tiempo de cirugía, días <br />de estancia hospitalaria, tipo de servicios preferido (económico, estándar, VIP) <br />y algunos datos médicos relevantes.</p>
                    </label>
                </div>

                <div class="contenido">
                    <input type="radio" name="opcion1" id="opcion1" value='Paquetes de Cirugia Preestablecidos'> <label>PAQUETES DE CIRUGÍA PREESTABLECIDOS</label>

                    <label class="form-label">
                        <p>Mostrar paquetes económicos de cirugías ya aranceladas, mostrando el detalle <br />de que se incluye en cada cirugía.</p>
                    </label>
                </div>

                <div class="textbajo">
                    <input type="checkbox" name="condiciones" id="condiciones" value='Condiciones' checked> <label>Aceptó Condiciones.</label><br />

                    <label class="form-label">
                        <p>Los costos brindados por nuestro sistema son precios de referencia aproximados, puede haber reducción o incremento. El <br />costo total a cancelar solo se establece después de haber brindado los servicios hospitalarios. Estos costos no incluyen <br />honorarios médicos, gastos por procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios, <br />costos de medicamentos o insumos especiales a menos que sean detallados en la solicitud. Gracias por su comprensión.</p>
                    </label>
                </div>
                <div class="action-buttons">
                    <input type="button" class="btn-primary" name="btnCotizar" id="btnCotizar" value="Aceptar" onclick="filtro_condiciones();">
                </div>
                <span id="cotizardiv" align="center"></span>
            </div>
        </div>
    </div>
</body>

</html>