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
    require('./models/cargosno/mCargosNo.php');

    $obj = new CargosNo();

    switch ($ac_cargosno) {
        case 1: //Mostrar vista general de los cargos.
            $user = $_SESSION["vsUser"];

            function fechaok($estafecha){
                $result_day = substr($estafecha,8,2);
                $result_month = substr($estafecha,5,2);
                $result_year = substr($estafecha,0,4);

                if ($result_month == "01"){
                    $monthinletters = "Enero";
                }

                if ($result_month == "02"){
                    $monthinletters = "Febrero";
                }

                if ($result_month == "03"){
                    $monthinletters = "Marzo";
                }

                if ($result_month == "04"){
                    $monthinletters = "Abril";
                }

                if ($result_month == "05"){
                    $monthinletters = "Mayo";
                }

                if ($result_month == "06"){
                    $monthinletters = "Junio";
                }

                if ($result_month == "07"){
                    $monthinletters = "Julio";
                }

                if ($result_month == "08"){
                    $monthinletters = "Agosto";
                }

                if ($result_month == "09"){
                    $monthinletters = "Septiembre";
                }

                if ($result_month == "10"){
                    $monthinletters = "Octubre";
                }

                if ($result_month == "11"){
                    $monthinletters = "Noviembre";
                }

                if ($result_month == "12"){
                    $monthinletters = "Diciembre";
                }

                return $result_day." de ".$monthinletters." de ".$result_year;
            }

            function unresmas($queryfull){
                $estaquery = $queryfull;

                while($esteresultado = mysqli_fetch_array($estaquery)){
                    $resultado = $esteresultado[0];
                }

                return $resultado;
            }

            $resultado1 = $obj->ObtenerPacienteSinExpID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacientesSinExpID($conx, $pid);

            $resultado2 = $obj->ObtenerCargosPacienteSinExpID($conx, $pid);
            $resgetcuestionarios = $obj->ObtenerCantCargosPacienteSinExpID($conx, $pid);

            if (array_key_exists('pid',$_GET) && $_GET['pid']!=""){
                require('./views/cargosno/vCargosNo.php');
            }else{
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vPacientes_sin_Exp";
                    </script>
                REDIRECT;

                echo $redirect;
            }
            break;

        case 2: //Mostrar formulario para agregar grupo de cuenta.
            $resultado1 = $obj->ObtenerPacienteSinExpID($conx, $pid);
            $respexistencia = $obj->ObtenerCantPacientesSinExpID($conx, $pid);

            if (array_key_exists('pid',$_GET) && $_GET['pid']!=""){
                require("./views/cargosno/vFormAddGrupoCuenta.php");
            }else{
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vPacientes_sin_Exp";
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
                $obj->AgregarCuentaPteSinExp($conx, $pid, $tipodecirugia, $habitacion, $fechacirugia, $fecha, $hora, $user);
                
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
                    html: '<br><a href='+'index.php?acc=vCargosPteSinExp&id=$id'+'>ACEPTAR</a>',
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
                    html: '<br><a href='+'index.php?acc=vCargosNo&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;

        case 4: //Mostrar los cargos de la cuenta.
            $user = $_SESSION["vsUser"];
            $rol = $_SESSION["vsRol"];

            function fechaok($estafecha){
                $result_day = substr($estafecha,8,2);
                $result_month = substr($estafecha,5,2);
                $result_year = substr($estafecha,0,4);

                if ($result_month == "01"){
                    $monthinletters = "Enero";
                }

                if ($result_month == "02"){
                    $monthinletters = "Febrero";
                }

                if ($result_month == "03"){
                    $monthinletters = "Marzo";
                }

                if ($result_month == "04"){
                    $monthinletters = "Abril";
                }

                if ($result_month == "05"){
                    $monthinletters = "Mayo";
                }

                if ($result_month == "06"){
                    $monthinletters = "Junio";
                }

                if ($result_month == "07"){
                    $monthinletters = "Julio";
                }

                if ($result_month == "08"){
                    $monthinletters = "Agosto";
                }

                if ($result_month == "09"){
                    $monthinletters = "Septiembre";
                }

                if ($result_month == "10"){
                    $monthinletters = "Octubre";
                }

                if ($result_month == "11"){
                    $monthinletters = "Noviembre";
                }

                if ($result_month == "12"){
                    $monthinletters = "Diciembre";
                }

                return $result_day." de ".$monthinletters." de ".$result_year;
            }

            function calcage($birthday) {
                list($year, $month, $day) = explode("-", $birthday);
                $currentyear = date("Y");
                $currentmonth = date("m");
                $currentday = date("d");

                if (($month == $currentmonth) && ($day > $currentday)) {
                    $currentyear =($currentyear - 1); 
                }

                if ($month > $currentmonth) {
                    $currentyear =($currentyear - 1); 
                }

                $age = ($currentyear - $year);

                return $age;
            }

            $resultado1 = $obj->ObtenerCargosPacienteSinExpID2($conx, $id);
            $numinfo = $obj->ObtenerCantCargosPacienteSinExpID2($conx, $id);

            while($datoss = $resultado1->fetch_array()){
                $pid = $datoss['pid'];
                $fechacirugia = $datoss['fechacirugia'];
                $tipodecirugia = $datoss['tipodecirugia'];
                $fechayabuena = fechaok($fechacirugia);
                $habitacion = $datoss['habitacion'];
                $activo = $datoss['activo'];
            }

            $resultado2 = $obj->ObtenerPacienteSinExpID($conx, $pid);
            while($info = $resultado2->fetch_array()){
                $nombre1 = $info['nombre1'];
                $nombre2 = $info['nombre2'];
                $apellido1 = $info['apellido1'];
                $apellido2 = $info['apellido2'];
                $fechanac = $info['fechanac'];
            }

            if(array_key_exists('id',$_GET) && $_GET['id'] != ""){
                require('./views/cargosno/vCargosPteSinExp.php');
            }else{
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vPacientes_sin_Exp";
                    </script>
                REDIRECT;

                echo $redirect;
            }
            break;

        case 5: //Mostrar formulario para modificar grupo de cuenta.
            function fechaok($estafecha){
                $result_day = substr($estafecha,8,2);
                $result_month = substr($estafecha,5,2);
                $result_year = substr($estafecha,0,4);

                if ($result_month == "01"){
                    $monthinletters = "Enero";
                }

                if ($result_month == "02"){
                    $monthinletters = "Febrero";
                }

                if ($result_month == "03"){
                    $monthinletters = "Marzo";
                }

                if ($result_month == "04"){
                    $monthinletters = "Abril";
                }

                if ($result_month == "05"){
                    $monthinletters = "Mayo";
                }

                if ($result_month == "06"){
                    $monthinletters = "Junio";
                }

                if ($result_month == "07"){
                    $monthinletters = "Julio";
                }

                if ($result_month == "08"){
                    $monthinletters = "Agosto";
                }

                if ($result_month == "09"){
                    $monthinletters = "Septiembre";
                }

                if ($result_month == "10"){
                    $monthinletters = "Octubre";
                }

                if ($result_month == "11"){
                    $monthinletters = "Noviembre";
                }

                if ($result_month == "12"){
                    $monthinletters = "Diciembre";
                }

                return $result_day." de ".$monthinletters." de ".$result_year;
            }

            $resultado1 = $obj->ObtenerCargosPacienteSinExpID2($conx, $id);
            $resdatos = $obj->ObtenerCantCargosPacienteSinExpID2($conx, $id);

            if(array_key_exists('id',$_GET) && $_GET['id'] != ""){
                require("./views/cargosno/vFormModGrupoCuenta.php");
            }else{
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vCargosNo&pid=$pid";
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

                $obj->ModificarCuentaPteSinExp($conx, $tipodecirugia, $habitacion, $fechacirugia, $id);

    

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

                    html: '<br><a href='+'index.php?acc=vCargosNo&pid=$pid'+'>ACEPTAR</a>',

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

                    html: '<br><a href='+'index.php?acc=vCargosNo&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 7: //Eliminar Cuenta de cargos de PTE sin Expediente.

            if(array_key_exists('id',$_GET) && $_GET['id']!=""){

                $resultado1 = $obj->ObtenerPIDPacSinExp($conx, $id);

                while ($datos = $resultado1->fetch_array()) {

                    $pid = $datos['pid'];

                }



                $obj->EliminarCargos3($conx, $id);

                $obj->EliminarCargos2($conx, $id);

                $obj->EliminarCargos($conx, $id);



                echo "<script>"."window.location.replace('index.php?acc=vCargosNo&pid=$pid');"."</script>";

            }

            break;

        case 8: //Imprimir detalles de cuenta (Impresora Azul).

            $user = $_SESSION["vsUser"];



            function fechaok($estafecha){

                $result_day = substr($estafecha,8,2);

                $result_month = substr($estafecha,5,2);

                $result_year = substr($estafecha,0,4);



                if ($result_month == "01"){

                    $monthinletters = "Enero";

                }

                if ($result_month == "02"){

                    $monthinletters = "Febrero";

                }

                if ($result_month == "03"){

                    $monthinletters = "Marzo";

                }

                if ($result_month == "04"){

                    $monthinletters = "Abril";

                }

                if ($result_month == "05"){

                    $monthinletters = "Mayo";

                }

                if ($result_month == "06"){

                    $monthinletters = "Junio";

                }

                if ($result_month == "07"){

                    $monthinletters = "Julio";

                }

                if ($result_month == "08"){

                    $monthinletters = "Agosto";

                }

                if ($result_month == "09"){

                    $monthinletters = "Septiembre";

                }

                if ($result_month == "10"){

                    $monthinletters = "Octubre";

                }

                if ($result_month == "11"){

                    $monthinletters = "Noviembre";

                }

                if ($result_month == "12"){

                    $monthinletters = "Diciembre";

                }



                return $result_day." de ".$monthinletters." de ".$result_year;

            }



            function calcage($birthday) {

                list($year, $month, $day) = explode("-", $birthday);

                $currentyear = date("Y");

                $currentmonth = date("m");

                $currentday = date("d");

                if (($month == $currentmonth) && ($day > $currentday)) {

                    $currentyear =($currentyear - 1); 

                }

                if ($month > $currentmonth) {

                    $currentyear =($currentyear - 1); 

                }

                $age = ($currentyear - $year);

                return $age;

            }



            function fechanice($fecha){

                list($a, $m, $d) = explode("-", $fecha);

                $fecha = $d."-".$m."-".$a;

                return $fecha; 

            }



            if (array_key_exists('id',$_GET) && $_GET['id']!=""){

                require('./views/cargosno/vImprimir_Azul1.php');

            }

            break;

        case 9: //Imprimir detalles de cuenta (Impresora Roja).

            $user = $_SESSION["vsUser"];



            function fechaok($estafecha){

                $result_day = substr($estafecha,8,2);

                $result_month = substr($estafecha,5,2);

                $result_year = substr($estafecha,0,4);



                if ($result_month == "01"){

                    $monthinletters = "Enero";

                }

                if ($result_month == "02"){

                    $monthinletters = "Febrero";

                }

                if ($result_month == "03"){

                    $monthinletters = "Marzo";

                }

                if ($result_month == "04"){

                    $monthinletters = "Abril";

                }

                if ($result_month == "05"){

                    $monthinletters = "Mayo";

                }

                if ($result_month == "06"){

                    $monthinletters = "Junio";

                }

                if ($result_month == "07"){

                    $monthinletters = "Julio";

                }

                if ($result_month == "08"){

                    $monthinletters = "Agosto";

                }

                if ($result_month == "09"){

                    $monthinletters = "Septiembre";

                }

                if ($result_month == "10"){

                    $monthinletters = "Octubre";

                }

                if ($result_month == "11"){

                    $monthinletters = "Noviembre";

                }

                if ($result_month == "12"){

                    $monthinletters = "Diciembre";

                }



                return $result_day." de ".$monthinletters." de ".$result_year;

            }



            function calcage($birthday) {

                list($year, $month, $day) = explode("-", $birthday);

                $currentyear = date("Y");

                $currentmonth = date("m");

                $currentday = date("d");

                if (($month == $currentmonth) && ($day > $currentday)) {

                    $currentyear =($currentyear - 1); 

                }

                if ($month > $currentmonth) {

                    $currentyear =($currentyear - 1); 

                }

                $age = ($currentyear - $year);

                return $age;

            }

            

            function fechanice($fecha){

                list($a, $m, $d) = explode("-", $fecha);

                $fecha = $d."-".$m."-".$a;

                return $fecha; 

            }



            if (array_key_exists('id',$_GET) && $_GET['id']!=""){

                require('./views/cargosno/vImprimir_Roja1.php');

            }

            break;

        case 10: //Cambiar Estado de la cuenta de cargos (Abierta/Cerrada).

            require('./views/cargosno/vFormModEstado.php');

            break;

        case 11: //Realizar la Modificación de Estado de la cuenta.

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

                    top.location.href="index.php?acc=vCargosNo&pid=$pid";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        case 12:
            $rol = $_SESSION["vsRol"];

            $resultado1 = $obj->ObtenerCargosPacienteSinExpID2($conx, $id);
            $resdatos = $obj->ObtenerCantCargosPacienteSinExpID2($conx, $id);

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

            $resultado2 = $obj->ObtenerPacienteSinExpID($conx, $pid);
            while($data = $resultado2->fetch_array()){
                $nombre = $data['nombre1']." ".$data['nombre2']." ".$data['apellido1']." ".$data['apellido2'];
            }

            require('./views/cargosno/vFormAddDescuentosCargosNo.php');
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
                $obj->AgregarDescuentosCuentaCargosNo($conx, $des1, $desval1, $des2, $desval2, $des3, $desval3, $des4, $desval4, $des5, $desval5, $des6, $desval6, $des7, $desval7, $doexlab, $doexgab, $dohonorarios, $dootroscargos, $dosumar1, $dosumar2, $dosumar3, $dosumar4, $dosumar5, $dosumar6, $dosumar7, $id);

                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vCargosPteSinExp&id=$id";
                    </script>
                REDIRECT;

                echo $redirect;
            } catch (Exception $e) {
                $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="index.php?acc=vCargosPteSinExp&id=$id";
                    </script>
                REDIRECT;

                echo $redirect;
                
                $e->getMessage();
            }
            break;

        case 14: //Ver Devoluciones.
            $user = $_SESSION["vsUser"];

            function fechaok($estafecha){
                $result_day = substr($estafecha,8,2);
                $result_month = substr($estafecha,5,2);
                $result_year = substr($estafecha,0,4);

                if ($result_month == "01"){
                    $monthinletters = "Enero";
                }

                if ($result_month == "02"){

                    $monthinletters = "Febrero";

                }

                if ($result_month == "03"){

                    $monthinletters = "Marzo";

                }

                if ($result_month == "04"){

                    $monthinletters = "Abril";

                }

                if ($result_month == "05"){

                    $monthinletters = "Mayo";

                }

                if ($result_month == "06"){

                    $monthinletters = "Junio";

                }

                if ($result_month == "07"){

                    $monthinletters = "Julio";

                }

                if ($result_month == "08"){

                    $monthinletters = "Agosto";

                }

                if ($result_month == "09"){

                    $monthinletters = "Septiembre";

                }

                if ($result_month == "10"){

                    $monthinletters = "Octubre";

                }

                if ($result_month == "11"){

                    $monthinletters = "Noviembre";

                }

                if ($result_month == "12"){

                    $monthinletters = "Diciembre";

                }



                return $result_day." de ".$monthinletters." de ".$result_year;

            }

            require('./views/cargosno/vDevolucionesCuentaCargosNo.php');
            break;

        case 15: //Formulario Registrar Abono.

            function fechaok($estafecha){

                $result_day = substr($estafecha,8,2);

                $result_month = substr($estafecha,5,2);

                $result_year = substr($estafecha,0,4);



                if ($result_month == "01"){

                    $monthinletters = "Enero";

                }

                if ($result_month == "02"){

                    $monthinletters = "Febrero";

                }

                if ($result_month == "03"){

                    $monthinletters = "Marzo";

                }

                if ($result_month == "04"){

                    $monthinletters = "Abril";

                }

                if ($result_month == "05"){

                    $monthinletters = "Mayo";

                }

                if ($result_month == "06"){

                    $monthinletters = "Junio";

                }

                if ($result_month == "07"){

                    $monthinletters = "Julio";

                }

                if ($result_month == "08"){

                    $monthinletters = "Agosto";

                }

                if ($result_month == "09"){

                    $monthinletters = "Septiembre";

                }

                if ($result_month == "10"){

                    $monthinletters = "Octubre";

                }

                if ($result_month == "11"){

                    $monthinletters = "Noviembre";

                }

                if ($result_month == "12"){

                    $monthinletters = "Diciembre";

                }



                return $result_day." de ".$monthinletters." de ".$result_year;

            }



            function unresmas($queryfull){

                $estaquery = $queryfull;

                while($esteresultado = mysqli_fetch_array($estaquery)){

                    $resultado = $esteresultado[0];

                }

                

                return $resultado;

            }



            $resultado1 = $obj->ObtenerCargosPacienteSinExpID2($conx, $id);

            $resgetinfo = $obj->ObtenerCantCargosPacienteSinExpID2($conx, $id);



            while($datoss = $resultado1->fetch_array()){

                $pid = $datoss['pid'];

                $fechacirugia = $datoss['fechacirugia'];

                $tipodecirugia = $datoss['tipodecirugia'];

                $fechayabuena = fechaok($fechacirugia);



                $habitacion = $datoss['habitacion'];



                $activo = $datoss['activo'];

            }



            $resultado2 = $obj->ObtenerPacienteSinExpID($conx, $pid);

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



            require('./views/cargosno/vRegistrarAbonoCargosNo.php');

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

                        top.location.href="index.php?acc=vCargosPteSinExp&id=$factura";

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

                        top.location.href="index.php?acc=vCargosPteSinExp&id=$factura";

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

                        top.location.href="index.php?acc=vCargosPteSinExp&id=$factura";

                    </script>

                REDIRECT;

                echo $redirect;

            }

            break;

        case 17: //Ver abonos de cuenta.

            $esteusuario = $_SESSION["vsUser"];



            function fechaok($estafecha){

                $result_day = substr($estafecha,8,2);

                $result_month = substr($estafecha,5,2);

                $result_year = substr($estafecha,0,4);



                if ($result_month == "01"){

                    $monthinletters = "Enero";

                }

                if ($result_month == "02"){

                    $monthinletters = "Febrero";

                }

                if ($result_month == "03"){

                    $monthinletters = "Marzo";

                }

                if ($result_month == "04"){

                    $monthinletters = "Abril";

                }

                if ($result_month == "05"){

                    $monthinletters = "Mayo";

                }

                if ($result_month == "06"){

                    $monthinletters = "Junio";

                }

                if ($result_month == "07"){

                    $monthinletters = "Julio";

                }

                if ($result_month == "08"){

                    $monthinletters = "Agosto";

                }

                if ($result_month == "09"){

                    $monthinletters = "Septiembre";

                }

                if ($result_month == "10"){

                    $monthinletters = "Octubre";

                }

                if ($result_month == "11"){

                    $monthinletters = "Noviembre";

                }

                if ($result_month == "12"){

                    $monthinletters = "Diciembre";

                }



                return $result_day." de ".$monthinletters." de ".$result_year;

            }



            function fechanice($fecha){

                list($a, $m, $d) = explode("-", $fecha);

                $fecha = $d."-".$m."-".$a;

                return $fecha; 

            }



            function unresmas($queryfull){

                $estaquery = $queryfull;

                while($esteresultado = mysqli_fetch_array($estaquery)){

                    $resultado = $esteresultado[0];

                }

                

                return $resultado;

            }



            require('./views/cargosno/vVerAbonosCargosNo.php');

            break;

        case 18: //Borrar abono de cuenta en cargosno.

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

                

                $obj->EliminarAbonosCargosNo($conx, $pagoaborrar);

            } // del if($resinfopago



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vCargosPteSinExp&id=$factura";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        case 19: //Imprimir detalles de cuenta (Impresora Verde).
            $user = $_SESSION["vsUser"];

            function fechaok($estafecha){
                $result_day = substr($estafecha,8,2);
                $result_month = substr($estafecha,5,2);
                $result_year = substr($estafecha,0,4);

                if ($result_month == "01"){
                    $monthinletters = "Enero";
                }

                if ($result_month == "02"){
                    $monthinletters = "Febrero";
                }

                if ($result_month == "03"){
                    $monthinletters = "Marzo";
                }

                if ($result_month == "04"){
                    $monthinletters = "Abril";
                }

                if ($result_month == "05"){
                    $monthinletters = "Mayo";
                }

                if ($result_month == "06"){
                    $monthinletters = "Junio";
                }

                if ($result_month == "07"){
                    $monthinletters = "Julio";
                }

                if ($result_month == "08"){
                    $monthinletters = "Agosto";
                }

                if ($result_month == "09"){
                    $monthinletters = "Septiembre";
                }

                if ($result_month == "10"){
                    $monthinletters = "Octubre";
                }

                if ($result_month == "11"){
                    $monthinletters = "Noviembre";
                }

                if ($result_month == "12"){
                    $monthinletters = "Diciembre";
                }

                return $result_day." de ".$monthinletters." de ".$result_year;
            }

            function calcage($birthday) {
                list($year, $month, $day) = explode("-", $birthday);
                $currentyear = date("Y");
                $currentmonth = date("m");
                $currentday = date("d");

                if (($month == $currentmonth) && ($day > $currentday)) {
                    $currentyear =($currentyear - 1); 
                }

                if ($month > $currentmonth) {
                    $currentyear =($currentyear - 1); 
                }

                $age = ($currentyear - $year);
                return $age;
            }

            function fechanice($fecha){
                list($a, $m, $d) = explode("-", $fecha);
                $fecha = $d."-".$m."-".$a;
                return $fecha; 
            }

            if (array_key_exists('id',$_GET) && $_GET['id']!=""){
                require('./views/cargosno/vImprimir_Verde1.php');
            }
            break;

        default:

            # code...

            break;

    }

?>