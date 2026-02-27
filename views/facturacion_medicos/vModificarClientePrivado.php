<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Modificar cliente privado</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script src="./assets/js/facturacion_medicos/funciones3.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar cliente privado #ID <?php echo $id; ?></div>
            <div class="action-buttons">
                <a href="index.php?acc=vClientesPrivadosMedicos" class="btn-primary">Regresar</a>
            </div>
            <form action="./controllers/facturacion_medicos/cModificarClientePrivado.php?id=<?php echo $id; ?>&accion=1" method="post" class="form-principal">
                <label for="tipopersona" class="form-label">Tipo Cliente:</label>
                <select name="tipopersona" id="tipopersona" class="form-select" onchange="mostrarCampos(this.value);" required>
                    <option value="Persona Natural" <?php echo ($tipo_persona == "Persona Natural") ? 'selected' : ''; ?>>Persona Natural</option>
                    <option value="Persona Juridica" <?php echo ($tipo_persona == "Persona Juridica") ? 'selected' : ''; ?>>Persona Juridica</option>
                </select>
                <label for="nombre" class="form-label">Cliente</label>
                <input type="text" name="nombre" id="nombre" class="form-input" value="<?php echo $nombre; ?>" required>
                <div class="flex">
                    <div class="parte1">
                        <label for="tipodocumento" class="form-label" id="tipodocumentolabel">Documento:</label>
                        <select name="tipodocumento" id="tipodocumento" class="form-select">
                            <option value="">Tipo de documento</option>
                            <option value="dui" <?php echo (!empty($dui) && empty($pasaporte) && empty($documento_ca)) ? 'selected' : ''; ?>>DUI</option>
                            <option value="pasaporte" <?php echo (!empty($pasaporte) && empty($dui) && empty($documento_ca)) ? 'selected' : ''; ?>>Pasaporte</option>
                            <option value="documento_centroamericano" <?php echo (!empty($documento_ca) && empty($dui) && empty($pasaporte)) ? 'selected' : ''; ?>>Documento centroamericano</option>
                        </select>
                    </div>
                    <div class="parte1">
                        <label for="numdocumento" class="form-label" id="numdocumentolabel">Número de documento:</label>
                        <input type="text" name="numdocumento" id="numdocumento" class="form-input" value="<?php echo !empty($dui) ? $dui : (!empty($pasaporte) ? $pasaporte : $documento_ca); ?>">
                    </div>
                </div>
                <div class="flex">
                    <div class="parte1">
                        <label for="nit" class="form-label">NIT:</label>
                        <input type="text" name="nit" id="nit" class="form-input" value="<?php echo $nit; ?>" required>
                    </div>
                    <div class="parte1">
                        <label for="registro" class="form-label">N° de registro:</label>
                        <input type="text" name="registro" id="registro" class="form-input" value="<?php echo $registro; ?>" required>
                    </div>
                </div>
                <div class="flex">
                    <div class="parte1">
                        <label for="giro" class="form-label">Giro/Actividad económica:</label>
                        <input type="text" name="giro" id="giro" class="form-input" value="<?php echo $giro; ?>" required>
                    </div>
                    <div class="parte1">
                        <label for="codigoactividad" class="form-label">Cod/actividad económica:</label>
                        <input type="text" name="codigoactividad" id="codigoactividad" class="form-input" onkeyup="buscarActividadEconomica(this.value, 'resultados_actividad3');" value="<?php echo $codigo_actividad; ?>" required>
                        <div id="resultados_actividad3"></div>
                    </div>
                </div>
                <label for="direccion" class="form-label">Dirección:</label>
                <input type="text" name="direccion" id="direccion" class="form-input" value="<?php echo $direccion; ?>" required>
                <label for="pais" class="form-label">País:</label>
                <select name="pais" id="pais" class="form-select" onchange="cambiarPais(this.value);" required>
                    <option value="">Seleccione un país</option>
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
                        $selected = ($pais == $codigo) ? 'selected' : '';
                        echo "<option value=\"$codigo\" $selected>$nombre</option>";
                    }
                    echo ' <option value="">----------------------------------------------------------</option> ';
                    foreach ($paises as $codigo => $nombre) {
                        // Evitar duplicados de los prioritarios
                        if (isset($paises_prioritarios[$codigo])) continue;
                        $selected = ($pais == $codigo) ? 'selected' : '';
                        echo "<option value=\"$codigo\" $selected>$nombre</option>";
                    }
                    ?>
                </select>
                <div class="flex">
                    <div class="parte1">
                        <label for="departamento" class="form-label" id="departamentolabel">Departamento:</label>
                        <select name="departamento" id="departamento_select" class="form-select" onchange="buscarMunicipio(this.value);">
                            <option value="">Seleccione un departamento</option>
                            <?php
                            foreach ($departamentos as $dept) {
                                $selected = ($cod_departamento == $dept['codigo']) ? 'selected' : '';
                                echo "<option value=\"{$dept['codigo']}\" $selected>{$dept['nombre']}</option>";
                            }
                            ?>
                        </select>
                        <input type="text" name="departamento_input" id="departamento_input" class="form-input" value="<?php echo $departamento; ?>" style="display:none;">
                    </div>
                    <div class="parte1">
                        <label for="municipio" class="form-label" id="municipiolabel">Municipio:</label>
                        <select name="municipio" id="municipio_select" class="form-select">
                            <option value="">Seleccione un municipio</option>
                            <?php
                            foreach ($municipios as $mun) {
                                $selected = ($cod_municipio == $mun['codigo']) ? 'selected' : '';
                                echo "<option value=\"{$mun['codigo']}\" $selected>{$mun['nombre']}</option>";
                            }
                            ?>
                        </select>
                        <div id="mostrarmunicipios"></div>
                        <input type="text" name="municipio_input" id="municipio_input" class="form-input" value="<?php echo $ciudad; ?>" style="display:none;">
                    </div>
                </div>
                <label for="nomcontacto" class="form-label" id="nomcontactolabel">Nombre de contacto:</label>
                <input type="text" name="nomcontacto" id="nomcontacto" class="form-input" value="<?php echo $nombre_contacto; ?>">
                <label for="prefijocontacto" class="form-label" id="prefijocontactolabel">Prefijo contacto:</label>
                <div class="flex" id="telcontacto_block">
                    <select name="prefijocontacto" id="prefijocontacto" class="form-select">
                        <option value="">Prefijo</option>
                        <?php
                        foreach ($prefijos as $prefijo) {
                            $selected = ($prefijo3 == $prefijo['prefijo']) ? 'selected' : '';
                            echo "<option value=\"{$prefijo['prefijo']}\" $selected>{$prefijo['prefijo']} - {$prefijo['pais']}</option>";
                        }
                        ?>
                    </select>
                    <input type="text" name="telcontacto" id="telcontacto" class="form-input" value="<?php echo $telefono_contacto; ?>">
                </div>
                <label for="telefono1" class="form-label">Teléfono 1:</label>
                <div class="flex">
                    <select name="prefijo1" id="prefijo1" class="form-select">
                        <option value="">Prefijo</option>
                        <?php
                        foreach ($prefijos as $prefijo) {
                            $selected = ($prefijo1 == $prefijo['prefijo']) ? 'selected' : '';
                            echo "<option value=\"{$prefijo['prefijo']}\" $selected>{$prefijo['prefijo']} - {$prefijo['pais']}</option>";
                        }
                        ?>
                    </select>
                    <input type="text" name="telefono1" id="telefono1" class="form-input" value="<?php echo $telefono1; ?>">
                </div>
                <label for="telefono2" class="form-label">Teléfono 2:</label>
                <div class="flex">
                    <select name="prefijo2" id="prefijo2" class="form-select">
                        <option value="">Prefijo</option>
                        <?php
                        foreach ($prefijos as $prefijo) {
                            $selected = ($prefijo2 == $prefijo['prefijo']) ? 'selected' : '';
                            echo "<option value=\"{$prefijo['prefijo']}\" $selected>{$prefijo['prefijo']} - {$prefijo['pais']}</option>";
                        }
                        ?>
                    </select>
                    <input type="text" name="telefono2" id="telefono2" class="form-input" value="<?php echo $telefono2; ?>">
                </div>
                <div class="flex">
                    <div class="parte1">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" name="email" id="email" class="form-input" value="<?php echo $email; ?>" required>
                    </div>
                    <div class="parte1">
                        <label for="emailfacturacion" class="form-label">Email facturación:</label>
                        <input type="email" name="emailfacturacion" id="emailfacturacion" class="form-input" value="<?php echo $email_facturacion; ?>" required>
                    </div>
                </div>
                <div align='center'>
                    <input type="submit" value="Modificar cliente" class="btn-primary">
                </div>
            </form>
        </div>
    </div>
    </div>
</body>

</html>