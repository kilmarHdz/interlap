<?php
//controlador para poder modificar el cliente privado
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $obj = new mFacturacionMedicos();
    $accion = $_GET['accion'] ?? '';
    //----------------------------------//
    $tipopersona = $_POST['tipopersona'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $tipodocumento = $_POST['tipodocumento'] ?? '';
    $numdocumento = $_POST['numdocumento'] ?? '';
    $nit = $_POST['nit'] ?? '';
    $registro = $_POST['registro'] ?? '';
    $giro = $_POST['giro'] ?? '';
    $codigoactividad = $_POST['codigoactividad'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $pais = $_POST['pais'] ?? '';
    $departamento = $_POST['departamento'] ?? '';
    $municipio = $_POST['municipio'] ?? '';
    // echo "aca $departamento-$municipio";
    $prefijo1 = $_POST['prefijo1'] ?? '';
    $telefono1 = $_POST['telefono1'] ?? '';
    $prefijo2 = $_POST['prefijo2'] ?? '';
    $telefono2 = $_POST['telefono2'] ?? '';
    $email = $_POST['email'] ?? '';
    $emailfacturacion = $_POST['emailfacturacion'] ?? '';
    $actividad_nombre = "$codigoactividad - $giro";
    //Nombre municipio y departamento
    $departamento_nombre = $obj->seleccionarNombreDepartamento($conx, $departamento);
    $departamento_name = $departamento_nombre['nombre'] ?? '';
    $municipio_nombre = $obj->seleccionarNombreMunicipio($conx, $departamento, $municipio);
    $municipio_name = $municipio_nombre['nombre'] ?? '';
    ///----------------------------------//
    $nombre_contacto = $_POST['nomcontacto'] ?? '';
    $prefijo_contacto = $_POST['prefijocontacto'] ?? '';
    $telefono_contacto = $_POST['telcontacto'] ?? '';
    ///----------------------------------//
    // $departamentoinput = $_POST['departamento_input'] ?? '';
    // $municipioinput = $_POST['municipio_input'] ?? '';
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
    if ($tipopersona === 'Persona Natural') {
        //si es persona natural
        $nombre_contacto = '';
        $prefijo_contacto = '';
        $telefono_contacto = '';
    }
    if ($tipopersona === 'Persona Juridica') {
        //si es persona juridica
        $dui = '';
        $pasaporte = '';
        $documento_ca = '';
    }
    // Recolectar correctamente según el país
    if (isset($_POST['pais']) && $_POST['pais'] === 'SVAAA') {
        $departamento = $_POST['departamento'] ?? '';
        // $municipio = '';
    } else {
        $departamento = $_POST['departamento_input'] ?? '';
        $municipio = $_POST['municipio_input'] ?? '';
    }
    if ($pais != "SVAAA") {
        $departamento_name = $departamento;
        $municipio_name = $municipio;
        $departamento = 0;
        $municipio = 0;
    }
    if ($accion == 1) {
        // echo "imprimiendo depa y muni: $departamento - $municipio";
        $resultado = $obj->modificarClientePrivado(
            $conx,
            $id,
            $tipopersona,
            $nombre,
            $tipodocumento,
            $dui,
            $pasaporte,
            $documento_ca,
            $nit,
            $registro,
            $giro,
            $codigoactividad,
            $actividad_nombre,
            $departamento_name,
            $municipio_name,
            $direccion,
            $pais,
            $departamento,
            $municipio,
            $prefijo1,
            $telefono1,
            $prefijo2,
            $telefono2,
            $email,
            $emailfacturacion,
            $nombre_contacto,
            $prefijo_contacto,
            $telefono_contacto
        );
        if ($resultado) {
            echo "<script>alert('Cliente modificado correctamente'); window.location.href='../../index.php?acc=vClientesPrivadosMedicos';</script>";
        } else {
            echo "<script>alert('Error al modificar el cliente'); window.history.back();</script>";
        }
    }
}
