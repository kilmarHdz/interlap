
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
    require_once("./models/conexion-latin1.php");
    require('./models/cargos/mCargos.php');
    require_once("./controllers/functions.php");

    $obj = new Cargos();
    switch ($ac_cargos) {
        case 1: //Mostrar vista general de los cargos.
            $user = $_SESSION["vsUser"];

            $resultado1 = $obj->ObtenerPacienteExpID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacientesExpID($conx, $pid);

            $resultado2 = $obj->ObtenerCargosPacienteExpID($conx, $pid);
            $resgetcuestionarios = $obj->ObtenerCantCargosPacienteExpID($conx, $pid);

            if (array_key_exists('pid',$_GET) && $_GET['pid']!=""){
                require('./views/cargos/vCargos.php');
            }else{
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=list_pacientes";
                    </script>
                REDIRECT;

                echo $redirect;
            }
            break;
        case 2: //Mostrar formulario para agregar grupo de cuenta.
            $resultado1 = $obj->ObtenerPacienteExpID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacientesExpID($conx, $pid);

            if (array_key_exists('pid',$_GET) && $_GET['pid']!=""){
                require("./views/cargos/vFormAddGrupoCuentaPTE.php");
            }else{
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=list_pacientes";
                    </script>
                REDIRECT;

                echo $redirect;
            }
            break;
        case 3: //Agregar grupo de cuenta en la base de datos.
            $pid = trim($_POST['pid']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $tipodecirugia = trim($_POST['tipodecirugia']);
            $habitacion = trim($_POST['habitacion']);

            date_default_timezone_set('America/El_Salvador');

            $fecha = date("Y-m-d");
            $hora = date("H:i");
            $user = $_SESSION["vsUser"];

            try {
                $obj->AgregarCuentaPteExp($conx, $pid, $tipodecirugia, $habitacion, $fechacirugia, $fecha, $hora, $user);

                $resultado1 = $obj->ObtenerUltimaCuentaAdd($conx);
                while ($datos = $resultado1->fetch_array()) {
                    $id = $datos['id'];
                }

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Cuenta agregada exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vCargosPteExp&id=$id'+'>ACEPTAR</a>',
                })"."</script>";
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al agregar la Cuenta.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vCargos&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;
        case 4: //Mostrar los cargos de la cuenta.
            $user = $_SESSION["vsUser"];
            $rol = $_SESSION["vsRol"];

            $resultado1 = $obj->ObtenerCargosPacienteExpID2($conx, $id);
            $numinfo = $obj->ObtenerCantCargosPacienteExpID2($conx, $id);

            while($datoss = $resultado1->fetch_array()){
                $pid = $datoss['pid'];
                $fechacirugia = $datoss['fechacirugia'];
                $tipodecirugia = $datoss['tipodecirugia'];
                $fechayabuena = fechaok($fechacirugia);
                $habitacion = $datoss['habitacion'];
                $activo = $datoss['activo'];
            }

            $resultado2 = $obj->ObtenerPacienteExpID($conx, $pid);
            while($info = $resultado2->fetch_array()){
                $nombre1 = $info['nombre1'];
                $nombre2 = $info['nombre2'];
                $apellido1 = $info['apellido1'];
                $apellido2 = $info['apellido2'];
                $fechanac = $info['fechanac'];
            }

            if(array_key_exists('id',$_GET) && $_GET['id'] != ""){
                require('./views/cargos/vCargosPteExp.php');
            }else{
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=list_pacientes";
                    </script>
                REDIRECT;

                echo $redirect;
            }
            break;
        case 5: //Mostrar formulario para modificar grupo de cuenta.
            $resultado1 = $obj->ObtenerCargosPacienteExpID2($conx, $id);
            $resdatos = $obj->ObtenerCantCargosPacienteExpID2($conx, $id);

            if(array_key_exists('id',$_GET) && $_GET['id'] != ""){
                require("./views/cargos/vFormModGrupoCuentaPTE.php");
            }else{
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vCargos&pid=$pid";
                    </script>
                REDIRECT;

                echo $redirect;
            }
            break;
        case 6: //Modificar grupo de cuenta en la base de datos.
            $id = trim($_POST['id']);
            $fechacirugia = trim($_POST['fechacirugia']);
            $tipodecirugia = trim($_POST['tipodecirugia']);
            $habitacion = trim($_POST['habitacion']);
            $pid = trim($_POST['pid']);

            try {
                $obj->ModificarCuentaPteExp($conx, $tipodecirugia, $habitacion, $fechacirugia, $id);

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Cuenta modificada exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vCargos&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al modificar la Cuenta.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vCargos&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;
        case 7: //Eliminar Cuenta de cargos de PTE com Expediente.
            if(array_key_exists('id',$_GET) && $_GET['id']!=""){
                $resultado1 = $obj->ObtenerPIDPacExp($conx, $id);
                while ($datos = $resultado1->fetch_array()) {
                    $pid = $datos['pid'];
                }

                $obj->EliminarCargos3($conx, $id);
                $obj->EliminarCargos2($conx, $id);
                $obj->EliminarCargos($conx, $id);

                echo "<script>"."window.location.replace('index.php?acc=vCargos&pid=$pid');"."</script>";
            }
            break;
        case 8: //Cambiar Estado de la cuenta de cargos (Abierta/Cerrada).
            $resultado1 = $obj->ObtenerEstadoCargoID($conx, $id);
            $resgetinfo = $obj->ObtenerCantEstadoCargoID($conx, $id);
            require('./views/cargos/vFormModEstado.php');
            break;
        case 9: //Realizar la Modificación de Estado de la cuenta.
            $id = trim($_POST['id']);
            $pid = trim($_POST['pid']);
            $activo = trim($_POST['activo']);
            $hoy = date("Y-m-d");

            $resultado1 = $obj->ObtenerActivo($conx, $id);
            while ($datos = $resultado1->fetch_array()) {
                $actual = $datos['activo'];
            }

            $obj->ModificarEstadoCuenta($conx, $activo, $id);

            if($actual == 's'){
                if($activo == 'n'){
                    $obj->ModificarFechaCuenta($conx, $hoy, $id);
                }
            }

            $redirect = <<<REDIRECT
                <script type="text/javascript" language="javascript">
                    top.location.href="index.php?acc=vCargos&pid=$pid";
                </script>
            REDIRECT;

            echo $redirect;
            break;
        case 10: //Imprimir detalles de cuenta (Impresora Azul).
            $user = $_SESSION["vsUser"];

            if (array_key_exists('id',$_GET) && $_GET['id']!=""){
                require('./views/cargos/vImprimir_Azul2.php');
            }
            break;
        case 11: //Imprimir detalles de cuenta (Impresora Roja).
            $user = $_SESSION["vsUser"];

            if (array_key_exists('id',$_GET) && $_GET['id']!=""){
                require('./views/cargos/vImprimir_Roja2.php');
            }
            break;
        case 12: //Descuentos en la cuenta.
            $rol = $_SESSION["vsRol"];

            $resultado1 = $obj->ObtenerCargosPacienteExpID2($conx, $id);
            $resdatos = $obj->ObtenerCantCargosPacienteExpID2($conx, $id);

            while($data = $resultado1->fetch_array()){
                $pid = $data['pid'];
                $des1 = $data['des1'];
                $desval1 = $data['desval1'];
                $des2 = $data['des2'];
                $desval2 = $data['desval2'];
                $des3 = $data['des3'];
                $desval3 = $data['desval3'];
                $des4 = $data['des4'];
                $desval4 = $data['desval4'];
                $des5 = $data['des5'];
                $desval5 = $data['desval5'];
                $des6 = $data['des6'];
                $desval6 = $data['desval6'];
                $des7 = $data['des7'];
                $desval7 = $data['desval7'];

                $exlab = $data['exlab'];
                $exgab = $data['exgab'];

                $honorarios = $data['honorarios'];
                $otroscargos = $data['otroscargos'];

                $sumar1 = $data['sumar1'];
                $sumar2 = $data['sumar2'];
                $sumar3 = $data['sumar3'];
                $sumar4 = $data['sumar4'];
                $sumar5 = $data['sumar5'];
                $sumar6 = $data['sumar6'];
                $sumar7 = $data['sumar7'];
            }

            $resultado2 = $obj->ObtenerPacienteExpID($conx, $pid);
            while($data = $resultado2->fetch_array()){
                $nombre = $data['nombre1']." ".$data['nombre2']." ".$data['apellido1']." ".$data['apellido2'];
            }

            require('./views/cargos/vFormAddDescuentosCargos.php');
            break;
        case 13: //Agregar los descuentos a la cuenta.
            $id = trim($_POST['id']);
            $id = (int)($id);

            $des1 = trim($_POST['des1']);
            $desval1 = trim($_POST['desval1']);

            if($des1 == ""){
                $desval1 = "";
            }

            $des2 = trim($_POST['des2']);
            $desval2 = trim($_POST['desval2']);

            if($des2 == ""){
                $desval2 = "";
            }

            $des3 = trim($_POST['des3']);
            $desval3 = trim($_POST['desval3']);

            if($des3 == ""){
                $desval3 = "";
            }

            $des4 = trim($_POST['des4']);
            $desval4 = trim($_POST['desval4']);

            if($des4 == ""){
                $desval4 = "";
            }

            $des5 = trim($_POST['des5']);
            $desval5 = trim($_POST['desval5']);

            if($des5 == ""){
                $desval5 = "";
            }

            $des6 = trim($_POST['des6']);
            $desval6 = trim($_POST['desval6']);

            if($des6 == ""){
                $desval6 = "";
            }

            $des7 = trim($_POST['des7']);
            $desval7 = trim($_POST['desval7']);

            if($des7 == ""){
                $desval7 = "";
            }

            $exlab = trim($_POST['exlab']);
            $exgab = trim($_POST['exgab']);

            $honorarios = trim($_POST['honorarios']);
            $otroscargos = trim($_POST['otroscargos']);

            if(!is_numeric($exlab)){
                $doexlab = "";
            }else{
                $doexlab = $exlab;
            }

            if(!is_numeric($exgab)){
                $doexgab = "";
            }else{
                $doexgab = $exgab;
            }

            if(!is_numeric($honorarios)){
                $dohonorarios = "";
            }else{
                $dohonorarios = $honorarios;
            }

            if(!is_numeric($otroscargos)){
                $dootroscargos = "";
            }else{
                $dootroscargos = $otroscargos;
            }

            $sumar1 = trim($_POST['sumar1']);
            $sumar2 = trim($_POST['sumar2']);
            $sumar3 = trim($_POST['sumar3']);
            $sumar4 = trim($_POST['sumar4']);
            $sumar5 = trim($_POST['sumar5']);
            $sumar6 = trim($_POST['sumar6']);
            $sumar7 = trim($_POST['sumar7']);

            if(!is_numeric($sumar1)){
                $dosumar1 = "";
            }else{
                $dosumar1 = $sumar1;
            }

            if(!is_numeric($sumar2)){
                $dosumar2 = "";
            }else{
                $dosumar2 = $sumar2;
            }

            if(!is_numeric($sumar3)){
                $dosumar3 = "";
            }else{
                $dosumar3 = $sumar3;
            }

            if(!is_numeric($sumar4)){
                $dosumar4 = "";
            }else{
                $dosumar4 = $sumar4;
            }

            if(!is_numeric($sumar5)){
                $dosumar5 = "";
            }else{
                $dosumar5 = $sumar5;
            }

            if(!is_numeric($sumar6)){
                $dosumar6 = "";
            }else{
                $dosumar6 = $sumar6;
            }

            if(!is_numeric($sumar7)){
                $dosumar7 = "";
            }else{
                $dosumar7 = $sumar7;
            }

            try {
                $obj->AgregarDescuentosCuentaCargos($conx, $des1, $desval1, $des2, $desval2, $des3, $desval3, $des4, $desval4, $des5, $desval5, $des6, $desval6, $des7, $desval7, $doexlab, $doexgab, $dohonorarios, $dootroscargos, $dosumar1, $dosumar2, $dosumar3, $dosumar4, $dosumar5, $dosumar6, $dosumar7, $id);

                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vCargosPteExp&id=$id";
                    </script>
                REDIRECT;

                echo $redirect;
            } catch (Exception $e) {
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vCargosPteExp&id=$id";
                    </script>
                REDIRECT;

                echo $redirect;

                $e->getMessage();
            }
            break;
        case 14: //Ver Devoluciones.
            $user = $_SESSION["vsUser"];

            require('./views/cargos/vDevolucionesCuentaCargos.php');
            break;
        case 15: //Formulario Registrar Abono.
            $resultado1 = $obj->ObtenerCargosPacienteExpID2($conx, $id);
            $resgetinfo = $obj->ObtenerCantCargosPacienteExpID2($conx, $id);

            while($datoss = $resultado1->fetch_array()){
                $pid = $datoss['pid'];
                $fechacirugia = $datoss['fechacirugia'];
                $tipodecirugia = $datoss['tipodecirugia'];
                $fechayabuena = fechaok($fechacirugia);
                $habitacion = $datoss['habitacion'];
                $activo = $datoss['activo'];
            }

            $resultado2 = $obj->ObtenerPacienteExpID($conx, $pid);
            while($info = $resultado2->fetch_array()){
                $nombre1 = $info['nombre1'];
                $nombre2 = $info['nombre2'];
                $apellido1 = $info['apellido1'];
                $apellido2 = $info['apellido2'];
                $fechanac = $info['fechanac'];
            }

            $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";

            $resultado3 = $obj->ObtenerCuentasBanco($conx);
            $resultado4 = $obj->ObtenerTarjetas($conx);
            $resultado5 = $obj->ObtenerCuentasBanco($conx);

            require('./views/cargos/vRegistrarAbonoCargos.php');
            break;
        case 16: //Agregar información del abono a la cuenta.

            $factura = trim($_POST['facturaid']);

            $fechapago = trim($_POST['fechapago']);

            $pago = trim($_POST['pago']);

            $metodo = trim($_POST['metodo']);

            $observaciones = trim($_POST['observaciones']);

            $esteusuario = $_SESSION["vsUser"];

            $cuentadebanco = trim($_POST['cuenta']);



            $codigo = trim($_POST['codigo']);

            $chequenumero = trim($_POST['chequenumero']);

            $pos = trim($_POST['pos']);



            date_default_timezone_set('America/El_Salvador');

            $fecharegistro = date("Y-m-d");

            $hora = date("H:i");



            if($metodo == "Efectivo"){

                $obj->AgregarAbonoCuentaEfectivo($conx, $factura, $fechapago, $pago, $fecharegistro, $esteusuario, $observaciones, $hora, $cuentadebanco, $codigo);



                $resultado1 = $obj->ObtenerSaldoCuentaBanco($conx, $cuentadebanco);

                while ($data = $resultado1->fetch_array()) {

                    $saldocuenta = $data['saldo'];

                }

                $nuevosaldocuenta = $saldocuenta + $pago;

                

                $obj->ActualizarSaldoCuenta($conx, $nuevosaldocuenta, $cuentadebanco);



                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vCargosPteExp&id=$factura";

                    </script>

                REDIRECT;

                echo $redirect;

            }elseif($metodo == "Tarjeta"){

                $resultado2 = $obj->ObtenerTarjetaID($conx, $pos);



                while($datos = $resultado2->fetch_array()){

                    $estepos = $datos['pos'];

                    $estacuenta = $datos['cuenta'];

                    $estacomision = $datos['comision'];

                    $esteiva = $datos['iva'];

                    $estaretenciontar = $datos['retencion'];

                }



                $sumasiniva = $pago * 100 / 113;



                $comision = $estacomision * $sumasiniva / 100;

                $comision = number_format($comision,2,'.','');



                $ivacomision = $comision * 13 / 100;

                $ivacomision = number_format($ivacomision,2,'.','');



                $retenciontar = $estaretenciontar * $sumasiniva / 100;

                $retenciontar = number_format($retenciontar,2,'.','');



                $totaltarjeta = $pago - $comision - $ivacomision - $retenciontar;



                $meter = $totaltarjeta + $comision + $ivacomision;



                $obj->AgregarAbonoCuentaTarjeta($conx, $factura, $fechapago, $pago, $fecharegistro, $esteusuario, $observaciones, $hora, $metodo, $pos, $totaltarjeta, $comision, $ivacomision, $retenciontar, $estacuenta);



                $resultado3 = $obj->ObtenerSaldoCuentaBanco($conx, $estacuenta);

                while ($data = $resultado3->fetch_array()) {

                    $saldocuenta = $data['saldo'];

                }

                $nuevosaldocuenta = $saldocuenta + $meter;



                $obj->ActualizarSaldoCuenta($conx, $nuevosaldocuenta, $estacuenta);



                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vCargosPteExp&id=$factura";

                    </script>

                REDIRECT;

                echo $redirect;

            }else{

                $obj->AgregarAbonoCuentaCheque($conx, $factura, $fechapago, $pago, $fecharegistro, $esteusuario, $observaciones, $hora, $metodo, $cuentadebanco, $chequenumero);



                $resultado4 = $obj->ObtenerSaldoCuentaBanco($conx, $cuentadebanco);

                while ($data = $resultado4->fetch_array()) {

                    $saldocuenta = $data['saldo'];

                }

                $nuevosaldocuenta = $saldocuenta + $pago;



                $obj->ActualizarSaldoCuenta($conx, $nuevosaldocuenta, $cuentadebanco);



                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vCargosPteExp&id=$factura";

                    </script>

                REDIRECT;

                echo $redirect;

            }

            break;

        case 17: //Ver abonos de cuenta.

            $esteusuario = $_SESSION["vsUser"];

            require('./views/cargos/vVerAbonosCargos.php');

            break;

        case 18: //Borrar abono de cuenta en cargos.

            $resultado1 = $obj->ObtenerAbonoID($conx, $pagoaborrar);

            $resinfopago = $obj->ObtenerCantAbonoID($conx, $pagoaborrar);

            

            if($resinfopago > 0){

                while($datos = $resultado1->fetch_array()){

                    $factura = $datos['cuenta'];

                    $monto = $datos['monto'];

                    $depositada = $datos['depositada'];

                    $tipopago = $datos['tipopago'];

                    $postarjeta = $datos['postarjeta'];

                    $montotarjeta = $datos['montotarjeta'];

                    $comisiontarjeta = $datos['comisiontarjeta'];

                    $ivatarjeta = $datos['ivatarjeta'];

                    $retenciontarjeta = $datos['retenciontarjeta'];

                    $chequebanco = $datos['chequebanco'];

                    $chequenumero = $datos['chequenumero'];

                    $cuentadebanco = $datos['cuentadebanco'];

                }

                

                if($depositada == 's'){

                    if($tipopago == 'Tarjeta'){

                        $meter = $montotarjeta + $comisiontarjeta + $ivatarjeta;

                    

                        $resultado2 = $obj->ObtenerSaldoCuentaBanco($conx, $cuentadebanco);

                        while ($data = $resultado2->fetch_array()) {

                            $saldocuenta = $data['saldo'];

                        }

                        $nuevosaldocuenta = $saldocuenta - $meter;

                        $obj->ActualizarSaldoCuenta($conx, $nuevosaldocuenta, $cuentadebanco);

                    } // del if($tipopago == tarjeta

                    

                    if($tipopago == 'Cheque'){

                        $resultado3 = $obj->ObtenerSaldoCuentaBanco($conx, $cuentadebanco);

                        while ($data = $resultado3->fetch_array()) {

                            $saldocuenta = $data['saldo'];

                        }

                        $nuevosaldocuenta = $saldocuenta - $monto;

                        $obj->ActualizarSaldoCuenta($conx, $nuevosaldocuenta, $cuentadebanco);

                    } // del if($tipopago == cheque

                    

                    if($tipopago == 'Contado'){

                        $resultado4 = $obj->ObtenerSaldoCuentaBanco($conx, $cuentadebanco);

                        while ($data = $resultado4->fetch_array()) {

                            $saldocuenta = $data['saldo'];

                        }

                        $nuevosaldocuenta = $saldocuenta - $monto;

                        $obj->ActualizarSaldoCuenta($conx, $nuevosaldocuenta, $cuentadebanco);

                    } // del if($tipopago == cheque

                } // del if($depositada

                

                $obj->EliminarAbonosCargos($conx, $pagoaborrar);

            } // del if($resinfopago



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vCargosPteExp&id=$factura";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        case 19: //Mostrar el Registro de Honorarios de Paciente.
            $usuarioconectado = $_SESSION["vsUser"];
            $id= trim($_GET['id']);
            $id = (int)($id);

            $pid = trim($_GET['pid']);
            $pid = (int)($pid);

            $resultado1 = $obj->ObtenerHonoCuentaID($conx, $id);
            $countHonorarios = $obj->ObtenerCantHonoCuentaID($conx, $id);

            $resultado2 = $obj->ObtenerPacienteExpID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacientesExpID($conx, $pid);

            $resultado3 = $obj->ObtenerCargosPacienteExpID2($conx, $id);
            $countCuenta = $obj->ObtenerCantCargosPacienteExpID2($conx, $id);

            include("./views/cargos/vRegistroHonorarios.php");
            break;

        case 20: //Mostrar el formulario para registrar Honorarios.
            $user = $_SESSION["vsUser"];

            $resultado1 = $obj->ObtenerPacienteExpID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacientesExpID($conx, $pid);

            $resultado2 = $obj->ObtenerAseguradoras($conx);
            include("./views/cargos/vFormAddHonorario.php");
            break;

        case 21: //Agregar Honorarios.
            $id = $_POST['id'];
            $pid = $_POST['pid'];
            $fecha = $_POST['fecha'];
            $especialidad = $_POST['especialidad'];
            $formapago = 0;
            $nombreDoctor = $_POST['medico_honorario'];
            $loginDoctor = $_POST['medico_honorario_user'];
            $codigo_servicio = $_POST['codigo_servicio'];
            $cobrado = 0;
            $tipodoc = 0;
            $montoConIVA = $_POST['monto'];
            $agregado_por = $_POST['agregado_por'];
            $seguro_medico = $_POST['seguro_medico'];
            $paciente1 = $_POST['paciente1'];
            $aseguradora2 = $_POST['aseguradora2'];
            $id_aseguradora = $_POST['nombre_aseguradora'];

            $resultado1 = $obj->ObtenerMedicoID($conx, $loginDoctor);
            while ($a = $resultado1->fetch_array()) {
                $medicoid = $a['id'];
            }

            $resultado2 = $obj->ObtenerPacienteNombre($conx, $pid);
            while ($b = $resultado2->fetch_array()) {
                $nombre1 = $b['nombre1'];
                $nombre2 = $b['nombre2'];
                $apellido1 = $b['apellido1'];
                $apellido2 = $b['apellido2'];
            }

            $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";

            $resultado3 = $obj->ObtenerTipoCirugia($conx, $id);
            while ($c = $resultado3->fetch_array()) {
                $tipodecirugia = $c['tipodecirugia'];
            }

            $resultado4 = $obj->ObtenerAseguradoraID($conx, $id_aseguradora);
            while ($d = $resultado4->fetch_array()) {
                $nombre_aseguradora = $d['nombre_aseguradora'];
            }

            if($id_aseguradora == ""){
                $nombre_aseguradora = "";
            }

            try {
                if($seguro_medico == "Si"){
                    if($paciente1 == 0){
                        $obj->AgregarHonorarioReal2($conx, $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $tipodoc, $montoConIVA, $cobrado, $agregado_por, $seguro_medico, $aseguradora2, $nombre_aseguradora, $id_aseguradora, $codigo_servicio);
                    }else{
                        $veces = 2;
    
                        $cant_porcentaje1 = 0;
                        $cant_porcentaje1 = ($montoConIVA * $paciente1) / 100;
    
                        $cant_aseguradora = 0;
                        $cant_aseguradora = ($montoConIVA - $cant_porcentaje1);
    
                        for ($i = 0; $i < $veces; $i++) {
                            if($i == 0){
                                $obj->AgregarHonorarioReal2($conx, $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $tipodoc, $cant_aseguradora, $cobrado, $agregado_por, $seguro_medico, $aseguradora2, $nombre_aseguradora, $id_aseguradora, $codigo_servicio);
                            }else if($i == 1){
                                $obj->AgregarHonorarioReal3($conx, $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $formapago, $tipodoc, $cant_porcentaje1, $cobrado, $agregado_por, $paciente1, $codigo_servicio);
                            }
                        }
                    }
                }else if($seguro_medico == "No"){
                    $obj->AgregarHonorarioReal($conx, $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $formapago, $tipodoc, $montoConIVA, $cobrado, $agregado_por, $seguro_medico, $paciente1, $aseguradora2, $nombre_aseguradora, $id_aseguradora, $codigo_servicio);
                }

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Honorario agregado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vRegistroHonorarios&id=$id&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";
            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al agregar Honorario.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vRegistroHonorarios&id=$id&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;

        case 22: //Borrar Honorario.
            $resultado1 = $obj->VerificarAbonosHonorario($conx, $id);

            if($resultado1 >= 1){
                $obj->EliminarAbonosHonorario($conx, $id);
                $obj->EliminarHonorario($conx, $id);
            }else{
                $obj->EliminarHonorario($conx, $id);
            }

            $redirect = <<<REDIRECT
                <script type="text/javascript" language="javascript">
                    top.location.href="index.php?acc=vRegistroHonorarios&id=$idcargo&pid=$pid";
                </script>
            REDIRECT;

            echo $redirect;
            break;
        
        case 23: //vista de Modificar honorario.
            $id = trim($_GET['id']);
            $id = (int)($id);
            $modificar1 = $obj->ObtenerHonorarioMedicoID($conx, $id);
            $aseguradoras1 = $obj->ObtenerAseguradoras($conx);
            require('./views/cargos/vFormModHonorarioMed.php');
            break;
        case 24: //Modificar Honorario.
            $id = trim($_POST['id']);
            $id = (int)($id);
            $pid = trim($_POST['pid']);
            $id_aseguradora = isset($_POST['aseguradora']) ? trim($_POST['aseguradora']) : null;
            $especialidad = trim($_POST['especialidad']);
            $monto = trim($_POST['monto']);
            $codigo_servicio = trim($_POST['codigo_servicio']);
            $cuentaid = trim($_POST['cuentaid']);
            $medico_honorario = trim($_POST['medico_honorario']); // nombre del medico
            $medico_honorario_id = trim($_POST['medico_honorario_id']); // id del medico
            if (!is_numeric($monto)) {
                echo "<script>" . "Swal.fire({
                        icon: 'error',
                        title: 'El monto debe ser numérico.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vRegistroHonorarios&id=$cuentaid&pid=$pid'+'>ACEPTAR</a>',
                    })" . "</script>";
                break;
            }

            try {
                $nombre_aseguradora2 = $obj->ObtenerAseguradoraID($conx, $id_aseguradora);
                $nombre_aseguradora = "";
                if ($nombre_aseguradora2->num_rows > 0) {
                    while ($as = $nombre_aseguradora2->fetch_array()) {
                        $nombre_aseguradora = $as['nombre_aseguradora'];
                    }
                }
                $update_cargos = $obj->ModificarHonorarioMedico($conx, $especialidad, $monto, $codigo_servicio, $id_aseguradora, $nombre_aseguradora, $medico_honorario, $medico_honorario_id, $id);
                echo "<script>" . "Swal.fire({
                        icon: 'success',
                        title: 'Honorario modificado exitosamente.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vRegistroHonorarios&id=$cuentaid&pid=$pid'+'>ACEPTAR</a>',
                    })" . "</script>";
            } catch (Exception $e) {
                echo "<script>" . "Swal.fire({
                        icon: 'error',
                        title: 'Error al modificar el Honorario.',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: false,
                        html: '<br><a href='+'index.php?acc=vRegistroHonorarios&id=$cuentaid&pid=$pid'+'>ACEPTAR</a>',
                    })" . "</script>";

                $e->getMessage();
            }
            break;
        case 25: //Imprimir detalles de cuenta (Impresora Verde).
            $user = $_SESSION["vsUser"];

            if (array_key_exists('id',$_GET) && $_GET['id']!=""){
                require('./views/cargos/vImprimir_Verde2.php');
            }
            break;
        default:
            # code...
            break;
    }

?>