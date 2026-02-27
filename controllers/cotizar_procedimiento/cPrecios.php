<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

    require_once("./models/conexion.php");

    require_once("./models/cotizar_procedimiento/mPrecios.php");



    $obj = new Precios();

    switch ($ac_precios_proce) {

        case 1: //Ver Precios de Procedimientos.

            $resultado1 = $obj->TiempoEnSala($conx);

            $resultado2 = $obj->DiasDeEstancia($conx);

            $resultado3 = $obj->EquipoCoagulacionRequerido($conx);

            $resultado4 = $obj->OtroEquipoRequerido($conx);

            $resultado5 = $obj->TipoDeAnestesia($conx);

            $resultado6 = $obj->TipoDeCirugia($conx);

            $resultado7 = $obj->EdadDelPaciente($conx);

            $resultado8 = $obj->Enfermedades($conx);

            $resultado9 = $obj->AreaUtilizar($conx);

            require("./views/cotizar_procedimiento/vPrecios.php");

            break;

        case 2: //Formulario para agregar Tiempo en Sala.

            require("./views/cotizar_procedimiento/vFormAddPrecioTiempo.php");

            break;

        case 3: //Insertar el Tiempo en Sala en la base de datos.

            $tiempo = $_POST['tiempo'];

            $economico = $_POST['economico'];

            $estandar = $_POST['estandar'];

            $premium = $_POST['premium'];



            try {

                $obj->AgregarTiempoEnSala($conx, $tiempo, $economico, $estandar, $premium);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 4: //Formulario para agregar Días de Estancia.

            require("./views/cotizar_procedimiento/vFormAddPrecioDias.php");

            break;

        case 5: //Insertar el Días de Estancia en la base de datos.

            $dias = $_POST['dias_estancia'];

            $economico = $_POST['economico'];

            $estandar = $_POST['estandar'];

            $premium = $_POST['premium'];



            try {

                $obj->AgregarDiasDeEstancia($conx, $dias, $economico, $estandar, $premium);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 6: //Formulario para agregar Equipo de Coagulación Requerido.

            require("./views/cotizar_procedimiento/vFormAddPrecioCoagulacion.php");

            break;

        case 7: //Insertar el Equipo de Coagulación Requerido en la base de datos.

            $nombre = $_POST['nombre_equipo_coagulacion'];

            $economico = $_POST['economico'];

            $estandar = $_POST['estandar'];

            $premium = $_POST['premium'];



            try {

                $obj->AgregarEquipoCoagulacion($conx, $nombre, $economico, $estandar, $premium);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 8: //Formulario para agregar Otro Equipo Requerido.

            require("./views/cotizar_procedimiento/vFormAddPrecioOtroEquipo.php");

            break;

        case 9: //Insertar el Otro Equipo Requerido en la base de datos.

            $nombre = $_POST['nombre_otro_equipo_requerido'];

            $economico = $_POST['economico'];

            $estandar = $_POST['estandar'];

            $premium = $_POST['premium'];



            try {

                $obj->AgregarOtroEquipo($conx, $nombre, $economico, $estandar, $premium);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 10: //Formulario para agregar Tipo de Anestesia.

            require("./views/cotizar_procedimiento/vFormAddPrecioAnestesia.php");

            break;

        case 11: //Insertar el Tipo de Anestesia en la base de datos.

            $anestesia = $_POST['nombre_anestesia'];

            $monto = $_POST['monto_anestesia'];



            try {

                $obj->AgregarTipoDeAnestesia($conx, $anestesia, $monto);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 12: //Formulario para agregar Tipo de Anestesia o Abordaje.

            require("./views/cotizar_procedimiento/vFormAddPrecioTipoCirugia.php");

            break;

        case 13: //Insertar el Tipo de Cirugía o Abordaje en la base de datos.

            $cirugia = $_POST['nombre_tipo_abordaje'];

            $monto = $_POST['monto_tipo_abordaje'];



            try {

                $obj->AgregarTipoDeCirugia($conx, $cirugia, $monto);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 14: //Formulario para agregar Edad del Paciente.

            require("./views/cotizar_procedimiento/vFormAddPrecioEdadPaciente.php");

            break;

        case 15: //Insertar la Edad del Paciente en la base de datos.

            $nombre = $_POST['nombre_edad_paciente'];

            $edad = $_POST['edad_paciente'];

            $factor = $_POST['factor_paciente'];



            try {

                $obj->AgregarEdadDelPaciente($conx, $nombre, $edad, $factor);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 16: //Formulario para agregar Enfermedades que padece.

            require("./views/cotizar_procedimiento/vFormAddPrecioEnfermedades.php");

            break;

        case 17: //Insertar la o las Enfermedades que padece en la base de datos.

            $enfermedad = $_POST['nombre_enfermedad'];

            $factor = trim($_POST['factor_enfermedad']);



            try {

                $obj->AgregarEnfermedadesPadece($conx, $enfermedad, $factor);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 18: //Formulario para agregar Area a Utilizar.

            require("./views/cotizar_procedimiento/vFormAddPrecioAreaUtilizar.php");

            break;

        case 19: //Insertar el Área a Utilizar en la base de datos.

            $area = $_POST['nombre_area_utilizar'];

            $factor = trim($_POST['factor_area_utilizar']);



            try {

                $obj->AgregarAreaUtilizar($conx, $area, $factor);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 20: //Eliminar Tiempo en Sala.

            $obj->EliminarTiempoEnSala($conx, $id);

            echo '<script>'.'window.location.replace("index.php?acc=vPreciosProcedimientos");'.'</script>';

            break;

        case 21: //Eliminar Días de Estancia.

            $obj->EliminarDiasEstancia($conx, $id);

            echo '<script>'.'window.location.replace("index.php?acc=vPreciosProcedimientos");'.'</script>';

            break;

        case 22: //Eliminar Equipo de Coagulación Requerido.

            $obj->EliminarEquipoCoagulacion($conx, $id);

            echo '<script>'.'window.location.replace("index.php?acc=vPreciosProcedimientos");'.'</script>';

            break;

        case 23: //Eliminar Otro Equipo Requerido.

            $obj->EliminarOtroEquipoRequerido($conx, $id);

            echo '<script>'.'window.location.replace("index.php?acc=vPreciosProcedimientos");'.'</script>';

            break;

        case 24: //Eliminar Tipo de Anestesia.

            $obj->EliminarTipoDeAnestesia($conx, $id);

            echo '<script>'.'window.location.replace("index.php?acc=vPreciosProcedimientos");'.'</script>';

            break;

        case 25: //Eliminar Tipo de Cirugía o Abordaje.

            $obj->EliminarTipoDeCirugiaAbordaje($conx, $id);

            echo '<script>'.'window.location.replace("index.php?acc=vPreciosProcedimientos");'.'</script>';

            break;

        case 26: //Eliminar Edad del Paciente.

            $obj->EliminarEdadPaciente($conx, $id);

            echo '<script>'.'window.location.replace("index.php?acc=vPreciosProcedimientos");'.'</script>';

            break;

        case 27: //Eliminar Enfermedad que padece.

            $obj->EliminarEnfermedadesPadece($conx, $id);

            echo '<script>'.'window.location.replace("index.php?acc=vPreciosProcedimientos");'.'</script>';

            break;

        case 28: //Eliminar Área a Utilizar.

            $obj->EliminarAreaUtilizar($conx, $id);

            echo '<script>'.'window.location.replace("index.php?acc=vPreciosProcedimientos");'.'</script>';

            break;

        case 29: //Formulario para modificar Tiempo en Sala.

            $resultado1 = $obj->ObtenerTiempoEnSalaID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $tiempo = $datos['tiempo'];

                $economico = $datos['economico'];

                $estandar = $datos['estandar'];

                $premium = $datos['premium'];

            }

            require("./views/cotizar_procedimiento/vFormModPrecioTiempo.php");

            break;

        case 30: //Actualizar el Tiempo en Sala en la base de datos.

            $id = trim($_POST['id']);

            $tiempo = trim($_POST['tiempo']);

            $economico = trim($_POST['economico']);

            $estandar = trim($_POST['estandar']);

            $premium = trim($_POST['premium']);



            try {

                $obj->ModificarTiempoEnSala($conx, $tiempo, $economico, $estandar, $premium, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 31: //Formulario para modificar Días de Estancia.

            $resultado1 = $obj->ObtenerDiasDeEstanciaID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $estancia = $datos['estancia'];

                $economico = $datos['economico'];

                $estandar = $datos['estandar'];

                $premium = $datos['premium'];

            }

            require("./views/cotizar_procedimiento/vFormModPrecioDias.php");

            break;

        case 32: //Actualizar el Días de Estancia en la base de datos.

            $id = trim($_POST['id']);

            $dias_estancia = trim($_POST['dias_estancia']);

            $economico = trim($_POST['economico']);

            $estandar = trim($_POST['estandar']);

            $premium = trim($_POST['premium']);



            try {

                $obj->ModificarDiasDeEstancia($conx, $dias_estancia, $economico, $estandar, $premium, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 33: //Formulario para modificar Equipo de Coagulación Requerido.

            $resultado1 = $obj->ObtenerEquipoCoagulacionID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $nombre = $datos['nombre'];

                $economico = $datos['economico'];

                $estandar = $datos['estandar'];

                $premium = $datos['premium'];

            }

            require("./views/cotizar_procedimiento/vFormModPrecioCoagulacion.php");

            break;

        case 34: //Actualizar el Equipo de Coagulación Requerido en la base de datos.

            $id = trim($_POST['id']);

            $nombre = trim($_POST['nombre_equipo_coagulacion']);

            $economico = trim($_POST['economico']);

            $estandar = trim($_POST['estandar']);

            $premium = trim($_POST['premium']);



            try {

                $obj->ModificarEquipoCoagulacion($conx, $nombre, $economico, $estandar, $premium, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 35: //Formulario para modificar Otro Equipo Requerido.

            $resultado1 = $obj->ObtenerOtroEquipoID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $equipo = $datos['equipo'];

                $economico = $datos['economico'];

                $estandar = $datos['estandar'];

                $premium = $datos['premium'];

            }

            require("./views/cotizar_procedimiento/vFormModPrecioOtroEquipo.php");

            break;

        case 36: //Actualizar el Otro Equipo Requerido en la base de datos.

            $id = trim($_POST['id']);

            $nombre = trim($_POST['nombre_otro_equipo_requerido']);

            $economico = trim($_POST['economico']);

            $estandar = trim($_POST['estandar']);

            $premium = trim($_POST['premium']);



            try {

                $obj->ModificarOtroEquipoRequerido($conx, $nombre, $economico, $estandar, $premium, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 37: //Formulario para modificar Tipo de Anestesia.

            $resultado1 = $obj->ObtenerTipoDeAnestesiaID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $anestesia = $datos['anestesia'];

                $monto = $datos['monto'];

            }

            require("./views/cotizar_procedimiento/vFormModPrecioAnestesia.php");

            break;

        case 38: //Actualizar el Tipo de Anestesia en la base de datos.

            $id = trim($_POST['id']);

            $nombre = trim($_POST['nombre_tipo_anestesia']);

            $monto = trim($_POST['monto_anestesia']);



            try {

                $obj->ModificarTipoDeAnestesia($conx, $nombre, $monto, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 39: //Formulario para modificar Tipo de Cirugía o Abordaje.

            $resultado1 = $obj->ObtenerTipoDeCirugiaAbordajeID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $tipo = $datos['tipo'];

                $monto = $datos['monto'];

            }

            require("./views/cotizar_procedimiento/vFormModPrecioTipoCirugia.php");

            break;

        case 40: //Actualizar el Tipo de Cirugía o Abordaje en la base de datos.

            $id = trim($_POST['id']);

            $nombre = trim($_POST['nombre_tipo_cirugia_abordaje']);

            $monto = trim($_POST['monto_tipo_cirugia_abordaje']);



            try {

                $obj->ModificarTipoDeCirugiaAbordaje($conx, $nombre, $monto, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 41: //Formulario para modificar Edad del Paciente.

            $resultado1 = $obj->ObtenerEdadPacienteID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $nombre = $datos['nombre'];

                $edad = $datos['edad'];

                $factor = $datos['monto'];

            }

            require("./views/cotizar_procedimiento/vFormModPrecioEdadPaciente.php");

            break;

        case 42: //Actualizar la Edad del Paciente en la base de datos.

            $id = trim($_POST['id']);

            $nombre = trim($_POST['nombre_edad_paciente']);

            $edad = trim($_POST['edad_paciente']);

            $factor = trim($_POST['factor_edad_paciente']);



            try {

                $obj->ModificarEdadDelPaciente($conx, $nombre, $edad, $factor, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 43: //Formulario para modificar Enfermedades.

            $resultado1 = $obj->ObtenerEnfermedadesID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $nombre = $datos['nombre'];

                $factor = $datos['monto'];

            }

            require("./views/cotizar_procedimiento/vFormModPrecioEnfermedadesPadece.php");

            break;

        case 44: //Actualizar las Enfermedades en la base de datos.

            $id = trim($_POST['id']);

            $nombre = trim($_POST['nombre_enfermedades']);

            $factor = trim($_POST['factor_enfermedades']);



            try {

                $obj->ModificarEnfermedadesPadece($conx, $nombre, $factor, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 45: //Formulario para modificar Área a Utilizar.

            $resultado1 = $obj->ObtenerAreaUtilizarID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id = $datos['id'];

                $area = $datos['area'];

                $factor = $datos['monto'];

            }

            require("./views/cotizar_procedimiento/vFormModPrecioAreaUtilizar.php");

            break;

        case 46: //Actualizar el Área a Utilizar en la base de datos.

            $id = trim($_POST['id']);

            $area = trim($_POST['nombre_area_utilizar']);

            $factor = trim($_POST['factor_area_utilizar']);



            try {

                $obj->ModificarAreaUtilizar($conx, $area, $factor, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPreciosProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        default:

            # code...

            break;

    }

?>