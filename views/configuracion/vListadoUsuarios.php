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
    <title>INTERLAP | Listado de Usuarios</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/configuracion/newconfig.css">
    <script type='text/javascript' src='./assets/js/configuracion/dataTableConfig_config.js'></script>

    <script type="text/javascript" src="./assets/js/configuracion/borrar_user.js"></script>
    <script type="text/javascript" src="./assets/js/configuracion/activar_desactivar.js"></script>
</head>
<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Listado de Usuarios</div>
            <div class="action-buttons">
                <a href='index.php?acc=vConfiguracion' class="btn-primary">Indice de Config</a>
                <a href='index.php?acc=vFormAddUsuario' class="btn-secondary">Agregar Usuario</a>
                <a href='index.php?acc=vListadoUsuariosInactivos' class="btn-primary">Ver Inactivos</a>
            </div>
            <div class="partebaja">
                <div class="form-title">Gerenciales y Administradores</div>
                <div class="form-label" align='center'><?php echo "Mostrando $cant_users usuarios."; ?></div>
                <table class="display" style="width: 100%; text-align: left;" align="center">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Nombre</th>
                            <th width="10%">Usuario</th>
                            <th width="40%">Email Institucional</th>
                            <th width="5%">Rol</th>
                            <th width="10%">Acc</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $contador = 1;
                            while ($datos = $resultado1->fetch_array()) {
                                $id = $datos['id'];
                                $login = $datos['login'];
                                $nombre = $datos['nombre'];
                                $apellido = $datos['apellido'];
                                $email = $datos['email'];
                                $admin = $datos['admin'];
                                $fechanac = $datos['fechanac'];
                                $id_rol = $datos['id_rol'];

                                if ($id_rol == 1) {
                                    $rol = "Gerencial";
                                } elseif ($id_rol == 2) {
                                    $rol = "Administrador";
                                } elseif ($id_rol == 9) {
                                    $rol = "Coordinador";
                                } elseif ($id_rol == 10) {
                                    $rol = "Programador";
                                } elseif ($id_rol == 11) {
                                    $rol = "Secretarial";
                                } elseif ($id_rol == 12) {
                                    $rol = "Admin Restringido";
                                } elseif ($id_rol == 16) {
                                    $rol = "Limpieza";
                                } else {
                                    $rol = "P";
                                }

                                echo "<tr>";
                                    echo "<td>" . $contador . "</td>";
                                    echo "<td>" . $nombre . " " . $apellido . "</td>";
                                    echo "<td>" . $login . "</td>";
                                    echo "<td>" . $email . "</td>";
                                    echo "<td>" . $rol . "</td>";
                                    echo "<td>";
                                        echo "<a href='index.php?acc=vFormModUsuario&id=" . $id . "'><img src='./assets/images/editmini.png'/></a>";
                                        echo "<a href='javascript:void(0);' onclick=desactivar_user('" . $login . "','" . $id . "')><img src='./assets/images/activo.png' width='15px' height='15px' /></a>";
                                        echo "<a href='javascript:void(0);' onclick=delete_user_system('" . $login . "','" . $id . "')><img src='./assets/images/trash.png'/></a> ";
                                    echo "</td>";
                                echo "</tr>";

                                $contador++;
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="partebaja">
                <div class="form-title">Médicos</div>
                <div class="form-label" align='center'><?php echo "Mostrando $cant_meds usuarios."; ?></div>
                <table class="display" style="width: 100%; text-align: left;" align="center">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Nombre</th>
                            <th width="10%">Usuario</th>
                            <th width="40%">Email Institucional</th>
                            <th width="5%">Rol</th>
                            <th width="10%">Acc</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $contador2 = 1;
                            while ($datos = $resultado2->fetch_array()) {
                                $id = $datos['id'];
                                $login = $datos['login'];
                                $nombre = $datos['nombre'];
                                $apellido = $datos['apellido'];
                                $email = $datos['email'];
                                $admin = $datos['admin'];
                                $fechanac = $datos['fechanac'];
                                $id_rol = $datos['id_rol'];

                                if ($id_rol == 5) {
                                    $rol = "Médico";
                                } else if($id_rol == 6){
                                    $rol = "Médico Residente";
                                }

                                echo "<tr>";
                                    echo "<td>" . $contador2 . "</td>";
                                    echo "<td>" . $nombre . " " . $apellido . "</td>";
                                    echo "<td>" . $login . "</td>";
                                    echo "<td>" . $email . "</td>";
                                    echo "<td>" . $rol . "</td>";
                                    echo "<td>";
                                        echo "<a href='index.php?acc=vFormModUsuario&id=" . $id . "'><img src='./assets/images/editmini.png'/></a>";
                                        echo "<a href='javascript:void(0);' onclick=desactivar_user('" . $login . "','" . $id . "')><img src='./assets/images/activo.png' width='15px' height='15px' /></a>";
                                        echo "<a href='javascript:void(0);' onclick=delete_user_system('" . $login . "','" . $id . "')><img src='./assets/images/trash.png'/></a> ";
                                    echo "</td>";
                                echo "</tr>";

                                $contador2++;
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="partebaja">
                <div class="form-title">Técnicos Institucionales</div>
                <div class="form-label" align='center'><?php echo "Mostrando $cant_tecs usuarios del sistema"; ?></div>
                <table class="display" style="width: 100%; text-align: left;" align="center">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Nombre</th>
                            <th width="10%">Usuario</th>
                            <th width="40%">Email Institucional</th>
                            <th width="5%">Rol</th>
                            <th width="10%">Acc</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $contador3 = 1;
                            while ($datos = $resultado3->fetch_array()) {
                                $id = $datos['id'];
                                $login = $datos['login'];
                                $nombre = $datos['nombre'];
                                $apellido = $datos['apellido'];
                                $email = $datos['email'];
                                $admin = $datos['admin'];
                                $fechanac = $datos['fechanac'];
                                $id_rol = $datos['id_rol'];

                                if ($id_rol == 3) {
                                    $rol = "Enfermería";
                                } elseif ($id_rol == 4) {
                                    $rol = "Laborartorio";
                                } else if($id_rol == 14){
                                    $rol = "Rayos X";
                                } else if($id_rol == 15){
                                    $rol = "Botíquin";
                                }

                                echo "<tr>";
                                    echo "<td>" . $contador3 . "</td>";
                                    echo "<td>" . $nombre . " " . $apellido . "</td>";
                                    echo "<td>" . $login . "</td>";
                                    echo "<td>" . $email . "</td>";
                                    echo "<td>" . $rol . "</td>";
                                    echo "<td>";
                                        echo "<a href='index.php?acc=vFormModUsuario&id=" . $id . "'><img src='./assets/images/editmini.png'/></a>";
                                        echo "<a href='javascript:void(0);' onclick=desactivar_user('" . $login . "','" . $id . "')><img src='./assets/images/activo.png' width='15px' height='15px' /></a>";
                                        echo "<a href='javascript:void(0);' onclick=delete_user_system('" . $login . "','" . $id . "')><img src='./assets/images/trash.png'/></a> ";
                                    echo "</td>";
                                echo "</tr>";

                                $contador3++;
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="partebaja">
                <div class="form-title">Personal</div>
                <div class="form-label" align='center'><?php echo "Mostrando $cant_personal usuarios."; ?></div>
                <table class="display" style="width: 100%; text-align: left;" align="center">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Nombre</th>
                            <th width="10%">Usuario</th>
                            <th width="40%">Email Institucional</th>
                            <th width="5%">Rol</th>
                            <th width="10%">Acc</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $contador4 = 1;
                            while ($datos = $resultado4->fetch_array()) {
                                $id = $datos['id'];
                                $login = $datos['login'];
                                $nombre = $datos['nombre'];
                                $apellido = $datos['apellido'];
                                $email = $datos['email'];
                                $admin = $datos['admin'];
                                $fechanac = $datos['fechanac'];
                                $id_rol = $datos['id_rol'];

                                if ($id_rol == 13) {
                                    $rol = "Personal";
                                } else {
                                    $rol = "P";
                                }

                                echo "<tr>";
                                    echo "<td>" . $contador4 . "</td>";
                                    echo "<td>" . $nombre . " " . $apellido . "</td>";
                                    echo "<td>" . $login . "</td>";
                                    echo "<td>" . $email . "</td>";
                                    echo "<td>" . $rol . "</td>";
                                    echo "<td>";
                                        echo "<a href='index.php?acc=vFormModUsuario&id=" . $id . "'><img src='./assets/images/editmini.png'/></a>";
                                        echo "<a href='javascript:void(0);' onclick=desactivar_user('" . $login . "','" . $id . "')><img src='./assets/images/activo.png' width='15px' height='15px' /></a>";
                                        echo  "<a href='javascript:void(0);' onclick=delete_user_system('" . $login . "','" . $id . "')><img src='./assets/images/trash.png'/></a> ";
                                    echo "</td>";
                                echo "</tr>";

                                $contador4++;
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>