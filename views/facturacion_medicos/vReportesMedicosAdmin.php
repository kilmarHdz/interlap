<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Reporte de facturacion medicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <script type="text/javascript">
        //--//
        hs.graphicsDir = 'assets/highslide/graphics/';
        hs.outlineType = 'rounded-white';
        hs.wrapperClassName = 'no-footer';
        hs.allowSizeReduction = false;
        hs.showCredits = false;
        hs.preserveContent = true;
        hs.align = 'center';
        hs.dimmingOpacity = 0.75;

        hs.lang = {
            closeText: 'CERRAR',
            loadingText: 'Cargando...'
        };

        hs.Expander.prototype.onAfterClose = function() {
            if (this.a && this.a.getAttribute('data-reload-on-close') === 'true') {
                location.reload();
            }
        };
    </script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Reporte de facturación médicos</div>
            <br>
            <div align="center">
                <b>Libro de ventas contribuyentes</b><br>
                <div style="display: flex; gap:40px; justify-content: center;">
                    <div style="display: flex; flex-direction: column; align-items: center;">
                        <a href="./views/facturacion_medicos/vLibroContProcesadas.php"
                            onclick="return hs.htmlExpand(this, { objectType: 'iframe', width: 1300, height: 700, align: 'center' } )">
                            <img src="./assets/images/buscarr.png" alt="buscar" width="50px">
                        </a>
                        <b>Procesadas</b>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: center;">
                        <a href="./views/facturacion_medicos/vLibroContInvalidadas.php"
                            onclick="return hs.htmlExpand(this, { objectType: 'iframe', width: 1300, height: 700, align: 'center' } )">
                            <img src="./assets/images/buscarr.png" alt="buscar" width="50px">
                        </a>
                        <b>Invalidadas</b>
                    </div>
                </div>
                <br><br><br>
                <b>Libro de ventas a consumidores</b><br>
                <div style="display: flex; gap:40px; justify-content: center;">
                    <div style="display: flex; flex-direction: column; align-items: center;">
                        <a href="./views/facturacion_medicos/vLibroConsProcesadas.php"
                            onclick="return hs.htmlExpand(this, { objectType: 'iframe', width: 1300, height: 700, align: 'center' } )">
                            <img src="./assets/images/buscarr.png" alt="buscar" width="50px">
                        </a>
                        <b>Procesadas</b>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: center;">
                        <a href="./views/facturacion_medicos/vLibroConsInvalidadas.php"
                            onclick="return hs.htmlExpand(this, { objectType: 'iframe', width: 1300, height: 700, align: 'center' } )">
                            <img src="./assets/images/buscarr.png" alt="buscar" width="50px">
                        </a>
                        <b>Invalidadas</b>
                    </div>
                </div>
                <b style="color:brown;">Descargar JSON y PDF</b><br>
                <div style="display: flex; gap:40px; justify-content: center;">
                    <div style="display: flex; flex-direction: column; align-items: center;">
                        <a href="./views/facturacion_medicos/vDescargarJSONPDF.php"
                            onclick="return hs.htmlExpand(this, { objectType: 'iframe', width: 1300, height: 700, align: 'center' } )">
                            <img src="./assets/images/buscarr.png" alt="buscar" width="50px">
                        </a>
                        <b>JSON</b>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: center;">
                        <a href="./views/facturacion_medicos/vDescargarJSONPDF2.php"
                            onclick="return hs.htmlExpand(this, { objectType: 'iframe', width: 1300, height: 700, align: 'center' } )">
                            <img src="./assets/images/buscarr.png" alt="buscar" width="50px">
                        </a>
                        <b>PDF</b>
                    </div>
                </div>
            </div>
            <div id="resultados"></div>
        </div>
    </div>
</body>

</html>