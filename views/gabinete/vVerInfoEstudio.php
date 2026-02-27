<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
<link rel="stylesheet" href="./assets/css/gabinete/gabinetenew.css">
<script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
<div class="rightdiv2">
    <div class="contenedor">
    <?php
        if($cantdatosexamen < 1){
            echo "<div class='form-title'>Esta Orden no posee ningún Estudio</div>";
            echo "<br /><br />";
            exit();
        }else{
            echo "<div class='form-title'>Estudio de Gabinete de <b>".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2."</b></div><br/>";
            echo "<table>";
                echo "<tr>";
                    echo "<td width='100%' align='center' valign='top'>";
                        while($data = $resultado3->fetch_array()){
                            $examen = $data['examen'];
                            $resultado = $data['resultado'];
                            $texto = $data['texto'];
                            $vc = $data['vc'];
                            $vt = $data['vt'];
                            $fev1 = $data['fev1'];
                            $fev1vc = $data['fev1vc'];
                            $fe = $data['fe'];
                            $fa = $data['fa'];
                            $mv = $data['mv'];
                            $pv = $data['pv'];
                            $hp = $data['hp'];
                        }
                        echo "<b>".$examen."<br /> Fecha: ".fechaok($fecha)."</b><br />";
                        echo "<b>Estudio ID: $ordenid</b><br />";
                        echo "Creada por <b>$mostrarusuario ($esteuser)</b>";
                    echo "</td>";
                    echo "</tr>
                        <tr>
                        <td width='100%' align='center' valign='top'>"; 
                            if($rol == 1 || $rol == 4 || $user == "griselb"){
                                echo "<a href='index.php?acc=vFormModGabinete&ordenid=".$ordenid."'><img src='./assets/images/recetas_modif.png'/></a>";
                            }
                        echo <<<TABLE
                        <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirOrdenGabinete&ordenid=$ordenid', 'impordrayx',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" /><img src='./assets/images/print.png' border='0'/></a>
                        TABLE;
                                        if($rol == 1 || $rol == 4 || $user == "griselb"){
                                            echo <<<UPLOAD
                                                <a href="./views/gabinete/img.php?pid=$pid&ordenid=$ordenid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 500 } )" /><img src='./assets/images/exp_fotos.png' border='0' width='28px' height='27px'/></a>
                                            UPLOAD;
                                        }
                        echo <<<TABLE
                                <a href='index.php?acc=vImagenesGabinete&pid=$pid&ordenid=$ordenid'><img src='./assets/img/iconos-exp/imagenes.png' border='0' style='cursor: pointer; width: 30px; height: 30px;'></a>
                                TABLE; 
                echo "</tr>";
            echo "</table>
            <br />";
            echo "<div id='estadiv'>";
            echo "<div class='primero' style='display:block;'>";
            echo "<div>Datos Clínicos del paciente en este Estudio:</div>";
            echo "<div>".$datosclinicos."</div>";
            echo "<br />";
            echo "<div>EXAMEN</div><br/>";
            
            while($data = $resultado5->fetch_array()){
                $examen = $data['examen'];
                $resultado = $data['resultado'];
                $texto = $data['texto'];
                $vc = $data['vc'];
                $vt = $data['vt'];
                $fev1 = $data['fev1'];
                $fev1vc = $data['fev1vc'];
                $fe = $data['fe'];
                $fa = $data['fa'];
                $mv = $data['mv'];
                $pv = $data['pv'];
                $hp = $data['hp'];
            
                echo "<div><b>".$examen."</b></div>";
            
                if($examen == "Espirometria"){
                    echo "<div>Nota: ".$texto."</div>";
                    echo "<div>Detalle:</div><div>".$resultado."</div>";
                    echo "<div>VT: <b>".$vt."</b></div>";
                    echo "<div>VC: <b>".$vc."</b></div>";
                    echo "<div>FEV1: <b>".$fev1."</b></div>";
                    echo "<div>FEV1/VC: <b>".$fev1vc."</b></div>";
                } elseif ($examen == "Ecocardiograma") {
                    echo "<div>Nota: ".$texto."</div>";
                    echo "<div>Problemas valvulares: ".$pv."</div>";
                    echo "<div>Hipertensión pulmonar: ".$hp."</div>";
                    echo "<div>Detalle: ".$resultado."</div>";
                    echo "<div>Fracción de eyección: <b>".$fe."%</b></div>";
                    echo "<div>Fracción de acortamiento: <b>".$fa."%</b></div>";
                    echo "<div>Masa Ventricular Izquierda: <b>".$mv." g/m²</b></div>";
                } else {
                    echo "<div>Nota: ".$texto."</div>";
                    echo "<div>Resultado: ".$resultado."</div>";
                }
            
                echo "<br /><br />";
            }
            
                echo "</div>";
            echo "</div>";
            echo "<br /><br />";
        }
    ?>
    </div>
</div>