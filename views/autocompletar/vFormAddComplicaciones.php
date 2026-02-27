<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    if($rol == 5){

        echo "<body onload='autocomplicaciones_user(\"$user\");'>"; 

    }else if($rol == 1 || $rol == 2 || $rol == 9){

        echo "<body onload='autocomplicaciones();'>"; 

    }

?>

    <div class="right_content" >

        <style>

            .recuadrogris {

            background-color:#f6f9ca;

            border: solid 1px #95cc0e;

            padding:10px 10px 10px 5px;}

        </style>

        <div align="center" class="tituloverde">Agregar una <b>Complicación</b> para Consentimientos Informados</div>

        <div align="center"><a href='index.php?acc=vConsentimiento' style='color:#990000;'>Lista de Complicaciones</a></div><br />

    

        <table>

            <tr>

                <td valign="top" width="350">

                    <form name='add_complicacion' id='add_complicacion' action='index.php?acc=insert_complicacion' method='POST'>

                        Nombre de la Complicación:<br />

                        <input type="text" name="nombre" id="nombre" size="45"><br />

                        Detalle:<br />

                        <textarea name="detalle" id="detalle" rows="8" cols="35"></textarea><br /><br />

    

                        Especialidad:

                        <select name='categoria' id='categoria'>

                            <?php

                                if ($rol == 1 || $rol == 2 || $rol == 9) {

                                    echo "<option value=''>TODOS</option>";

                                    $resultado = $obj->ObtenerEspecialidadesGeneral($conx);

                                    while ($datos = $resultado->fetch_array()) {

                                        $id_categoria = $datos['id'];

                                        $nom_categoria = $datos['nom_especialidad'];

                                        echo "<option value='".$id_categoria."'>".$nom_categoria."</option>";

                                    }

                                }elseif ($rol == 5) {

                                    $resultado2 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);

                                    while ($datos2 = $resultado2->fetch_array()){

                                        $id_especialidad = $datos2['id_especialidad'];



                                        $resultado3 = $obj->ObtenerEspecialidadesID($conx, $id_especialidad);

                                        while ($datos3 = $resultado3->fetch_array()) {

                                            $id_categoria = $datos3['id'];

                                            $nom_categoria = $datos3['nom_especialidad'];

                                            echo "<option value='".$id_categoria."'>".$nom_categoria."</option>";

                                        }

                                    }

                                }

                            ?>

                        </select>

                        <br /><br />

    

                        <input type="hidden" name="rol" id="rol" value="<?php echo $rol ?>">

                        <input type="hidden" name="creado_por" id="creado_por" value="<?php echo $user ?>">

                        <input type="submit" value="Agregar" name="addboton" id="addboton" class="new_btn_principal"> 

                        <input type="reset" value="Limpiar" class="new_btn_principal" name="limpiarboton" id="limpiarboton">

                    </form>

                    <br />

                    <div id="recetadiv"></div>

                </td>

                <td width="40">&nbsp;</td>

                <td valign="top">

                    <b>Items Existentes</b><br/><br/>

                    <div id="autocomplicaciones" class="recuadrogris_auto_hallazgos"></div>

                </td>

            </tr>

        </table>

        <br />

    </div>

</body>