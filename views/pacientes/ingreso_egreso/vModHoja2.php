<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Hoja Ingreso-Egreso</title>
    <script>
        function doseguro() {
            var valor = document.getElementById("tipodeservicio").value;

            if(valor == "Seguro Medico"){
                document.getElementById("segurodiv").style.display = 'inline';
            } else {
                document.getElementById("segurodiv").style.display = 'none';
            }

        }

        function docirugia() {
            var valor = document.getElementById("cirugiaprogramada").value;

            if(valor == "SI"){
                document.getElementById("cirugiadiv").style.display = 'inline';

            } else {
                document.getElementById("cirugiadiv").style.display = 'none';
            }
        }
    </script>
    <style>
        .enlace{
            text-decoration:none;
            font-size: 14px;
        }
        .enlace:hover{
            text-decoration:none;
            color:#990000;
        }
        .botonazul {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="right_content">
        <?php
            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {
                $id = trim($_GET['id']);
                $id = (int)($id);

                if($resdatos < 1) {
                    echo "No existe esta hoja<br /><br />";
                } else {
                    while($data = mysqli_fetch_array($datos2)) {
                        $pid = $data['pid'];
                        $infopaciente = $ingresoEgreso->obtenerInfoPaciente($conx, $pid);

                        while($patient = mysqli_fetch_array($infopaciente)){
                            $nombre1 = mb_convert_encoding($patient['nombre1'], 'UTF-8', 'ISO-8859-1');
                            $nombre2 = mb_convert_encoding($patient['nombre2'], 'UTF-8', 'ISO-8859-1');
                            $apellido1 = mb_convert_encoding($patient['apellido1'], 'UTF-8', 'ISO-8859-1');
                            $apellido2 = mb_convert_encoding($patient['apellido2'], 'UTF-8', 'ISO-8859-1');
                        }

                        $fecha = $data['fecha'];
                        $hora = $data['hora'];
                        $showfecha = fechanice($fecha);
                        $familiar = $data['familiar'];
                        $medico = $data['medico'];
                        $tipodeservicio = $data['tipodeservicio'];
                        $seguro = $data['seguro'];
                        $poliza = $data['poliza'];
                        $diagnostico = $data['diagnostico'];
                        $cirugiaprogramada  = $data['cirugiaprogramada'];
                        $tipodecirugia = $data['tipodecirugia'];
                        $anestesiologo = $data['anestesiologo'];
                        $fechaegreso = $data['fechaegreso'];
                        $showfechaegreso = fechanice($fechaegreso);
                        $horaegreso = $data['horaegreso'];
                        $diagnosticoegreso = $data['diagnosticoegreso'];
                        $codigoegreso = $data['codigoegreso'];
                        $tuvocirugia = $data['tuvocirugia'];
                        $cirugiaegreso = $data['cirugiaegreso'];
                        $condicionegreso = $data['condicionegreso'];
                        $observacionesegreso = $data['observacionesegreso'];
                        $medicoegreso = $data['medicoegreso'];
                        $enfermeraegreso = $data['enfermeraegreso'];
                        $habitacion = $data['habitacion'];
        ?>
                        <div align="center" class="tituloverde">
                            Modificar Hoja de <b><?php echo $nombre1." ".$nombre2." ".$apellido1." ".$apellido2; ?></b>
                        </div>
                        <div align='center'>
                            <a href='./index.php?acc=exp&pid=<?php echo $pid ?>' class='enlace'>VER EXPEDIENTE</a> - <a href='./index.php?acc=vIngresoEgreso&pid=<?php echo $pid ?>' class='enlace'>HOJAS DE INGRESO-EGRESO</a>
                        </div><br />
                        <form action="index.php?acc=modHojaIngreso" method="post" name="addapunte" id="modHojaForm">
                            Fecha de ingreso: <input id='fecha' name='fecha' type='text' size='9' onclick='scwShow(this,event);' value="<?php echo $fecha ?>" readonly/>
                            Hora de ingreso: <input type="text" id="hora" name="hora" size="10" value="<?php echo $hora ?>">
                            Habitación:
                            <select id="habitacion" name="habitacion">
                                <?php
                                for($i=301;$i<=309;$i++) {
                                    if($i == $habitacion) {
                                        echo "<option value='$i' selected>$i</option>";
                                    } else {
                                        echo "<option value='$i'>$i</option>";
                                    }
                                }  
                                ?>
                            </select>
                            <br /><br />
                            Familiar responsable: <input type="text" id="familiar" name="familiar" value="<?php echo $familiar ?>">
                            Médico a cargo: 
                            <select name='medico' id='medico'>
                                <option value=""></option>
                                <?php
                                while($data = mysqli_fetch_array($getmedicos2)){
                                    $loginmedico = $data['login'];
                                    if($loginmedico == $medico) {
                                        echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
                                    } else {
                                        echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
                                    }
                                }  
                                ?>
                            </select>
                            <br /><br /><br />
                            Tipo de servicio:
                            <?php

                            $opcintentobajar = array();
                            $opcintentobajar[0] = "Particular Estandar";
                            $opcintentobajar[1] = "Particular Economico";
                            $opcintentobajar[2] = "Seguro Medico";
                            
                            $mostrarintentobajar = "<select name='tipodeservicio' id='tipodeservicio' onchange='doseguro();'>";
                            for($i=0;$i<3;$i++){

                                if($tipodeservicio == $opcintentobajar[$i]){
                                    $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."' selected>".$opcintentobajar[$i]."</option>";
                                } else {
                                    $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."'>".$opcintentobajar[$i]."</option>";
                                }
                            } // del for

                            $mostrarintentobajar = $mostrarintentobajar."</select><br>";

                        // -----------------------------------------------------

                            echo $mostrarintentobajar;
                            ?>
                            <div id="segurodiv" style="display:none;">
                                Compañia de seguro:
                                <?php
                                $opcintentobajar = array();
                                $opcintentobajar[0] = "";
                                $opcintentobajar[1] = "PALIG";
                                $opcintentobajar[2] = "ACSA";
                                $opcintentobajar[3] = "ASESUISA";
                                $opcintentobajar[4] = "MI RED";
                                $opcintentobajar[5] = "SEGUROS AZUL";
                                $opcintentobajar[6] = "ASSA";
                                $opcintentobajar[7] = "ASSISASA";
                                
                                $mostrarintentobajar = "<select name='seguro' id='seguro'>";
                                for($i=0;$i<8;$i++){
                                    if($seguro == $opcintentobajar[$i]) {
                                        $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."' selected>".$opcintentobajar[$i]."</option>";
                                    } else {
                                        $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."'>".$opcintentobajar[$i]."</option>";
                                    }
                                } // del for

                                $mostrarintentobajar = $mostrarintentobajar."</select> Número de póliza: <input type='text' id='poliza' name='poliza' value='$poliza'>";

                                echo $mostrarintentobajar;
                                ?>
                            </div>
                            <br><br>
                            Diagnóstico de ingreso: <br />
                            <textarea name="diagnostico" id="diagnostico" rows="2" cols="70"><?php echo $diagnostico ?></textarea><br /><br />
                            Cirugía programada:
                            <select id="cirugiaprogramada" name="cirugiaprogramada" onchange='docirugia();'>
                                <?php
                                if($cirugiaprogramada == "SI"){
                                    echo "<option value='SI' selected>SI</option>";
                                    echo "<option value='NO'>NO</option>";
                                }else{
                                    echo "<option value='SI'>SI</option>";
                                    echo "<option value='NO' selected>NO</option>";
                                }  
                                ?>
                            </select>
                            <br>
                            <div id="cirugiadiv" style="display:none;">
                                Tipo de cirugía:
                                <select name="tipodecirugia" id="tipodecirugia">
                                    <option value=""></option>
                                    <?php
                                    while($data = mysqli_fetch_array($getCirugias)){
                                        $loginmedico = $data['nombre'];
                                        if($loginmedico == $tipodecirugia){
                                            echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
                                        }else{
                                            echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
                                        }
                                    }  
                                    ?>
                                </select>
                                Anestesiólogo:
                                <select name='anestesiologo' id='anestesiologo'>
                                    <?php
                                    while($data = mysqli_fetch_array($getMedicosAnestesista)){
                                        $loginmedico = $data['login'];
                                        if($loginmedico == $anestesiologo){
                                            echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
                                        }else{
                                            echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
                                        }
                                    }  
                                    ?>
                                </select>
                            </div>
                            <br /><br />
                            <hr />
                            Fecha de egreso: <input id='fechaegreso' name='fechaegreso' type='text' size='9' onclick='scwShow(this,event);' value="<?php echo $fechaegreso ?>" readonly/>
                            Hora de egreso: <input type="text" id="horaegreso" name="horaegreso" value=" <?php echo $horaegreso ?>" size="10">
                            <br /><br />
                            Diagnóstico de egreso:<br />
                            <textarea name="diagnosticoegreso" id="diagnosticoegreso" rows="2" cols="70"><?php echo $diagnosticoegreso ?></textarea>
                            <br />
                            Código: <input type="text" id="codigoegreso" name="codigoegreso" value="<?php echo $codigoegreso ?>" size="10">
                            <br /><br />
                            Tuvo cirugía:
                            <select id="tuvocirugia" name="tuvocirugia">
                                <option value=""></option>
                                <?php
                                if($tuvocirugia == "SI"){
                                    echo "<option value='SI' selected>SI</option>";
                                    echo "<option value='NO'>NO</option>";
                                } else {
                                    echo "<option value='SI'>SI</option>";
                                    echo "<option value='NO' selected>NO</option>";
                                }  
                                ?>
                            </select>
                            Tipo de cirugía:
                            <input type="text" id="cirugiaegreso" name="cirugiaegreso" value="<?php echo $cirugiaegreso ?>" size="40">
                            <br><br>
                            Condición al momento del alta:
                            <?php
                            $opcintentobajar = array();
                            $opcintentobajar[0] = "";
                            $opcintentobajar[1] = "ESTABLE";
                            $opcintentobajar[2] = "INESTABLE";
                            $opcintentobajar[3] = "CURADO";
                            $opcintentobajar[4] = "DEFUNCION";
                            $opcintentobajar[5] = "OTRA";
                            
                            $mostrarintentobajar = "<select name='condicionegreso' id='condicionegreso'>";
                            for($i=0;$i<6;$i++){

                                if($condicionegreso == $opcintentobajar[$i]){
                                    $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."' selected>".$opcintentobajar[$i]."</option>";
                                }else{
                                    $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."'>".$opcintentobajar[$i]."</option>";
                                }
                            } // del for

                            $mostrarintentobajar = $mostrarintentobajar."</select><br><br>";

                            echo $mostrarintentobajar;
                            ?>
                            <br>
                            Observación:
                            <br>
                            <textarea name="observacionesegreso" id="observacionesegreso" rows="2" cols="70"><?php echo $observacionesegreso ?></textarea>
                            <br>
                            Nombre del médico que autoriza el alta:
                            <select name='medicoegreso' id='medicoegreso'>
                                <option value=""></option>
                                <?php
                                while($data = mysqli_fetch_array($getMedicosEgreso)){

                                    $loginmedico = $data['login'];
                                    if($loginmedico == $medicoegreso){
                                        echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
                                    } else {
                                        echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
                                    }
                        
                                }  
                                ?>
                            </select>
                            Enfermería responsable: 
                            <select name='enfermeraegreso' id='enfermeraegreso'>
                                <option value=""></option>
                                <?php
                                while($data = mysqli_fetch_array($getEnfermeras)){

                                    $loginmedico = $data['login'];
                                    if($loginmedico == $enfermeraegreso){
                                        echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
                                    }else{
                                        echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
                                    }
                        
                                }  
                                ?>
                            </select>
                            <br /><br />
                            <input type='hidden' name='id' id='id' value='<?php echo $id ?>'> 
                            <input type="submit" value="Modificar" name="modboton" id="modboton" class="botonazul">
                        </form>
                        <div id="moddiv" style="color:#ffffff;"></div> <br />
                        <div id="error_div"></div>
        <?php
                    } //Cierre del while $data = mysqli_fetch_array($datos2), linea 53
                } //Cierre del if/else de $resdatos < 1, linea 52
            }  //Cierre del if array_key_exists('id',$_GET) && $_GET['id'] != "" linea 46
        ?>
    </div>
    <div class="clear"></div>
</body>
</html>