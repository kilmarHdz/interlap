<?php
    class Fotos{
        public function ObtenerPacienteID($conx, $pid){
            $query = "SELECT nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPte = $consulta->get_result();
            return $datosPte;
        }

        public function ObtenerCantPacienteID($conx, $pid) {
            $query = "SELECT nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPte = $consulta->get_result();
            $cantidadRegistros = $datosPte->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerCantFotosPte($conx, $pid) {
            $query = "SELECT id FROM fotos WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosFotos = $consulta->get_result();
            $cantidadRegistros = $datosFotos->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerCantDocumentosPte($conx, $pid) {
            $query = "SELECT id FROM documentos WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosDocs = $consulta->get_result();
            $cantidadRegistros = $datosDocs->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerFotosPID($conx, $pid){
            $query = "SELECT * FROM fotos WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosFotos = $consulta->get_result();
            return $datosFotos;
        }

        public function ObtenerCantFotosPID($conx, $pid) {
            $query = "SELECT * FROM fotos WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosFotos = $consulta->get_result();
            $cantidadRegistros = $datosFotos->num_rows;
            return $cantidadRegistros;
        }

        public function EliminarFoto($conx, $id){
            $query = "DELETE FROM fotos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosFoto = $consulta->get_result();
            return $datosFoto;
        }

        public function getImagenes($conx, $pid) {
            $imagenes = [];
            $sql = "SELECT id, nombre FROM fotos WHERE pid = ?";
            $stmt = $conx->prepare($sql);
            if (!$stmt) {
                return ['error' => 'Error al preparar la consulta: ' . $conx->error];
            }
            $stmt->bind_param('s', $pid);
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
    }
?>