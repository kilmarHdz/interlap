<?php
    function fechanice($fecha){
        list($a, $m, $d) = explode("-", $fecha);
        $fecha = $d."-".$m."-".$a;
        return $fecha; 
    }

    function unresmas($queryfull) {
        $estaquery = $queryfull;
        $resultado = null;
        while($esteresultado = mysqli_fetch_array($estaquery)) {
            $resultado = $esteresultado[0];
        }
        
        if($resultado === null) {
            return null;
        }
        return $resultado;
    }

    function unresultado($estaconexion,$que,$query) {
        $estaquery = "select $que $query";
        $estaconsulta = mysqli_query($estaconexion,$estaquery);

        while($esteresultado = mysqli_fetch_array($estaconsulta)) {
            $resultado = $esteresultado["$que"];
        }
        
        return $resultado;
    }

    function fechaok($estafecha) {

        $result_day = substr($estafecha,8,2);
        $result_month = substr($estafecha,5,2);
        $result_year = substr($estafecha,0,4);
        
        if ($result_month == "01") {
            $monthinletters = "Enero";
        }
        if ($result_month == "02"){
            $monthinletters = "Febrero";
        }
        if ($result_month == "03"){
            $monthinletters = "Marzo";
        }
        if ($result_month == "04"){
            $monthinletters = "Abril";
        }
        if ($result_month == "05"){
            $monthinletters = "Mayo";
        }
        if ($result_month == "06"){
            $monthinletters = "Junio";
        }
        if ($result_month == "07"){
            $monthinletters = "Julio";
        }
        if ($result_month == "08"){
            $monthinletters = "Agosto";
        }
        if ($result_month == "09"){
            $monthinletters = "Septiembre";
        }
        if ($result_month == "10"){
            $monthinletters = "Octubre";
        }
        if ($result_month == "11"){
            $monthinletters = "Noviembre";
        }
        if ($result_month == "12"){
            $monthinletters = "Diciembre";
        }
        
        return $result_day." de ".$monthinletters." de ".$result_year; 
    }
    

    function disconnectt($con){
        mysqli_close($con);
    }

    function calcage($birthday) {
        list($year, $month, $day) = explode("-", $birthday);
        $currentyear = date("Y");
        $currentmonth = date("m");
        $currentday = date("d");
        if (($month == $currentmonth) && ($day > $currentday)) {
            $currentyear =($currentyear - 1); 
        }

        if ($month > $currentmonth) {
            $currentyear =($currentyear - 1); 
        }
        $age = ($currentyear - $year);
        return $age;
    }

    function categoria($imc){
        if($imc < 18.5) {
            echo " <b>CATEGORIA</b>: Bajo Peso";
        }

        if($imc >= 18.5 && $imc <= 24.9){
            echo " <b>CATEGORIA</b>: Normal";
        }
        
        if($imc >= 25 && $imc <= 29.9){
            echo " <b>CATEGORIA</b>: Sobrepeso";
        }
        
        if($imc >= 30 && $imc <= 34.9){
            echo " <b>CATEGORIA</b>: Obesidad";
        }
        
        if($imc >= 35 && $imc <= 39.9){
            echo " <b>CATEGORIA</b>: Obesidad Severa";
        }
        
        if($imc >= 40 && $imc <= 49.9){
            echo " <b>CATEGORIA</b>: Obesidad Mórbida";
        }
        
        if($imc >= 50 && $imc <= 59.9){
            echo " <b>CATEGORIA</b>: Súper-Obesidad";
        }
        
        if($imc >= 60){
            echo " <b>CATEGORIA</b>: Súper-Súper-Obesidad";
        }
        
    }

    function categoria2($imc){
        if($imc < 18.5) {
            return " <b>CATEGORIA</b>: Bajo Peso";
        }

        if($imc >= 18.5 && $imc <= 24.9){
            return " <b>CATEGORIA</b>: Normal";
        }
        
        if($imc >= 25 && $imc <= 29.9){
            return " <b>CATEGORIA</b>: Sobrepeso";
        }
        
        if($imc >= 30 && $imc <= 34.9){
            return " <b>CATEGORIA</b>: Obesidad";
        }
        
        if($imc >= 35 && $imc <= 39.9){
            return " <b>CATEGORIA</b>: Obesidad Severa";
        }
        
        if($imc >= 40 && $imc <= 49.9){
            return " <b>CATEGORIA</b>: Obesidad Mórbida";
        }
        
        if($imc >= 50 && $imc <= 59.9){
            return " <b>CATEGORIA</b>: Súper-Obesidad";
        }
        
        if($imc >= 60){
            return " <b>CATEGORIA</b>: Súper-Súper-Obesidad";
        }
        
    }
    
    function profilecountry($profilecountryvalue){

    

        $data['birthcountry'] = $profilecountryvalue;

        

        if ( $data['birthcountry'] == "AFAAA" ){

            echo "Afghanistan";

        }

        if ( $data['birthcountry'] == "ALAAA" ){

            echo "Albania";

        }

        if ( $data['birthcountry'] == "DZAAA" ){

            echo "Algeria";

        }

        if ( $data['birthcountry'] == "ASAAA" ){

            echo "American Samoa";

        }

        if ( $data['birthcountry'] == "ADAAA" ){

            echo "Andorra";

        }

        if ( $data['birthcountry'] == "AOAAA" ){

            echo "Angola";

        }

        if ( $data['birthcountry'] == "AIAAA" ){

            echo "Anguilla";

        }

        if ( $data['birthcountry'] == "AQAAA" ){

            echo "Antarctica";

        }

        if ( $data['birthcountry'] == "AGAAA" ){

            echo "Antigua and Barbuda";

        }

        if ( $data['birthcountry'] == "ARAAA" ){

            echo "Argentina";

        }

        if ( $data['birthcountry'] == "AMAAA" ){

            echo "Armenia";

        }

        if ( $data['birthcountry'] == "AWAAA" ){

            echo "Aruba";

        }

        if ( $data['birthcountry'] == "AUAAA" ){

            echo "Australia";

        }

        if ( $data['birthcountry'] == "ATAAA" ){

            echo "Austria";

        }

        if ( $data['birthcountry'] == "AZAAA" ){

            echo "Azerbaijan";

        }

        if ( $data['birthcountry'] == "BSAAA" ){

            echo "Bahamas";

        }

        if ( $data['birthcountry'] == "BHAAA" ){

            echo "Bahrain";

        }

        if ( $data['birthcountry'] == "BDAAA" ){

            echo "Bangladesh";

        }

        if ( $data['birthcountry'] == "BBAAA" ){

            echo "Barbados";

        }

        if ( $data['birthcountry'] == "BYAAA" ){

            echo "Belarus";

        }

        if ( $data['birthcountry'] == "BEAAA" ){

            echo "Belgium";

        }

        if ( $data['birthcountry'] == "BZAAA" ){

            echo "Belize";

        }

        if ( $data['birthcountry'] == "BJAAA" ){

            echo "Benin";

        }

        if ( $data['birthcountry'] == "BMAAA" ){

            echo "Bermuda";

        }

        if ( $data['birthcountry'] == "BTAAA" ){

            echo "Bhutan";

        }

        if ( $data['birthcountry'] == "BOAAA" ){

            echo "Bolivia";

        }

        if ( $data['birthcountry'] == "BAAAA" ){

            echo "Bosnia and Herzegowina";

        }

        if ( $data['birthcountry'] == "BWAAA" ){

            echo "Botswana";

        }

        if ( $data['birthcountry'] == "BVAAA" ){

            echo "Bouvet Island";

        }

        if ( $data['birthcountry'] == "BRAAA" ){

            echo "Brazil";

        }

        if ( $data['birthcountry'] == "IOAAA" ){

            echo "British Indian Ocean Territory";

        }

        if ( $data['birthcountry'] == "BNAAA" ){

            echo "Brunei Darussalam";

        }

        if ( $data['birthcountry'] == "BGAAA" ){

            echo "Bulgaria";

        }

        if ( $data['birthcountry'] == "BFAAA" ){

            echo "Burkina Faso";

        }

        if ( $data['birthcountry'] == "BIAAA" ){

            echo "Burundi";

        }

        if ( $data['birthcountry'] == "KHAAA" ){

            echo "Cambodia";

        }

        if ( $data['birthcountry'] == "CMAAA" ){

            echo "Cameroon";

        }

        if ( $data['birthcountry'] == "CAAAA" ){

            echo "Canada";

        }

        if ( $data['birthcountry'] == "CVAAA" ){

            echo "Cape Verde";

        }

        if ( $data['birthcountry'] == "KYAAA" ){

            echo "Cayman Islands";

        }

        if ( $data['birthcountry'] == "CFAAA" ){

            echo "Central African Republic";

        }

        if ( $data['birthcountry'] == "TDAAA" ){

            echo "Chad";

        }

        if ( $data['birthcountry'] == "CLAAA" ){

            echo "Chile";

        }

        if ( $data['birthcountry'] == "CNAAA" ){

            echo "China";

        }

        if ( $data['birthcountry'] == "CXAAA" ){

            echo "Christmas Island";

        }

        if ( $data['birthcountry'] == "CCAAA" ){

            echo "Cocos (Keeling) Islands";

        }

        if ( $data['birthcountry'] == "COAAA" ){

            echo "Colombia";

        }

        if ( $data['birthcountry'] == "KMAAA" ){

            echo "Comoros";

        }

        if ( $data['birthcountry'] == "CGAAA" ){

            echo "Congo";

        }

        if ( $data['birthcountry'] == "CDAAA" ){

            echo "Congo, the Democratic Republic of the";

        }

        if ( $data['birthcountry'] == "CKAAA" ){

            echo "Cook Islands";

        }

        if ( $data['birthcountry'] == "CRAAA" ){

            echo "Costa Rica";

        }

        if ( $data['birthcountry'] == "CIAAA" ){

            echo "Cote d'Ivoire";

        }

        if ( $data['birthcountry'] == "HRAAA" ){

            echo "Croatia (Hrvatska)";

        }

        if ( $data['birthcountry'] == "CUAAA" ){

            echo "Cuba";

        }

        if ( $data['birthcountry'] == "CYAAA" ){

            echo "Cyprus";

        }

        if ( $data['birthcountry'] == "CZAAA" ){

            echo "Czech Republic";

        }

        if ( $data['birthcountry'] == "DKAAA" ){

            echo "Denmark";

        }

        if ( $data['birthcountry'] == "DJAAA" ){

            echo "Djibouti";

        }

        if ( $data['birthcountry'] == "DMAAA" ){

            echo "Dominica";

        }

        if ( $data['birthcountry'] == "DOAAA" ){

            echo "Dominican Republic";

        }

        if ( $data['birthcountry'] == "TPAAA" ){

            echo "East Timor";

        }

        if ( $data['birthcountry'] == "ECAAA" ){

            echo "Ecuador";

        }

        if ( $data['birthcountry'] == "EGAAA" ){

            echo "Egypt";

        }

        if ( $data['birthcountry'] == "SVAAA" ){

            echo "El Salvador";

        }

        if ( $data['birthcountry'] == "GQAAA" ){

            echo "Equatorial Guinea";

        }

        if ( $data['birthcountry'] == "ERAAA" ){

            echo "Eritrea";

        }

        if ( $data['birthcountry'] == "EEAAA" ){

            echo "Estonia";

        }

        if ( $data['birthcountry'] == "ETAAA" ){

            echo "Ethiopia";

        }

        if ( $data['birthcountry'] == "FKAAA" ){

            echo "Falkland Islands (Malvinas)";

        }

        if ( $data['birthcountry'] == "FOAAA" ){

            echo "Faroe Islands";

        }

        if ( $data['birthcountry'] == "FJAAA" ){

            echo "Fiji";

        }

        if ( $data['birthcountry'] == "FIAAA" ){

            echo "Finland";

        }

        if ( $data['birthcountry'] == "FRAAA" ){

            echo "France";

        }

        if ( $data['birthcountry'] == "FXAAA" ){

            echo "France, Metropolitan";

        }

        if ( $data['birthcountry'] == "GFAAA" ){

            echo "French Guiana";

        }

        if ( $data['birthcountry'] == "PFAAA" ){

            echo "French Polynesia";

        }

        if ( $data['birthcountry'] == "TFAAA" ){

            echo "French Southern Territories";

        }

        if ( $data['birthcountry'] == "GAAAA" ){

            echo "Gabon";

        }

        if ( $data['birthcountry'] == "GMAAA" ){

        echo "Gambia";

        }

        if ( $data['birthcountry'] == "GEAAA" ){

            echo "Georgia";

        }

        if ( $data['birthcountry'] == "DEAAA" ){

            echo "Germany";

        }

        if ( $data['birthcountry'] == "GHAAA" ){

            echo "Ghana";

        }

        if ( $data['birthcountry'] == "GIAAA" ){

            echo "Gibraltar";

        }

        if ( $data['birthcountry'] == "GRAAA" ){

            echo "Greece";

        }

        if ( $data['birthcountry'] == "GLAAA" ){

            echo "Greenland";

        }

        if ( $data['birthcountry'] == "GDAAA" ){

            echo "Grenada";

        }

        if ( $data['birthcountry'] == "GPAAA" ){

            echo "Guadeloupe";

        }

        if ( $data['birthcountry'] == "GUAAA" ){

            echo "Guam";

        }

        if ( $data['birthcountry'] == "GTAAA" ){

            echo "Guatemala";

        }

        if ( $data['birthcountry'] == "GNAAA" ){

            echo "Guinea";

        }

        if ( $data['birthcountry'] == "GWAAA" ){

            echo "Guinea-Bissau";

        }

        if ( $data['birthcountry'] == "GYAAA" ){

            echo "Guyana";

        }

        if ( $data['birthcountry'] == "HTAAA" ){

            echo "Haiti";

        }

        if ( $data['birthcountry'] == "HMAAA" ){

            echo "Heard and Mc Donald Islands";

        }

        if ( $data['birthcountry'] == "VAAAA" ){

            echo "Holy See (Vatican City State)";

        }

        if ( $data['birthcountry'] == "HNAAA" ){

            echo "Honduras";

        }

        if ( $data['birthcountry'] == "HKAAA" ){

            echo "Hong Kong";

        }

        if ( $data['birthcountry'] == "HUAAA" ){

            echo "Hungary";

        }

        if ( $data['birthcountry'] == "ISAAA" ){

            echo "Iceland";

        }

        if ( $data['birthcountry'] == "INAAA" ){

            echo "India";

        }

        if ( $data['birthcountry'] == "IDAAA" ){

            echo "Indonesia";

        }

        if ( $data['birthcountry'] == "IRAAA" ){

            echo "Iran (Islamic Republic of)";

        }

        if ( $data['birthcountry'] == "IQAAA" ){

            echo "Iraq";

        }

        if ( $data['birthcountry'] == "IEAAA" ){

            echo "Ireland";

        }

        if ( $data['birthcountry'] == "ILAAA" ){

            echo "Israel";

        }

        if ( $data['birthcountry'] == "ITAAA" ){

            echo "Italy";

        }

        if ( $data['birthcountry'] == "JMAAA" ){

            echo "Jamaica";

        }

        if ( $data['birthcountry'] == "JPAAA" ){

            echo "Japan";

        }

        if ( $data['birthcountry'] == "JOAAA" ){

            echo "Jordan";

        }

        if ( $data['birthcountry'] == "KZAAA" ){

            echo "Kazakhstan";

        }

        if ( $data['birthcountry'] == "KEAAA" ){

            echo "Kenya";

        }

        if ( $data['birthcountry'] == "KIAAA" ){

            echo "Kiribati";

        }

        if ( $data['birthcountry'] == "KPAAA" ){

            echo "Korea, Democratic People's Republic of";

        }

        if ( $data['birthcountry'] == "KRAAA" ){

            echo "Korea, Republic of";

        }

        if ( $data['birthcountry'] == "KWAAA" ){

            echo "Kuwait";

        }

        if ( $data['birthcountry'] == "KGAAA" ){

            echo "Kyrgyzstan";

        }

        if ( $data['birthcountry'] == "LAAAA" ){

            echo "Lao People's Democratic Republic";

        }

        if ( $data['birthcountry'] == "LVAAA" ){

            echo "Latvia";

        }

        if ( $data['birthcountry'] == "LBAAA" ){

            echo "Lebanon";

        }

        if ( $data['birthcountry'] == "LSAAA" ){

            echo "Lesotho";

        }

        if ( $data['birthcountry'] == "LRAAA" ){

            echo "Liberia";

        }

        if ( $data['birthcountry'] == "LYAAA" ){

            echo "Libyan Arab Jamahiriya";

        }

        if ( $data['birthcountry'] == "LIAAA" ){

            echo "Liechtenstein";

        }

        if ( $data['birthcountry'] == "LTAAA" ){

            echo "Lithuania";

        }

        if ( $data['birthcountry'] == "LUAAA" ){

            echo "Luxembourg";

        }

        if ( $data['birthcountry'] == "MOAAA" ){

            echo "Macau";

        }

        if ( $data['birthcountry'] == "MKAAA" ){

            echo "Macedonia, The Former Yugoslav Republic of";

        }

        if ( $data['birthcountry'] == "MGAAA" ){

            echo "Madagascar";

        }

        if ( $data['birthcountry'] == "MWAAA" ){

            echo "Malawi";

        }

        if ( $data['birthcountry'] == "MYAAA" ){

            echo "Malaysia";

        }

        if ( $data['birthcountry'] == "MVAAA" ){

            echo "Maldives";

        }

        if ( $data['birthcountry'] == "MLAAA" ){

            echo "Mali";

        }

        if ( $data['birthcountry'] == "MTAAA" ){

            echo "Malta";

        }

        if ( $data['birthcountry'] == "MHAAA" ){

            echo "Marshall Islands";

        }

        if ( $data['birthcountry'] == "MQAAA" ){

            echo "Martinique";

        }

        if ( $data['birthcountry'] == "MRAAA" ){

                echo "Mauritania";

        }

        if ( $data['birthcountry'] == "MUAAA" ){

            echo "Mauritius";

        }

        if ( $data['birthcountry'] == "YTAAA" ){

            echo "Mayotte";

        }

        if ( $data['birthcountry'] == "MXAAA" ){

            echo "Mexico";

        }

        if ( $data['birthcountry'] == "FMAAA" ){

            echo "Micronesia, Federated States of";

        }

        if ( $data['birthcountry'] == "MDAAA" ){

            echo "Moldova, Republic of";

        }

        if ( $data['birthcountry'] == "MCAAA" ){

            echo "Monaco";

        }

        if ( $data['birthcountry'] == "MNAAA" ){

            echo "Mongolia";

        }

        if ( $data['birthcountry'] == "MSAAA" ){

            echo "Montserrat";

        }

        if ( $data['birthcountry'] == "MAAAA" ){

            echo "Morocco";

        }

        if ( $data['birthcountry'] == "MZAAA" ){

            echo "Mozambique";

        }

        if ( $data['birthcountry'] == "MMAAA" ){

            echo "Myanmar";

        }

        if ( $data['birthcountry'] == "NAAAA" ){

            echo "Namibia";

        }

        if ( $data['birthcountry'] == "NRAAA" ){

            echo "Nauru";

        }

        if ( $data['birthcountry'] == "NPAAA" ){

            echo "Nepal";

        }

        if ( $data['birthcountry'] == "NLAAA" ){

            echo "Netherlands";

        }

        if ( $data['birthcountry'] == "ANAAA" ){

            echo "Netherlands Antilles";

        }

        if ( $data['birthcountry'] == "NCAAA" ){

            echo "New Caledonia";

        }

        if ( $data['birthcountry'] == "NZAAA" ){

            echo "New Zealand";

        }

        if ( $data['birthcountry'] == "NIAAA" ){

            echo "Nicaragua";

        }

        if ( $data['birthcountry'] == "NEAAA" ){

            echo "Niger";

        }

        if ( $data['birthcountry'] == "NGAAA" ){

        echo "Nigeria";

        }

        if ( $data['birthcountry'] == "NUAAA" ){

        echo "Niue";

        }

        if ( $data['birthcountry'] == "NFAAA" ){

        echo "Norfolk Island";

        }

        if ( $data['birthcountry'] == "MPAAA" ){

        echo "Northern Mariana Islands";

        }

        if ( $data['birthcountry'] == "NOAAA" ){

        echo "Norway";

        }

        if ( $data['birthcountry'] == "OMAAA" ){

        echo "Oman";

        }

        if ( $data['birthcountry'] == "PKAAA" ){

        echo "Pakistan";

        }

        if ( $data['birthcountry'] == "PWAAA" ){

        echo "Palau";

        }

        if ( $data['birthcountry'] == "PAAAA" ){

        echo "Panama";

        }

        if ( $data['birthcountry'] == "PGAAA" ){

        echo "Papua New Guinea";

        }

        if ( $data['birthcountry'] == "PYAAA" ){

        echo "Paraguay";

        }

        if ( $data['birthcountry'] == "PEAAA" ){

        echo "Peru";

        }

        if ( $data['birthcountry'] == "PHAAA" ){

        echo "Philippines";

        }

        if ( $data['birthcountry'] == "PNAAA" ){

        echo "Pitcairn";

        }

        if ( $data['birthcountry'] == "PLAAA" ){

        echo "Poland";

        }

        if ( $data['birthcountry'] == "PTAAA" ){

        echo "Portugal";

        }

        if ( $data['birthcountry'] == "PRAAA" ){

        echo "Puerto Rico";

        }

        if ( $data['birthcountry'] == "QAAAA" ){

        echo "Qatar";

        }

        if ( $data['birthcountry'] == "REAAA" ){

        echo "Reunion";

        }

        if ( $data['birthcountry'] == "ROAAA" ){

        echo "Romania";

        }

        if ( $data['birthcountry'] == "RUAAA" ){

        echo "Russian Federation";

        }

        if ( $data['birthcountry'] == "RWAAA" ){

        echo "Rwanda";

        }

        if ( $data['birthcountry'] == "KNAAA" ){

        echo "Saint Kitts and Nevis";

        }

        if ( $data['birthcountry'] == "LCAAA" ){

        echo "Saint LUCIA";

        }

        if ( $data['birthcountry'] == "VCAAA" ){

        echo "Saint Vincent and the Grenadine";

        }

        if ( $data['birthcountry'] == "WSAAA" ){

        echo "Samoa";

        }

        if ( $data['birthcountry'] == "SMAAA" ){

        echo "San Marino";

        }

        if ( $data['birthcountry'] == "STAAA" ){

        echo "Sao Tome and Principe";

        }

        if ( $data['birthcountry'] == "SAAAA" ){

        echo "Saudi Arabia";

        }

        if ( $data['birthcountry'] == "SNAAA" ){

        echo "Senegal";

        }

        if ( $data['birthcountry'] == "SCAAA" ){

        echo "Seychelles";

        }

        if ( $data['birthcountry'] == "SLAAA" ){

        echo "Sierra Leone";

        }

        if ( $data['birthcountry'] == "SGAAA" ){

        echo "Singapore";

        }

        if ( $data['birthcountry'] == "SKAAA" ){

        echo "Slovakia (Slovak Republic)";

        }

        if ( $data['birthcountry'] == "SIAAA" ){

        echo "Slovenia";

        }

        if ( $data['birthcountry'] == "SBAAA" ){

        echo "Solomon Islands";

        }

        if ( $data['birthcountry'] == "SOAAA" ){

        echo "Somalia";

        }

        if ( $data['birthcountry'] == "ZAAAA" ){

        echo "South Africa";

        }

        if ( $data['birthcountry'] == "GSAAA" ){

        echo "South Georgia and the South Sandwich Islands";

        }

        if ( $data['birthcountry'] == "ESAAA" ){

        echo "Spain";

        }

        if ( $data['birthcountry'] == "LKAAA" ){

        echo "Sri Lanka";

        }

        if ( $data['birthcountry'] == "SHAAA" ){

        echo "St. Helena";

        }

        if ( $data['birthcountry'] == "PMAAA" ){

        echo "St. Pierre and Miquelon";

        }

        if ( $data['birthcountry'] == "SDAAA" ){

        echo "Sudan";

        }

        if ( $data['birthcountry'] == "SRAAA" ){

        echo "Suriname";

        }

        if ( $data['birthcountry'] == "SJAAA" ){

        echo "Svalbard and Jan Mayen Islands";

        }

        if ( $data['birthcountry'] == "SZAAA" ){

        echo "Swaziland";

        }

        if ( $data['birthcountry'] == "SEAAA" ){

        echo "Sweden";

        }

        if ( $data['birthcountry'] == "CHAAA" ){

        echo "Switzerland";

        }

        if ( $data['birthcountry'] == "SYAAA" ){

        echo "Syrian Arab Republic";

        }

        if ( $data['birthcountry'] == "TWAAA" ){

        echo "Taiwan, Province of China";

        }

        if ( $data['birthcountry'] == "TJAAA" ){

        echo "Tajikistan";

        }

        if ( $data['birthcountry'] == "TZAAA" ){

        echo "Tanzania, United Republic of";

        }

        if ( $data['birthcountry'] == "THAAA" ){

        echo "Thailand";

        }

        if ( $data['birthcountry'] == "TGAAA" ){

        echo "Togo";

        }

        if ( $data['birthcountry'] == "TKAAA" ){

        echo "Tokelau";

        }

        if ( $data['birthcountry'] == "TOAAA" ){

        echo "Tonga";

        }

        if ( $data['birthcountry'] == "TTAAA" ){

        echo "Trinidad and Tobago";

        }

        if ( $data['birthcountry'] == "TNAAA" ){

        echo "Tunisia";

        }

        if ( $data['birthcountry'] == "TRAAA" ){

        echo "Turkey";

        }

        if ( $data['birthcountry'] == "TMAAA" ){

        echo "Turkmenistan";

        }

        if ( $data['birthcountry'] == "TCAAA" ){

        echo "Turks and Caicos Islands";

        }

        if ( $data['birthcountry'] == "TVAAA" ){

        echo "Tuvalu";

        }

        if ( $data['birthcountry'] == "UGAAA" ){

        echo "Uganda";

        }

        if ( $data['birthcountry'] == "UAAAA" ){

        echo "Ukraine";

        }

        if ( $data['birthcountry'] == "AEAAA" ){

        echo "United Arab Emirates";

        }

        if ( $data['birthcountry'] == "GBAAA" ){

        echo "United Kingdom";

        }

        if ( $data['birthcountry'] == "USAAA" ){

        echo "United States";

        }

        if ( $data['birthcountry'] == "UMAAA" ){

        echo "United States Minor Outlying Islands";

        }

        if ( $data['birthcountry'] == "UYAAA" ){

        echo "Uruguay";

        }

        if ( $data['birthcountry'] == "UZAAA" ){

        echo "Uzbekistan";

        }

        if ( $data['birthcountry'] == "VUAAA" ){

        echo "Vanuatu";

        }

        if ( $data['birthcountry'] == "VEAAA" ){

        echo "Venezuela";

        }

        if ( $data['birthcountry'] == "VNAAA" ){

        echo "Viet Nam";

        }

        if ( $data['birthcountry'] == "VGAAA" ){

        echo "Virgin Islands (British)";

        }

        if ( $data['birthcountry'] == "VIAAA" ){

        echo "Virgin Islands (U.S.)";

        }

        if ( $data['birthcountry'] == "WFAAA" ){

        echo "Wallis and Futuna Islands";

        }

        if ( $data['birthcountry'] == "EHAAA" ){

        echo "Western Sahara";

        }

        if ( $data['birthcountry'] == "YEAAA" ){

        echo "Yemen";

        }

        if ( $data['birthcountry'] == "YUAAA" ){

        echo "Yugoslavia";

        }

        if ( $data['birthcountry'] == "ZMAAA" ){

        echo "Zambia";

        }

        if ( $data['birthcountry'] == "ZWAAA" ){

        echo "Zimbabwe";

        }

    }
?>