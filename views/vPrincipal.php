<div class="right_content">
<?php
echo "<table cellpadding='0' cellspacing='3' width='690'>";
    echo "<tr>";
        echo "<td valign='top' width='230' class='tablas_pantalla_principal'>";
            echo "<div align='center'><span class='tituloverde'>Cirugías  de Hoy y Mañana</span></div><br />";
            echo "No hay cirugías programadas<br /><br />";
        echo "</td>";
        echo "<td valign='top' width='230' class='tablas_pantalla_principal'>";
            echo "<div align='center'><span class='tituloverde'>Últimas Cirugías</span></div><br />";

            echo "<div align='center'><span class='tituloverde'>HABITACIONES</span></div><br />";
        echo "</td>";
        echo "<td valign='top' width='230' class='tablas_pantalla_principal'>";

            echo <<<ESTEFOR
                <form method="get" action="citas/agenda.php" target="_blank">
                    Agenda: 
            ESTEFOR;

                    $getmedicos = "select login from medicos where login != 'jportillo' order by login asc";
                    $getmedicos2 = mysqli_query($conx,$getmedicos);

                    echo "<select name='medico' id='medico'>";
                        echo "<option value=''>GENERAL</option>";
                        while($data = mysqli_fetch_array($getmedicos2)){
                            $loginmedico = $data['login'];
                            echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
                        } // del while
                    echo "</select>";
            echo <<<ESTEFOR
                    <input type="submit" class="new_btn_principal" value="VER"></div>
                </form>
            ESTEFOR;

            $lafechadehoy = date("Y-m-d");

            $cumplemedicos = "(select login from medicos where month(fechanac)=month(now()) and
            dayofmonth(fechanac)=dayofmonth(now())) UNION (select login from usuarios where month(fechanac)=month(now()) and dayofmonth(fechanac)=dayofmonth(now()) and (admin='s' or admin='n'))";
            $cumplemedicos2 = mysqli_query($conx,$cumplemedicos);
            $rescumplemedicos = mysqli_num_rows($cumplemedicos2);

            $cumplepacientes = "select pid,nombre1,nombre2,apellido1,apellido2 from pacientes where month(fechanac)=month(now()) and dayofmonth(fechanac)=dayofmonth(now())";
            $cumplepacientes2 = mysqli_query($conx,$cumplepacientes);
            $rescumplepacientes = mysqli_num_rows($cumplepacientes2);

            if($rescumplemedicos > 0 || $rescumplepacientes > 0){
                echo "<div><span class='tituloverde'>Cumpleañeros de Hoy</span></div><br />";
            }

            if($rescumplemedicos > 0){
                echo "<div style='color:#990000;'>".$rescumplemedicos." Usuario(s)</div>";

                while($datoscumplemedicos = mysqli_fetch_array($cumplemedicos2)){
                    $logincumplemedico = $datoscumplemedicos['login'];

                    echo "<b>".$logincumplemedico."</b>";
                    echo " - ";
                }

                echo <<<CUMPLEDOCTORS
                    <br />
                    <a href="recordatorios/cumplestaff.php" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 600, objectHeight: 250 } )" style="text-decoration:none;"/><button class='boton_pantalla_principal'>Enviar Felicitación</button></a>
                    <br /><br />
                CUMPLEDOCTORS;
            }

            if($rescumplepacientes > 0){

                echo "<div style='color:#990000;'>".$rescumplepacientes." Paciente(s)</div>";

                while($datoscumplepacientes = mysqli_fetch_array($cumplepacientes2)){
                    $estecumplepacientehoy = $datoscumplepacientes['pid'];
                    $nombre1cumplepaciente = $datoscumplepacientes['nombre1'];
                    $nombre2cumplepaciente = $datoscumplepacientes['nombre2'];
                    $apellido1cumplepaciente = $datoscumplepacientes['apellido1'];
                    $apellido2cumplepaciente = $datoscumplepacientes['apellido2'];

                    echo "<a href='pacientes/expediente.php?pid=$estecumplepacientehoy'><b>$nombre1cumplepaciente $nombre2cumplepaciente $apellido1cumplepaciente $apellido2cumplepaciente</b></a>";
                    echo "<br />";
                }

                echo "<br />";

                echo <<<CUMPLEDOCTORS
                    <a href="recordatorios/cumplepacientes.php" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 600, objectHeight: 250 } )" style="text-decoration:none;"/><button class='boton_pantalla_principal'>Enviar Felicitación</button></a>
                    <br /><br />
                CUMPLEDOCTORS;
            }

            echo "<div align='center'><span class='tituloverde'>Citas  de Hoy y Mañana</span></div><br />";

        echo "</td>";
    echo "</tr>";

echo "</table>";
echo "<br />";
?>
</div>