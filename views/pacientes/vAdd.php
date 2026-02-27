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
    <title>INTERLAP | Agregar Paciente</title>
    <script type="text/javascript" src="./assets/js/pacientes/addpacientes.js"></script>
    <script type="text/javascript" src="./assets/js/pacientes/apprise-1.5.full.js"></script>
    <script type="text/javascript" src="./assets/js/pacientes/este.js"></script>
    <script type="text/javascript" src="./assets/js/pacientes/autocompletar_add.js"></script>
    <script type="text/javascript" src="./assets/js/pacientes/autocompletar_add2.js"></script>
    <link rel="stylesheet" href="./assets/css/pacientes/add_new.css">
    <link rel="stylesheet" href="./assets/css/general.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <h2 align="center" class="form-title prueba">Agregar un nuevo Paciente</h2><br>
            <div class="contenedor2">

                <form name="addpaciente" id="addpaciente" action="index.php?acc=insert_pac" method="POST" class="form-principal">

                    <div class="primeropar">
                        <label for="apellido1" class="form-label">Apellidos</label>
                        <input type="text" name="apellido1" id="apellido1" class="form-input">
                    </div>
                    <div class="primeropar">
                        <label for="nombre1" class="form-label">Nombres</label>
                        <input type="text" name="nombre1" id="nombre1" class="form-input">
                    </div>


                    <div class="primeropar">
                        <label for="expediente" class="form-label">Expediente Alternativo</label>
                        <input type="text" name="expediente" id="expediente" class="form-input">
                    </div>
                    <div class="primeropar">
                        <label for="sexo" class="form-label">Sexo</label>
                        <select name="sexo" id="sexo" class="form-select">
                            <option value="">Seleccione</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>


                    <div class="primeropar">
                        <label for="fechanac" class="form-label">Fecha de Nacimiento</label>
                        <input id="fechanac" name="fechanac" id="fechanac" type="text" size="9" onclick='scwShow(this,event);' readonly class="form-input" />
                    </div>
                    <div class="primeropar">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="text" name="email" id="email" class="form-input">
                    </div>

                    <div class="primeropar">
                        <label for="doc" class="form-label">Documento</label>
                        <select name="doc" id="doc" class="form-select">
                            <option value=""></option>
                            <option value="DUI">DUI</option>
                            <option value="Cedula">Cédula</option>
                            <option value="Pasaporte">Pasaporte</option>
                            <option value="Tarjeta de Identidad">Tarjeta de Identidad</option>
                            <option value="Licencia de Conducir">Licencia de Conducir</option>
                            <option value="Documento">Documento</option>
                        </select>
                    </div>
                    <div class="primeropar">
                        <label for="" class="form-label">No.</label>
                        <input type="text" name="numdoc" id="numdoc" class="form-input">
                    </div>

                    <div class="primeronopar">
                        <label for="nit" class="form-label">NIT (Opción CCF)</label>
                        <input type="text" name="nit" class="form-input">
                    </div>


                    <div class="primeropar">
                        <label for="nrf" class="form-label">NRF (Opción CCF)</label>
                        <input type="text" name="nrf" id="nrf" class="form-input">
                    </div>
                    <div class="primeropar">
                        <label for="giro" class="form-label">Giro - Actividad Econom. (Opción CCF)</label>
                        <input type="text" name="giro" class="form-input">
                    </div>


                    <div class="primeropar">
                        <label for="pais" class="form-label">País</label>
                        <select name="pais" size="1" id="pais" onchange="dopais(); doestado(); cambiar_prefijos1(); cambiar_prefijos2(); cambiar_prefijos3();" class="form-select">

                            <option value="" selected="selected">Seleccione</option>

                            <option value="SVAAA">El Salvador </option>

                            <option value="HNAAA">Honduras</option>

                            <option value="NIAAA">Nicaragua </option>

                            <option value="GTAAA">Guatemala </option>

                            <option value="CRAAA">Costa Rica</option>

                            <option value="PAAAA">Panama</option>

                            <option value="USAAA">Estados Unidos </option>

                            <option value="CAAAA">Canada</option>

                            <option value="">-----------------------------------------------------------------</option>

                            <option value="AFAAA">Afghanistan</option>

                            <option value="ALAAA">Albania </option>

                            <option value="DZAAA">Algeria </option>

                            <option value="ASAAA">American Samoa</option>

                            <option value="ADAAA">Andorra </option>

                            <option value="AOAAA">Angola</option>

                            <option value="AIAAA">Anguilla</option>

                            <option value="AQAAA">Antarctica</option>

                            <option value="AGAAA">Antigua and Barbuda</option>

                            <option value="ARAAA">Argentina </option>

                            <option value="AMAAA">Armenia </option>

                            <option value="AWAAA">Aruba </option>

                            <option value="AUAAA">Australia </option>

                            <option value="ATAAA">Austria </option>

                            <option value="AZAAA">Azerbaijan</option>



                            <option value="BSAAA">Bahamas </option>

                            <option value="BHAAA">Bahrain </option>

                            <option value="BDAAA">Bangladesh</option>

                            <option value="BBAAA">Barbados</option>

                            <option value="BYAAA">Belarus </option>

                            <option value="BEAAA">Belgium </option>

                            <option value="BZAAA">Belize</option>

                            <option value="BJAAA">Benin </option>

                            <option value="BMAAA">Bermuda </option>

                            <option value="BTAAA">Bhutan</option>

                            <option value="BOAAA">Bolivia </option>

                            <option value="BAAAA">Bosnia and Herzegowina</option>

                            <option value="BWAAA">Botswana</option>

                            <option value="BVAAA">Bouvet Island </option>

                            <option value="BRAAA">Brazil</option>

                            <option value="IOAAA">British Indian Ocean Territory</option>

                            <option value="BNAAA">Brunei Darussalam </option>

                            <option value="BGAAA">Bulgaria</option>

                            <option value="BFAAA">Burkina Faso</option>

                            <option value="BIAAA">Burundi </option>



                            <option value="KHAAA">Cambodia</option>

                            <option value="CMAAA">Cameroon</option>

                            <option value="CVAAA">Cape Verde</option>

                            <option value="KYAAA">Cayman Islands</option>

                            <option value="CFAAA">Central African Republic</option>

                            <option value="TDAAA">Chad</option>

                            <option value="CLAAA">Chile </option>

                            <option value="CNAAA">China </option>

                            <option value="CXAAA">Christmas Island</option>

                            <option value="CCAAA">Cocos (Keeling) Islands</option>

                            <option value="COAAA">Colombia</option>

                            <option value="KMAAA">Comoros </option>

                            <option value="CGAAA">Congo </option>

                            <option value="CDAAA">Congo, the Democratic Republic of the</option>

                            <option value="CKAAA">Cook Islands</option>

                            <option value="CIAAA">Cote d'Ivoire </option>

                            <option value="HRAAA">Croatia (Hrvatska)</option>

                            <option value="CUAAA">Cuba</option>

                            <option value="CYAAA">Cyprus</option>

                            <option value="CZAAA">Czech Republic</option>



                            <option value="DKAAA">Denmark </option>

                            <option value="DJAAA">Djibouti</option>

                            <option value="DMAAA">Dominica</option>

                            <option value="DOAAA">Dominican Republic</option>



                            <option value="TPAAA">East Timor</option>

                            <option value="ECAAA">Ecuador </option>

                            <option value="EGAAA">Egypt </option>

                            <option value="GQAAA">Equatorial Guinea </option>

                            <option value="ERAAA">Eritrea </option>

                            <option value="EEAAA">Estonia </option>

                            <option value="ETAAA">Ethiopia</option>



                            <option value="FKAAA">Falkland Islands (Malvinas)</option>

                            <option value="FOAAA">Faroe Islands </option>

                            <option value="FJAAA">Fiji</option>

                            <option value="FIAAA">Finland </option>

                            <option value="FRAAA">France</option>

                            <option value="FXAAA">France, Metropolitan</option>

                            <option value="GFAAA">French Guiana </option>

                            <option value="PFAAA">French Polynesia</option>

                            <option value="TFAAA">French Southern Territories</option>



                            <option value="GAAAA">Gabon </option>

                            <option value="GMAAA">Gambia</option>

                            <option value="GEAAA">Georgia </option>

                            <option value="DEAAA">Germany </option>

                            <option value="GHAAA">Ghana </option>

                            <option value="GIAAA">Gibraltar </option>

                            <option value="GRAAA">Greece</option>

                            <option value="GLAAA">Greenland </option>

                            <option value="GDAAA">Grenada </option>

                            <option value="GPAAA">Guadeloupe</option>

                            <option value="GUAAA">Guam</option>

                            <option value="GNAAA">Guinea</option>

                            <option value="GWAAA">Guinea-Bissau </option>

                            <option value="GYAAA">Guyana</option>



                            <option value="HTAAA">Haiti </option>

                            <option value="HMAAA">Heard and Mc Donald Islands</option>

                            <option value="VAAAA">Holy See (Vatican City State) </option>

                            <option value="HKAAA">Hong Kong </option>

                            <option value="HUAAA">Hungary </option>



                            <option value="ISAAA">Iceland </option>

                            <option value="INAAA">India </option>

                            <option value="IDAAA">Indonesia </option>

                            <option value="IRAAA">Iran (Islamic Republic of)</option>

                            <option value="IQAAA">Iraq</option>

                            <option value="IEAAA">Ireland </option>

                            <option value="ILAAA">Israel</option>

                            <option value="ITAAA">Italy </option>



                            <option value="JMAAA">Jamaica </option>

                            <option value="JPAAA">Japan </option>

                            <option value="JOAAA">Jordan</option>



                            <option value="KZAAA">Kazakhstan</option>

                            <option value="KEAAA">Kenya </option>

                            <option value="KIAAA">Kiribati</option>

                            <option value="KPAAA">Korea, Democratic People's Republic of</option>

                            <option value="KRAAA">Korea, Republic of</option>

                            <option value="KWAAA">Kuwait</option>

                            <option value="KGAAA">Kyrgyzstan</option>



                            <option value="LAAAA">Lao People's Democratic Republic</option>

                            <option value="LVAAA">Latvia</option>

                            <option value="LBAAA">Lebanon </option>

                            <option value="LSAAA">Lesotho </option>

                            <option value="LRAAA">Liberia </option>

                            <option value="LYAAA">Libyan Arab Jamahiriya</option>

                            <option value="LIAAA">Liechtenstein </option>

                            <option value="LTAAA">Lithuania </option>

                            <option value="LUAAA">Luxembourg</option>



                            <option value="MOAAA">Macau </option>

                            <option value="MKAAA">Macedonia, The Former Yugoslav Republic of</option>

                            <option value="MGAAA">Madagascar</option>

                            <option value="MWAAA">Malawi</option>

                            <option value="MYAAA">Malaysia</option>

                            <option value="MVAAA">Maldives</option>

                            <option value="MLAAA">Mali</option>

                            <option value="MTAAA">Malta </option>

                            <option value="MHAAA">Marshall Islands</option>

                            <option value="MQAAA">Martinique</option>

                            <option value="MRAAA">Mauritania</option>

                            <option value="MUAAA">Mauritius </option>

                            <option value="YTAAA">Mayotte </option>

                            <option value="MXAAA">Mexico</option>

                            <option value="FMAAA">Micronesia, Federated States of</option>

                            <option value="MDAAA">Moldova, Republic of</option>

                            <option value="MCAAA">Monaco</option>

                            <option value="MNAAA">Mongolia</option>

                            <option value="MSAAA">Montserrat</option>

                            <option value="MAAAA">Morocco </option>

                            <option value="MZAAA">Mozambique</option>

                            <option value="MMAAA">Myanmar </option>



                            <option value="NAAAA">Namibia </option>

                            <option value="NRAAA">Nauru </option>

                            <option value="NPAAA">Nepal </option>

                            <option value="NLAAA">Netherlands </option>

                            <option value="ANAAA">Netherlands Antilles</option>

                            <option value="NCAAA">New Caledonia </option>

                            <option value="NZAAA">New Zealand </option>

                            <option value="NEAAA">Niger </option>

                            <option value="NGAAA">Nigeria </option>

                            <option value="NUAAA">Niue</option>

                            <option value="NFAAA">Norfolk Island</option>

                            <option value="MPAAA">Northern Mariana Islands</option>

                            <option value="NOAAA">Norway</option>



                            <option value="OMAAA">Oman</option>



                            <option value="PKAAA">Pakistan</option>

                            <option value="PWAAA">Palau </option>

                            <option value="PGAAA">Papua New Guinea</option>

                            <option value="PYAAA">Paraguay</option>

                            <option value="PEAAA">Peru</option>

                            <option value="PHAAA">Philippines </option>

                            <option value="PNAAA">Pitcairn</option>

                            <option value="PLAAA">Poland</option>

                            <option value="PTAAA">Portugal</option>

                            <option value="PRAAA">Puerto Rico </option>



                            <option value="QAAAA">Qatar </option>



                            <option value="REAAA">Reunion </option>

                            <option value="ROAAA">Romania </option>

                            <option value="RUAAA">Russian Federation</option>

                            <option value="RWAAA">Rwanda</option>



                            <option value="KNAAA">Saint Kitts and Nevis</option>

                            <option value="LCAAA">Saint LUCIA </option>

                            <option value="VCAAA">Saint Vincent and the Grenadines</option>

                            <option value="WSAAA">Samoa </option>

                            <option value="SMAAA">San Marino</option>

                            <option value="STAAA">Sao Tome and Principe</option>

                            <option value="SAAAA">Saudi Arabia</option>

                            <option value="SNAAA">Senegal </option>

                            <option value="SCAAA">Seychelles</option>

                            <option value="SLAAA">Sierra Leone</option>

                            <option value="SGAAA">Singapore </option>

                            <option value="SKAAA">Slovakia (Slovak Republic)</option>

                            <option value="SIAAA">Slovenia</option>

                            <option value="SBAAA">Solomon Islands </option>

                            <option value="SOAAA">Somalia </option>

                            <option value="ZAAAA">South Africa</option>

                            <option value="GSAAA">South Georgia and the South Sandwich Islands</option>

                            <option value="ESAAA">Spain </option>

                            <option value="LKAAA">Sri Lanka </option>

                            <option value="SHAAA">St. Helena</option>

                            <option value="PMAAA">St. Pierre and Miquelon</option>

                            <option value="SDAAA">Sudan </option>

                            <option value="SRAAA">Suriname</option>

                            <option value="SJAAA">Svalbard and Jan Mayen Islands</option>

                            <option value="SZAAA">Swaziland </option>

                            <option value="SEAAA">Sweden</option>

                            <option value="CHAAA">Switzerland </option>

                            <option value="SYAAA">Syrian Arab Republic</option>



                            <option value="TWAAA">Taiwan, Province of China </option>

                            <option value="TJAAA">Tajikistan</option>

                            <option value="TZAAA">Tanzania, United Republic of</option>

                            <option value="THAAA">Thailand</option>

                            <option value="TGAAA">Togo</option>

                            <option value="TKAAA">Tokelau </option>

                            <option value="TOAAA">Tonga </option>

                            <option value="TTAAA">Trinidad and Tobago</option>

                            <option value="TNAAA">Tunisia </option>

                            <option value="TRAAA">Turkey</option>

                            <option value="TMAAA">Turkmenistan</option>

                            <option value="TCAAA">Turks and Caicos Islands</option>

                            <option value="TVAAA">Tuvalu</option>



                            <option value="UGAAA">Uganda</option>

                            <option value="UAAAA">Ukraine </option>

                            <option value="AEAAA">United Arab Emirates</option>

                            <option value="GBAAA">United Kingdom</option>

                            <option value="UMAAA">United States Minor Outlying Islands</option>

                            <option value="UYAAA">Uruguay </option>

                            <option value="UZAAA">Uzbekistan</option>



                            <option value="VUAAA">Vanuatu </option>

                            <option value="VEAAA">Venezuela </option>

                            <option value="VNAAA">Viet Nam</option>

                            <option value="VGAAA">Virgin Islands (British)</option>

                            <option value="VIAAA">Virgin Islands (U.S.) </option>



                            <option value="WFAAA">Wallis and Futuna Islands </option>

                            <option value="EHAAA">Western Sahara</option>



                            <option value="YEAAA">Yemen </option>

                            <option value="YUAAA">Yugoslavia</option>



                            <option value="ZMAAA">Zambia</option>

                            <option value="ZWAAA">Zimbabwe</option>

                        </select>
                        <div id="paisdiv" style="display: none;">
                            Código Postal: <input type="text" name="codigopostal" id="codigopostal" size='10' value="" class="form-input">
                        </div>
                    </div>
                    <div class="primeropar">
                        <label for="" class="form-label">
                            <div id="esteestadotag"></div>
                        </label>
                        <div id="esteestado">
                            <?php
                                echo "<select name='departamento_ss' id='departamento_ss' style='display: none;' class='form-select' onchange='domunicipios();'>";
                                    echo "<option value=''></option>";
                                    while ($datos4 = $resultado4->fetch_array()) {
                                        $codigo = $datos4['codigo'];
                                        $nombre = $datos4['nombre'];

                                        echo "<option value='".$codigo."'>".$nombre."</option>";
                                    }
                                echo "</select>";
                            ?>
                            <select name='departamento_hn' id='departamento_hn' style="display: none;" class="form-select">
                                <option value=''></option>
                                <option value='Francisco Morazan'>Francisco Morazán</option>
                                <option value='Atlantida'>Atlántida</option>
                                <option value='Choluteca'>Choluteca</option>
                                <option value='Colon'>Colón</option>
                                <option value='Comayagua'>Comayagua</option>
                                <option value='Copan'>Copán</option>
                                <option value='Cortes'>Cortés</option>
                                <option value='El Paraiso'>El Paraíso</option>
                                <option value='Gracias a Dios'>Gracias a Dios</option>
                                <option value='Intibuca'>Intibucá</option>
                                <option value='Islas de la Bahía'>Islas de la Bahía</option>
                                <option value='La Paz'>La Paz</option>
                                <option value='Lempira'>Lempira</option>
                                <option value='Ocotepeque'>Ocotepeque</option>
                                <option value='Olancho'>Olancho</option>
                                <option value='Santa Barbara'>Santa Bárbara</option>
                                <option value='Valle'>Valle</option>
                                <option value='Yoro'>Yoro</option>
                            </select>
                            <select name='departamento_nc' id='departamento_nc' style="display: none;" class="form-select">
                                <option value=''></option>
                                <option value='Managua'>Managua</option>
                                <option value='Masaya'>Masaya</option>
                                <option value='Leon'>León</option>
                                <option value='Granada'>Granada</option>
                                <option value='Carazo'>Carazo</option>
                                <option value='Esteli'>Estelí</option>
                                <option value='Rivas'>Rivas</option>
                                <option value='Chinandega'>Chinandega</option>
                                <option value='Chontales'>Chontales</option>
                                <option value='Madriz'>Madriz</option>
                                <option value='Matagalpa'>Matagalpa</option>
                                <option value='Nueva Segovia'>Nueva Segovia</option>
                                <option value='Boaco'>Boaco</option>
                                <option value='Rio San Juan'>Río San Juan</option>
                                <option value='Atlantico Sur'>Atlántico Sur</option>
                                <option value='Jinotega'>Jinotega</option>
                                <option value='Atlantico Norte'>Atlántico Norte</option>
                            </select>
                            <select name='departamento_gt' id='departamento_gt' style="display: none;" class="form-select">
                                <option value=''></option>
                                <option value='Guatemala'>Guatemala</option>
                                <option value='Sacatepequez'>Sacatepéquez</option>
                                <option value='El Progreso'>El Progreso</option>
                                <option value='Zacapa'>Zacapa</option>
                                <option value='Peten'>Petén</option>
                                <option value='Izabal'>Izabal</option>
                                <option value='Retalhuleu'>Retalhuleu</option>
                                <option value='Quetzaltenango'>Quetzaltenango</option>
                                <option value='Chimaltenango'>Chimaltenango</option>
                                <option value='Jutiapa'>Jutiapa</option>
                                <option value='Escuintla'>Escuintla</option>
                                <option value='Santa Rosa'>Santa Rosa</option>
                                <option value='San Marcos'>San Marcos</option>
                                <option value='Suchitepequez'>Suchitepéquez</option>
                                <option value='Chiquimula'>Chiquimula</option>
                                <option value='Bajar Verapaz'>Baja Verapaz</option>
                                <option value='Huehuetenango'>Huehuetenango</option>
                                <option value='Jalapa'>Jalapa</option>
                                <option value='Alta Verapaz'>Alta Verapaz</option>
                                <option value='Totonicapan'>Totonicapán</option>
                                <option value='Quiche'>Quiché</option>
                                <option value='Sololá'>Sololá</option>
                            </select>
                            <select name='departamento_us' id='departamento_us' style="display: none;" class="form-select">
                                <option value=''></option>
                                <option value='Alabama'>Alabama</option>
                                <option value='Alaska'>Alaska</option>
                                <option value='Arizona'>Arizona</option>
                                <option value='Arkansas'>Arkansas</option>
                                <option value='California'>California</option>
                                <option value='Colorado'>Colorado</option>
                                <option value='Connecticut'>Connecticut</option>
                                <option value='Delaware'>Delaware</option>
                                <option value='Florida'>Florida</option>
                                <option value='Georgia'>Georgia</option>
                                <option value='Hawaii'>Hawaii</option>
                                <option value='Idaho'>Idaho</option>
                                <option value='Illinois'>Illinois</option>
                                <option value='Indiana'>Indiana</option>
                                <option value='Iowa'>Iowa</option>
                                <option value='Kansas'>Kansas</option>
                                <option value='Kentucky'>Kentucky</option>
                                <option value='Louisiana'>Louisiana</option>
                                <option value='Maine'>Maine</option>
                                <option value='Maryland'>Maryland</option>
                                <option value='Massachusetts'>Massachusetts</option>
                                <option value='Michigan'>Michigan</option>
                                <option value='Minnesota'>Minnesota</option>
                                <option value='Mississippi'>Mississippi</option>
                                <option value='Missouri'>Missouri</option>
                                <option value='Montana'>Montana</option>
                                <option value='Nebraska'>Nebraska</option>
                                <option value='Nevada'>Nevada</option>
                                <option value='New Hampshire'>New Hampshire</option>
                                <option value='New Jersey'>New Jersey</option>
                                <option value='New Mexico'>New Mexico</option>
                                <option value='New York'>New York</option>
                                <option value='North Carolina'>North Carolina</option>
                                <option value='North Dakota'>North Dakota</option>
                                <option value='Ohio'>Ohio</option>
                                <option value='Oklahoma'>Oklahoma</option>
                                <option value='Oregon'>Oregon</option>
                                <option value='Pennsylvania'>Pennsylvania</option>
                                <option value='Rhode Island'>Rhode Island</option>
                                <option value='South Carolina'>South Carolina</option>
                                <option value='South Dakota'>South Dakota</option>
                                <option value='Tennessee'>Tennessee</option>
                                <option value='Texas'>Texas</option>
                                <option value='Utah'>Utah</option>
                                <option value='Vermont'>Vermont</option>
                                <option value='Virginia'>Virginia</option>
                                <option value='Washington'>Washington</option>
                                <option value='West Virginia'>West Virginia</option>
                                <option value='Wisconsin'>Wisconsin</option>
                                <option value='Wyoming'>Wyoming</option>
                            </select>
                            <input type='text' name='departamento_otros' id='departamento_otros' style="display: none;" class="form-input">
                        </div>
                    </div>

                    <div class="primeropar">
                        <div id="esteciudad_es" style="display: none;">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <?php
                                echo "<div id='ahuachapan' style='display: none;'>";
                                    echo "<select name='municipio1' id='municipio1' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $ahuachapan = $obj->ObtenerMunicipiosDte($conx, 1);
                                        while ($data1 = $ahuachapan->fetch_array()) {
                                            $codigo = $data1['codigo'];
                                            $nombre = $data1['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='santaana' style='display: none;'>";
                                    echo "<select name='municipio2' id='municipio2' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $santaana = $obj->ObtenerMunicipiosDte($conx, 2);
                                        while ($data2 = $santaana->fetch_array()) {
                                            $codigo = $data2['codigo'];
                                            $nombre = $data2['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='sonsonate' style='display: none;'>";
                                    echo "<select name='municipio3' id='municipio3' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $sonsonate = $obj->ObtenerMunicipiosDte($conx, 3);
                                        while ($data3 = $sonsonate->fetch_array()) {
                                            $codigo = $data3['codigo'];
                                            $nombre = $data3['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='chalatenango' style='display: none;'>";
                                    echo "<select name='municipio4' id='municipio4' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $chalatenango = $obj->ObtenerMunicipiosDte($conx, 4);
                                        while ($data4 = $chalatenango->fetch_array()) {
                                            $codigo = $data4['codigo'];
                                            $nombre = $data4['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='lalibertad' style='display: none;'>";
                                    echo "<select name='municipio5' id='municipio5' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $lalibertad = $obj->ObtenerMunicipiosDte($conx, 5);
                                        while ($data5 = $lalibertad->fetch_array()) {
                                            $codigo = $data5['codigo'];
                                            $nombre = $data5['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='sansalvador' style='display: none;'>";
                                    echo "<select name='municipio6' id='municipio6' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $sansalvador = $obj->ObtenerMunicipiosDte($conx, 6);
                                        while ($data6 = $sansalvador->fetch_array()) {
                                            $codigo = $data6['codigo'];
                                            $nombre = $data6['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='cuscatlan' style='display: none;'>";
                                    echo "<select name='municipio7' id='municipio7' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $cuscatlan = $obj->ObtenerMunicipiosDte($conx, 7);
                                        while ($data7 = $cuscatlan->fetch_array()) {
                                            $codigo = $data7['codigo'];
                                            $nombre = $data7['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='lapaz' style='display: none;'>";
                                    echo "<select name='municipio8' id='municipio8' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $lapaz = $obj->ObtenerMunicipiosDte($conx, 8);
                                        while ($data8 = $lapaz->fetch_array()) {
                                            $codigo = $data8['codigo'];
                                            $nombre = $data8['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='cabanas' style='display: none;'>";
                                    echo "<select name='municipio9' id='municipio9' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $cabanas = $obj->ObtenerMunicipiosDte($conx, 9);
                                        while ($data9 = $cabanas->fetch_array()) {
                                            $codigo = $data9['codigo'];
                                            $nombre = $data9['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='sanvicente' style='display: none;'>";
                                    echo "<select name='municipio10' id='municipio10' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $sanvicente = $obj->ObtenerMunicipiosDte($conx, 10);
                                        while ($data10 = $sanvicente->fetch_array()) {
                                            $codigo = $data10['codigo'];
                                            $nombre = $data10['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='usulutan' style='display: none;'>";
                                    echo "<select name='municipio11' id='municipio11' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $usulutan = $obj->ObtenerMunicipiosDte($conx, 11);
                                        while ($data11 = $usulutan->fetch_array()) {
                                            $codigo = $data11['codigo'];
                                            $nombre = $data11['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='sanmiguel' style='display: none;'>";
                                    echo "<select name='municipio12' id='municipio12' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $sanmiguel = $obj->ObtenerMunicipiosDte($conx, 12);
                                        while ($data12 = $sanmiguel->fetch_array()) {
                                            $codigo = $data12['codigo'];
                                            $nombre = $data12['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='morazan' style='display: none;'>";
                                    echo "<select name='municipio13' id='municipio13' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $morazan = $obj->ObtenerMunicipiosDte($conx, 13);
                                        while ($data13 = $morazan->fetch_array()) {
                                            $codigo = $data13['codigo'];
                                            $nombre = $data13['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='launion' style='display: none;'>";
                                    echo "<select name='municipio14' id='municipio14' class='form-select'>";
                                        echo "<option value=''></option>";
                                        $launion = $obj->ObtenerMunicipiosDte($conx, 14);
                                        while ($data14 = $launion->fetch_array()) {
                                            $codigo = $data14['codigo'];
                                            $nombre = $data14['nombre'];

                                            echo "<option value='".$codigo."'>".$nombre."</option>";
                                        }
                                    echo "</select>";
                                echo "</div>";
                            ?>
                        </div>
                    </div>

                    <div class="primeropar">
                        <div id="esteciudad2" style="display: none;">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <input type="text" name="ciudad" id="ciudad" class="form-input">
                        </div>
                    </div>
                    <div class="primeropar">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" name="direccion" id="direccion" class="form-input">
                    </div>


                    <div class="primeropar">
                        <label for="ocupacion" class="form-label">Ocupación</label>
                        <input type="text" name="ocupacion" id="ocupacion" class="form-input">
                    </div>
                    <div class="primeropar">
                        <label for="telefono" class="form-label">Teléfono casa</label>
                    </div>
                    <div class="primeropar2" id="prefijo1">
                        <select name="prefijo1" id="prefijo1" class="form-select2">
                            <option value="">----</option>
                            <?php
                                while ($data5 = $resultado5->fetch_array()) {
                                    $prefijo = $data5['prefijo'];
                                    $pais = $data5['pais'];

                                    echo "<option value='".$prefijo."'>(".$prefijo.") ".$pais."</option>";
                                }
                            ?>
                        </select>
                        <input type="text" name="telefono" id="telefono" class="form-input3">
                    </div>

                    <div class="primeropar">
                        <label for="celular" class="form-label">Celular</label>
                    </div>
                    <div class="primeropar2" id="prefijo2">
                        <select name="prefijo2" id="prefijo2" class="form-select2">
                            <option value="">----</option>
                            <?php
                                while ($data6 = $resultado6->fetch_array()) {
                                    $prefijo = $data6['prefijo'];
                                    $pais = $data6['pais'];

                                    echo "<option value='".$prefijo."'>(".$prefijo.") ".$pais."</option>";
                                }
                            ?>
                        </select>
                        <input type="text" name="celular" id="celular" class="form-input3">
                    </div>

                    <div class="primeropar">
                        <label for="teloficina" class="form-label">Teléfono Oficina</label> 
                    </div>
                    <div class="primeropar2" id="prefijo3">
                        <select name="prefijo3" id="prefijo3" class="form-select2">
                            <option value="">----</option>
                            <?php
                                while ($data7 = $resultado7->fetch_array()) {
                                    $prefijo = $data7['prefijo'];
                                    $pais = $data7['pais'];

                                    echo "<option value='".$prefijo."'>(".$prefijo.") ".$pais."</option>";
                                }
                            ?>
                        </select>
                        <input type="text" name="teloficina" id="teloficina" class="form-input3">
                    </div>

                    <div class="primeropar">
                        <label for="referidopor" class="form-label">Referido por</label>
                        <select name="referidopor" id="referidopor" class="form-select">
                            <option value="">Seleccione</option>
                            <option value="Google">Google</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Internet">Internet</option>
                            <option value="Amigo">Por un Amigo</option>
                            <option value="Periodico">Periódico</option>
                            <option value="Recomendacion de mi Doctor">Recomendación de mi Doctor</option>
                            <option value="Otro">Otro</option>
                        </select><br>
                        Especifique: <input type='text' name='referidoporespecifique' id='referidoporespecique' class="form-input">
                    </div>
                    <div class="primeropar medico">
                        <label for="medicoprincipal" class="form-label">Médico Principal</label>
                        <input type="text" size="30" value="" name="medicoprincipal" id="medicoprincipal"
                            onkeyup="lookup_medicoprincipal(this.value);" onblur="fill_medicoprincipal();" class="form-input" />
                        <input type="hidden" name="medicoprincipal_user" id="medicoprincipal_user">
                        <div class="suggestionsBox" id="suggestions3_medicoprincipal" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_medicoprincipal">
                                &nbsp;
                            </div>
                        </div>
                    </div>


                    <div class="primeropar medico">
                        <label for="asesor" class="form-label">Cuenta Manejada por</label>
                        <input type="text" size="30" value="" name="asesor" id="asesor" onkeyup="lookup_asesor(this.value);" onblur="fill_asesor();" class="form-input" />
                        <input type="hidden" name="asesor_user" id="asesor_user">
                        <div class="suggestionsBox" id="suggestions3_asesor" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_asesor">
                                &nbsp;
                            </div>
                        </div>
                        <label for="" class="form-label">Paciente privado</label>
                        <select id="pac_privado" name="pac_privado" class="form-select">
                            <option value="">No</option>
                            <option value="s">Si</option>
                        </select>
                        <input type="hidden" id="medico_id" name="medico_id" value="">
                        <input type="hidden" id="medico_nombre" name="medico_nombre" value="">
                    </div>
                    <div class="primeropar">
                        <label for="elseguro" class="form-label">¿Poseee Seguro?</label>
                        <select name="elseguro" id="elseguro" onchange="verseguro();" class="form-select">

                            <option value="">Seleccione</option>

                            <option value="si">SI</option>

                            <option value="no">NO</option>

                        </select>
                        <div id="segurodiv" style="display:none;">

                            Compañía de Seguro: <input type="text" name="seguro" id="seguro" class="form-input"><br />

                            Número de Póliza: <input type="text" name="poliza" id="poliza" class="form-input"><br />

                            Certificado: <input type="text" name="certificado" id="certificado" class="form-input"><br />

                            Empresa Contratante: <input type="text" name="contratante" id="contratante" class="form-input">

                        </div>
                        <div id="segurodiv2">

                            <input type="hidden" name="seguro" id="seguro" value="">

                            <input type="hidden" name="poliza" id="poliza" value="">

                            <input type="hidden" name="certificado" id="certificado" value="">

                            <input type="hidden" name="contratante" id="contratante" value="">

                        </div>
                    </div>


                    <div class="primeropar">
                        <label for="" class="form-label">Límite de Crédito ($US)</label>
                        <input type='text' name='limite' id='limite' maxlength='8' size='8' value="2000.00" class="form-input">

                        <span id="mensajes2" style="color:#fff;"></span><span id="mensajes3"></span><br /><br />
                    </div>
                    <div class="primeropar">
                        <label for="" class="form-label">Plazo Máximo(días)</label>
                        <select name='plazomaximo' id='plazomaximo' class="form-select selectdias">
                            <option value="30">30</option>
                            <option value="60">60</option>
                            <option value="90">90</option>
                        </select>
                    </div>


                    <div class="primeropar buttons">
                        <input type="submit" value="Agregar Paciente" name="addboton" id="addboton" class="submit-button">
                        <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton"> <span id="mensajes"></span>
                    </div>

                </form>
                <div class="ultimospacientes">
                    <b class="form-label" align='center'>Ultimos 10 pacientes agregados</b>
                    <?php
                    $contador1 = 1;
                    while ($pacientes = $resultado3->fetch_array()) {
                        $pid = $pacientes['pid'];
                        $nombre1 = $pacientes['nombre1'];
                        $apellido1 = $pacientes['apellido1'];
                        $nombre2 = $pacientes['nombre2'];
                        $apellido2 = $pacientes['apellido2'];
                        echo "<div class='esteenlace'> $contador1 <a href='index.php?acc=exp&pid=$pid'>$nombre1 $nombre2 $apellido1 $apellido2</a></div>";
                        $contador1++;
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
<script type="text/javascript" src="./assets/js/pacientes/validaciones.js"></script>
</html>