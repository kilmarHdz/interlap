<?php
    class Precios{
        public function TiempoEnSala($conx){
            $query = "SELECT * FROM cotizar_tiempo";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTiempo = $consulta->get_result();
            return $datosTiempo;
        }

        public function DiasDeEstancia($conx){
            $query = "SELECT * FROM cotizar_dias";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosDias = $consulta->get_result();
            return $datosDias;
        }

        public function EquipoCoagulacionRequerido($conx){
            $query = "SELECT * FROM cotizar_coagulacion";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCoagulacion = $consulta->get_result();
            return $datosCoagulacion;
        }

        public function OtroEquipoRequerido($conx){
            $query = "SELECT * FROM cotizar_otroequipo";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosOtro = $consulta->get_result();
            return $datosOtro;
        }

        public function TipoDeAnestesia($conx){
            $query = "SELECT * FROM cotizar_anestesia";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAnestesia = $consulta->get_result();
            return $datosAnestesia;
        }

        public function TipoDeCirugia($conx){
            $query = "SELECT * FROM cotizar_cirugia";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugia = $consulta->get_result();
            return $datosCirugia;
        }

        public function EdadDelPaciente($conx){
            $query = "SELECT * FROM cotizar_edad";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEdad = $consulta->get_result();
            return $datosEdad;
        }

        public function Enfermedades($conx){
            $query = "SELECT * FROM cotizar_enfermedades";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEnfermedades = $consulta->get_result();
            return $datosEnfermedades;
        }

        public function AreaUtilizar($conx){
            $query = "SELECT * FROM cotizar_area";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosArea = $consulta->get_result();
            return $datosArea;
        }

        public function AgregarTiempoEnSala($conx, $tiempo, $economico, $estandar, $premium){
            $sql = "INSERT INTO cotizar_tiempo(tiempo, economico, estandar, premium) VALUES('$tiempo','$economico','$estandar','$premium')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function AgregarDiasDeEstancia($conx, $dias, $economico, $estandar, $premium){
            $sql = "INSERT INTO cotizar_dias(estancia, economico, estandar, premium) VALUES('$dias','$economico','$estandar','$premium')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function AgregarEquipoCoagulacion($conx, $nombre, $economico, $estandar, $premium){
            $sql = "INSERT INTO cotizar_coagulacion(nombre, economico, estandar, premium) VALUES('$nombre','$economico','$estandar','$premium')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function AgregarOtroEquipo($conx, $nombre, $economico, $estandar, $premium){
            $sql = "INSERT INTO cotizar_otroequipo(equipo, economico, estandar, premium) VALUES('$nombre','$economico','$estandar','$premium')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function AgregarTipoDeAnestesia($conx, $anestesia, $monto){
            $sql = "INSERT INTO cotizar_anestesia(anestesia, monto) VALUES('$anestesia','$monto')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function AgregarTipoDeCirugia($conx, $cirugia, $monto){
            $sql = "INSERT INTO cotizar_cirugia(tipo, monto) VALUES('$cirugia','$monto')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function AgregarEdadDelPaciente($conx, $nombre, $edad, $factor){
            $sql = "INSERT INTO cotizar_edad(nombre, edad, monto) VALUES('$nombre','$edad','$factor')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function AgregarEnfermedadesPadece($conx, $enfermedad, $factor){
            $sql = "INSERT INTO cotizar_enfermedades(nombre, monto) VALUES('$enfermedad','$factor')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function AgregarAreaUtilizar($conx, $area, $factor){
            $sql = "INSERT INTO cotizar_area(area, monto) VALUES('$area','$factor')";
            $consulta = mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function EliminarTiempoEnSala($conx, $id) {
            $query = "DELETE FROM cotizar_tiempo WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarDiasEstancia($conx, $id) {
            $query = "DELETE FROM cotizar_dias WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarEquipoCoagulacion($conx, $id) {
            $query = "DELETE FROM cotizar_coagulacion WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarOtroEquipoRequerido($conx, $id) {
            $query = "DELETE FROM cotizar_otroequipo WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarTipoDeAnestesia($conx, $id) {
            $query = "DELETE FROM cotizar_anestesia WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarTipoDeCirugiaAbordaje($conx, $id) {
            $query = "DELETE FROM cotizar_cirugia WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarEdadPaciente($conx, $id) {
            $query = "DELETE FROM cotizar_edad WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarEnfermedadesPadece($conx, $id) {
            $query = "DELETE FROM cotizar_enfermedades WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function EliminarAreaUtilizar($conx, $id) {
            $query = "DELETE FROM cotizar_area WHERE id = ?";
            $stmt = mysqli_prepare($conx, $query);
            mysqli_stmt_bind_param($stmt, "i", $id);
            $consulta = mysqli_stmt_execute($stmt);
            return $consulta;
        }

        public function ObtenerTiempoEnSalaID($conx, $id){
            $query = "SELECT * FROM cotizar_tiempo WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosTiempo = $consulta->get_result();
            return $datosTiempo;
        }

        public function ModificarTiempoEnSala($conx, $tiempo, $economico, $estandar, $premium, $id){
            $sql = "UPDATE cotizar_tiempo SET tiempo = '$tiempo', economico = '$economico', estandar='$estandar', premium='$premium' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerDiasDeEstanciaID($conx, $id){
            $query = "SELECT * FROM cotizar_dias WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosDias = $consulta->get_result();
            return $datosDias;
        }

        public function ModificarDiasDeEstancia($conx, $dias_estancia, $economico, $estandar, $premium, $id){
            $sql = "UPDATE cotizar_dias SET estancia = '$dias_estancia', economico = '$economico', estandar='$estandar', premium='$premium' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerEquipoCoagulacionID($conx, $id){
            $query = "SELECT * FROM cotizar_coagulacion WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEquipo = $consulta->get_result();
            return $datosEquipo;
        }

        public function ModificarEquipoCoagulacion($conx, $nombre, $economico, $estandar, $premium, $id){
            $sql = "UPDATE cotizar_coagulacion SET nombre = '$nombre', economico = '$economico', estandar='$estandar', premium='$premium' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerOtroEquipoID($conx, $id){
            $query = "SELECT * FROM cotizar_otroequipo WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosOtro = $consulta->get_result();
            return $datosOtro;
        }

        public function ModificarOtroEquipoRequerido($conx, $nombre, $economico, $estandar, $premium, $id){
            $sql = "UPDATE cotizar_otroequipo SET equipo = '$nombre', economico = '$economico', estandar='$estandar', premium='$premium' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerTipoDeAnestesiaID($conx, $id){
            $query = "SELECT * FROM cotizar_anestesia WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAnestesia = $consulta->get_result();
            return $datosAnestesia;
        }

        public function ModificarTipoDeAnestesia($conx, $nombre, $monto, $id){
            $sql = "UPDATE cotizar_anestesia SET anestesia = '$nombre', monto = '$monto' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerTipoDeCirugiaAbordajeID($conx, $id){
            $query = "SELECT * FROM cotizar_cirugia WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAbordaje = $consulta->get_result();
            return $datosAbordaje;
        }

        public function ModificarTipoDeCirugiaAbordaje($conx, $nombre, $monto, $id){
            $sql = "UPDATE cotizar_cirugia SET tipo = '$nombre', monto = '$monto' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerEdadPacienteID($conx, $id){
            $query = "SELECT * FROM cotizar_edad WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEdad = $consulta->get_result();
            return $datosEdad;
        }

        public function ModificarEdadDelPaciente($conx, $nombre, $edad, $monto, $id){
            $sql = "UPDATE cotizar_edad SET nombre = '$nombre', edad = '$edad', monto = '$monto' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerEnfermedadesID($conx, $id){
            $query = "SELECT * FROM cotizar_enfermedades WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEnfermedades = $consulta->get_result();
            return $datosEnfermedades;
        }

        public function ModificarEnfermedadesPadece($conx, $nombre, $monto, $id){
            $sql = "UPDATE cotizar_enfermedades SET nombre = '$nombre', monto = '$monto' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerAreaUtilizarID($conx, $id){
            $query = "SELECT * FROM cotizar_area WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEnfermedades = $consulta->get_result();
            return $datosEnfermedades;
        }

        public function ModificarAreaUtilizar($conx, $area, $factor, $id){
            $sql = "UPDATE cotizar_area SET area = '$area', monto = '$factor' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }
    }
?>