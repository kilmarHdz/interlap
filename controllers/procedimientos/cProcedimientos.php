<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

    require_once("./models/conexion-latin1.php");

    require_once("./models/procedimientos/mProcedimientos.php");

    require_once("./controllers/functions.php");



    $obj = new Procedimientos();

    switch ($ac_procedimientos) {

        case 1: //Mostrar la vista de Procedimdientos.

            $estado = mysqli_query($conx,"select valor from screen3 where id='1'");



            $resultado1 = $obj->ObtenerScreenData3($conx);

            $respexistencia = $obj->ObtenerCantScreenData3($conx);



            require("./views/procedimientos/vProcedimientos.php");

            break;

        case 2: //Mostar la vista de los datos en Pantalla (Ver Proyector).

            require("./views/procedimientos/vVerProyector.php");

            break;

        case 3: //Mostrar vista para Importar Datos de la Cirugía.

            $hoy = date("Y-m-d");

            $resultado1 = $obj->ObtenerCirugiaXFecha($conx, $hoy);

            $resgetinfo = $obj->ObtenerCantCirugiaXFecha($conx, $hoy);



            require("./views/procedimientos/vImportarDatos.php");

            break;

        case 4: //Modificar la Información de la Pantalla de Procedimientos.
            $estacirugia = trim($_POST['estacirugia']);

            $resultado1 = $obj->ObtenerCirugiaID($conx, $estacirugia);
            while($datos = $resultado1->fetch_array()){
                $desde = $datos['desde'];
                $hasta = $datos['hasta'];
                $pid = $datos['pid'];
                $nombre_especifico = $datos['nombre_especifico'];
                $cirujanoprincipal = $datos['cirujanoprincipal'];
                $primerayudante = $datos['primerayudante'];
                $segundoayudante = $datos['segundoayudante'];
                $anestesiologo = $datos['anestesiologo'];
                $enfermera = $datos['enfermera'];
                $circulante = $datos['circulante'];
            }

            if($cirujanoprincipal != ""){
                $escirujano = "Dr. ".unresmas(mysqli_query($conx,"select nombre from medicos where login='$cirujanoprincipal'"),0);
            }else{
                $escirujano = "";
            }

            if($primerayudante != ""){
                $esprimero = "Dr. ".unresmas(mysqli_query($conx,"select nombre from medicos where login='$primerayudante'"),0);
            }else{
                $esprimero = "";
            }

            if($segundoayudante != ""){
                $essegundo = "Dr. ".unresmas(mysqli_query($conx,"select nombre from medicos where login='$segundoayudante'"),0);
            }else{
                $essegundo = "";
            }

            if($anestesiologo != ""){
                $esanestesiologo = "Dr. ".unresmas(mysqli_query($conx,"select nombre from medicos where login='$anestesiologo'"),0);
            }else{
                $esanestesiologo = "";
            }

            if($enfermera != ""){
                $esenfermera = unresmas(mysqli_query($conx,"select nombre from medicos where login='$enfermera'"),0);
            }else{
                $esenfermera = "";
            }

            if($circulante != ""){
                $escirculante = unresmas(mysqli_query($conx,"select nombre from medicos where login='$circulante'"),0);
            }else{
                $escirculante = "";
            }

            $resultado2 = $obj->ObtenerPacienteID($conx, $pid);
            while($datos = $resultado2->fetch_array()){
                $nombrecompleto = $datos['nombrecompleto'];
                $fechanac = $datos['fechanac'];
                $pais = $datos['pais'];
                $ciudad = $datos['ciudad'];
                $sistemanum = $datos['sistemanum'];
                $estaturacm0 = $datos['estaturacm0'];
                $pesoactuallbs0 = $datos['pesoactuallbs0'];
                $estaturapies = $datos['estaturapies'];
                $estaturapulgadas = $datos['estaturapulgadas'];
                $pesoactuallbs = $datos['pesoactuallbs'];
                $estaturacm = $datos['estaturacm'];
                $pesoactualkg = $datos['pesoactualkg'];
            }

            $esedad = calcage($fechanac);
            $espais = substr($pais,0,2);

            if($sistemanum == "sistnum0"){
                $resultado3 = $obj->ObtenerPesoAltura($conx, $pid);

                $peso_altura2 = $obj->ObtenerCantPesoAltura($conx, $pid);
                if($peso_altura2 < 1){
                    $espeso = $pesoactuallbs0;
                    $esestatura = $estaturacm0;
                }else{
                    while ($peso_altura3 = $resultado3->fetch_array()) {
                        $espeso = $peso_altura3['peso_libras1'];
                        $esestatura = $peso_altura3['altura_cm1'];
                    }
                }
            }

            if($sistemanum == "sistnum1"){
                $resultado3 = $obj->ObtenerPesoAltura($conx, $pid);

                $peso_altura2 = $obj->ObtenerCantPesoAltura($conx, $pid);
                if($peso_altura2 < 1){
                    $espeso = $pesoactuallbs;

                    $cuantaspulgadas = $estaturapies*12;

                    $alturatotal = $cuantaspulgadas + $estaturapulgadas;

                    $alturaencm = $alturatotal * (2.54);

                    $esestatura = number_format($alturaencm, 2, '.', '');
                }else{
                    while ($peso_altura3 = $resultado3->fetch_array()) {
                        $espeso = $peso_altura3['peso_libras2'];
                        $esestatura = $peso_altura3['altura_cm1'];
                    }
                }
            }

            if($sistemanum == "sistnum2"){
                $resultado3 = $obj->ObtenerPesoAltura($conx, $pid);

                $peso_altura2 = $obj->ObtenerCantPesoAltura($conx, $pid);
                if($peso_altura2 < 1){
                    $espeso = number_format(($pesoactualkg*(2.2)), 2, '.', '');
                    $esestatura = $estaturacm;
                }else{
                    while ($peso_altura3 = $resultado3->fetch_array()) {
                        $espeso1 = $peso_altura3['peso_kg3'];

                        $espeso = number_format(($espeso1*(2.2)), 2, '.', '');

                        $esestatura = $peso_altura3['altura_cm3'];
                    }
                }
            }

            try {
                $obj->ModificarScreenData3($conx, $pid, $nombrecompleto, $esedad, $esestatura, $espeso, $ciudad, $espais, $escirujano, $esanestesiologo, $esprimero, $essegundo, $esenfermera, $escirculante, $nombre_especifico);

                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vProcedimientos";
                    </script>
                REDIRECT;

                echo $redirect;
            } catch (Exception $e) {
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vProcedimientos";
                    </script>
                REDIRECT;

                echo $redirect;

                $e->getMessage();
            }
            break;
        case 5: //Formulario para modificar Datos en Pantalla.

            $resultado1 = $obj->ObtenerScreenData3($conx);

            $resgetinfo = $obj->ObtenerCantScreenData3($conx);



            require("./views/procedimientos/vFormModScreenData.php");

            break;

        case 6: //Modificar Datos de la Cirugía en Pantalla de Procedimientos.

            $id = trim($_POST['id']);



            $nombre = trim($_POST['nombre']);

            $edad = trim($_POST['edad']);

            $estatura = trim($_POST['estatura']);

            $peso = trim($_POST['peso']);

            $ciudad = trim($_POST['ciudad']);

            $pais = trim($_POST['pais']);

            $cirujano = trim($_POST['cirujano']);

            $anestesiologo = trim($_POST['anestesiologo']);

            $primerayudante = trim($_POST['primerayudante']);

            $segundoayudante = trim($_POST['segundoayudante']);

            $instrumentista = trim($_POST['instrumentista']);

            $circular = trim($_POST['circular']);

            $otro = trim($_POST['otro']);

            $nombrecirugia = trim($_POST['nombrecirugia']);

            $tipoanestesia = trim($_POST['tipoanestesia']);

            $inicioanestesia = trim($_POST['desde1']);

            $iniciocirugia = trim($_POST['desde']);

            $finalcirugia = trim($_POST['hasta']);

            $finalanestesia = trim($_POST['hasta1']);

            $compresas = trim($_POST['compresas']);

            $compresaspaciente = trim($_POST['compresaspaciente']);

            $torundas = trim($_POST['torundas']);

            $torundaspaciente = trim($_POST['torundaspaciente']);

            $gasas = trim($_POST['gasas']);

            $gasaspaciente = trim($_POST['gasaspaciente']);

            $mechas = trim($_POST['mechas']);

            $mechaspaciente = trim($_POST['mechaspaciente']);

            $agujas = trim($_POST['agujas']);

            $agujaspaciente = trim($_POST['agujaspaciente']);

            $observaciones = trim($_POST['observaciones']);

            $alergias = trim($_POST['alergias']);



            try {

                $obj->ModificarInfoCirugia($conx, $nombre, $edad, $estatura, $peso, $ciudad, $pais, $cirujano, $anestesiologo, $primerayudante, $segundoayudante, $instrumentista, $circular, $otro, $nombrecirugia, $tipoanestesia, $inicioanestesia, $iniciocirugia, $alergias, $finalcirugia, $finalanestesia, $compresas, $torundas, $gasas, $mechas, $agujas, $compresaspaciente, $torundaspaciente, $gasaspaciente, $mechaspaciente, $agujaspaciente, $observaciones);

    

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vProcedimientos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 7: //Reproducir o detener los datos mostrados en Pantalla de Procedimientos.

            $goto = trim($_GET['goto']);



            if($goto == 'play'){

                $obj->ModificarScreen3Reporducir($conx);

            }else{

                if($goto == 'stop'){

                    $obj->ModificarScreen3Detener($conx);

                }

            }



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vProcedimientos";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        default:

            # code...

            break;

    }

?>