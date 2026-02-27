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
    <title>INTERLAP | Modificar Paciente</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>

    <script type="text/javascript" src="./assets/js/pacientes/modpaciente.js"></script>
    <script type="text/javascript" src="./assets/js/pacientes/autocompletar_mod.js"></script>
    <script type="text/javascript" src="./assets/js/pacientes/autocompletar_mod2.js"></script>
    <script type="text/javascript" src="./assets/js/pacientes/apprise-1.5.full.js"></script>

    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/pacientes/modnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($datos = $resultado->fetch_array()) {
                $pid = $datos['pid'];
                $nombre1 = $datos['nombre1'];
                $apellido1 = $datos['apellido1'];
                $nombre2 = $datos['nombre2'];
                $apellido2 = $datos['apellido2'];
                $expediente = $datos['expediente'];
                $fechanac = $datos['fechanac'];
                $sexo = $datos['sexo'];
                $direccion = iconv('UTF-8', 'ISO-8859-1', $datos['direccion']);
                $telefono = $datos['telefono'];
                $teloficina = $datos['teloficina'];
                $email = $datos['email'];
                $celular = $datos['celular'];
                $causaprimeravisita = $datos['causaprimeravisita'];
                $pais = $datos['pais'];
                $codigopostal = $datos['codigopostal'];
                $departamento = $datos['departamento'];
                $ciudad = $datos['ciudad'];
                $ocupacion = $datos['ocupacion'];
                $referidopor = $datos['referidopor'];
                $referidoporespecifique = $datos['referidoporespecifique'];
                $sistemanum = trim($datos['sistemanum']);
                $estaturacm0 = trim($datos['estaturacm0']);
                $pesoactuallbs0 = trim($datos['pesoactuallbs0']);
                $estaturapies = trim($datos['estaturapies']);
                $estaturapulgadas = trim($datos['estaturapulgadas']);
                $pesoactuallbs = trim($datos['pesoactuallbs']);
                $estaturacm = trim($datos['estaturacm']);
                $pesoactualkg = trim($datos['pesoactualkg']);
                $pesoideal = trim($datos['pesoideal']);
                $porcentajedegrasa = trim($datos['porcentajedegrasa']);
                $doc = trim($datos['doc']);
                $numdoc = trim($datos['numdoc']);
                $nit = trim($datos['nit']);
                $nrf = trim($datos['nrf']);
                $giro = trim($datos['giro']);
                $seguro = $datos['seguro'];
                $certificado = $datos['certificado'];
                $poliza = $datos['poliza'];
                $contratante = $datos['contratante'];
                $asesor = $datos['asesor'];
                $medicoprincipal = $datos['medicoprincipal'];
                $limite = $datos['limite'];
                $plazomaximo = $datos['plazomaximo'];
                $cod_municipio = $datos['cod_municipio'];
                $cod_departamento = $datos['cod_departamento'];
                $prefijo1 = $datos['prefijo1'];
                $prefijo2 = $datos['prefijo2'];
                $prefijo3 = $datos['prefijo3'];
            }

            while ($datos2 = $resultado2->fetch_array()) {
                $saldoactual = $datos2['credito'];
            }

            $tiposexo = array();
            $tiposexo[0] = "";
            $tiposexo[1] = "Masculino";
            $tiposexo[2] = "Femenino";

            $estesexo = "<select name='sexo' id='sexo' class='form-select'>";

                for ($i = 0; $i < 3; $i++) {
                    if ($sexo == $tiposexo[$i]) {
                        $estesexo = $estesexo . "<option value='" . $tiposexo[$i] . "' selected>" . $tiposexo[$i] . "</option>";
                    } else {
                        $estesexo = $estesexo . "<option value='" . $tiposexo[$i] . "'>" . $tiposexo[$i] . "</option>";
                    }
                }

            $estesexo = $estesexo . "</select>";

            $tipodoc = array();
            $tipodoc[0] = "";
            $tipodoc[1] = "DUI";
            $tipodoc[2] = "Cedula";
            $tipodoc[3] = "Pasaporte";
            $tipodoc[4] = "Tarjeta de Identidad";
            $tipodoc[5] = "Licencia de Conducir";
            $tipodoc[6] = "Documento";

            $estedoc = "<select name='doc' id='doc' class='form-select'>";

            for ($i = 0; $i < 7; $i++) {
                if ($doc == $tipodoc[$i]) {
                    $estedoc = $estedoc . "<option value='" . $tipodoc[$i] . "' selected>" . $tipodoc[$i] . "</option>";
                } else {
                    $estedoc = $estedoc . "<option value='" . $tipodoc[$i] . "'>" . $tipodoc[$i] . "</option>";
                }
            }
            $estedoc = $estedoc . "</select>";
            ?>

            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Modificar al paciente <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                </div>
                <div class="action-buttons">
                    <a href="index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>
                </div>
            </div>
            <div class="contenidotodo">
                <div class="contenedorform">
                    <form method="post" name="modpaciente" id="modpaciente" action="index.php?acc=update_pac" method="POST" class="form2">
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Apellidos</label>
                                <input type="text" name="apellido1" id="apellido1" size="40" value="<?php echo $apellido1 ?>" class="form-input">
                                <div id="apellido1div"></div>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Nombres</label>
                                <input type="text" name="nombre1" id="nombre1" size="40" value="<?php echo $nombre1 ?>" class="form-input">
                                <div id="nombre1div"></div>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Expediente Alternativo</label>
                                <input type="text" name="expediente" size="40" value="<?php echo $expediente ?>" class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Sexo</label>
                                <?php
                                echo $estesexo;
                                ?>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Fecha de Nacimiento</label>
                                <input id="fechanac" name="fechanac" type="text" size="9" onclick='scwShow(this,event);' value="<?php echo $fechanac ?>" readonly class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Correo Electrónico</label>
                                <input type="text" name="email" id="email" size="40" value="<?php echo $email ?>" class="form-input">
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Documento</label>
                                <div class="divspar block">
                                    Tipo: <?php echo $estedoc; ?><br />

                                    No. <input type="text" name="numdoc" id="numdoc" size="40" value="<?php echo $numdoc ?>" class="form-input">
                                </div>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">NIT (Opción CCF)</label>
                                <input type="text" name="nit" size="40" value="<?php echo $nit ?>" class="form-input">
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">NRF (Opción CCF)</label>
                                <input type="text" name="nrf" size="40" value="<?php echo $nrf ?>" class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Giro - Actividad Econom (Opción CCF)</label>
                                <input type="text" name="giro" size="40" value="<?php echo $giro ?>" class="form-input">
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">País</label>
                                <select name="pais" size="1" id="pais" class="form-select" onchange="dodepartamento(); cambiar_prefijos1(); cambiar_prefijos2(); cambiar_prefijos3();">
                                    <option value="" selected="selected">Seleccione</option>
                                    <?php
                                    //array de paises
                                    $paises = array(
                                        "AFAAA" => "Afghanistan",
                                        "ALAAA" => "Albania",
                                        "DZAAA" => "Algeria",
                                        "ASAAA" => "American Samoa",
                                        "ADAAA" => "Andorra",
                                        "AOAAA" => "Angola",
                                        "AIAAA" => "Anguilla",
                                        "AQAAA" => "Antarctica",
                                        "AGAAA" => "Antigua and Barbuda",
                                        "ARAAA" => "Argentina",
                                        "AMAAA" => "Armenia",
                                        "AWAAA" => "Aruba",
                                        "AUAAA" => "Australia",
                                        "ATAAA" => "Austria",
                                        "AZAAA" => "Azerbaijan",
                                        "BSAAA" => "Bahamas",
                                        "BHAAA" => "Bahrain",
                                        "BDAAA" => "Bangladesh",
                                        "BBAAA" => "Barbados",
                                        "BYAAA" => "Belarus",
                                        "BEAAA" => "Belgium",
                                        "BZAAA" => "Belize",
                                        "BJAAA" => "Benin",
                                        "BMAAA" => "Bermuda",
                                        "BTAAA" => "Bhutan",
                                        "BOAAA" => "Bolivia",
                                        "BAAAA" => "Bosnia and Herzegowina",
                                        "BWAAA" => "Botswana",
                                        "BVAAA" => "Bouvet Island",
                                        "BRAAA" => "Brazil",
                                        "IOAAA" => "British Indian Ocean Territory",
                                        "BNAAA" => "Brunei Darussalam",
                                        "BGAAA" => "Bulgaria",
                                        "BFAAA" => "Burkina Faso",
                                        "BIAAA" => "Burundi",
                                        "KHAAA" => "Cambodia",
                                        "CMAAA" => "Cameroon",
                                        "CAAAA" => "Canada",
                                        "CVAAA" => "Cape Verde",
                                        "KYAAA" => "Cayman Islands",
                                        "CFAAA" => "Central African Republic",
                                        "TDAAA" => "Chad",
                                        "CLAAA" => "Chile",
                                        "CNAAA" => "China",
                                        "CXAAA" => "Christmas Island",
                                        "CCAAA" => "Cocos (Keeling) Islands",
                                        "COAAA" => "Colombia",
                                        "KMAAA" => "Comoros",
                                        "CGAAA" => "Congo",
                                        "CDAAA" => "Congo, the Democratic Republic of the",
                                        "CKAAA" => "Cook Islands",
                                        "CRAAA" => "Costa Rica",
                                        "CIAAA" => "Cote d'Ivoire",
                                        "HRAAA" => "Croatia (Hrvatska)",
                                        "CUAAA" => "Cuba",
                                        "CYAAA" => "Cyprus",
                                        "CZAAA" => "Czech Republic",
                                        "DKAAA" => "Denmark",
                                        "DJAAA" => "Djibouti",
                                        "DMAAA" => "Dominica",
                                        "DOAAA" => "Dominican Republic",
                                        "TPAAA" => "East Timor",
                                        "ECAAA" => "Ecuador",
                                        "EGAAA" => "Egypt",
                                        "SVAAA" => "El Salvador",
                                        "GQAAA" => "Equatorial Guinea",
                                        "ERAAA" => "Eritrea",
                                        "EEAAA" => "Estonia",
                                        "ETAAA" => "Ethiopia",
                                        "FKAAA" => "Falkland Islands (Malvinas)",
                                        "FOAAA" => "Faroe Islands",
                                        "FJAAA" => "Fiji",
                                        "FIAAA" => "Finland",
                                        "FRAAA" => "France",
                                        "FXAAA" => "France, Metropolitan",
                                        "GFAAA" => "French Guiana",
                                        "PFAAA" => "French Polynesia",
                                        "TFAAA" => "French Southern Territories",
                                        "GAAAA" => "Gabon",
                                        "GMAAA" => "Gambia",
                                        "GEAAA" => "Georgia",
                                        "DEAAA" => "Germany",
                                        "GHAAA" => "Ghana",
                                        "GIAAA" => "Gibraltar",
                                        "GRAAA" => "Greece",
                                        "GLAAA" => "Greenland",
                                        "GDAAA" => "Grenada",
                                        "GPAAA" => "Guadeloupe",
                                        "GUAAA" => "Guam",
                                        "GTAAA" => "Guatemala",
                                        "GNAAA" => "Guinea",
                                        "GWAAA" => "Guinea-Bissau",
                                        "GYAAA" => "Guyana",
                                        "HTAAA" => "Haiti",
                                        "HMAAA" => "Heard and Mc Donald Islands",
                                        "VAAAA" => "Holy See (Vatican City State)",
                                        "HNAAA" => "Honduras",
                                        "HKAAA" => "Hong Kong",
                                        "HUAAA" => "Hungary",
                                        "ISAAA" => "Iceland",
                                        "INAAA" => "India",
                                        "IDAAA" => "Indonesia",
                                        "IRAAA" => "Iran (Islamic Republic of)",
                                        "IQAAA" => "Iraq",
                                        "IEAAA" => "Ireland",
                                        "ILAAA" => "Israel",
                                        "ITAAA" => "Italy",
                                        "JMAAA" => "Jamaica",
                                        "JPAAA" => "Japan",
                                        "JOAAA" => "Jordan",
                                        "KZAAA" => "Kazakhstan",
                                        "KEAAA" => "Kenya",
                                        "KIAAA" => "Kiribati",
                                        "KPAAA" => "Korea, Democratic People's Republic of",
                                        "KRAAA" => "Korea, Republic of",
                                        "KWAAA" => "Kuwait",
                                        "KGAAA" => "Kyrgyzstan",
                                        "LAAAA" => "Lao People's Democratic Republic",
                                        "LVAAA" => "Latvia",
                                        "LBAAA" => "Lebanon",
                                        "LSAAA" => "Lesotho",
                                        "LRAAA" => "Liberia",
                                        "LYAAA" => "Libyan Arab Jamahiriya",
                                        "LIAAA" => "Liechtenstein",
                                        "LTAAA" => "Lithuania",
                                        "LUAAA" => "Luxembourg",
                                        "MOAAA" => "Macau",
                                        "MKAAA" => "Macedonia, The Former Yugoslav Republic of",
                                        "MGAAA" => "Madagascar",
                                        "MWAAA" => "Malawi",
                                        "MYAAA" => "Malaysia",
                                        "MVAAA" => "Maldives",
                                        "MLAAA" => "Mali",
                                        "MTAAA" => "Malta",
                                        "MHAAA" => "Marshall Islands",
                                        "MQAAA" => "Martinique",
                                        "MRAAA" => "Mauritania",
                                        "MUAAA" => "Mauritius",
                                        "YTAAA" => "Mayotte",
                                        "MXAAA" => "Mexico",
                                        "FMAAA" => "Micronesia, Federated States of",
                                        "MDAAA" => "Moldova, Republic of",
                                        "MCAAA" => "Monaco",
                                        "MNAAA" => "Mongolia",
                                        "MSAAA" => "Montserrat",
                                        "MAAAA" => "Morocco",
                                        "MZAAA" => "Mozambique",
                                        "MMAAA" => "Myanmar",
                                        "NAAAA" => "Namibia",
                                        "NRAAA" => "Nauru",
                                        "NPAAA" => "Nepal",
                                        "NLAAA" => "Netherlands",
                                        "ANAAA" => "Netherlands Antilles",
                                        "NCAAA" => "New Caledonia",
                                        "NZAAA" => "New Zealand",
                                        "NIAAA" => "Nicaragua",
                                        "NEAAA" => "Niger",
                                        "NGAAA" => "Nigeria",
                                        "NUAAA" => "Niue",
                                        "NFAAA" => "Norfolk Island",
                                        "MPAAA" => "Northern Mariana Islands",
                                        "NOAAA" => "Norway",
                                        "OMAAA" => "Oman",
                                        "PKAAA" => "Pakistan",
                                        "PWAAA" => "Palau",
                                        "PAAAA" => "Panama",
                                        "PGAAA" => "Papua New Guinea",
                                        "PYAAA" => "Paraguay",
                                        "PEAAA" => "Peru",
                                        "PHAAA" => "Philippines",
                                        "PNAAA" => "Pitcairn",
                                        "PLAAA" => "Poland",
                                        "PTAAA" => "Portugal",
                                        "PRAAA" => "Puerto Rico",
                                        "QAAAA" => "Qatar",
                                        "REAAA" => "Reunion",
                                        "ROAAA" => "Romania",
                                        "RUAAA" => "Russian Federation",
                                        "RWAAA" => "Rwanda",
                                        "KNAAA" => "Saint Kitts and Nevis",
                                        "LCAAA" => "Saint LUCIA",
                                        "VCAAA" => "Saint Vincent and the Grenadines",
                                        "WSAAA" => "Samoa",
                                        "SMAAA" => "San Marino",
                                        "STAAA" => "Sao Tome and Principe",
                                        "SAAAA" => "Saudi Arabia",
                                        "SNAAA" => "Senegal",
                                        "SCAAA" => "Seychelles",
                                        "SIAAA" => "Sierra Leone",
                                        "SGAAA" => "Singapore",
                                        "SKAAA" => "Slovakia (Slovak Republic)",
                                        "SIAAA" => "Slovenia",
                                        "SBAAB" => "Solomon Islands",
                                        "SOAAA" => "Somalia",
                                        "ZAABD" => "South Africa",
                                        "GSAAA" => "South Georgia and the South Sandwich Islands",
                                        "ESAAA" => "Spain",
                                        "LHAAA" => "Sri Lanka",
                                        "SHAAA" => "St. Helena",
                                        "SCHAA" => "St. Pierre and Miquelon",
                                        "SUDAA" => "Sudan",
                                        "SRBAA" => "Suriname",
                                        "SJMAA" => "Svalbard and Jan Mayen Islands",
                                        "SZAAA" => "Swaziland",
                                        "SEAAA" => "Sweden",
                                        "CHAAA" => "Switzerland",
                                        "SYRAA" => "Syrian Arab Republic",
                                        "TWNAA" => "Taiwan, Province of China",
                                        "TJIAA" => "Tajikistan",
                                        "TZAAA" => "Tanzania, United Republic of",
                                        "THAAA" => "Thailand",
                                        "TGAAA" => "Togo",
                                        "TKLAA" => "Tokelau",
                                        "TOAAA" => "Tonga",
                                        "TTAAA" => "Trinidad and Tobago",
                                        "TUNAA" => "Tunisia",
                                        "TURAA" => "Turkey",
                                        "TMAAA" => "Turkmenistan",
                                        "TCAAA" => "Turks and Caicos Islands",
                                        "TVAAA" => "Tuvalu",
                                        "UGAAA" => "Uganda",
                                        "UAAAA" => "Ukraine",
                                        "AEAAA" => "United Arab Emirates",
                                        "GBAAA" => "United Kingdom",
                                        "USAAA" => "United States",
                                        "UMAAA" => "United States Minor Outlying Islands",
                                        "UYAAA" => "Uruguay",
                                        "UZAAA" => "Uzbekistan",
                                        "VUAAA" => "Vanuatu",
                                        "VEAAA" => "Venezuela",
                                        "VNAAA" => "Viet Nam",
                                        "VGAAA" => "Virgin Islands (British)",
                                        "VIAAA" => "Virgin Islands (U.S.)",
                                        "WFAAA" => "Wallis and Futuna Islands",
                                        "EHAAA" => "Western Sahara",
                                        "YEAAA" => "Yemen",
                                        "YUAAA" => "Yugoslavia",
                                        "ZMAAA" => "Zambia",
                                        "ZWAAA" => "Zimbabwe"
                                    );
                                    // Array de paises principales
                                    $paises_prioritarios = array(
                                        "CAAAA" => "Canada",
                                        "USAAA" => "United States",
                                        "CRAAA" => "Costa Rica",
                                        "GTAAA" => "Guatemala",
                                        "SVAAA" => "El Salvador",
                                        "HNAAA" => "Honduras",
                                        "PAAAA" => "Panama"
                                    );
                                    foreach ($paises_prioritarios as $codigo => $nombre) {
                                        echo "<option value=\"$codigo\">$nombre</option>";
                                    }
                                    echo ' <option value="">----------------------------------------------------------</option> ';
                                    foreach ($paises as $codigo => $nombre) {
                                        $selected = ($pais == $codigo) ? 'selected="selected"' : '';
                                        echo '<option value="' . htmlspecialchars($codigo) . '" ' . $selected . '>' . htmlspecialchars($nombre) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Código Postal</label>
                                <input type="text" name="codigopostal" id='codigopostal' size="40" value="<?php echo $codigopostal ?>" class="form-input">
                            </div>
                        </div>
                    
                        <div id="elsalvador" style="display: none;">
                            <div class="divspar">
                                <div class="primero">
                                    <label for="" class="form-label">Departamento</label>
                                    <?php
                                        $departamentos2 = "<select name='departamento1' id='departamento1' class='form-select' onchange='domunicipios();'>";
                                        $departamentos2 = $departamentos2."<option value=''></option>";

                                        for($i=0;$i<count($array_codigo_depto);$i++){
                                            if($cod_departamento == $array_codigo_depto[$i]){
                                                $departamentos2 = $departamentos2."<option value='".$array_codigo_depto[$i]."' selected>".$array_nombre_depto[$i]."</option>";
                                            }else{
                                                $departamentos2 = $departamentos2."<option value='".$array_codigo_depto[$i]."'>".$array_nombre_depto[$i]."</option>";
                                            }
                                        }
                
                                        $departamentos2 = $departamentos2."</select>";

                                        echo $departamentos2;
                                    ?>
                                </div>
                                <div class="primero">
                                    <div id='esteciudad_es' style='display: none;'>
                                        <label for="" class="form-label">Ciudad</label>
                                    </div>
                                    <?php
                                        //echo "<div id='divmunicipio2' style='display: none;'>";
                                            echo "<div id='ahuachapan' style='display: none;'>";
                                                echo "<select name='municipio1' id='municipio1' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado3 = $obj->ObtenerMunicipiosDte($conx, 1);
                                                    while ($datos3 = $resultado3->fetch_array()) {
                                                        $codigo = $datos3['codigo'];
                                                        $nombre = $datos3['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "01")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='santaana' style='display: none;'>";
                                                echo "<select name='municipio2' id='municipio2' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado4 = $obj->ObtenerMunicipiosDte($conx, 2);
                                                    while ($datos4 = $resultado4->fetch_array()) {
                                                        $codigo = $datos4['codigo'];
                                                        $nombre = $datos4['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "02")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='sonsonate' style='display: none;'>";
                                                echo "<select name='municipio3' id='municipio3' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado5 = $obj->ObtenerMunicipiosDte($conx, 3);
                                                    while ($datos5 = $resultado5->fetch_array()) {
                                                        $codigo = $datos5['codigo'];
                                                        $nombre = $datos5['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "03")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='chalatenango' style='display: none;'>";
                                                echo "<select name='municipio4' id='municipio4' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado6 = $obj->ObtenerMunicipiosDte($conx, 4);
                                                    while ($datos6 = $resultado6->fetch_array()) {
                                                        $codigo = $datos6['codigo'];
                                                        $nombre = $datos6['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "04")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='lalibertad' style='display: none;'>";
                                                echo "<select name='municipio5' id='municipio5' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado7 = $obj->ObtenerMunicipiosDte($conx, 5);
                                                    while ($datos7 = $resultado7->fetch_array()) {
                                                        $codigo = $datos7['codigo'];
                                                        $nombre = $datos7['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "05")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='sansalvador' style='display: none;'>";
                                                echo "<select name='municipio6' id='municipio6' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado8 = $obj->ObtenerMunicipiosDte($conx, 6);
                                                    while ($datos8 = $resultado8->fetch_array()) {
                                                        $codigo = $datos8['codigo'];
                                                        $nombre = $datos8['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "06")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='cuscatlan' style='display: none;'>";
                                                echo "<select name='municipio7' id='municipio7' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado9 = $obj->ObtenerMunicipiosDte($conx, 7);
                                                    while ($datos9 = $resultado9->fetch_array()) {
                                                        $codigo = $datos9['codigo'];
                                                        $nombre = $datos9['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "07")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='lapaz' style='display: none;'>";
                                                echo "<select name='municipio8' id='municipio8' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado10 = $obj->ObtenerMunicipiosDte($conx, 8);
                                                    while ($datos10 = $resultado10->fetch_array()) {
                                                        $codigo = $datos10['codigo'];
                                                        $nombre = $datos10['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "08")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='cabanas' style='display: none;'>";
                                                echo "<select name='municipio9' id='municipio9' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado11 = $obj->ObtenerMunicipiosDte($conx, 9);
                                                    while ($datos11 = $resultado11->fetch_array()) {
                                                        $codigo = $datos11['codigo'];
                                                        $nombre = $datos11['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "09")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='sanvicente' style='display: none;'>";
                                                echo "<select name='municipio10' id='municipio10' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado12 = $obj->ObtenerMunicipiosDte($conx, 10);
                                                    while ($datos12 = $resultado12->fetch_array()) {
                                                        $codigo = $datos12['codigo'];
                                                        $nombre = $datos12['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "10")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='usulutan' style='display: none;'>";
                                                echo "<select name='municipio11' id='municipio11' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado13 = $obj->ObtenerMunicipiosDte($conx, 11);
                                                    while ($datos13 = $resultado13->fetch_array()) {
                                                        $codigo = $datos13['codigo'];
                                                        $nombre = $datos13['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "11")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='sanmiguel' style='display: none;'>";
                                                echo "<select name='municipio12' id='municipio12' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado3 = $obj->ObtenerMunicipiosDte($conx, 12);
                                                    while ($datos3 = $resultado3->fetch_array()) {
                                                        $codigo = $datos3['codigo'];
                                                        $nombre = $datos3['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "12")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='morazan' style='display: none;'>";
                                                echo "<select name='municipio13' id='municipio13' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado3 = $obj->ObtenerMunicipiosDte($conx, 13);
                                                    while ($datos3 = $resultado3->fetch_array()) {
                                                        $codigo = $datos3['codigo'];
                                                        $nombre = $datos3['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "13")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";

                                            echo "<div id='launion' style='display: none;'>";
                                                echo "<select name='municipio14' id='municipio14' class='form-select'>";
                                                    echo "<option value=''></option>";
                                                    $resultado3 = $obj->ObtenerMunicipiosDte($conx, 14);
                                                    while ($datos3 = $resultado3->fetch_array()) {
                                                        $codigo = $datos3['codigo'];
                                                        $nombre = $datos3['nombre'];

                                                        if(($codigo == $cod_municipio) && ($cod_departamento == "14")){
                                                            echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                                        }else{
                                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                                        }
                                                    }
                                                echo "</select>";
                                            echo "</div>";
                                        //echo "</div>";
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                        <div id="restodelmundo" style="display: none;">
                            <div class="divspar">
                                <div class="primero">
                                    <label for="" class="form-label">Departamento</label>
                                    <input type="text" name="departamento" id="departamento" size="40" value="<?php echo $departamento ?>" class="form-input">
                                </div>
                                <div class="primero">
                                    <label for="" class="form-label">Ciudad</label>
                                    <input type="text" name="ciudad" id="ciudad" size="40" value="<?php echo $ciudad ?>" class="form-input">
                                </div>
                            </div>
                        </div>
                        
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Dirección</label>
                                <input type="text" name="direccion" id="direccion" size="40" value="<?php echo $direccion ?>" class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Ocupación</label>
                                <input type="text" name="ocupacion" id="ocupacion" size="40" value="<?php echo $ocupacion ?>" class="form-input">
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Teléfono casa</label>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Celular</label>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero" id="prefijo1">
                                <select name="prefijo1" id="prefijo1" class="form-select">
                                    <option value="">----</option>
                                    <?php
                                        while ($data30 = $resultado30->fetch_array()) {
                                            $prefijo = $data30['prefijo'];
                                            $pais = $data30['pais'];

                                            if($prefijo1 == $prefijo){
                                                echo "<option value='".$prefijo."' selected>(".$prefijo.") ".$pais."</option>";
                                            }else{
                                                echo "<option value='".$prefijo."'>(".$prefijo.") ".$pais."</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="primero">
                                <input type="text" name="telefono" id="telefono" size="40" value="<?php echo $telefono ?>" class="form-input">
                            </div>
                            <div class="primero" id="prefijo2">
                                <select name="prefijo2" id="prefijo2" class="form-select">
                                    <option value="">----</option>
                                    <?php
                                        while ($data31 = $resultado31->fetch_array()) {
                                            $prefijo = $data31['prefijo'];
                                            $pais = $data31['pais'];

                                            if($prefijo2 == $prefijo){
                                                echo "<option value='".$prefijo."' selected>(".$prefijo.") ".$pais."</option>";
                                            }else{
                                                echo "<option value='".$prefijo."'>(".$prefijo.") ".$pais."</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="primero">
                                <input type="text" name="celular" id="celular" size="40" value="<?php echo $celular ?>" class="form-input">
                            </div>
                        </div>
                        
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Teléfono Oficina</label>
                                
                            </div>
                            <div class="primero">
                                
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Referido por</label>
                                <div class="divspar">
                                    
                                </div>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Especifique</label>
                            </div>
                        </div>

                        <div class="divspar">
                            <div class="primero" id="prefijo3">
                                <select name="prefijo3" id="prefijo3" class="form-select">
                                    <option value="">----</option>
                                    <?php
                                        while ($data32 = $resultado32->fetch_array()) {
                                            $prefijo = $data32['prefijo'];
                                            $pais = $data32['pais'];

                                            if($prefijo3 == $prefijo){
                                                echo "<option value='".$prefijo."' selected>(".$prefijo.") ".$pais."</option>";
                                            }else{
                                                echo "<option value='".$prefijo."'>(".$prefijo.") ".$pais."</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="primero">
                                <input type="text" name="teloficina" id="teloficina" size="40" value="<?php echo $teloficina ?>" class="form-input">
                            </div>
                            <div class="primero">
                                
                                <div class="divspar">
                                    <?php
                                        echo "<select name='referidopor' size='1' id='referidopor' class='form-select'>";

                                        echo "<option value='Google' ";

                                        if ($referidopor == "Google") {

                                            echo "selected='selected'";
                                        }

                                        echo ">Google</option>";

                                        echo "<option value='Facebook' ";

                                        if ($referidopor == "Facebook") {

                                            echo "selected='selected'";
                                        }

                                        echo ">Facebook</option>  ";

                                        echo "<option value='Internet' ";

                                        if ($referidopor == "Internet") {

                                            echo "selected='selected'";
                                        }

                                        echo ">Internet</option>";

                                        echo "<option value='Amigo' ";

                                        if ($referidopor == "Amigo") {

                                            echo "selected='selected'";
                                        }

                                        echo ">Por un Amigo</option> ";

                                        echo "<option value='Periodico' ";

                                        if ($referidopor == "Periodico") {

                                            echo "selected='selected'";
                                        }

                                        echo ">Periódico</option>";

                                        echo "<option value='Recomendacion de mi Doctor' ";

                                        if ($referidopor == "Recomendacion de mi Doctor") {

                                            echo "selected='selected'";
                                        }

                                        echo ">Recomendación de mi Doctor</option>";

                                        echo "<option value='Otro' ";

                                        if ($referidopor == "Otro") {

                                            echo "selected='selected'";
                                        }

                                        echo ">Otro</option>";
                                        echo "</select><br />";
                                    ?>
                                    
                                </div>
                            </div>
                            <div class="primero">
                                <input type='text' name='referidoporespecifique' id='referidoporespecique' value='<?php echo $referidoporespecifique ?>' 
                                size='18' class='form-input large'>
                            </div>
                        </div>

                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Médico Principal</label>
                                <input type="text" name="medico_principal" id="medico_principal" size="40" value="<?php echo $medicoprincipal ?>" class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Cuenta Manejada por</label>
                                <input type="text" name="asesores" id="asesores" size="40" value="<?php echo $asesor ?>" class="form-input">
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Seguro Médico</label>
                                <input type="text" name="seguro" id="seguro" value="<?php echo $seguro ?>" size="40" class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Certificado</label>
                                <input type="text" name="certificado" id="certificado" value="<?php echo $certificado ?>" size="40" class="form-input">
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Póliza</label>
                                <input type="text" name="poliza" id="poliza" value="<?php echo $poliza ?>" size="40" class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Empresa Contratante</label>
                                <input type="text" name="contratante" id="contratante" value="<?php echo $contratante ?>" size="40" class="form-input">
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Límite de Crédito (US$)</label>
                                <input type='text' name='limite' id='limite' maxlength='8' size='8' value="<?php echo $limite ?>" class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Plazo Máximo (días)</label>
                                <?php
                                $opcintentobajar = array();

                                $opcintentobajar[0] = "";

                                $opcintentobajar[1] = "30";

                                $opcintentobajar[2] = "60";

                                $opcintentobajar[3] = "90";

                                $mostrarintentobajar = "<select name='plazomaximo' id='plazomaximo' class='form-select'>";



                                for ($i = 0; $i < 4; $i++) {

                                    if ($plazomaximo == $opcintentobajar[$i]) {

                                        $mostrarintentobajar = $mostrarintentobajar . "<option value='" . $opcintentobajar[$i] . "' selected>" . $opcintentobajar[$i] . "</option>";
                                    } else {

                                        $mostrarintentobajar = $mostrarintentobajar . "<option value='" . $opcintentobajar[$i] . "'>" . $opcintentobajar[$i] . "</option>";
                                    }
                                }



                                $mostrarintentobajar = $mostrarintentobajar . "</select>";



                                // -----------------------------------------------------



                                echo $mostrarintentobajar;
                                ?>
                            </div>
                        </div>
                        <div class="primero">
                            <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">
                            <input type="hidden" name="credito_asignado" id="credito_asignado" value="<?php echo $saldoactual ?>">
                            <input type="submit" value="Modificar" name="modboton" id="modboton" class="submit-button">
                            <span id="mensajes"></span>
                            <span id="mensajes2" style="color:#fff;"></span>
                            <span id="mensajes3"></span><br /><br />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Llamando a la función con los IDs de los inputs
        window.onload = function() {
            dodepartamento();
            domunicipios();
            cambiar_prefijos1();
            cambiar_prefijos2();
            cambiar_prefijos3();
        };
    </script>
    <script type="text/javascript" src="./assets/js/pacientes/validaciones_mod.js"></script>
</body>

</html>