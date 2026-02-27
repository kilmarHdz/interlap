<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div class="right_content">

    <?php

        if($resGrupoSignos == 0) {

            echo "Lo sentimos, no existe este grupo de signos vitales.<br /><br />";

        } else {

            while($datosGruposSignos = $grupoSignos->fetch_array()) {

                $fechaGrupo = $datosGruposSignos['fechacirugia'];

                $tipoCirugia = $datosGruposSignos['tipodecirugia'];

                $habitacion = $datosGruposSignos['habitacion'];

                $pid = $datosGruposSignos['pid'];

                $registroUsuario = $datosGruposSignos['usuario'];

            }



            $existePaciente = $signosVitales->obtenerDatosPaciente($conx, $pid);



            while($datosPaciente = $existePaciente->fetch_array()) {

                $nombre1 = $datosPaciente['nombre1'];

                $nombre2 = $datosPaciente['nombre2'];

                $apellido1 = $datosPaciente['apellido1'];

                $apellido2 = $datosPaciente['apellido2'];

            }

    ?>

            <div align="center" class="tituloverde">

                Modificar Grupo de Signos para

                <b><?php echo $nombre1." ".$nombre2." ".$apellido1." ".$apellido2 ?></b>

            </div>

            <br />

            <div align="center">

                <a href="./index.php?acc=exp&pid=<?php echo $pid ?>"><img src='./assets/images/verexp.png' /></a>

                <a href='./index.php?acc=vGruposSignos&pid=<?php echo $pid ?>'><img src='./assets/images/indicegrupos.png' /></a>

            </div>

            <br />

            <form action="" method="post">

                    <label>Fecha: </label>

                    <input class="textarea-style" id="fechacirugia" name="fechacirugia" type="text" size="9" onclick='scwShow(this,event);' value="<?php echo $fechaGrupo ?>" readonly/>

                    <label>Motivo: </label>

                    <input type='text' name='tipodecirugia' id='tipodecirugia' size="35" value="<?php echo $tipoCirugia ?>">

                    <label>Habitación</label>

                    <input class="textarea-style" type="text" name="habitacion" id="habitacion" size="5" value="<?php echo $habitacion ?>">



                    <input type='hidden' name='pid' id='pid' value='<?php echo $pid ?>'>

                    <input type='hidden' name='idGrupo' id='idGrupo' value='<?php echo $idGrupoSignos ?>'>

                    <br /> <br />

                    <div align="center">

                        <input type="button" value="Modificar Grupo" name="addboton" id="addboton" class="new_btn_principal" onclick="modificarGrupoSignos();">

                    </div>

                </form>

                <div id="recetadiv" style="color:#ffffff;"></div>

                <br />

    <?php

        }

    ?>

</div>