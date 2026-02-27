<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Ver Detalles</title>
    <link rel="stylesheet" href="./assets/css/pacientes/verEnfnew.css">
</head>

<body>
    <div class="contenedor">
        <?php
        $pid = $_GET['pid'];
        $proced = $_GET['proced'];
        $id = $_GET['id'];
        $nombre_paciente = $obj->ObtenerPacientesId($conx, $pid);
        while ($name = $nombre_paciente->fetch_array()) {
            $nombre1 = $name['nombre1'];
            $nombre2 = $name['nombre2'];
            $apellido1 = $name['apellido1'];
            $apellido2 = $name['apellido2'];
        }
        $notaImprimir = $obj->ObtenerNotasProceInd($conx, $id);
        while ($notass = $notaImprimir->fetch_array()) {
            $fecha = $notass['fecha'];
            $hora = $notass['hora'];
            $contenido = $notass['contenido'];
            $enfermera = $notass['usuario'];
            $enfermeraname = $obj->selectMedico($conx, $enfermera);
            $nombres = explode(" ", $enfermeraname);
            $nombre_corto = $nombres[0] . (isset($nombres[1]) ? " " . $nombres[1] : "");
        }
        ?>
        <div class="form-title">Notas de enfermeria de <b><?php echo "$nombre1 $apellido1"; ?></b></div>
        <div class="contenido">
            <div class="fechas"><?php echo "$fecha - $hora - <b>Enf. $nombre_corto</b>"; ?></div>
            <br>
            <div class="contenidonota"><?php echo $contenido; ?></div>
        </div>
    </div>
</body>

</html>