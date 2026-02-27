<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/js/indicaciones/indicaciones.js"></script>

<div class="right_content">

    <?php

        if(array_key_exists('id',$_GET) && $_GET['id'] != ""){

            if ($resdatos < 1){

                echo "No existe este Grupo de Indicaciones";

                exit();

            }else{

                while($data = $resultado1->fetch_array()){

                    $fechacirugia = $data['fechacirugia'];

                    $tipodecirugia = $data['tipodecirugia'];

                    $cirujanoprincipal = $data['cirujanoprincipal'];

                    $habitacion = $data['habitacion'];

                    $pid = $data['pid'];

                    $usuarioqueagrego = $data['usuario'];

                    $nombrecirujano = unresmas(mysqli_query($conx,"select nombre from medicos where login='$cirujanoprincipal'"),0);



                    $resultado2 = $obj->ObtenerPacienteID($conx, $pid);

                    while($info = $resultado2->fetch_array()){

                        $nombre1 = $info['nombre1'];

                        $nombre2 = $info['nombre2'];

                        $apellido1 = $info['apellido1'];

                        $apellido2 = $info['apellido2'];

                    }



                    $regenerar = <<<REGEN

                        <div align="center" class="tituloverde">Modificar Grupo de Indicaciones para <b>$nombre1 $nombre2 $apellido1 $apellido2</b></div>

                        <div align="center">

                            <a href="index.php?acc=exp&pid=$pid"><img src='./assets/images/verexp.png' /></a>

                            <a href="index.php?acc=vFormAddGrupoIndicaciones&pid=$pid"><img src='./assets/images/addgrupo.png' /></a>

                            <a href="index.php?acc=vIndicaciones&pid=$pid"><img src='./assets/images/indicegrupos.png' /></a></div><br />

                        <div align="center">

                            Grupo creado por <b>$usuarioqueagrego</b>

                        </div><br />

                    REGEN;

                    echo $regenerar;

                    

                    echo <<<FORM

                        <form name='mod_grupo_indicaciones' id='mod_grupo_indicaciones' action='index.php?acc=update_grupo_indicaciones' method='POST'>

                            Fecha: <input id="fechacirugia" name="fechacirugia" type="text" size="9" onclick='scwShow(this,event);' value="$fechacirugia" readonly/>

                            Motivo: <input type='text' name='tipodecirugia' id='tipodecirugia' size="35" value="$tipodecirugia"><br /><br />

                            Médico: 

                            <input type="text" size="30" value="$nombrecirujano" name="medico_indicaciones" id="medico_indicaciones" onkeyup="lookup_medico_indicaciones(this.value);" onblur="fill_medico_indicaciones(this.value);" style="width: 280px;"/>

                            <input type="hidden" name="medico_indicaciones_user" id="medico_indicaciones_user" value="$cirujanoprincipal">



                            <div class="suggestionsBox" id="suggestions_medico_indicaciones" style="display: none;">

                                <img src="./assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />

                                <div class="suggestionList" id="autoSuggestionsList_medico_indicaciones" style="width: 250px;">

                                    &nbsp;

                                </div>

                            </div>

                            Habitación: <input type="text" name="habitacion" id="habitacion" size="5" value="$habitacion"><br /><br/>

                            <input type='hidden' name='id' id='id' value='$id'>

                            <input type='hidden' name='pid' id='pid' value='$pid'>

                            <input type="submit" value="Modificar Grupo" name="modboton" id="modboton" class="new_btn_principal">

                        </form>

                        <div id="moddiv"></div> <br />

                    FORM;

                }

            }

        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }

    ?>

</div>