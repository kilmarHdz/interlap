<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Detalles Médicos</title>
    <link rel="stylesheet" href="./assets/css/medicos/detallesnew.css">
</head>

<body>
    <?php
        while ($data = $resultado1->fetch_array()) {
            $nombre = $data['nombre'];
            $direccion = $data['direccion'];
            $telefono1 = $data['telefono1'];
            $telefono2 = $data['telefono2'];
            $email = $data['email'];
            $jvpm = $data['jvpm'];
            $login = $data['login'];
            $pwd = $data['pwd'];
            $nit = $data['nit'];
            $dui = $data['dui'];
            $fechanac = $data['fechanac'];
            $cat = $data['cat'];
            $categoria = $data['categoria'];
            $banco = $data['banco'];
            $numero_cuenta = $data['numero_cuenta'];
            $tipo_cuenta = $data['tipo_cuenta'];
            while ($data2 = $resultado2->fetch_array()) {
                $especialidad = $data2['nombre'];
            }
            echo '<div class="highslide-medico">';
            echo '    <div class="medico-header">';
            echo '        <div class="medico-info">';
            echo '            <h2>' . htmlspecialchars($nombre) . '</h2>';
            echo '            <div class="medico-titulo">' . htmlspecialchars($cat) . '</div>';
            echo '        </div>';
            echo '    </div>';
            echo '    <div class="medico-detalle">';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">Especialidad:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($especialidad) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">Teléfono 1:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($telefono1) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">Teléfono 2:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($telefono2) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion direccion">';
            echo '            <span class="detalle-titulo">Dirección:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($direccion) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">Email:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($email) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">JVPM:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($jvpm) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">Login:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($login) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">NIT:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($nit) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">DUI:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($dui) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">Fecha Nacimiento:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($fechanac) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">Banco:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($banco) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-titulo">Número Cuenta:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($numero_cuenta) . '</span>';
            echo '        </div>';
            echo '        <div class="detalle-seccion">';
            echo '            <span class="detalle-título">Tipo Cuenta:</span>';
            echo '            <span class="detalle-info">' . htmlspecialchars($tipo_cuenta) . '</span>';
            echo '        </div>';
            echo '    </div>';
            echo '</div>';
        } 
    ?>

</body>

</html>