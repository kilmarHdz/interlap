<?php
class Habitaciones
{
    public function ObtenerHabitaciones($conx)
    {
        $query = "SELECT a.id, a.numero, b.ubicacion, a.estado, a.tipo FROM habitaciones AS a INNER JOIN ubicacion_habitaciones AS b ON a.ubicacion_id = b.id ORDER BY a.id ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosHabitaciones = $consulta->get_result();
        return $datosHabitaciones;
    }

    public function IngresarHabitacion($conx, $numero_habitacion, $ubicacion_habitacion, $tipodeservicio)
    {
        $sql = "INSERT INTO habitaciones (numero, ubicacion_id, estado, tipo) VALUES ('$numero_habitacion','$ubicacion_habitacion','Disponible', '$tipodeservicio')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerHabitacionID($conx, $id)
    {
        $query = "SELECT * FROM habitaciones WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosHabitacion = $consulta->get_result();
        return $datosHabitacion;
    }

    public function ModificarHabitacion($conx, $numero_habitacion, $ubicacion_habitacion, $tiposervicio, $id)
    {
        $sql = "UPDATE habitaciones SET numero = '$numero_habitacion', ubicacion_id = '$ubicacion_habitacion', tipo = '$tiposervicio' WHERE id = '$id'";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function EliminarHabitacion($conx, $id)
    {
        $query = "DELETE FROM habitaciones WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosHab = $consulta->get_result();
        return $datosHab;
    }

    public function ObtenerUbicacionesHabitaciones($conx)
    {
        $query = "SELECT * FROM ubicacion_habitaciones ORDER BY id ASC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosUbicaciones = $consulta->get_result();
        return $datosUbicaciones;
    }

    public function ObtenerCantHabitacionesUbicacion($conx, $ubicacion_id)
    {
        $query = "SELECT * FROM habitaciones WHERE ubicacion_id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $ubicacion_id);
        $consulta->execute();
        $datosUbicacion = $consulta->get_result();
        $cantidadRegistros = $datosUbicacion->num_rows;
        return $cantidadRegistros;
    }

    public function IngresarUbicacionHabitacion($conx, $nombre_ubicacion)
    {
        $sql = "INSERT INTO ubicacion_habitaciones (ubicacion) VALUES ('$nombre_ubicacion')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerUbicacionesID($conx, $id)
    {
        $query = "SELECT * FROM ubicacion_habitaciones WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosUbicacion = $consulta->get_result();
        return $datosUbicacion;
    }

    public function ModificarUbicacionHabitacion($conx, $nombre_ubicacion, $id)
    {
        $sql = "UPDATE ubicacion_habitaciones SET ubicacion = '$nombre_ubicacion' WHERE id = '$id'";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function EliminarUbicacion($conx, $id)
    {
        $query = "DELETE FROM ubicacion_habitaciones WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosUbicacion = $consulta->get_result();
        return $datosUbicacion;
    }
}
