<?php
    class Documentos{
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

        public function ObtenerDocumentosPID($conx, $pid){
            $query = "SELECT * FROM documentos WHERE pid = ? ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosDocumentos = $consulta->get_result();
            return $datosDocumentos;
        }

        public function ObtenerCantDocumentosPID($conx, $pid) {
            $query = "SELECT * FROM documentos WHERE pid = ? ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosDocumentos = $consulta->get_result();
            $cantidadRegistros = $datosDocumentos->num_rows;
            return $cantidadRegistros;
        }
    }
?>