<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Formulario Agregar Publicidad</title>
    <link rel="stylesheet" href="./assets/css/publicidad/formnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Agregar Publicidad</div><br />
            <div class="action-buttons">
                <form class="inline-form">
                    <a href='index.php?acc=vGestionPublicidad' class="submit-btn">Regresar</a>
                </form>
            </div><br />
            <form action="./controllers/publicidad/subirPublicidad.php" method="post" enctype="multipart/form-data" class="upload-form">
                <div class="form-container">

                    <div class="file-upload-wrapper">
                        <input type="file" name="imagen" id="imagen" accept="image/*" required class="file-input" onchange="previewImage(event)" />
                        <label for="imagen" class="file-label">
                            <span class="file-icon">📤</span>
                            <span class="file-text">Seleccionar imagen</span>
                        </label>
                    </div>
                    <div id="preview-container" class="preview-container">
                        <img id="preview-image" src="" alt="Vista previa" class="preview-image" style="display:none;">
                    </div>
                    <small class="file-hint">Tamaño recomendado: 800x400 píxeles</small>
                    <button type="submit" class="submit-btn">Subir imagen</button>
                </div>
            </form>
        </div>
    </div>


    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('preview-image');
            const previewContainer = document.getElementById('preview-container');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }
    </script>


</body>

</html>