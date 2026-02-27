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
    require("./models/pacientes/mAdd.php");

    $obj = new AddPaciente();
    switch ($ac_add_pac) {
        case 1://Vista del Formulario.
            $medico_asoc = $_SESSION['vsIdMedico'];
            $rol = $_SESSION['vsRol'];
            $user = $_SESSION['vsUser'];

            $resultado3 = $obj->ObtenerPacientes($conx);
            $resultado4 = $obj->ObtenerDepartamentosDte($conx);
            $resultado5 = $obj->ObtenerPrefijos($conx);
            $resultado6 = $obj->ObtenerPrefijos($conx);
            $resultado7 = $obj->ObtenerPrefijos($conx);

            if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 10 || $rol == 12 || $rol == 15 || $rol == 16 || ($rol == 11 && ($medico_asoc == 0 || $medico_asoc == ""))){
                require("./views/pacientes/vAdd.php");
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                require("./views/pacientes/vAdd2.php");
            }else if($rol == 5 || $rol == 6){
                //Obtener nombre del médico loggeado para que sea el mismo del Médico Principal.
                $resultado8 = $obj->ObtenerUsuarioMedico($conx, $user);
                while ($data = $resultado8->fetch_array()) {
                    $nombre_medico = $data['nombre'];
                }

                require("./views/pacientes/vAdd2.php");
            }else if($rol == 3 || $rol == 4 || $rol == 14){
                require("./views/pacientes/vAdd.php");
            }
            break;
        case 2://Insertar datos del formulario en la tabla Pacientes.
            $medico_asoc = $_SESSION['vsIdMedico'];
            $rol = $_SESSION['vsRol'];
            $user = $_SESSION['vsUser'];

            $nombre1 = trim($_POST['nombre1']);
            $apellido1 = trim($_POST['apellido1']);
            $fechanac = trim($_POST['fechanac']);
            $sexo = trim($_POST['sexo']);
            $direccion = trim($_POST['direccion']);
            $prefijo1 = trim($_POST['prefijo1']);
            $telefono = trim($_POST['telefono']);
            $email = trim($_POST['email']);
            $prefijo2 = trim($_POST['prefijo2']);
            $celular = trim($_POST['celular']);
            $expediente = trim($_POST['expediente']);
            $referidopor = trim($_POST['referidopor']);
            $referidoporespecifique = trim($_POST['referidoporespecifique']);
            $pais = trim($_POST['pais']);
            $codigopostal = trim($_POST['codigopostal']);
            $departamento1 = trim($_POST['departamento_ss']);
            $departamento2 = trim($_POST['departamento_hn']);
            $departamento3 = trim($_POST['departamento_nc']);
            $departamento4 = trim($_POST['departamento_gt']);
            $departamento5 = trim($_POST['departamento_us']);
            $departamento6 = trim($_POST['departamento_otros']);

            $departamentos = [$departamento1, $departamento2, $departamento3, $departamento4, $departamento5, $departamento6];

            foreach ($departamentos as $dep) {
                if ($dep != "") {
                    $departamento = $dep;
                    break;
                }else{
                    $departamento = "";
                }
            }

            $ciudad = trim($_POST['ciudad']);
            $prefijo3 = trim($_POST['prefijo3']);
            $teloficina = trim($_POST['teloficina']);
            $ocupacion = trim($_POST['ocupacion']);
            $doc = trim($_POST['doc']);
            $numdoc = trim($_POST['numdoc']);
            $nit = trim($_POST['nit']);
            $nrf = trim($_POST['nrf']);
            $giro = trim($_POST['giro']);
            $limite = trim($_POST['limite']);
            $plazomaximo = trim($_POST['plazomaximo']);
            $seguro = trim($_POST['seguro']);
            $certificado = trim($_POST['certificado']);
            $poliza = trim($_POST['poliza']);
            $contratante = trim($_POST['contratante']);
            $elseguro = trim($_POST['elseguro']);
            $asesor = trim($_POST['asesor']);
            $medicoprincipal = trim($_POST['medicoprincipal']);
            $medicoprincipal_user = trim($_POST['medicoprincipal_user']);
            $pac_privado = trim($_POST['pac_privado']);
            $medico_nombre = trim($_POST['medico_nombre']);
            $id_medico = trim($_POST['medico_id']);
            $registrofecha = date("Y-m-d");
            $registrohora = date("H:i");

            $nombrecompleto = "$nombre1 $apellido1";

            if($pais == "SVAAA"){
                if($departamento == "01"){
                    $municipio = trim($_POST['municipio1']);
                }else if($departamento == "02"){
                    $municipio = trim($_POST['municipio2']);
                }else if($departamento == "03"){
                    $municipio = trim($_POST['municipio3']);
                }else if($departamento == "04"){
                    $municipio = trim($_POST['municipio4']);
                }else if($departamento == "05"){
                    $municipio = trim($_POST['municipio5']);
                }else if($departamento == "06"){
                    $municipio = trim($_POST['municipio6']);
                }else if($departamento == "07"){
                    $municipio = trim($_POST['municipio7']);
                }else if($departamento == "08"){
                    $municipio = trim($_POST['municipio8']);
                }else if($departamento == "09"){
                    $municipio = trim($_POST['municipio9']);
                }else if($departamento == "10"){
                    $municipio = trim($_POST['municipio10']);
                }else if($departamento == "11"){
                    $municipio = trim($_POST['municipio11']);
                }else if($departamento == "12"){
                    $municipio = trim($_POST['municipio12']);
                }else if($departamento == "13"){
                    $municipio = trim($_POST['municipio13']);
                }else if($departamento == "14"){
                    $municipio = trim($_POST['municipio14']);
                }
            }

            if($telefono == ""){
                $prefijo1 = "";
            }else{
                $prefijo1 = $prefijo1;
            }

            if($celular == ""){
                $prefijo2 = "";
            }else{
                $prefijo2 = $prefijo2;
            }

            if($teloficina == ""){
                $prefijo3 = "";
            }else{
                $prefijo3 = $prefijo3;
            }

            if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 10 || $rol == 15 || ($rol == 11 && ($medico_asoc == 0 || $medico_asoc == ""))){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medicoprincipal_user);
                while ($data = $resultado9->fetch_array()) {
                    $id = $data['id'];
                }

                if($pac_privado == "s"){
                    if($pais == "SVAAA"){
                        $resultado20 = $obj->ObtenerDepartamentosDteCodigo($conx, $departamento);
                        while ($data20 = $resultado20->fetch_array()) {
                            $id_depto = $data20['id'];
                            $nombre_depto = $data20['nombre'];
                        }

                        $resultado21 = $obj->ObtenerMunicipiosDteCodigo($conx, $id_depto, $municipio);
                        while ($data21 = $resultado21->fetch_array()) {
                            $nombre_muni = $data21['nombre'];
                        }

                        $resultado1 = $obj->IngresarPaciente($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $nombre_depto, $codigopostal, $nombre_muni, $municipio, $departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $pac_privado, $id);
                    }else{
                        $resultado1 = $obj->IngresarPaciente($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, '00', '00', $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $pac_privado, $id);
                    }
                }else{
                    if($pais == "SVAAA"){
                        $resultado20 = $obj->ObtenerDepartamentosDteCodigo($conx, $departamento);
                        while ($data20 = $resultado20->fetch_array()) {
                            $id_depto = $data20['id'];
                            $nombre_depto = $data20['nombre'];
                        }

                        $resultado21 = $obj->ObtenerMunicipiosDteCodigo($conx, $id_depto, $municipio);
                        while ($data21 = $resultado21->fetch_array()) {
                            $nombre_muni = $data21['nombre'];
                        }

                        $resultado1 = $obj->IngresarPaciente3($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $nombre_depto, $codigopostal, $nombre_muni, $municipio, $departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $pac_privado);
                    }else{
                        $resultado1 = $obj->IngresarPaciente3($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, '00', '00', $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $pac_privado);
                    }
                }
            }else if($rol == 5 || $rol == 6){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $user);
                while ($data = $resultado9->fetch_array()) {
                    $id = $data['id'];
                }

                if($pais == "SVAAA"){
                    $resultado20 = $obj->ObtenerDepartamentosDteCodigo($conx, $departamento);
                    while ($data20 = $resultado20->fetch_array()) {
                        $id_depto = $data20['id'];
                        $nombre_depto = $data20['nombre'];
                    }

                    $resultado21 = $obj->ObtenerMunicipiosDteCodigo($conx, $id_depto, $municipio);
                    while ($data21 = $resultado21->fetch_array()) {
                        $nombre_muni = $data21['nombre'];
                    }

                    $resultado1 = $obj->IngresarPaciente2($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $nombre_depto, $codigopostal, $nombre_muni, $municipio, $departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $id);
                }else{
                    $resultado1 = $obj->IngresarPaciente2($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, '00', '00', $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $id);
                }
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                if($pais == "SVAAA"){
                    $resultado20 = $obj->ObtenerDepartamentosDteCodigo($conx, $departamento);
                    while ($data20 = $resultado20->fetch_array()) {
                        $id_depto = $data20['id'];
                        $nombre_depto = $data20['nombre'];
                    }

                    $resultado21 = $obj->ObtenerMunicipiosDteCodigo($conx, $id_depto, $municipio);
                    while ($data21 = $resultado21->fetch_array()) {
                        $nombre_muni = $data21['nombre'];
                    }

                    $resultado1 = $obj->IngresarPaciente2($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $nombre_depto, $codigopostal, $nombre_muni, $municipio, $departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $id_medico);
                }else{
                    $resultado1 = $obj->IngresarPaciente2($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, '00', '00', $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $id_medico);
                }
            }else if($rol == 3){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medicoprincipal_user);
                while ($data = $resultado9->fetch_array()) {
                    $id = $data['id'];
                }

                if($pac_privado == "s"){
                    if($pais == "SVAAA"){
                        $resultado20 = $obj->ObtenerDepartamentosDteCodigo($conx, $departamento);
                        while ($data20 = $resultado20->fetch_array()) {
                            $id_depto = $data20['id'];
                            $nombre_depto = $data20['nombre'];
                        }

                        $resultado21 = $obj->ObtenerMunicipiosDteCodigo($conx, $id_depto, $municipio);
                        while ($data21 = $resultado21->fetch_array()) {
                            $nombre_muni = $data21['nombre'];
                        }

                        $resultado1 = $obj->IngresarPaciente($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $nombre_depto, $codigopostal, $nombre_muni, $municipio, $departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $pac_privado, $id);
                    }else{
                        $resultado1 = $obj->IngresarPaciente($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, '00', '00', $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $pac_privado, $id);
                    }
                }else{
                    if($pais == "SVAAA"){
                        $resultado20 = $obj->ObtenerDepartamentosDteCodigo($conx, $departamento);
                        while ($data20 = $resultado20->fetch_array()) {
                            $id_depto = $data20['id'];
                            $nombre_depto = $data20['nombre'];
                        }

                        $resultado21 = $obj->ObtenerMunicipiosDteCodigo($conx, $id_depto, $municipio);
                        while ($data21 = $resultado21->fetch_array()) {
                            $nombre_muni = $data21['nombre'];
                        }
            
                        $resultado1 = $obj->IngresarPaciente3($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $nombre_depto, $codigopostal, $nombre_muni, $municipio, $departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $pac_privado);
                    }else{
                        $resultado1 = $obj->IngresarPaciente3($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, '00', '00', $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $pac_privado);
                    }
                }
            }

            echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Paciente agregado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vAdd'+'>ACEPTAR</a>',
                })"."</script>";
            break;
        default:
            # code...
            break;
    }
?>