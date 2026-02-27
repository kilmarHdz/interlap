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
    <title>INTERLAP | Listado de Medicamentos Incluidos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/solinew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title"><span>Lista de Medicamentos e Insumos Incluidos en la Cotización</span></div>
                <label class="form-label label2">Los siguientes medicamentos e insumos no requieren detallarse en la solicitud de cotización, el costo de ellos ya ha sido considerado dentro del presupuesto general de gastos hospitalarios, sin embargo se aclara que debe ser en las cantidades habituales, y según el tipo de cirugía, cantidades extra podrían generar cargos adicionales a los previstos.</label>
            </div>
            <div class="contenedorprincipal">
                <div class="contenedores contenedores2">
                    <table class="crud">

                        <tr>

                            <th class="pequeno">MEDICAMENTOS INCLUIDOS (DOSIS HABITUALES)</th>

                        </tr>

                        <tr>

                            <th class="blanco">Metoclopramida PL 5mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Furosemida PL 10 mg/2ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Prednisona 50mg</th>

                        </tr>

                        <tr>

                            <th class="blanco">Epinefrina 1mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Epinefrina 1mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Neostigmina PL 0.5mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Cefazolina 1g (cefazolin)</th>

                        </tr>

                        <tr>

                            <th class="blanco">Sulfato de Magnesio PL 50%</th>

                        </tr>

                        <tr>

                            <th class="blanco">Tramadol 100 mg/2ml (clorhidrato)</th>

                        </tr>

                        <tr>

                            <th class="blanco">Naloxone PL 0.4mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Fentanil 0.1mg/2ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Ranitidina 50 mg/2ml Biosano</th>

                        </tr>

                        <tr>

                            <th class="blanco">Hioscina 20mg/1ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Dramanyl 25mg/ml (dimenhidrinato)</th>

                        </tr>

                        <tr>

                            <th class="blanco">Aminofilina PL 25 mg/ml (10 ml)</th>

                        </tr>

                        <tr>

                            <th class="blanco">Pasmolit 2ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Dislep 25 mg/2 ml (levosulpiride)</th>

                        </tr>

                        <tr>

                            <th class="blanco">Gluconato de Calcio 10%</th>

                        </tr>

                        <tr>

                            <th class="blanco">Atropina Sulfato 0.5mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Orfenaflex 30mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Rilaten 20mg/2ml (Rociverina)</th>

                        </tr>

                        <tr>

                            <th class="blanco">Sulfato de magnesio 50% (5mg/10ml)</th>

                        </tr>

                        <tr>

                            <th class="blanco">DICLOSIL AMP. X 3 ML</th>

                        </tr>

                        <tr>

                            <th class="blanco">Buvacaina 50mg/10ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Clorfeniramina PL 10 mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Fenaler 10mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Morfina Sulfato PL 10 mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Sertal compuesto 100 mg/2ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Efedrina Sulfato PL 50mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Haloperidol PL 5mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Petidina 100mg/2ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Ketorolaco Genérico 30mg/ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Midazolam PL 5mg/ml (HCI /3ml)</th>

                        </tr>

                        <tr>

                            <th class="blanco">dexametasona 8mg/2ml</th>

                        </tr>

                    </table>
                </div>
                <br>
                <div class="contenedores contenedores2">
                    <table class="crud">

                        <tr>

                            <th class="pequeno">INSUMOS INCLUIDOS ACORDE AL TIPO DE CIRUGIA, DURACIÓN, ESTADÍA, Y ANESTESIA SOLICITADA</th>

                        </tr>

                        <tr>

                            <th class="blanco">Lancetas</th>

                        </tr>

                        <tr>

                            <th class="blanco">Hisopos</th>

                        </tr>

                        <tr>

                            <th class="blanco">Baja lenguas</th>

                        </tr>

                        <tr>

                            <th class="blanco">Agujas Hipoderrmicas</th>

                        </tr>

                        <tr>

                            <th class="blanco">Mascarilla descartable</th>

                        </tr>

                        <tr>

                            <th class="blanco">Micropore diferentes medidas</th>

                        </tr>

                        <tr>

                            <th class="blanco">Esparadrapo diferentes medidas</th>

                        </tr>

                        <tr>

                            <th class="blanco">Guantes para examen</th>

                        </tr>

                        <tr>

                            <th class="blanco">Shampoo bolsa pequeña</th>

                        </tr>

                        <tr>

                            <th class="blanco">Sello de Heparina</th>

                        </tr>

                        <tr>

                            <th class="blanco">Brazalete de identificación</th>

                        </tr>

                        <tr>

                            <th class="blanco">Gasa esteril de fabrica unidad</th>

                        </tr>

                        <tr>

                            <th class="blanco">Gorro para enfermeria</th>

                        </tr>

                        <tr>

                            <th class="blanco">Jeringas</th>

                        </tr>

                        <tr>

                            <th class="blanco">Hojas de bisturi</th>

                        </tr>

                        <tr>

                            <th class="blanco">Gorro para Cirujano</th>

                        </tr>

                        <tr>

                            <th class="blanco">Jabon de baño</th>

                        </tr>

                        <tr>

                            <th class="blanco">Frasco general de orina</th>

                        </tr>

                        <tr>

                            <th class="blanco">Alcohol Etilico 90</th>

                        </tr>

                        <tr>

                            <th class="blanco">Agua Destilada</th>

                        </tr>

                        <tr>

                            <th class="blanco">Algodon Absorbente</th>

                        </tr>

                        <tr>

                            <th class="blanco">Azul de Metileno Tintura</th>

                        </tr>

                        <tr>

                            <th class="blanco">iocide solucion</th>

                        </tr>

                        <tr>

                            <th class="blanco">Gasa de Algodon Absorbente</th>

                        </tr>

                        <tr>

                            <th class="blanco">Jabon Yodado</th>

                        </tr>

                        <tr>

                            <th class="blanco">Agua bidestilada 10 ml</th>

                        </tr>

                        <tr>

                            <th class="blanco">Algodón con alcohol</th>

                        </tr>

                        <tr>

                            <th class="blanco">Electrodo Monitor Cardiaco</th>

                        </tr>

                        <tr>

                            <th class="blanco">Zapateras Descartable</th>

                        </tr>

                        <tr>

                            <th class="blanco">Rasuradora desechable</th>

                        </tr>

                        <tr>

                            <th class="blanco">Frasco de heces</th>

                        </tr>

                        <tr>

                            <th class="blanco">Sondas de Aspirar</th>

                        </tr>

                        <tr>

                            <th class="blanco">SSN 100cc</th>

                        </tr>

                        <tr>

                            <th class="blanco">Papel higienico p/paciente</th>

                        </tr>

                        <tr>

                            <th class="blanco">Estoquinete por metro</th>

                        </tr>

                        <tr>

                            <th class="blanco">Guantes esteriles</th>

                        </tr>

                        <tr>

                            <th class="blanco">Descartable de Suero corriente</th>

                        </tr>

                        <tr>

                            <th class="blanco">Sonda Nasogastrica</th>

                        </tr>

                        <tr>

                            <th class="blanco">Suero SSN 500cc</th>

                        </tr>

                        <tr>

                            <th class="blanco">Suero Hartman 500cc</th>

                        </tr>

                        <tr>

                            <th class="blanco">Cateteres para venoclisis</th>

                        </tr>

                        <tr>

                            <th class="blanco">SSN 250cc</th>

                        </tr>

                        <tr>

                            <th class="blanco">Mascarilla N95 descartable</th>

                        </tr>

                        <tr>

                            <th class="blanco">Pamper adulto tallas</th>

                        </tr>

                        <tr>

                            <th class="blanco">Kit de Cepillado Dental</th>

                        </tr>

                        <tr>

                            <th class="blanco">Suero Dw 5% 500 DELMED</th>

                        </tr>

                        <tr>

                            <th class="blanco">SSN 1000cc</th>

                        </tr>

                        <tr>

                            <th class="blanco">Descartable para Suero Doble Lumen</th>

                        </tr>

                        <tr>

                            <th class="blanco">Bigotera de adulto</th>

                        </tr>

                        <tr>

                            <th class="blanco">Suero Hartman 1000cc</th>

                        </tr>

                        <tr>

                            <th class="blanco">Extension perfusora</th>

                        </tr>

                        <tr>

                            <th class="blanco">Jeringa perfusora</th>

                        </tr>

                        <tr>

                            <th class="blanco">Tira reactiva de glucometro</th>

                        </tr>

                        <tr>

                            <th class="blanco">Suero mixto 1000cc</th>

                        </tr>

                        <tr>

                            <th class="blanco">Jalea Lubricante KY</th>

                        </tr>

                        <tr>

                            <th class="blanco">Suturas básicas según procedimiento</th>

                        </tr>

                        <tr>

                            <th class="blanco">Cepillos con Clorhexidina</th>

                        </tr>

                        <tr>

                            <th class="blanco">Agua Oxigenada</th>

                        </tr>

                        <tr>

                            <th class="blanco">Vendas de Gasa</th>

                        </tr>

                        <tr>

                            <th class="blanco">Suero Dw 5% 1000cc</th>

                        </tr>

                        <tr>

                            <th class="blanco">Tubo Endotraqueal</th>

                        </tr>

                        <tr>

                            <th class="blanco">Cinta Umbilical</th>

                        </tr>

                        <tr>

                            <th class="blanco">Formalina</th>

                        </tr>

                        <tr>

                            <th class="blanco">Punta de cauterio</th>

                        </tr>

                        <tr>

                            <th class="blanco">Trajes de tela para cirujanos</th>

                        </tr>

                        <tr>

                            <th class="blanco">ALCOHOL GEL</th>

                        </tr>

                        <tr>

                            <th class="blanco">Tigon de succión</th>

                        </tr>

                        <tr>

                            <th class="blanco">Aguja de Puncion Lumbar</th>

                        </tr>

                        <tr>

                            <th class="blanco">Compresas de Algodón esteril</th>

                        </tr>

                        <tr>

                            <th class="blanco">Clorhexidina 4%</th>

                        </tr>

                        <tr>

                            <th class="blanco">Placa de cauterio</th>

                        </tr>

                        <tr>

                            <th class="blanco">Tubo de filtro insuflador</th>

                        </tr>

                        <tr>

                            <th class="blanco">Set anestesia</th>

                        </tr>

                        <tr>

                            <th class="blanco">Perifix 401 18Gx3 1/4 set anestesia epidural</th>

                        </tr>

                        <tr>

                            <th class="blanco">Aguja de veres</th>

                        </tr>

                        <tr>

                            <th class="blanco">Paquete Basico de tela</th>

                        </tr>

                    </table>
                </div>
                <br>
                <div class="contenidoabajo">
                    <label class="form-label label2">Los equipos médicos y servicios incluidos son acorde a los utilizados en la mayoría de cirugías de ese tipo,

                        el uso de equipos e instrumental no detallado en la solicitud puede generar costos adicionales. Exámenes de

                        laboratorio, y transfusiones de hemoderivados no se incluyen en las cotizaciones a menos que sean detallados.</label>
                    <label class="form-label label2">Si tiene dudas sobre cualquier otro insumo o medicamento no detallado en esta lista, puede comunicarse

                        <br />con la oficina de atención al médico, será un gusto atenderle.</label>
                </div>
            </div>
        </div>
    </div>
</body>

</html>