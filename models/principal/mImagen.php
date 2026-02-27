<?php
class imagen
{
    private $conx;
    private $rutaFisica = '../../uploads/publicidad/';
    private $rutaBD = './uploads/publicidad/';
    private $anchoDeseado = 800;  // Ancho deseado para todas las imágenes
    private $altoDeseado = 400;   // Alto deseado para todas las imágenes
    private $activo = 's';
    public function __construct($conx = null)
    {
        $this->conx = $conx;
    }

    private function redimensionarImagen($rutaOriginal, $rutaDestino)
    {
        // Obtener información de la imagen original
        list($anchoOriginal, $altoOriginal, $tipo) = getimagesize($rutaOriginal);

        // Crear imagen desde el original
        switch ($tipo) {
            case IMAGETYPE_JPEG:
                $imagenOriginal = imagecreatefromjpeg($rutaOriginal);
                break;
            case IMAGETYPE_PNG:
                $imagenOriginal = imagecreatefrompng($rutaOriginal);
                break;
            case IMAGETYPE_GIF:
                $imagenOriginal = imagecreatefromgif($rutaOriginal);
                break;
            default:
                return false;
        }

        // Crear el lienzo para la nueva imagen
        $imagenNueva = imagecreatetruecolor($this->anchoDeseado, $this->altoDeseado);

        // Mantener transparencia para PNG
        if ($tipo == IMAGETYPE_PNG) {
            imagealphablending($imagenNueva, false);
            imagesavealpha($imagenNueva, true);
        }

        // Redimensionar
        imagecopyresampled(
            $imagenNueva,
            $imagenOriginal,
            0,
            0,
            0,
            0,
            $this->anchoDeseado,
            $this->altoDeseado,
            $anchoOriginal,
            $altoOriginal
        );

        // Guardar la imagen
        switch ($tipo) {
            case IMAGETYPE_JPEG:
                imagejpeg($imagenNueva, $rutaDestino, 90);
                break;
            case IMAGETYPE_PNG:
                imagepng($imagenNueva, $rutaDestino);
                break;
            case IMAGETYPE_GIF:
                imagegif($imagenNueva, $rutaDestino);
                break;
        }

        // Liberar memoria
        imagedestroy($imagenOriginal);
        imagedestroy($imagenNueva);

        return true;
    }

    public function subirImagen($imagen)
    {
        $nombreArchivo = basename($imagen['name']);
        $rutaFisicaCompleta = $this->rutaFisica . $nombreArchivo;
        $rutaBDCompleta = $this->rutaBD . $nombreArchivo;
        $activo = $this->activo;
        // Validar si el archivo es una imagen
        $tipoArchivo = mime_content_type($imagen['tmp_name']);
        if (!in_array($tipoArchivo, ['image/jpeg', 'image/png', 'image/gif'])) {
            return ['success' => false, 'error' => 'Formato de imagen no válido.'];
        }

        // Primero subimos la imagen original temporalmente
        if (move_uploaded_file($imagen['tmp_name'], $rutaFisicaCompleta)) {
            // Redimensionamos la imagen
            if ($this->redimensionarImagen($rutaFisicaCompleta, $rutaFisicaCompleta)) {
                // Guardar en la BD la ruta relativa
                $sql = "INSERT INTO publicidad (ruta_imagen, activo) VALUES (?, ?)";
                $stmt = $this->conx->prepare($sql);
                if ($stmt) {
                    $stmt->bind_param("ss", $rutaBDCompleta, $activo);
                    if ($stmt->execute()) {
                        return ['success' => true, 'path' => $rutaBDCompleta];
                    } else {
                        return ['success' => false, 'error' => 'Error al ejecutar la consulta.'];
                    }
                } else {
                    return ['success' => false, 'error' => 'Error al preparar la consulta.'];
                }
            } else {
                return ['success' => false, 'error' => 'Error al redimensionar la imagen.'];
            }
        } else {
            return ['success' => false, 'error' => 'Error al mover el archivo.'];
        }
    }
}
