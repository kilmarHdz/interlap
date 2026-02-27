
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

    require_once("./models/autocompletar/mAutocompletar.php");



    $obj = new Autocompletar();

    switch ($ac_autocompletar) {

        case 1: //Mostrar Hallazgos Operatorios.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if ($rol == 1 || $rol == 2 || $rol == 9 || $rol == 12) {

                require("./views/autocompletar/vHallazgos.php");

            }elseif ($rol == 5 || $rol == 6) {

                require("./views/autocompletar/vHallazgos_Medicos.php");

            }else if(($rol == 11 && ($medico_asoc == 0 || $medico_asoc == "")) || $rol == 16){
                require("./views/autocompletar/vHallazgosSecretarial.php");
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
                while ($data = $resultado9->fetch_array()) {
                    $user = $data['login'];
                }
                
                $id_medico = $medico_asoc;

                require("./views/autocompletar/vHallazgosSecretarial2.php");
            }

            break;

        case 2: //Formulario Add Hallazgos

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }

            require("./views/autocompletar/vFormAddHallazgos.php");

            break;

        case 3: //Insertar en la tabla de Hallazgos.

            $nombre = trim($_POST['nombre']);

            $detalle = trim($_POST['detalle']);

            $categoria = trim($_POST['categoria']);

            $creado_por = trim($_POST['creado_por']);

            $rol = trim($_POST['rol']);



            try {

                $obj->IngresarHallazgo($conx, $nombre, $detalle, $categoria, $creado_por, $rol);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Hallazgo agregado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHallazgos'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Hallazgo.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHallazgos'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 4: //Formulario Mod especialidad de Hallazgos.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION['vsIdMedico'];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if ($rol == 1 || $rol == 2 || $rol == 9) {

                require("./views/autocompletar/vModCategoria.php");

            }elseif ($rol == 5 || $rol == 6) {

                require("./views/autocompletar/vModCategoriaMed.php");

            }elseif ($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")) {

                require("./views/autocompletar/vModCategoriaSecretarial.php");

            }

            break;

        case 5: //Modificar especialidad de Hallazgos.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $categoria = trim($_POST['categoria']);



            try {

                $obj->ModificarCatHallazgo($conx, $categoria, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vHallazgos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vHallazgos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 6: //Formulario Mod Hallazgos.

            $resultado = $obj->ObtenerHallazgosID($conx, $id);

            require("./views/autocompletar/vFormModHallazgos.php");

            break;

        case 7: //Actualizar en la tabla de Hallazgos.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $nombre = trim($_POST['nombre']);

            $detalle = trim($_POST['detalle']);



            try {

                $obj->ModificarHallazgo($conx, $nombre, $detalle, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Hallazgo modificado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHallazgos'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Hallazgo.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vHallazgos'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 8: //Eliminar un Hallazgo.

            $obj->EliminarHallazgo($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vHallazgos');"."</script>";

            break;

        case 9:

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if ($rol == 1 || $rol == 2 || $rol == 9 || $rol == 12) {

                require("./views/autocompletar/vTecnicas.php");

            }elseif ($rol == 5 || $rol == 6) {

                require("./views/autocompletar/vTecnicas_Medicos.php");

            }else if(($rol == 11 && ($medico_asoc == 0 || $medico_asoc == "")) || $rol == 16){
                require("./views/autocompletar/vTecnicasSecretarial.php");
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
                while ($data = $resultado9->fetch_array()) {
                    $user = $data['login'];
                }
                
                $id_medico = $medico_asoc;

                require("./views/autocompletar/vTecnicasSecretarial2.php");
            }

            break;

        case 10: //Formulario Mod especialidad de Tecnicas.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION['vsIdMedico'];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if ($rol == 1 || $rol == 2 || $rol == 9) {

                require("./views/autocompletar/vModCatTecnica.php");

            }elseif ($rol == 5 || $rol == 6) {

                require("./views/autocompletar/vModCatTecnicaMed.php");

            }elseif ($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")) {

                require("./views/autocompletar/vModCatTecnicaSecretarial.php");

            }

            break;

        case 11: //Modificar especialidad de tecnicas.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $categoria = trim($_POST['categoria']);



            try {

                $obj->ModificarCatTecnica($conx, $categoria, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vTecnicas";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vTecnicas";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 12: //Formulario Add Técnicas.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }

            require("./views/autocompletar/vFormAddTecnicas.php");

            break;

        case 13: //Insertar en la tabla de Técnicas.

            $nombre = trim($_POST['nombre']);

            $detalle = trim($_POST['detalle']);

            $categoria = trim($_POST['categoria']);

            $creado_por = trim($_POST['creado_por']);

            $rol = trim($_POST['rol']);



            try {

                $obj->IngresarTecnica($conx, $nombre, $detalle, $categoria, $creado_por, $rol);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Técnica agregada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vTecnicas'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Técnica.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vTecnicas'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 14: //Formulario Mod Técnicas.

            $resultado = $obj->ObtenerTecnicasID($conx, $id);

            require("./views/autocompletar/vFormModTecnica.php");

            break;

        case 15: //Actualizar en la tabla de Tecnicas.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $nombre = trim($_POST['nombre']);

            $detalle = trim($_POST['detalle']);



            try {

                $obj->ModificarTecnica($conx, $nombre, $detalle, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Técnica modificada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vTecnicas'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Técnica.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vTecnicas'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 16: //Eliminar un Técnica.

            $obj->EliminarTecnica($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vTecnicas');"."</script>";

            break;

        case 17: //Mostrar Consentimientos.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if ($rol == 1 || $rol == 2 || $rol == 9 || $rol == 12) {

                include("./views/autocompletar/vConsentimientos.php");

            }elseif ($rol == 5 || $rol == 6) {

                include("./views/autocompletar/vConsentimientos_Medicos.php");

            }else if(($rol == 11 && ($medico_asoc == 0 || $medico_asoc == "")) || $rol == 16){
                require("./views/autocompletar/vConsentimientosSecretarial.php");
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
                while ($data = $resultado9->fetch_array()) {
                    $user = $data['login'];
                }
                
                $id_medico = $medico_asoc;

                require("./views/autocompletar/vConsentimientosSecretarial2.php");
            }

            break;

        case 18: //Mostrar formulario para agregar un Consentimiento.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }

            require("./views/autocompletar/vFormAddConsentimiento.php");

            break;

        case 19: //Insertar en la tabla de consentimientos_auto.

            $nombre = trim($_POST['nombre']);

            $consisteen = trim($_POST['consisteen']);

            $complicacion = trim($_POST['complicaciones']);

            $categoria = trim($_POST['categoria']);

            $creado_por = trim($_POST['creado_por']);

            $rol = trim($_POST['rol']);



            try {

                $obj->IngresarConsentimiento($conx, $nombre, $consisteen, $complicacion, $categoria, $creado_por, $rol);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Consentimiento agregado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vConsentimiento'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Consentimiento.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vConsentimiento'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 20: //Formulario Mod Consentimiento.

            $resultado = $obj->ObtenerconsentimientoID($conx, $id);

            require("./views/autocompletar/vFormModConsentimiento.php");

            break;

        case 21: //Actualizar en la tabla consentimientos_auto.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $nombre = trim($_POST['nombre']);

            $consisteen = trim($_POST['consisteen']);

            $complicacion = trim($_POST['complicacion']);



            try {

                $obj->ModificarConsentimiento($conx, $nombre, $consisteen, $complicacion, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Consentimiento modificado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vConsentimiento'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Consentimiento.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vConsentimiento'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 22: //Eliminar Consentimiento.

            $obj->EliminarConsentimiento($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vConsentimiento');"."</script>";

            break;

        case 23: //Ver toda la información del consentimiento.

            $resultado = $obj->ObtenerconsentimientoID($conx, $id);

            $resdatos = $obj->ObtenerCantConsentimientoID($conx, $id);

            require("./views/autocompletar/vVerConsentimiento.php");

            break;

        case 24: //Formulario Mod especialidad de Consentimiento.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if ($rol == 1 || $rol == 2 || $rol == 9) {

                require("./views/autocompletar/vModCatConsentimiento.php");

            }elseif ($rol == 5 || $rol == 6) {

                require("./views/autocompletar/vModCatConsentimientoMed.php");

            }elseif ($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")) {

                require("./views/autocompletar/vModCatConsentimientoSecretarial.php");

            }

            break;

        case 25: //Modificar especialidad de Consentimiento.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $categoria = trim($_POST['categoria']);



            try {

                $obj->ModificarCatConsentimiento($conx, $categoria, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vConsentimiento";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vConsentimiento";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        //----------------------------------------------------------------RECETAS RÁPIDAS-----------------------------------------------------------------

        case 26: //Mostras Recetas.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if ($rol == 1 || $rol == 2 || $rol == 9 || $rol == 12) {

                include("./views/autocompletar/vRecetas.php");

            }elseif ($rol == 5 || $rol == 6) {

                include("./views/autocompletar/vRecetas_Medicos.php");

            }else if(($rol == 11 && ($medico_asoc == 0 || $medico_asoc == "")) || $rol == 16){
                require("./views/autocompletar/vRecetasSecretarial.php");
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
                while ($data = $resultado9->fetch_array()) {
                    $user = $data['login'];
                }
                
                $id_medico = $medico_asoc;

                require("./views/autocompletar/vRecetasSecretarial2.php");
            }

            

            break;

        case 27: //Mostrar formulario para agregar una receta.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }

            require("./views/autocompletar/vFormAddRecetas.php");

            break;

        case 28: //Insertar los datos del formulario de receta en la base de datos.

            $nombre = trim($_POST['nombre']);

            $detalle = trim($_POST['detalle']);

            $categoria = trim($_POST['categoria']);

            $creado_por = trim($_POST['creado_por']);

            



            if($creado_por == ""){

                $rol = trim($_POST['rol']);

                $creado_por = $_SESSION["vsUser"];

            }else{

                $rol = 5;

            }



            try {

                $obj->IngresarReceta($conx, $nombre, $detalle, $categoria, $creado_por, $rol);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Receta agregada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vRecetas'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar Receta.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vRecetas'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 29: //Mostrar formulario para modificar una receta.

            $resultado = $obj->ObtenerRecetasID($conx, $id);

            require("./views/autocompletar/vFormModRecetas.php");

            break;

        case 30: //Modificar los datos de la receta en la base de datos.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $nombre = trim($_POST['nombre']);

            $detalle = trim($_POST['detalle']);



            try {

                $obj->ModificarReceta($conx, $nombre, $detalle, $id);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Receta modificada exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vRecetas'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar Receta.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vRecetas'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 31: //Formulario Mod especialidad de Recetas.

            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];

            $medico_asoc = $_SESSION["vsIdMedico"];

            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            if ($rol == 1 || $rol == 2 || $rol == 9) {

                require("./views/autocompletar/vModCatReceta.php");

            }elseif ($rol == 5 || $rol == 6) {

                require("./views/autocompletar/vModCatRecetaMed.php");

            }elseif ($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")) {

                require("./views/autocompletar/vModCatRecetaSecretarial.php");

            }

            break;

        case 32: //Actualizar especialidad de recetas.

            $id = trim($_POST['id']);

            $id = (int)($id);

            $categoria = trim($_POST['categoria']);



            try {

                $obj->ModificarCatReceta($conx, $categoria, $id);

                

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vRecetas";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vRecetas";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 33: //Eliminar Receta Rápida.

            $obj->EliminarReceta($conx, $id);

            echo "<script>"."window.location.replace('index.php?acc=vRecetas');"."</script>";

            break;

        case 34: //Ver toda la información del hallazgo.

            $resultado = $obj->ObtenerHallazgosID($conx, $id);

            $resdatos = $obj->ObtenerCantHallazgosID($conx, $id);

            require("./views/autocompletar/vVerHallazgo.php");

            break;

        case 35: //Ver toda la información de la técnica.

            $resultado = $obj->ObtenerTecnicasID($conx, $id);

            $resdatos = $obj->ObtenerCantTecnicasID($conx, $id);

            require("./views/autocompletar/vVerTecnica.php");

            break;

        case 36: //Ver toda la información de la receta.

            $resultado = $obj->ObtenerRecetasID($conx, $id);

            $resdatos = $obj->ObtenerCantRecetasID($conx, $id);

            require("./views/autocompletar/vVerReceta.php");

            break;

        default:

            # code...

            break;

    }

?>