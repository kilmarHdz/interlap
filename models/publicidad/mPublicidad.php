<?php

class Publicidad
{
    private $conx;
    public function __construct($conx)
    {
        $this->conx = $conx;
    }
    public function getPublicidad($conx)
    {
        $sql = "SELECT ruta_imagen FROM publicidad WHERE activo = 's'";
        $stmt = $conx->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $imagen = [];
        if ($resultado->num_rows > 0) {
            $imagen = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $imagen;
    }
    public function getPublicidad2($conx)
    {
        $sql = "SELECT * FROM publicidad";
        $stmt = $conx->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $imagen = [];
        if ($resultado->num_rows > 0) {
            $imagen = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $imagen;
    }
    public function modEstadoPublicidad($conx, $id)
    {
        $sql_consulta = "SELECT activo FROM publicidad WHERE id = ?";
        $stmt_consulta = $conx->prepare($sql_consulta);
        $stmt_consulta->bind_param('i', $id);
        $stmt_consulta->execute();
        $resultado = $stmt_consulta->get_result();
        $row = $resultado->fetch_assoc();

        $nuevo_estado = ($row['activo'] == 'n') ? 's' : 'n';

        $sql = "UPDATE publicidad SET activo = ? WHERE id = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('si', $nuevo_estado, $id);
        $stmt->execute();

        $stmt_consulta->close();
        $stmt->close();
    }
    public function eliminarImagenPublicidad($conx, $id)
    {
        $sql = "DELETE FROM publicidad WHERE id = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
}
