<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Subir imagen de paciente</title>
    <link rel="stylesheet" href="../../assets/css/pacientes/img.css">
</head>

<body>
    <div class="upload-container">
        <?php
        $pid = $_GET['pid'];
        $ordenid = $_GET['ordenid'];
        ?>
        <form action="../../controllers/gabinete/cImagen.php" method="post" enctype="multipart/form-data" class="upload-form">
            <div class="file-input-container" id="dropZone">
                <input type="file" name="imagen" id="imagen" accept="image/*" required class="file-input">
                <div class="upload-placeholder">
                    <div class="upload-icon">📸</div>
                    <div class="upload-text">
                        Arrastra una imagen aquí o<br>
                        haz clic para seleccionar
                    </div>
                </div>
            </div>

            <div class="preview-container" id="previewContainer">
                <img src="" alt="Preview" class="preview-image" id="previewImage">
                <button type="button" class="remove-preview" id="removePreview">×</button>
            </div>

            <input type="hidden" name="pid" value="<?php echo $pid ?>">
            <input type="hidden" name="ordenid" id="ordenid" value="<?php echo $ordenid ?>">
            <button type="submit" class="submit-button" id="submitButton" disabled>
                Subir imagen
            </button>
        </form>
    </div>
    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('imagen');
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        const removePreview = document.getElementById('removePreview');
        const submitButton = document.getElementById('submitButton');

        // Prevenir comportamiento por defecto del drag & drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        // Efectos visuales durante el drag
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropZone.classList.add('dragover');
        }

        function unhighlight(e) {
            dropZone.classList.remove('dragover');
        }

        // Manejar el drop
        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }

        // Manejar selección de archivo
        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });

        function handleFiles(files) {
            if (files.length > 0) {
                const file = files[0];
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        dropZone.style.display = 'none';
                        previewContainer.style.display = 'block';
                        submitButton.disabled = false;
                    }

                    reader.readAsDataURL(file);
                }
            }
        }

        // Remover preview
        removePreview.addEventListener('click', function() {
            fileInput.value = '';
            previewContainer.style.display = 'none';
            dropZone.style.display = 'flex';
            submitButton.disabled = true;
        });
    </script>
</body>

</html>