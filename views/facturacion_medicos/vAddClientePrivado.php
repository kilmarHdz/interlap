<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar cliente privado</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script src="./assets/js/facturacion_medicos/funciones2.js"></script>
    <script src="./assets/js/facturacion_medicos/funciones3.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Agregar Cliente Privado</div>
            <div class="action-buttons">
                <a href="index.php?acc=vClientesPrivadosMedicos" class="btn-primary">Regresar</a>
            </div>
            <div align='left'>
                <b>Tipo de cliente:</b>
                <select name="tipocliente" id="tipocliente" class="form-select small" onchange="mostrarFormularioCliente(this.value);">
                    <option value="">Seleccionar</option>
                    <option value="natural">Persona Natural</option>
                    <option value="juridico">Persona Jurídico</option>
                </select>
            </div>
            <div id="natural" style="display:none;">
                <form action="./controllers/facturacion_medicos/cAgregarClientePrivado.php?cliente=natural" method="post" class="form-principal">

                    <label for="nombre" class="form-label">Cliente:</label>
                    <input type="text" name="nombre" id="nombre" class="form-input" placeholder="Nombre completo" required>
                    <div class="flex">
                        <div class="parte1">
                            <label for="tipodocumento" class="form-label">Documento:</label>
                            <select name="tipodocumento" id="tipodocumento" onchange="mostrarTipoDocumento(this.value);" class="form-select small" required>
                                <option value="">Tipo de documento</option>
                                <option value="dui">DUI</option>
                                <option value="pasaporte">Pasaporte</option>
                                <option value="documento_centroamericano">Documento centroamericano</option>
                            </select>

                        </div>
                        <div class="parte1">
                            <div id="documentooculto" style="display: none;">
                                <label for="num_documento" class="form-label" id="label_num_documento">Número de documento:</label>
                                <input type="text" name="num_documento" id="num_documento" class="form-input small" placeholder="Número de documento" required>
                            </div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="parte1">
                            <label for="nit" class="form-label">NIT:</label>
                            <input type="text" name="nit" id="nit" class="form-input small" placeholder="Número de NIT" required>

                        </div>
                        <div class="parte1">
                            <label for="registro" class="form-label">Registro:</label>
                            <input type="text" name="registro" id="registro" class="form-input small" placeholder="Número de registro" required>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="parte1">
                            <label for="actividadeconomica" class="form-label">Giro/Actividad economica:</label>
                            <input type="text" name="actividadeconomica" id="actividadeconomica" class="form-input small" placeholder="Giro/Actividad economica" required>
                        </div>
                        <div class="parte1">
                            <label for="codactividadeconomica" class="form-label">Cod/actividad económica:</label>
                            <input type="text" name="codactividadeconomica" id="codactividadeconomica" onkeyup="buscarActividadEconomica(this.value, 'resultados_actividad');" class="form-input small" placeholder="Código de actividad económica" required>
                            <div id="resultados_actividad"></div>
                        </div>
                    </div>
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" name="direccion" id="direccion" class="form-input" placeholder="Dirección" required>

                    <label for="pais" class="form-label">País:</label>
                    <select name="pais1" size="1" id="pais1" onchange="buscarDepartamento(this.value);" class="form-select" required>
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
                            echo "<option value=\"$codigo\">$nombre</option>";
                        }
                        ?>
                    </select>
                    <div class="flex">
                        <div class="parte1">
                            <div id="mostrardepartamentos"></div>
                            <div id="departamentosinput" style="display:none;">
                                <label for="departamento" class="form-label">Departamento:</label>
                                <input type="text" name="departamentoinput" id="departamentoinput" class="form-input small" placeholder="Departamento">
                            </div>
                        </div>
                        <div class="parte1">
                            <div id="mostrarmunicipios"></div>
                            <div id="municipiosinput" style="display:none;">
                                <label for="municipio" class="form-label">Municipio:</label>
                                <input type="text" name="municipioinput" id="municipioinput" class="form-input small" placeholder="Municipio">
                            </div>
                        </div>
                    </div>
                    <label for="telefono1" class="form-label">Teléfono 1:</label>
                    <div style="display: flex; gap:10px; justify-content:center; text-align:center;">
                        <select name="prefijo1" id="prefijo1" class="form-select small" required>
                            <option value="">----</option>
                            <?php
                            if ($resultadoscont > 0) {
                                foreach ($prefijos as $prefijo) {
                                    $id = $prefijo['id'];
                                    $pais = $prefijo['pais'];
                                    $codigo = $prefijo['prefijo'];
                                    echo "<option value='$codigo'>$codigo ($pais)</option>";
                                }
                            } else {
                                echo "<option value=''>No se encontraron prefijos</option>";
                            }
                            ?>
                        </select>
                        <input type="text" name="telefono1" id="telefono1" class="form-input small" required>
                    </div>
                    <label for="telefono2" class="form-label">Teléfono 2:</label>
                    <div style="display: flex; gap:10px; justify-content:center; text-align:center;">
                        <select name="prefijo2" id="prefijo2" class="form-select small">
                            <option value="">----</option>
                            <?php
                            if ($resultadoscont > 0) {
                                foreach ($prefijos as $prefijo) {
                                    $id = $prefijo['id'];
                                    $pais = $prefijo['pais'];
                                    $codigo = $prefijo['prefijo'];
                                    echo "<option value='$codigo'>$codigo ($pais)</option>";
                                }
                            } else {
                                echo "<option value=''>No se encontraron prefijos</option>";
                            }
                            ?>
                        </select>
                        <input type="text" name="telefono2" id="telefono2" class="form-input small">
                    </div>
                    <div class="flex">
                        <div class="parte1">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" name="email" id="email" class="form-input small" required>

                        </div>
                        <div class="parte1">
                            <label for="emailfacturacion" class="form-label">Email de Facturación:</label>
                            <input type="email" name="emailfacturacion" id="emailfacturacion" class="form-input small" required>
                        </div>
                    </div>
                    <input type="submit" value="Agregar Cliente" class="btn-primary">
                </form>
            </div>
            <div id="juridico" style="display: none;">
                <form action="./controllers/facturacion_medicos/cAgregarClientePrivado.php?cliente=juridico" method="post" class="form-principal">
                    <div class="flex">
                        <div class="parte1">
                            <label for="cliente" class="form-label">Cliente:</label>
                            <input type="text" name="cliente" id="cliente" class="form-input small" placeholder="Nombre completo" required>
                        </div>
                        <div class="parte1">
                            <label for="nit" class="form-label">NIT:</label>
                            <input type="text" name="nit" id="nit" class="form-input small" placeholder="Número de NIT" required>
                        </div>
                    </div>
                    <label for="registro" class="form-label">Registro:</label>
                    <input type="text" name="registro" id="registro" class="form-input" placeholder="Número de Registro" required>
                    <div class="flex">
                        <div class="parte1">
                            <label for="giro" class="form-label">Giro/Actividad economica:</label>
                            <input type="text" name="giro" id="giro" class="form-input small" placeholder="Giro/Actividad economica" required>
                        </div>
                        <div class="parte1">
                            <label for="codigo_actividad" class="form-label">Cod/actividad económica:</label>
                            <input type="text" name="codigo_actividad" id="codigo_actividad" class="form-input small" onkeyup="buscarActividadEconomica(this.value, 'resultados_actividad2');" placeholder="Código de Actividad Economica" required>
                            <div id="resultados_actividad2"></div>
                        </div>
                    </div>
                    <label for="direccion" class="form-label">Dirección:</label>
                    <input type="text" name="direccion" id="direccion" class="form-input" placeholder="Dirección" required>

                    <label for="pais1" class="form-label">País:</label>
                    <select name="pais1" id="pais1" class="form-select" onchange="buscarDepartamento2(this.value);" required>
                        <option value="">Seleccione</option>
                        <?php
                        foreach ($paises_prioritarios as $codigo => $nombre) {
                            echo "<option value=\"$codigo\">$nombre</option>";
                        }
                        echo ' <option value="">----------------------------------------------------------</option> ';
                        foreach ($paises as $codigo => $nombre) {
                            echo "<option value=\"$codigo\">$nombre</option>";
                        }
                        ?>
                    </select>
                    <!-- <div id="mostrardepartamentos2" style="display: none;"> -->
                    <div class="flex">
                        <div class="parte1">
                            <div id="mostrardepartamentos2"></div>
                            <div id="departamentosinput2" style="display:none;">
                                <label for="departamentoinput" class="form-label">Departamento:</label>
                                <input type="text" name="departamentoinput" id="departamentoinput" class="form-input small" placeholder="Departamento">
                            </div>
                        </div>
                        <div class="parte1">
                            <div id="mostrarmunicipios2"></div>
                            <div id="municipiosinput2" style="display:none;">
                                <label for="docum" class="form-label">Municipio:</label>
                                <input type="text" name="municipioinput" id="municipioinput" class="form-input small" placeholder="Municipio">
                            </div>
                        </div>
                    </div>
                    <label for="nombrecontacto" class="form-label">Nombre de Contacto:</label>
                    <input type="text" name="nombrecontacto" id="nombrecontacto" class="form-input" placeholder="Nombre de Contacto" required>

                    <label for="telefonocontacto" class="form-label">Teléfono de contacto:</label>
                    <div class="flex">
                        <select name="prefijo1" id="prefijo1" class="form-select small" required>
                            <option value="">----</option>
                            <?php
                            if ($resultadoscont > 0) {
                                foreach ($prefijos as $prefijo) {
                                    $id = $prefijo['id'];
                                    $pais = $prefijo['pais'];
                                    $codigo = $prefijo['prefijo'];
                                    echo "<option value='$codigo'>$codigo ($pais)</option>";
                                }
                            } else {
                                echo "<option value=''>No se encontraron prefijos</option>";
                            }
                            ?>
                        </select>
                        <input type="text" name="telefonocontacto" id="telefonocontacto" class="form-input small" required>
                    </div>

                    <label for="telefono1" class="form-label">Teléfono 1:</label>
                    <div class="flex">
                        <select name="prefijo2" id="prefijo2" class="form-select small">
                            <option value="">----</option>
                            <?php
                            if ($resultadoscont > 0) {
                                foreach ($prefijos as $prefijo) {
                                    $id = $prefijo['id'];
                                    $pais = $prefijo['pais'];
                                    $codigo = $prefijo['prefijo'];
                                    echo "<option value='$codigo'>$codigo ($pais)</option>";
                                }
                            } else {
                                echo "<option value=''>No se encontraron prefijos</option>";
                            }
                            ?>
                        </select>
                        <input type="text" name="telefono1" id="telefono1" class="form-input small">
                    </div>
                    <label for="telefono2" class="form-label">Teléfono 2:</label>
                    <div class="flex">
                        <select name="prefijo3" id="prefijo3" class="form-select small">
                            <option value="">----</option>
                            <?php
                            if ($resultadoscont > 0) {
                                foreach ($prefijos as $prefijo) {
                                    $id = $prefijo['id'];
                                    $pais = $prefijo['pais'];
                                    $codigo = $prefijo['prefijo'];
                                    echo "<option value='$codigo'>$codigo ($pais)</option>";
                                }
                            } else {
                                echo "<option value=''>No se encontraron prefijos</option>";
                            }
                            ?>
                        </select>
                        <input type="text" name="telefono2" id="telefono2" class="form-input small">
                    </div>
                    <div class="flex">
                        <div class="parte1">
                            <label for="email2" class="form-label">Email:</label>
                            <input type="text" name="email2" id="email2" class="form-input small" required>
                        </div>
                        <div class="parte1">
                            <label for="emailfacturacion2" class="form-label">Email de Facturación:</label>
                            <input type="text" name="emailfacturacion2" id="emailfacturacion2" class="form-input small" required>
                        </div>
                    </div>
                    <div align='center'>
                        <input type="submit" value="Agregar Cliente" class="btn-primary">
                    </div>
                    <!-- </div> -->
                </form>
            </div>
        </div>
    </div>
</body>

</html>