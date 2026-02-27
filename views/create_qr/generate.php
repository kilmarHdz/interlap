<?php
    require 'vendor/autoload.php';

    use Endroid\QrCode\Builder\Builder;
    use Endroid\QrCode\Encoding\Encoding;
    use Endroid\QrCode\ErrorCorrectionLevel;
    use Endroid\QrCode\RoundBlockSizeMode;
    use Endroid\QrCode\Writer\PngWriter;

    header('Content-Type: application/json');

    // Configuración de directorios
    $uploadDir = __DIR__ . '/uploads/';
    $qrDir = __DIR__ . '/qrcodes/';

    // Crear directorios si no existen
    if (!file_exists($uploadDir)) mkdir($uploadDir, 0755, true);
    if (!file_exists($qrDir)) mkdir($qrDir, 0755, true);

    try {
        // Validar datos del formulario
        $url = $_POST['url'] ?? '';
        if (empty($url)) {
            throw new Exception("Debes ingresar una URL o texto");
        }

        // Procesar fecha de expiración
        $expiry = $_POST['expiry'] ?? null;
        if ($expiry) {
            $expiryDate = new DateTime($expiry);
            $currentDate = new DateTime();
            
            if ($expiryDate < $currentDate) {
                throw new Exception("La fecha de expiración no puede ser anterior a hoy");
            }
        }

        // Procesar logo si se subió
        $logoPath = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $logoFile = $_FILES['logo'];
            $allowedTypes = ['image/jpeg', 'image/png'];
            if (!in_array($logoFile['type'], $allowedTypes)) {
                throw new Exception("Solo se permiten imágenes JPG o PNG");
            }
            $logoName = uniqid() . '.' . pathinfo($logoFile['name'], PATHINFO_EXTENSION);
            $logoPath = $uploadDir . $logoName;
            move_uploaded_file($logoFile['tmp_name'], $logoPath);
        }

        // Construir el código QR
        $qrCode = Builder::create()
            ->writer(new PngWriter())
            ->data($url)
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(ErrorCorrectionLevel::High)
            ->size(300)
            ->margin(10)
            ->roundBlockSizeMode(RoundBlockSizeMode::Margin);

        // Añadir logo si existe
        if ($logoPath) {
            $qrCode->logoPath($logoPath)
                ->logoResizeToWidth(80)
                ->logoPunchoutBackground(true);
        }

        // Generar nombre de archivo con fecha de expiración
        $qrFilename = 'qr_' . ($expiry ? 'exp_' . str_replace('-', '', $expiry) . '_' : '') . uniqid() . '.png';
        $qrPath = $qrDir . $qrFilename;
        $qrCode->build()->saveToFile($qrPath);

        echo json_encode([
            'success' => true,
            'qrFilename' => $qrFilename  // Cambiado a qrFilename para el validador
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
?>