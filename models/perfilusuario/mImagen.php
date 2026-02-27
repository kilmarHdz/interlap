<?php
class imagen2
{
    private $conx;
    private $rutaFisica = '../../uploads/'; // Ruta física para guardar el archivo
    private $rutaBD = './uploads/'; // Ruta relativa para la base de datos

    public function __construct($conx = null)
    {
        $this->conx = $conx;
    }

    public function subirImagen($imagen, $login)
    {
        $nombreArchivo = basename($imagen['name']);
        $rutaFisicaCompleta = $this->rutaFisica . $nombreArchivo;
        $rutaBDCompleta = $this->rutaBD . $nombreArchivo;

        // Validar si el archivo es una imagen
        $tipoArchivo = mime_content_type($imagen['tmp_name']);
        if (!in_array($tipoArchivo, ['image/jpeg', 'image/png', 'image/gif'])) {
            return ['success' => false, 'error' => 'Formato de imagen no válido.'];
        }

        // Mover el archivo usando la ruta física
        if (move_uploaded_file($imagen['tmp_name'], $rutaFisicaCompleta)) {
            // Guardar en la BD la ruta relativa
            $sql = "UPDATE usuarios SET ruta_imagen = ? WHERE login = ?";
            $stmt = $this->conx->prepare($sql);

            if ($stmt) {
                // Guardamos la ruta relativa en la BD
                $stmt->bind_param("ss", $rutaBDCompleta, $login);
                if ($stmt->execute()) {
                    return ['success' => true, 'path' => $rutaBDCompleta];
                } else {
                    return ['success' => false, 'error' => 'Error al ejecutar la consulta.'];
                }
            } else {
                return ['success' => false, 'error' => 'Error al preparar la consulta.'];
            }
        } else {
            return ['success' => false, 'error' => 'Error al mover el archivo.'];
        }
    }
}
