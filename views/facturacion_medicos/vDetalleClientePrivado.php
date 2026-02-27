<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Detalles de cliente privado</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
</head>

<body>
    <?php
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
    $nombrePais = isset($paises[$cliente['pais']]) ? $paises[$cliente['pais']] : "Desconocido";
    ?>
    <div>
        <div class="form-title">Informacion del cliente</div>
        <table class="detalle-emisor-table">
            <tr>
                <td class="label">Cliente:</td>
                <td class="value"><?php echo $cliente['nombre']; ?></td>
            </tr>
            <tr>
                <td class="label">Tipo persona:</td>
                <td class="value"><?php echo $cliente['tipo_persona']; ?></td>
            </tr>
            <tr>
                <td class="label">Registro:</td>
                <td class="value"><?php echo $cliente['registro']; ?></td>
            </tr>
            <tr>
                <td class="label">Tipo documento:</td>
                <td class="value"><?php echo ucwords(str_replace('_', ' ', $cliente['tipo_documento'])); ?></td>
            </tr>
            <?php
            $tipoDoc = $cliente['tipo_documento'];
            if ($tipoDoc == 'pasaporte') {
                $label = 'Pasaporte';
                $valor = $cliente['pasaporte'];
            } elseif ($tipoDoc == 'dui') {
                $label = 'DUI';
                $valor = $cliente['dui'];
            } elseif ($tipoDoc == 'documento_centroamericano') {
                $label = 'Documento CA';
                $valor = $cliente['documento_ca'];
            } else {
                $label = 'Documento';
                $valor = '';
            }
            ?>
            <tr>
                <td class="label"><?php echo $label; ?>:</td>
                <td class="value"><?php echo $valor; ?></td>
            </tr>
            <tr>
                <td class="label">NIT:</td>
                <td class="value"><?php echo $cliente['nit']; ?></td>
            </tr>
            <tr>
                <td class="label">Giro/actividad economica:</td>
                <td class="value"><?php echo $cliente['giro']; ?></td>
            </tr>
            <tr>
                <td class="label">Cod/actividad economica:</td>
                <td class="value"><?php echo $cliente['codigo_actividad']; ?></td>
            </tr>
            <?php
            if ($cliente['tipo_persona'] == 'Persona Juridica') {
            ?>
                <tr>
                    <td class="label">Nombre contacto:</td>
                    <td class="value"><?php echo $cliente['nombre_contacto']; ?></td>
                </tr>
                <tr>
                    <td class="label">Teléfono contacto:</td>
                    <td class="value"><?php echo $cliente['prefijo3'] . ' ' . $cliente['telefono_contacto']; ?></td>
                </tr>
            <?php
            }
            ?>
            <tr>
                <td class="label">Teléfono 1:</td>
                <td class="value"><?php echo $cliente['prefijo1'] . ' ' . $cliente['tel1']; ?></td>
            </tr>
            <tr>
                <td class="label">Teléfono 2:</td>
                <td class="value"><?php echo $cliente['prefijo2'] . ' ' . $cliente['tel2']; ?></td>
            </tr>
            <tr>
                <td class="label">Dirección:</td>
                <td class="value"><?php echo $cliente['direccion']; ?></td>
            </tr>
            <tr>
                <td class="label">País:</td>
                <td class="value"><?php echo $nombrePais; ?></td>
            </tr>
            <tr>
                <td class="label">Departamento:</td>
                <td class="value"><?php echo $cliente['departamento']; ?></td>
            </tr>
            <tr>
                <td class="label">Ciudad:</td>
                <td class="value"><?php echo $cliente['ciudad']; ?></td>
            </tr>
            <tr>
                <td class="label">Email:</td>
                <td class="value"><?php echo $cliente['email']; ?></td>
            </tr>
        </table>
    </div>
</body>

</html>