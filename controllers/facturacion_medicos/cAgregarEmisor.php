<?php

//controlador para agregar un emisor
if (isset($_POST['nombre']) && isset($_POST['nit']) && isset($_POST['nrc']) && isset($_POST['codigoactividad']) && isset($_POST['descripcionactividad']) && isset($_POST['telefono']) && isset($_POST['correo']) && isset($_POST['nombrecomercial']) && isset($_POST['tipoestablecimiento']) && isset($_POST['direccion']) && isset($_POST['departamento'])) {
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $nombre = $_POST['nombre'];
    $nit = $_POST['nit'];
    $nrc = $_POST['nrc'];
    $codigoactividad = $_POST['codigoactividad'];
    $descripcionactividad = $_POST['descripcionactividad'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $nombrecomercial = $_POST['nombrecomercial'];
    $tipoestablecimiento = $_POST['tipoestablecimiento'];
    $direccion = $_POST['direccion'];
    $departamento = $_POST['departamento'];
    $municipio = $_POST['municipio'] ?? null;
    $codigoestablecimientomh = $_POST['codigoestablecimientomh'] ?? null;
    $codigoestablecimiento = $_POST['codigoestablecimiento'] ?? null;
    $codigopuntoventamh = $_POST['codigopuntoventamh'] ?? null;
    $codigopuntoventa = $_POST['codigopuntoventa'] ?? null;
    $agregado_por = $_POST['agregado_por'];
    $ambiente = $_POST['ambiente'] ?? '0';
    $obj = new mFacturacionMedicos();
    // Validar si ya existe un emisor con este agregado_por
    $existeregistro = $obj->validarSiExisteEmisor($conx, $agregado_por);
    if ($existeregistro) {
        echo "<script>alert('Ya existe un emisor asociado a este usuario. No se puede agregar otro.'); window.location.href='../../index.php?acc=vAddEmisorMedicos';</script>";
        exit();
    }
    $resultado = $obj->agregarEmisor($conx, $nombre, $nit, $nrc, $codigoactividad, $descripcionactividad, $telefono, $correo, $nombrecomercial, $tipoestablecimiento, $direccion, $departamento, $municipio, $codigoestablecimientomh, $codigoestablecimiento, $codigopuntoventamh, $codigopuntoventa, $agregado_por, $ambiente);
    if ($resultado) {
        header("Location: ../../index.php?acc=vEmisorFacturacionMedicos&msg=Emisor agregado exitosamente");
        exit();
    } else {
        header("Location: ../../index.php?acc=vAddEmisor&error=Error al agregar el emisor");
        exit();
    }
} else {
    header("Location: ../../index.php?acc=vAddEmisor&error=Por favor complete todos los campos obligatorios");
    exit();
}
