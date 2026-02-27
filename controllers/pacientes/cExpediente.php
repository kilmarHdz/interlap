<?php
// session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<?php

//require_once('./models/conexion.php');
require_once('./models/conexion-latin1.php');
require('./models/pacientes/mListado.php');

$obj = new Listado();


switch ($acExp) {

    case 1:

        $usuario = $_SESSION['vsUser'];
        $rol = $_SESSION['vsRol'];
        //$resultado = $obj->ObtenerPacientesId($conx, $pid);

        $cantidadAvatar = $obj->ObtenerAvatar($conx, $pid);

        $verdis = $obj->ObtenerCreditos($conx, $pid);

        $verdiss = $obj->ObtenerCreditos2($conx, $pid);



        function fechanice($fecha)
        {

            list($a, $m, $d) = explode("-", $fecha);

            $fecha = $d . "-" . $m . "-" . $a;

            return $fecha;
        }



        function unresmas($queryfull)
        {

            $estaquery = $queryfull;

            $resultado = null;

            while ($esteresultado = mysqli_fetch_array($estaquery)) {

                $resultado = $esteresultado[0];
            }



            if ($resultado === null) {

                return null;
            }

            return $resultado;
        }



        //Existencia de pacientes

        $pexistencia = $obj->ExistenciaPacientes($conx, $pid);

        $respexistencia = $obj->CantidadExitenciaPacientes($conx, $pid);



        //Datos avatars

        $verfoto = $obj->MostrarAvatar($conx, $pid);

        $resverfoto = $obj->CantidadAvatar($conx, $pid);



        //Cantidades iconos de expediente

        $rescantidadpdfa = $obj->CantidadPDF($conx, $pid);

        $rescantidadrecetas = $obj->CantidadRecetas($conx, $pid);

        $rescantidadapuntes = $obj->CantidadApuntes($conx, $pid);

        $rescantidadincapacidades = $obj->CantidadIncapacidades($conx, $pid);

        $rescantidadlab = $obj->CantidadLaboratorio($conx, $pid);

        $rescantidadcitas = $obj->CantidadCitas($conx, $pid);

        $rescantidadconstancias = $obj->CantidadConstancias($conx, $pid);

        $rescantidadrayosx = $obj->CantidadRayosX($conx, $pid);

        $rescantidadnotas = unresmas($obj->CantidadNotas($conx, $pid));

        $rescantidadsignos = unresmas($obj->CantidadSignos($conx, $pid));



        //Id ultima nota y ultimo signo

        $ultimaNota = $obj->UltimaNota($conx, $pid);

        $getultimanota = unresmas($ultimaNota);



        $ultimoSigno = $obj->UltimoSigno($conx, $pid);

        $getultimosigno = unresmas($ultimoSigno);



        //funciones

        function calcage($birthday)
        {

            list($year, $month, $day) = explode("-", $birthday);

            $currentyear = date("Y");

            $currentmonth = date("m");

            $currentday = date("d");

            if (($month == $currentmonth) && ($day > $currentday)) {

                $currentyear = ($currentyear - 1);
            }



            if ($month > $currentmonth) {

                $currentyear = ($currentyear - 1);
            }



            $age = ($currentyear - $year);

            return $age;
        }



        function getpais($profilecountryvalue)
        {

            $countries = [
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
                "LCAAA" => "Saint Lucia",
                "VCAAA" => "Saint Vincent and the Grenadine",
                "WSAAA" => "Samoa",
                "SMAAA" => "San Marino",
                "STAAA" => "Sao Tome and Principe",
                "SAAAA" => "Saudi Arabia",
                "SNAAA" => "Senegal",
                "SCAAA" => "Seychelles",
                "SLAAA" => "Sierra Leone",
                "SGAAA" => "Singapore",
                "SKAAA" => "Slovakia (Slovak Republic)",
                "SIAAA" => "Slovenia",
                "SBAAA" => "Solomon Islands",
                "SOAAA" => "Somalia",
                "ZAFAA" => "South Africa",
                "GAAA" => "South Georgia and the South Sandwich Islands",
                "ESAAA" => "Spain",
                "LKAAA" => "Sri Lanka",
                "SHAAA" => "St. Helena",
                "PMAAA" => "St. Pierre and Miquelon",
                "SDAAA" => "Sudan",
                "SRAAA" => "Suriname",
                "SJAAA" => "Svalbard and Jan Mayen Islands",
                "SZAAA" => "Swaziland",
                "SEAAA" => "Sweden",
                "CHAAA" => "Switzerland",
                "SYAAA" => "Syrian Arab Republic",
                "TWAAA" => "Taiwan, Province of China",
                "TJA" => "Tajikistan",
                "TZA" => "Tanzania, United Republic of",
                "THAAA" => "Thailand",
                "TAAA" => "Togo",
                "TKAAA" => "Tokelau",
                "TOAAA" => "Tonga",
                "TTAAA" => "Trinidad and Tobago",
                "TAAA" => "Tunisia",
                "TRAAA" => "Turkey",
                "TMAAA" => "Turkmenistan",
                "TCAAA" => "Turks and Caicos Islands",
                "TVAAA" => "Tuvalu",
                "UGAAA" => "Uganda",
                "UA" => "Ukraine",
                "AFA" => "United Arab Emirates",
                "GB" => "United Kingdom",
                "USAAA" => "United States",
                "UYAAA" => "Uruguay",
                "UZAAA" => "Uzbekistan",
                "VUA" => "Vanuatu",
                "VAAAA" => "Venezuela",
                "VNAAA" => "Viet Nam",
                "VGAAA" => "Virgin Islands (British)",
                "VIAAA" => "Virgin Islands (U.S.)",
                "WFAAA" => "Wallis and Futuna Islands",
                "EHAAA" => "Western Sahara",
                "YDAAA" => "Yemen",
                "YUAAA" => "Yugoslavia",
                "ZMAAA" => "Zambia",
                "ZWAAA" => "Zimbabwe"
            ];
            return $countries[$profilecountryvalue] ?? "Desconocido";
        }



        function categoria($imc)
        {

            if ($imc >= 18.5 && $imc <= 24.9) {

                echo " <b><strong>CATEGORIA</strong></b>: Normal";
            }



            if ($imc >= 25 && $imc <= 29.9) {

                echo " <b><strong>CATEGORIA</strong></b>: Sobrepeso";
            }



            if ($imc >= 30 && $imc <= 34.9) {

                echo " <b><strong>CATEGORIA</strong></b>: Obesidad";
            }



            if ($imc >= 35 && $imc <= 39.9) {

                echo " <b><strong>CATEGORIA</strong></b>: Obesidad Severa";
            }



            if ($imc >= 40 && $imc <= 49.9) {

                echo " <b><strong>CATEGORIA</strong></b>: Obesidad Mórbida";
            }



            if ($imc >= 50 && $imc <= 59.9) {

                echo " <b><strong>CATEGORIA</strong></b>: Súper-Obesidad";
            }



            if ($imc >= 60) {

                echo " <b><strong>CATEGORIA</strong></b>: Súper-Súper-Obesidad";
            }
        }



        //Credito Asignado

        $verdis = $obj->CreditoAsignado1($conx, $pid);

        $resverdis = $obj->RowCreditoAsignado1($conx, $pid);



        $verdiss = $obj->CreditoAsignado2($conx, $pid);

        $resverdiss = $obj->RowCreditoAsignado2($conx, $pid);



        //Peso altura

        $peso_alt = $obj->ObtenerPesoAltura($conx, $pid);

        $peso_alt3 = $obj->RowObtenerPesoAltura($conx, $pid);



        //categorias medicos

        $categoria1 = $obj->ObtenerCategoriaMedicos($conx, $usuario);

        $cate2 = $categoria1->fetch_array();

        if (isset($cate2['cat'])) {

            $cat = $cate2['cat'];
        } else {

            $cat = "";
        }
        // echo 'este es rol: '.$rol;
        if ($rol == 1 || $rol == 2 || $rol == 9 || $rol == 15) {
            require('./views/pacientes/vExpedienteAdmins.php');
        } else if ($rol == 3) {
            require('./views/pacientes/vExpedienteEnf.php');
        }else if($rol == 4){
            require('./views/pacientes/vExpedienteLab.php');
        } else if($rol == 14){
            require('./views/pacientes/vExpedienteGab.php');
        } else if($rol == 11){
            require('./views/pacientes/vExpedienteSecretarial.php');
        } else if($rol == 16){
            require('./views/pacientes/vExpedienteLimpieza.php');
        } else {
            require('./views/pacientes/vExpediente.php');
        }
        break;
    case 2:
        require('./views/pacientes/datosExp.php');
        break;
    case 3:
        $proced = $_GET['proced'];
        $pid = $_GET['pid'];
        $id = $_GET['id'];
        require('./views/pacientes/DetallesEnfExp.php');
        break;
    case 4:
        $proced = $_GET['proced'];
        $pid = $_GET['pid'];
        require('./views/pacientes/DetallesEnfIndic.php');
        break;
    default:

        # code...

        break;
}

?>