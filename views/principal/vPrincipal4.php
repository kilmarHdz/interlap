<div class="right_content">
    <?php
        echo "<table cellpadding='0' cellspacing='3' width='690'>";
            echo "<tr>";
                echo "<td valign='top' width='230' class='tablas_pantalla_principal'>";

                    $cirugiastodas = "select * from events where (substring(start_date,1,10) between '$hoy' and (date_add('$hoy',INTERVAL 1 DAY))) and tipo='Cirugia' 
                    and medico='$user' order by start_date asc";

                    $cirugiastodas2 = mysqli_query($conx,$cirugiastodas);

                    $cuantascirugiastodas = mysqli_num_rows($cirugiastodas2);



                    echo "<div align='center'><span class='tituloverde'>Cirugías  de Hoy y Mañana</span></div><br />";



                    $contadorr = 1;



                    if($cuantascirugiastodas == 0){

                        echo "No hay cirugías programadas<br /><br />";

                    }else{

                        while($tres = mysqli_fetch_array($cirugiastodas2)){

                            $event_id = $tres['event_id'];

                            $pid = $tres['pid'];

                            $sms = $tres['sms'];

                            $email = $tres['email'];

                            $medico = $tres['medico'];

                            $tipo = $tres['tipo'];

                            $details = $tres['details'];

                            $quien = $tres['event_name'];



                            $horainicio = substr($tres['start_date'],11,5);

                            $horafin = substr($tres['end_date'],11,5);



                            $estacirugiafecha = fechanice(substr($tres['start_date'],0,10));



                            if($pid != 0){
                                $nombrecliente= "select nombre1 from pacientes where pid='$pid'";
                                $nombrecliente2 = mysqli_query($conx,$nombrecliente);
                                $resnombrecliente = unresmas($nombrecliente2,0);

                                $apellidocliente = "select apellido1 from pacientes where pid='$pid'";
                                $apellidocliente2 = mysqli_query($conx,$apellidocliente);
                                $resapellidocliente = unresmas($apellidocliente2,0);

                                $celularcliente = "select celular from pacientes where pid='$pid'";
                                $celularcliente2 = mysqli_query($conx,$celularcliente);
                                $rescelularcliente = unresmas($celularcliente2,0);

                                $correocliente = "select email from pacientes where pid='$pid'";
                                $correocliente2 = mysqli_query($conx,$correocliente);
                                $rescorreocliente = unresmas($correocliente2,0);

                                $asesorcliente = "select asesor from pacientes where pid='$pid'";
                                $asesorcliente2 = mysqli_query($conx,$asesorcliente);
                                $resasesorcliente = unresmas($asesorcliente2,0);

                                if($medico != ""){

                                    $estemedico = unresmas(mysqli_query($conx,"select nombre from medicos where login='$medico'"),0);
                                    $estemedicocel = unresmas(mysqli_query($conx,"select telefono1 from medicos where login='$medico'"),0);
                                    $estemedicoemail = unresmas(mysqli_query($conx,"select email from medicos where login='$medico'"),0);
                                }else{
                                    $estemedico = "";
                                }
                                echo "<b>$contadorr- <a href='index.php?acc=exp&pid=$pid'>$resnombrecliente $resapellidocliente</a></b> ";
                                echo "<br/>";
                                echo "<span style='color:#990000;'>$details</span><br />";
                                echo "Fecha: $estacirugiafecha<br />";
                                echo $horainicio." Hrs. - ".$horafin." Hrs.<br />";
                                echo "ASESOR: $resasesorcliente";
                                echo "<br /><br />";
                            }else{
                                if($medico != ""){
                                    $estemedico = unresmas(mysqli_query($conx,"select nombre from medicos where login='$medico'"),0);
                                }else{
                                    $estemedico = "";
                                }
                                echo "<b>$contadorr - </b>";
                                echo "$quien <br />";
                                echo "<span style='color:#990000;'>$details</span><br />";
                                echo "Fecha: $estacirugiafecha<br />";
                                echo $horainicio." Hrs. - ".$horafin." Hrs.<br /><br />";

                            }
                            $contadorr = $contadorr + 1;
                        }
                        echo "<br />";

                    }

                echo "</td>";

                echo "<td valign='top' width='230' class='tablas_pantalla_principal'>";

                    echo "<div align='center'><span class='tituloverde'>Últimas Cirugías</span></div><br />";



                    //$cirugiasviejas = "(select pid,fechacirugia,tipodecirugia,cirujanoprincipal from cirugias where fechacirugia < '$hoy') order by fechacirugia desc limit 10";

                    $cirugiasviejas = "(select pid, fechacirugia, tipodecirugia, cirujanoprincipal, primerayudante, segundoayudante, anestesiologo from cirugias where 
                    fechacirugia < '2023-07-25' AND (cirujanoprincipal = '$user' OR primerayudante = '$user' OR segundoayudante = '$user' OR anestesiologo = '$user')) 
                    order by fechacirugia desc limit 10";

                    $cirugiasviejas2 = mysqli_query($conx,$cirugiasviejas);

                    $rescirugiasviejas = mysqli_num_rows($cirugiasviejas2);



                    if($rescirugiasviejas == 0){

                        echo "No hay cirugías programadas<br /><br />";

                    }else{

                        while($tres = mysqli_fetch_array($cirugiasviejas2)){

                            $pid = $tres['pid'];

                            $fechacirugia = $tres['fechacirugia'];

                            $tipodecirugia = $tres['tipodecirugia'];

                            $cirujanoprincipal = $tres['cirujanoprincipal'];



                            $estepaciente = unresmas(mysqli_query($conx,"select concat(nombre1, ' ', apellido1) as nombrepaciente from pacientes where pid='$pid'"),0);

                            $estafecha = fechanice($fechacirugia);

                            $estemedico = unresmas(mysqli_query($conx,"select nombre from medicos where login='$cirujanoprincipal'"),0);



                            echo "<b><a href='index.php?acc=exp&pid=$pid'>$estepaciente</a></b><br />";



                            echo "<span style='color:#990000;'>$tipodecirugia</span><br />";

                            echo "Dr. $estemedico<br /><br />";

                        }

                    }



                    //echo "<div align='center'><span class='tituloverde'>Últimos 5 Pacientes registrados</span></div><br />";



                    /*if ($resultcinco < 1){
                        echo "No hay pacientes registrados.";
                    }else{
                        echo "<ul>";
                            while($datos = $result->fetch_array()){
                                $pid = $datos['pid'];
                                $nombre1 = $datos['nombre1'];
                                $apellido1 = $datos['apellido1'];
                                $nombre2 = $datos['nombre2'];
                                $apellido2 = $datos['apellido2'];
                                echo "<li><b><a href='index.php?acc=exp&pid=$pid'>$nombre1 $apellido1</a></b></li>";
                            }
                        echo "</ul>";
                        echo "<br />";
                    }*/



                echo "</td>";

                echo "<td valign='top' width='230' class='tablas_pantalla_principal'>";

                    echo "<div align='center'><a href='./controllers/citas/agenda.php?medico=$user' target='_blank'><img src='./assets/images/veragenda.png'/></a></div><br />";



                    $cirugiastodas = "select * from events where (substring(start_date,1,10) between '$hoy' and (date_add('$hoy',INTERVAL 1 DAY))) and tipo='Cita' and medico='$user' order by start_date asc";

                    $cirugiastodas2 = mysqli_query($conx,$cirugiastodas);

                    $cuantascirugiastodas = mysqli_num_rows($cirugiastodas2);



                    echo "<div align='center'><span class='tituloverde'>Citas  de Hoy y Mañana</span></div><br />";



                    if($cuantascirugiastodas == 0){

                        echo "No hay citas programadas<br /><br />";

                    }else{

                        while($tres = mysqli_fetch_array($cirugiastodas2)){

                            $event_id = $tres['event_id'];

                            $pid = $tres['pid'];

                            $sms = $tres['sms'];

                            $email = $tres['email'];

                            $medico = $tres['medico'];

                            $tipo = $tres['tipo'];

                            $details = $tres['details'];



                            $horainicio = substr($tres['start_date'],11,5);

                            $horafin = substr($tres['end_date'],11,5);



                            $estacirugiafecha = fechanice(substr($tres['start_date'],0,10));



                            if($pid != 0){



                                $nombrecliente= "select nombre1 from pacientes where pid='$pid'";

                                $nombrecliente2 = mysqli_query($conx,$nombrecliente);

                                $resnombrecliente = unresmas($nombrecliente2,0);



                                $apellidocliente = "select apellido1 from pacientes where pid='$pid'";

                                $apellidocliente2 = mysqli_query($conx,$apellidocliente);

                                $resapellidocliente = unresmas($apellidocliente2,0);



                                $celularcliente = "select celular from pacientes where pid='$pid'";

                                $celularcliente2 = mysqli_query($conx,$celularcliente);

                                $rescelularcliente = unresmas($celularcliente2,0);



                                $correocliente = "select email from pacientes where pid='$pid'";

                                $correocliente2 = mysqli_query($conx,$correocliente);

                                $rescorreocliente = unresmas($correocliente2,0);



                                $asesorcliente = "select asesor from pacientes where pid='$pid'";

                                $asesorcliente2 = mysqli_query($conx,$asesorcliente);

                                $resasesorcliente = unresmas($asesorcliente2,0);



                                if($medico != ""){

                                    $estemedico = unresmas(mysqli_query($conx,"select nombre from medicos where login='$medico'"),0);

                                    $estemedicocel = unresmas(mysqli_query($conx,"select telefono1 from medicos where login='$medico'"),0);

                                    $estemedicoemail = unresmas(mysqli_query($conx,"select email from medicos where login='$medico'"),0);

                                }else{

                                    $estemedico = "";

                                }



                                echo "<b>$contadorr- <a href='index.php?acc=exp&pid=$pid'>$resnombrecliente $resapellidocliente</a></b> ";



                                echo "<br/>";

                                echo "Dr(a). $estemedico<br />";

                                echo "Fecha: $estacirugiafecha<br />";

                                echo $horainicio." Hrs. - ".$horafin." Hrs.<br />";



                                echo "<br />";

                                $contadorr = $contadorr + 1;

                            }



                        }

                         echo "<br />";

                    }

                echo "</td>";

            echo "</tr>";

        echo "</table>";

        echo "<br />";

    ?>

</div>