<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Ver Proyector 2</title>
    <link rel="stylesheet" href="./assets/css/quirofanos/proyectoresnew.css">
    <script type="text/javascript">
        setInterval("refreshonline3()", 15000);

        function calculartiempo(horasinicio, minutosinicio) {
            var fecha = new Date();
            var horasahorita = fecha.getHours();
            var minutosahorita = fecha.getMinutes();
        }
    </script>
    <script language="javascript">
        function hora() {
            var fecha = new Date();
            var hora = fecha.getHours();
            var minuto = fecha.getMinutes();
            var segundo = fecha.getSeconds();
            if (hora < 10) {
                hora = "0" + hora;
            }
            if (minuto < 10) {
                minuto = "0" + minuto;
            }
            if (segundo < 10) {
                segundo = "0" + segundo;
            }
            var horita = hora + ":" + minuto + ":" + segundo;
            document.getElementById('hora').firstChild.nodeValue = horita;
            tiempo = setTimeout('hora()', 1000);
        }

        function inicio() {
            // document.write('<span id="hora">');
            // document.write('000000</span>');
            hora();
        }
    </script>
    <script type="text/javascript" src="./assets/js/pantallas_quirofanos/refresh_pantallas.js"></script>
</head>

<body onload="refreshonline3();">
    <?php
    $pid = $_GET['pid'];
    $servicio = $obj->tiposervicio($conx, $pid);
    ?>
    <div class="contenedor">
        <div class="contenidoarriba">
            <div class="logo">
                <a href="./index.php?acc=inicio"><img src="./assets/images/logo_footer.png" alt="" title="" /></a>
            </div>
            <div class="textquirofano">
                <span>PROCEDIMIENTOS</span>
                <div class="<?php
                            if ($servicio != "") {
                                if ($servicio == "Economico") {
                                    echo 'verde';
                                } else if ($servicio == "Estandar") {
                                    echo 'azul';
                                } else if ($servicio == "Seguro_Medico") {
                                    echo 'anaranjado';
                                } else if ($servicio == "Premium") {
                                    echo 'negro';
                                } else {
                                    echo "";
                                }
                            }
                            ?>"></div>
            </div>
            <div id="hora">
                <script type="text/javascript">
                    inicio();
                </script>
                <!-- <script language="javascript">
                    var ahora = new Date()
                    document.write(ahora.getDate())
                    document.write("-")
                    document.write(ahora.getMonth() + 1)
                    document.write("-")
                    document.write(ahora.getFullYear())
                </script> -->
                <script language="javascript">
                    var ahora = new Date();
                    var meses = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];
                    var dia = ('0' + ahora.getDate()).slice(-2);
                    document.write(dia + '-' + meses[ahora.getMonth()] + '-' + ahora.getFullYear());
                </script>
            </div>
            <script type="text/javascript" src="./assets/js/menu.js"></script>
        </div>
        <div class="main_content">

            <div class="left_content">

                <div class="sidebarmenu">



                    <div id="player_div"></div>



                </div>

            </div>

            <div class="right_content_pantallas">

                <div id="contenido3"></div>

                <br /><br />

            </div>

            <div class="clear"></div>

        </div>
    </div>
</body>

</html>