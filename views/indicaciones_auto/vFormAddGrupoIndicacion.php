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
    <title>INTERLAP | Agregar Indicaciones Conjuntas</title>
    <script type="text/javascript" src="./assets/js/indicaciones_auto/validar_addGrupo.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones_auto/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Agregar Grupo de <b>Indicaciones Conjuntas</b></span>
                </div>
                <div class="action-buttons">
                    <a href='index.php?acc=vIndicacionesConjuntas' class="btn-primary">Ver Indicaciones Con.</a>
                </div>
            </div>
            <div class="contenedorform">
                <form class="form2" name='add_grupo_indicaciones_conjuntas' id='add_grupo_indicaciones_conjuntas' action='index.php?acc=insert_grupo_indicaciones_conjuntas' method='POST'>

                    <label for="" class="form-label">Nombre Grupo</label>
                    <input type="text" name="nombre_conjuntas" id="nombre_conjuntas" size="45" class="form-input"><br /><br />

                    <label for="" class="form-label">Especialidad</label>

                    <select name='categoria' id='categoria' class="form-select">

                        <?php

                        if ($rol == 1 || $rol == 2 || $rol == 9 || $rol == 10) {

                            echo "<option value=''>TODOS</option>";

                            $resultado = $obj->ObtenerEspecialidadesGeneral($conx);

                            while ($datos = $resultado->fetch_array()) {

                                $id_categoria = $datos['id'];

                                $nom_categoria = $datos['nom_especialidad'];

                                echo "<option value='" . $id_categoria . "'>" . $nom_categoria . "</option>";
                            }
                        } elseif ($rol == 5 || $rol == 6) {

                            $resultado2 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);

                            while ($datos2 = $resultado2->fetch_array()) {

                                $id_especialidad = $datos2['id_especialidad'];



                                $resultado3 = $obj->ObtenerEspecialidadesID($conx, $id_especialidad);

                                while ($datos3 = $resultado3->fetch_array()) {

                                    $id_categoria = $datos3['id'];

                                    $nom_categoria = $datos3['nom_especialidad'];

                                    echo "<option value='" . $id_categoria . "'>" . $nom_categoria . "</option>";
                                }
                            }
                        }

                        ?>

                    </select>
                    <input type="submit" name="enviarcombo" id="enviarcombo" value="Agregar" class="submit-button">


                </form>
            </div>
        </div>
    </div>
</body>

</html>