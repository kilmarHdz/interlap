<?php

    class Procedimientos{

        public function ObtenerScreenData3($conx){

            $query = "SELECT * FROM screendata3 WHERE id = '1'";

            $consulta = $conx->prepare($query);

            $consulta->execute();

            $datosScreen3 = $consulta->get_result();

            return $datosScreen3;

        }



        public function ObtenerCantScreenData3($conx) {

            $query = "SELECT * FROM screendata3 WHERE id = '1'";

            $consulta = $conx->prepare($query);

            $consulta->execute();

            $datosScreen3 = $consulta->get_result();

            $cantidadRegistros = $datosScreen3->num_rows;

            return $cantidadRegistros;

        }



        public function ObtenerCirugiaXFecha($conx, $fecha){

            $query = "SELECT id, pid, tipodecirugia FROM cirugias WHERE fechacirugia='$fecha'";

            $consulta = $conx->prepare($query);

            $consulta->execute();

            $datosCirugia = $consulta->get_result();

            return $datosCirugia;

        }



        public function ObtenerCantCirugiaXFecha($conx, $fecha) {

            $query = "SELECT id, pid, tipodecirugia FROM cirugias WHERE fechacirugia='$fecha'";

            $consulta = $conx->prepare($query);

            $consulta->execute();

            $datosCirugia = $consulta->get_result();

            $cantidadRegistros = $datosCirugia->num_rows;

            return $cantidadRegistros;

        }



        public function ObtenerCirugiaID($conx, $pid){

            $query = "SELECT * FROM cirugias WHERE id = ?";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("i", $pid);

            $consulta->execute();

            $datosCirugia = $consulta->get_result();

            return $datosCirugia;

        }



        public function ObtenerNombrePaciente($conx, $pid){

            $query = "SELECT nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("i", $pid);

            $consulta->execute();

            $datosPaciente = $consulta->get_result();

            return $datosPaciente;

        }



        public function ObtenerPacienteID($conx, $pid){

            $query = "SELECT nombrecompleto, fechanac, pais, ciudad, sistemanum, estaturacm0, pesoactuallbs0, estaturapies, estaturapulgadas, pesoactuallbs, estaturacm, pesoactualkg FROM pacientes WHERE pid = ?";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("i", $pid);

            $consulta->execute();

            $datosPaciente = $consulta->get_result();

            return $datosPaciente;

        }



        public function ObtenerPesoAltura($conx, $pid){

            $query = "SELECT * FROM peso_altura WHERE id = (SELECT MAX(id) FROM peso_altura WHERE pid = ?) and pid = ?";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("ii", $pid, $pid);

            $consulta->execute();

            $datosPesoAltura = $consulta->get_result();

            return $datosPesoAltura;

        }



        public function ObtenerCantPesoAltura($conx, $pid) {

            $query = "SELECT * FROM peso_altura WHERE id = (SELECT MAX(id) FROM peso_altura WHERE pid = ?) and pid = ?";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("ii", $pid, $pid);

            $consulta->execute();

            $datosPesoAltura = $consulta->get_result();

            $cantidadRegistros = $datosPesoAltura->num_rows;

            return $cantidadRegistros;

        }



        public function ModificarScreenData3($conx, $pid, $nombrecompleto, $esedad, $esestatura, $espeso, $ciudad, $espais, $escirujano, $esanestesiologo, $esprimero, $essegundo, $esenfermera, $escircular, $nombre_especifico){

            $sql = "UPDATE screendata3 SET pid='$pid',nombre='$nombrecompleto',edad='$esedad',estatura='$esestatura',peso='$espeso',ciudad='$ciudad',pais='$espais',cirujano='$escirujano',anestesiologo='$esanestesiologo',primerayudante='$esprimero',segundoayudante='$essegundo',instrumentista='$esenfermera',circular='$escircular',otro='',nombrecirugia='$nombre_especifico',tipoanestesia='',inicioanestesia='',iniciocirugia='',tiempocirugia='',finalcirugia='',finalanestesia='',compresas='0',compresaspaciente='0',torundas='0',torundaspaciente='0',gasas='0',gasaspaciente='0',mechas='0',mechaspaciente='0',agujas='0',agujaspaciente='0',observaciones='',alergias='' WHERE id = '1'";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }



        public function ModificarInfoCirugia($conx, $nombre, $edad, $estatura, $peso, $ciudad, $pais, $cirujano, $anestesiologo, $primerayudante, $segundoayudante, $instrumentista, $circular, $otro, $nombrecirugia, $tipoanestesia, $inicioanestesia, $iniciocirugia, $alergias, $finalcirugia, $finalanestesia, $compresas, $torundas, $gasas, $mechas, $agujas, $compresaspaciente, $torundaspaciente, $gasaspaciente, $mechaspaciente, $agujaspaciente, $observaciones){

            $sql = "UPDATE screendata3 SET nombre='$nombre',edad='$edad',estatura='$estatura',peso='$peso',ciudad='$ciudad',pais='$pais',cirujano='$cirujano',anestesiologo='$anestesiologo',primerayudante='$primerayudante',segundoayudante='$segundoayudante',instrumentista='$instrumentista',circular='$circular',otro='$otro',nombrecirugia='$nombrecirugia',tipoanestesia='$tipoanestesia',inicioanestesia='$inicioanestesia',iniciocirugia='$iniciocirugia',alergias='$alergias',finalcirugia='$finalcirugia',finalanestesia='$finalanestesia',compresas='$compresas',torundas='$torundas',gasas='$gasas',mechas='$mechas',agujas='$agujas',compresaspaciente='$compresaspaciente',torundaspaciente='$torundaspaciente',gasaspaciente='$gasaspaciente',mechaspaciente='$mechaspaciente',agujaspaciente='$agujaspaciente',observaciones='$observaciones' WHERE id = '1'";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }



        public function ModificarScreen3Reporducir($conx){

            $sql = "UPDATE screen3 SET valor = '1' WHERE id = '1'";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }



        public function ModificarScreen3Detener($conx){

            $sql = "UPDATE screen3 SET valor = '0' WHERE id = '1'";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }

        

        public function tiposervicio($conx, $pid){

            $query = "SELECT tipo_paquete FROM cirugias WHERE pid = ? ORDER BY tipo_paquete DESC";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("i", $pid);

            $consulta->execute();

            $resultado = $consulta->get_result();

            $paquete = null;

            if($resultado->num_rows>0){

                $fila = $resultado->fetch_assoc();

                $paquete = $fila['tipo_paquete'];

            }

            return $paquete;

        }

    }

?>