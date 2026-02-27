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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div align="center">
                    <div class="form-title">Generador de código QR</div>
                    <div align="center">
                        <div class="action-buttons">
                            <a href="index.php?acc=vGestionPublicidad" class="btn-primary">VOLVER</a>
                        </div>
                    </div><br /><br />
        
                    <form id="qrForm" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="url">URL o Texto:</label>
                            <input type="text" id="url" name="url" required placeholder="https://ejemplo.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="expiry">Fecha de expiración (opcional):</label>
                            <input type="date" id="expiry" name="expiry">
                        </div>
                        
                        <div class="form-group">
                            <label for="logo">Logo (opcional, máximo 100x100px):</label>
                            <input type="file" id="logo" name="logo" accept="image/png, image/jpeg">
                        </div><br />
                        
                        <button type="submit" class="btn-primary">Generar QR</button>
                    </form>
                    
                    <div id="qrResult" class="qr-preview" style="display: none;">
                        <h2>Vista previa del QR</h2>
                        <img id="qrImage" src="" alt="Código QR"><br />
                        <a id="downloadLink" href="" download="codigo_qr.png" class="btn-primary">Descargar QR</a>
                    </div>
                </div><br /><br />
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#qrForm').on('submit', function(e) {
                e.preventDefault();
                
                var formData = new FormData(this);
                
                $.ajax({
                    url: 'views/create_qr/generate.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            // Usamos el validador para mostrar el QR
                            $('#qrImage').attr('src', 'views/create_qr/check_qr.php?qr=' + encodeURIComponent(response.qrFilename));
                            // Descarga directa del archivo original
                            $('#downloadLink').attr('href', 'views/create_qr/qrcodes/' + response.qrFilename);
                            $('#qrResult').show();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error en la solicitud: ' + error);
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
</body>
</html>