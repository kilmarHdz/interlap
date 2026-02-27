<?php
session_start();
$usuario = $_SESSION['vsUser'];
//controlador para agregar cliente privado
if (isset($_GET['cliente']) && !empty($_GET['cliente'])) {
    $cliente = $_GET['cliente'];
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $obj = new mFacturacionMedicos();
    if ($cliente === "natural") {
        //obtener datos
        $nombre = $_POST['nombre'] ?? '';
        $tipodocumento = $_POST['tipodocumento'] ?? '';
        $numdocumento = $_POST['num_documento'] ?? '';
        $telefono1 = $_POST['telefono1'] ?? '';
        $telefono2 = $_POST['telefono2'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $email = $_POST['email'] ?? '';
        $emailfacturacion = $_POST['emailfacturacion'] ?? '';
        $nit = $_POST['nit'] ?? '';
        $registro = $_POST['registro'] ?? '';
        $actividadeconomica = $_POST['actividadeconomica'] ?? ''; //giro
        $codactividadeconomica = $_POST['codactividadeconomica'] ?? ''; //cod actividad economica
        // Eliminar números y guiones de $actividadeconomica
        $actividadeconomica2 = preg_replace('/[\d\-]/', '', $actividadeconomica);
        // $actividadeconomica3 = trim($actividadeconomica2);
        $pais1  = $_POST['pais1'] ?? '';
        $departamento = $_POST['departamento'] ?? '';
        $municipio = $_POST['municipio'] ?? '';
        $prefijo1 = $_POST['prefijo1'] ?? '';
        $prefijo2 = $_POST['prefijo2'] ?? '';
        // $actividadeconomica2 = "$codactividadeconomica - $actividadeconomica";
        $departamentoinput = $_POST['departamentoinput'] ?? '';
        $municipioinput = $_POST['municipioinput'] ?? '';
        $dui = '';
        $pasaporte = '';
        $documento_ca = '';

        if ($tipodocumento === 'dui') {
            $dui = $numdocumento;
        } elseif ($tipodocumento === 'pasaporte') {
            $pasaporte = $numdocumento;
        } elseif ($tipodocumento === 'documento_centroamericano') {
            $documento_ca = $numdocumento;
        }

        // Validar si es El Salvador (SVAAA) o extranjero
        if ($pais1 == "SVAAA") {
            // Buscar nombre por id
            $nombre_municipio = $obj->seleccionarNombreMunicipio($conx, $departamento, $municipio);
            $municipio_name = $nombre_municipio['nombre'] ?? '';
            $nombre_departamento = $obj->seleccionarNombreDepartamento($conx, $departamento);
            $departamento_name = $nombre_departamento['nombre'] ?? '';
        } else {
            // Tomar los valores ingresados manualmente
            $departamento_name = $departamentoinput;
            $municipio_name = $municipioinput;
            $departamento = 0;
            $municipio = 0;
        }
        $resultado = $obj->agregarClientePrivadoNatural(
            $conx,
            $nombre,
            $tipodocumento,
            $dui,
            $pasaporte,
            $documento_ca,
            $telefono1,
            $telefono2,
            $direccion,
            $email,
            $emailfacturacion,
            $nit,
            $registro,
            $actividadeconomica,
            $codactividadeconomica,
            $pais1,
            $departamento,
            $municipio,
            $prefijo1,
            $prefijo2,
            $usuario,
            $municipio_name,
            $departamento_name,
            $actividadeconomica2
        );
        if ($resultado) {
            //redireccionar
            echo "<script>alert('Cliente agregado correctamente'); window.location.href='../../index.php?acc=vClientesPrivadosMedicos';</script>";
        }
    } elseif ($cliente === "juridico") {
        $cliente = $_POST['cliente'] ?? '';
        $registro = $_POST['registro'] ?? '';
        $giro = $_POST['giro'] ?? '';
        $codigoactividad = $_POST['codigo_actividad'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $pais1 = $_POST['pais1'] ?? '';
        $departamento = $_POST['departamento'] ?? '';
        $municipio = $_POST['municipio'] ?? '';
        $departamentoinput = $_POST['departamentoinput'] ?? '';
        $municipioinput = $_POST['municipioinput'] ?? '';
        ///
        $nombrecontacto = $_POST['nombrecontacto'] ?? '';
        $telefonocontacto = $_POST['telefonocontacto'] ?? '';
        ////
        $prefijo1 = $_POST['prefijo1'] ?? '';
        ////
        $telefono = $_POST['telefono1'] ?? '';
        $prefijo2 = $_POST['prefijo2'] ?? '';
        ////
        $telefono2 = $_POST['telefono2'] ?? '';
        $prefijo3 = $_POST['prefijo3'] ?? '';
        ////
        $email = $_POST['email2'] ?? '';
        $emailfacturacion = $_POST['emailfacturacion2'] ?? '';
        ////
        $nit = $_POST['nit'] ?? '';
        ////
        $actividad_nombre = "$codigoactividad - $giro";

        if ($pais1 == "SVAAA") {
            $nombre_municipio = $obj->seleccionarNombreMunicipio($conx, $departamento, $municipio);
            $municipio_name = $nombre_municipio['nombre'] ?? '';
            $nombre_departamento = $obj->seleccionarNombreDepartamento($conx, $departamento);
            $departamento_name = $nombre_departamento['nombre'] ?? '';
        } else {
            // Validar que municipioinput y departamentoinput vengan llenos
            if (empty($departamentoinput) || empty($municipioinput)) {
                echo "<script>alert('Debe ingresar el departamento y municipio manualmente para países extranjeros.'); window.history.back();</script>";
                exit;
            }
            $departamento_name = $departamentoinput;
            $municipio_name = $municipioinput;
            $departamento = 0;
            $municipio = 0;
        }
        $resultado = $obj->agregarClientePrivadoJuridico(
            $conx,
            $cliente,
            $registro,
            $giro,
            $codigoactividad,
            $direccion,
            $pais1,
            $departamento,
            $municipio,
            $nombrecontacto,
            $telefonocontacto,
            $prefijo1,
            $telefono,
            $prefijo2,
            $telefono2,
            $prefijo3,
            $email,
            $emailfacturacion,
            $nit,
            $actividad_nombre,
            $usuario,
            $municipio_name,
            $departamento_name
        );
        if ($resultado) {
            //redireccionar
            echo "<script>alert('Cliente agregado correctamente'); window.location.href='../../index.php?acc=vClientesPrivadosMedicos';</script>";
        }
    } else {
        echo "Error tipo de cliente no definido";
    }
}
