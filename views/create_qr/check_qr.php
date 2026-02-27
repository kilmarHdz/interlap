<?php
    $qrFile = $_GET['qr'] ?? '';
    $qrDir = __DIR__ . '/qrcodes/';
    $qrPath = $qrDir . basename($qrFile);

    // Verificar existencia del archivo
    if (!file_exists($qrPath)) {
        http_response_code(404);
        header('Content-Type: text/plain');
        die("Código QR no encontrado");
    }

    // Extraer fecha de expiración del nombre del archivo
    if (preg_match('/exp_(\d{4})(\d{2})(\d{2})_/', $qrFile, $matches)) {
        $expiryDate = new DateTime("{$matches[1]}-{$matches[2]}-{$matches[3]}");
        $currentDate = new DateTime();
        
        if ($currentDate > $expiryDate) {
            http_response_code(410); // Gone
            header('Content-Type: text/plain');
            die("Este código QR expiró el {$matches[1]}-{$matches[2]}-{$matches[3]}");
        }
    }

    // Servir la imagen
    header('Content-Type: image/png');
    readfile($qrPath);
?>