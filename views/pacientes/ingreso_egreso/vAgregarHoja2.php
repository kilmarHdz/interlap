<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar hoja de Ingreso-Egreso</title>
    <script>
        function doseguro() {
            let valor = getElementById("tipodeservicio").value;

            if(valor == "Seguro Medico") {
                document.getElementById("segurodiv").style.display = 'inline';
            } else {
                document.getElementById("segurodiv").style.display = 'none';
            }
        }

        function docirugia() {
            let valor = document.getElementById("cirugiaprogramada").value;

            if(valor == "SI") {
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

        .botonazul{
            height:34px; 
            font-weight:bold; 
            background:url(./assets/img/button.gif) repeat-x 0 0; 
            border:none;
            color:#ffffff; 
            text-shadow:1px 1px #45add8;
            vertical-align:middle;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="right_content">
        <?php
        if(array_key_exists('pid',$_GET) && $_GET['pid'] != "") {
            date_default_timezone_set("America/El_Salvador");
            $hoy = date("Y-m-d");

            if($respexistencia == 0) {
                echo "Lo sentimos, no existe este paciente. Intente una <a href='../pacientes/buscarexp.php'>Nueva Búsqueda</a><br /><br />";
            } else {
                while($info = mysqli_fetch_array($pexistencia)){
                    $nombre1 = mb_convert_encoding($info['nombre1'], 'UTF-8', 'ISO-8859-1');
                    $nombre2 = mb_convert_encoding($info['nombre2'], 'UTF-8', 'ISO-8859-1');
                    $apellido1 = mb_convert_encoding($info['apellido1'], 'UTF-8', 'ISO-8859-1');
                    $apellido2 = mb_convert_encoding($info['apellido2'], 'UTF-8', 'ISO-8859-1');
                }
        ?>
            <div align="center" class="tituloverde">
                Agregar Hoja de Ingreso-Egreso de <b><?php echo $nombre1." ".$nombre2." ".$apellido1." ".$apellido2; ?></b>
            </div>
            <div align="center">
                <a href='./index.php?acc=exp&pid=<?php echo $pid ?>' class='enlace'>VER EXPEDIENTE</a> - <a href='./index.php?acc=vIngresoEgreso&pid=<?php echo $pid ?>' class='enlace'>HOJAS DE INGRESO-EGRESO</a><br /><br />
            </div>
            <form action="index.php?acc=addHojaIngreso" method="post" name="addapunte" id="hojaForm">
                Fecha de ingreso: <input type="text" name="fecha" id="fecha" size="9" onclick='scwShow(this,event);' value="<?php echo $hoy?>" readonly/>
                Hora de ingreso: <input type="text" name="hora" id="hora" size="10">
                Habitación: 
                <select name="habitacion" id="habitacion">
                    <?php
                    /* for($i=301; $i<=309 ;$i++) {
                        $check = $ingresoEgreso->ObtenerHabitacionDispo($conx, $i);
                        $rescheck = mysqli_num_rows($check);

                        if($rescheck == 0){
                            echo "<option value='$i'>$i</option>";
                        }
                    }  */
                    while($datosHabitaciones = $habitacionesDispo->fetch_array()) {
                        $idHabitacion = $datosHabitaciones['id'];
                        $numHabitacion = $datosHabitaciones['numero'];
                        echo "<option value='$idHabitacion'>$numHabitacion</option>";
                    }
                     ?>
                </select><br/><br/>
                Familiar responsable: <input type="text" name="familiar" id="familiar">
                Médico a cargo:
                    <input type="text" size="30" value="" name="medico" id="medico" onkeyup="lookup_medico_a_cargo(this.value);" onblur="fill_medico_a_cargo();"/>
                    <input type="hidden" name="medico_user" id="medico_user">
                <div class="suggestionsBox2" id="suggestions_medico_a_cargo" style="display: none; ">
                    <div class="suggestionList" id="autoSuggestionsList_medico_a_cargo" style="width: 250px;">
                        &nbsp;
                    </div>
                </div>
                <br/><br/>
                <br/>
                Tipo de servicio:
                <select id="tipodeservicio" name="tipodeservicio" onchange="doseguro();">
                    <option value="Particular Estandar">Particular Estándar</option>
                    <option value="Particular Economico">Particular Económico</option>
                    <option value="Seguro Medico">Seguro Médico</option>
                </select>
                <br>
                <div id="segurodiv" style="display:none;">
                    Compañía de seguro: 
                    <select id="seguro" name="seguro">
                        <option value=""></option>
                        <option value="PALIG">PALIG</option>
                        <option value="ACSA">ACSA</option>
                        <option value="ASESUISA">ASESUISA</option>
                        <option value="MI RED">MI RED</option>
                        <option value="SEGUROS AZUL">SEGUROS AZUL</option>
                        <option value="ASSA">ASSA</option>
                        <option value="SISA">SISA</option>
                    </select> Número de póliza: <input type="text" id="poliza" name="poliza">
                </div>
                <br><br>
                Diagnóstico de ingreso:<br/>
                <textarea name="diagnostico" id="diagnostico" rows="2" cols="70"></textarea><br /><br />
                Cirugía programada:
                <select id="cirugiaprogramada" name="cirugiaprogramada" onchange="docirugia();">
                    <option value="NO">NO</option>
                    <option value="SI">SI</option>
                </select>
                <br>
                <div id="cirugiadiv" style="display:none;">
                    Tipo de cirugía:
                    <input type="text" size="30" value="" name="tipodecirugia" id="tipodecirugia" onkeyup="lookup(this.value);" onblur="fill();"/>
                    <div class="suggestionsBoxCirugia" id="suggestions" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList" style="width: 250px;">
                            &nbsp;
                        </div>
                    </div>
                    Anestesiólogo:
                    <input type="text" size="30" value="" name="anestesiologo" id="anestesiologo" onkeyup="lookup2(this.value);" onblur="fill2();"/>
                    <input type="hidden" name="anestesiologo_user" id="anestesiologo_user">
                    <div class="suggestionsBoxAnestesiologo" id="suggestions2" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList2" style="width: 250px;">
                            &nbsp;
                        </div>
                    </div>
                </div>
                <br/><br/>
                <hr/>
                Fecha de egreso: <input type="text" name="fechaegreso" id="fechaegreso" size="9" onclick='scwShow(this,event);' readonly/>
                Hora de egreso: <input type="text" name="horaegreso" id="horaegreso" size="10">
                <br/><br/>
                Diagnóstico de egreso:<br/>
                <textarea name="diagnosticoegreso" id="diagnosticoegreso" rows="2" cols="70"></textarea>
                <br/>
                Código: <input type="text" name="codigoegreso" id="codigoegreso" size="10">
                <br/><br/>
                Tuvo cirugía:
                <select name="tuvocirugia" id="tuvocirugia">
                    <option value=""></option>
                    <option value="SI">SI</option>
                    <option value="NO">NO</option>
                </select>
                Tipo de cirugía: <input type="text" name="cirugiaegreso" id="cirugiaegreso" size="40">
                <br><br>
                Condición al momento del alta:
                <select id="condicionegreso" name="condicionegreso">
                    <option value=''></option>
                    <option value="ESTABLE">ESTABLE</option>
                    <option value="INESTABLE">INESTABLE</option>
                    <option value="CURADO">CURADO</option>
                    <option value="DEFUNCION">DEFUNCION</option>
                    <option value="OTRA">OTRA</option>
                </select>
                <br>
                Observación:
                <br><textarea name="observacionesegreso" id="observacionesegreso" rows="2" cols="70"></textarea>
                <br>
                Nombre del médico que autoriza el alta:
                    <input type="text" size="30" value="" name="medicoegreso" id="medicoegreso" onkeyup="lookup7(this.value);" onblur="fill7();"/>
                    <input type="hidden" name="medicoegreso_user" id="medicoegreso_user">
                <div class="suggestionsBoxMedicoEgreso" id="suggestions7" style="display: none; ">
                    <div class="suggestionList" id="autoSuggestionsList7">
                        &nbsp;
                    </div>
                </div>
                <br><br>
                Enfermería responsable:
                    <input type="text" size="30" value="" name="enfermeraegreso" id="enfermeraegreso" onkeyup="lookup5(this.value);" onblur="fill5();"/>
                    <input type="hidden" name="enfermeraegreso_user" id="enfermeraegreso_user">
                <div class="suggestionsBoxMedicoEgreso" id="suggestions5" style="display: none; ">
                    <div class="suggestionList" id="autoSuggestionsList5">
                        &nbsp;
                    </div>
                </div>
                <br/><br/>
                <input type='hidden' name='pid' id='pid' value='<?php echo $pid ?>'>
                <!-- <input type="button" value="Agregar" name="addboton" id="addboton" class="botonazul" onclick="addhoja();"> -->
                <input type="submit" value="Agregar" name="addboton" id="addboton" class="botonazul">
            </form>
            <div id="apuntediv" style="color:#ffffff;"></div>
            <div id="error_div"></div>
            <br />
        <?php       
            } //Fin del if($respexistencia == 0) linea 58
        } //Fin del if(array_key_exists('pid',$_GET) && $_GET['pid']!="") linea 54
        ?>
    </div>
    <div class="clear"></div>
    <script>
        $('input').attr('autocomplete','off');
    </script>
</body>
</html>