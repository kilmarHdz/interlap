<?php
class Gabinete
{
    public function ObtenerPacienteID($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPaciente = $consulta->get_result();
        return $datosPaciente;
    }

    public function ObtenerCantPacienteID($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosPaciente = $consulta->get_result();
        $cantidadRegistros = $datosPaciente->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerOrdenesGabinetePID($conx, $pid)
    {
        $query = "SELECT ordenid, fecha, datosclinicos, usuario FROM rayosx2 WHERE pid = ? ORDER BY id DESC LIMIT 10";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosOrdenes = $consulta->get_result();
        return $datosOrdenes;
    }

    public function ObtenerCantOrdenesGabinetePID($conx, $pid)
    {
        $query = "SELECT ordenid, fecha, datosclinicos, usuario FROM rayosx2 WHERE pid = ? ORDER BY id DESC LIMIT 10";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosOrdenes = $consulta->get_result();
        $cantidadRegistros = $datosOrdenes->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerNombreUser($conx, $user)
    {
        $query = "SELECT * FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $user);
        $consulta->execute();
        $datosUser = $consulta->get_result();
        return $datosUser;
    }

    public function ObtenerCantNombreUser($conx, $user)
    {
        $query = "SELECT * FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $user);
        $consulta->execute();
        $datosUser = $consulta->get_result();
        $cantidadRegistros = $datosUser->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerExamenesOrdenGabinete($conx, $ordenid)
    {
        $query = "SELECT * FROM rayosx WHERE ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $ordenid);
        $consulta->execute();
        $datosOrdenes = $consulta->get_result();
        return $datosOrdenes;
    }

    public function ObtenerCantExamenesOrdenGabinete($conx, $ordenid)
    {
        $query = "SELECT * FROM rayosx WHERE ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $ordenid);
        $consulta->execute();
        $datosOrdenes = $consulta->get_result();
        $cantidadRegistros = $datosOrdenes->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerOrdenGabineteID($conx, $ordenid)
    {
        $query = "SELECT * FROM rayosx2 WHERE ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $ordenid);
        $consulta->execute();
        $datosOrden = $consulta->get_result();
        return $datosOrden;
    }

    public function ObtenerCantOrdenGabineteID($conx, $ordenid)
    {
        $query = "SELECT * FROM rayosx2 WHERE ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $ordenid);
        $consulta->execute();
        $datosOrden = $consulta->get_result();
        $cantidadRegistros = $datosOrden->num_rows;
        return $cantidadRegistros;
    }

    public function EliminarOrdenGabinete($conx, $id)
    {
        $query = "DELETE FROM rayosx WHERE ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosLab = $consulta->get_result();
        return $datosLab;
    }

    public function EliminarExamenesOrdenGabinete($conx, $id)
    {
        $query = "DELETE FROM rayosx2 WHERE ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosLab2 = $consulta->get_result();
        return $datosLab2;
    }

    public function IngresarOrdenGabinete($conx, $pid, $ordenid, $fecha, $datosclinicos, $usuario)
    {
        $sql = "INSERT INTO rayosx2 (pid, ordenid, fecha, datosclinicos, usuario) values ('$pid','$ordenid','$fecha','$datosclinicos','$usuario')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function IngresarExamenesGabinete($conx, $ordenid, $examen)
    {
        $sql = "INSERT INTO rayosx (ordenid, examen) values ('$ordenid','$examen')";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerOrdenGabinete($conx, $ordenid)
    {
        $query = "SELECT * FROM rayosx2 AS a INNER JOIN rayosx AS b ON a.ordenid = b.ordenid WHERE a.ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $ordenid);
        $consulta->execute();
        $datosOrdenes = $consulta->get_result();
        return $datosOrdenes;
    }

    public function ObtenerCantOrdenGabinete($conx, $ordenid)
    {
        $query = "SELECT * FROM rayosx2 AS a INNER JOIN rayosx AS b ON a.ordenid = b.ordenid WHERE a.ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $ordenid);
        $consulta->execute();
        $datosOrdenes = $consulta->get_result();
        $cantidadRegistros = $datosOrdenes->num_rows;
        return $cantidadRegistros;
    }

    public function ObtenerFotosEstudioPID($conx, $pid, $ordenid)
    {
        $query = "SELECT * FROM imgs_gabinete WHERE pid = ? AND ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ii", $pid, $ordenid);
        $consulta->execute();
        $datosFotos = $consulta->get_result();
        return $datosFotos;
    }

    public function ObtenerCantFotosEstudioPID($conx, $pid, $ordenid)
    {
        $query = "SELECT * FROM imgs_gabinete WHERE pid = ? AND ordenid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ii", $pid, $ordenid);
        $consulta->execute();
        $datosFotos = $consulta->get_result();
        $cantidadFotos = $datosFotos->num_rows;
        return $cantidadFotos;
    }

    public function EliminarImagenEstudio($conx, $id)
    {
        $query = "DELETE FROM imgs_gabinete WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosFoto = $consulta->get_result();
        return $datosFoto;
    }

    public function ModificarEstudioGab($conx, $esteresultado, $estevt, $estevc, $estefev1, $estefev1vc, $estefe, $estefa, $estemv, $estepv, $estehp, $esteid)
    {
        $sql = "UPDATE rayosx SET resultado='$esteresultado',vt='$estevt',vc='$estevc',fev1='$estefev1',fev1vc='$estefev1vc',fe='$estefe',fa='$estefa',mv='$estemv',pv='$estepv',hp='$estehp' WHERE id='$esteid'";
        $consulta = mysqli_query($conx, $sql);
        return $consulta;
    }

    public function ObtenerFotosPID($conx, $pid)
    {
        $query = "SELECT * FROM fotos WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $datosFotos = $consulta->get_result();
        return $datosFotos;
    }
    public function getImagenes($conx, $ordenid)
    {
        $imagenes = [];
        $sql = "SELECT * FROM imgs_gabinete WHERE ordenid = ?";
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            return ['error' => 'Error al preparar la consulta: ' . $conx->error];
        }
        $stmt->bind_param('s', $ordenid);
        if (!$stmt->execute()) {
            return ['error' => 'Error al ejecutar la consulta: ' . $stmt->error];
        }

        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $imagenes = $res->fetch_all(MYSQLI_ASSOC);
        }

        $stmt->close();
        return $imagenes;
    } 

    public function subirImagen($imagen, $pid, $conx, $rutaFisica, $rutaBD, $ordenid, $usuario)
    {
        $nombreArchivo = basename($imagen['name']);
        $rutaFisicaCompleta = $rutaFisica . $nombreArchivo;
        $rutaBDCompleta = $rutaBD . $nombreArchivo;

        // Validar si el archivo es una imagen
        $tipoArchivo = mime_content_type($imagen['tmp_name']);
        if (!in_array($tipoArchivo, ['image/jpeg', 'image/png', 'image/gif'])) {
            return ['success' => false, 'error' => 'Formato de imagen no válido.'];
        }

        // Mover el archivo usando la ruta física
        if (move_uploaded_file($imagen['tmp_name'], $rutaFisicaCompleta)) {
            // Guardar en la BD la ruta relativa
            $sql = "INSERT INTO imgs_gabinete (pid, nombre, ordenid, fecha, hora, usuario) VALUES (?, ?, ?, CURDATE(), CURTIME(), ?)";
            $stmt = $conx->prepare($sql);

            if ($stmt) {
                // Guardamos la ruta relativa en la BD
                $stmt->bind_param("isis", $pid, $rutaBDCompleta, $ordenid, $usuario);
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
    
    public function EliminarFoto($conx, $ordenid, $id){
        $query = "DELETE FROM imgs_gabinete WHERE ordenid = ? AND id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ii", $ordenid, $id);
        $consulta->execute();
        $datosFoto = $consulta->get_result();
        return $datosFoto;
    }
}
