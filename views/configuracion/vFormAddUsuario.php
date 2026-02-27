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
    <title>INTERLAP | Agregar Usuarios</title>
    <script type="text/javascript" src="./assets/js/configuracion/guardarUser.js"></script>
    <script type="text/javascript" src="./assets/js/configuracion/configuracion.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/configuracion/newconfig.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Agregar Usuarios</div>
            <div class="action-buttons">
                <a href='index.php?acc=vConfiguracion' class="btn-primary">
                    Indice de Config
                </a>
                <a href='index.php?acc=vListadoUsuarios' class="btn-secondary">Ver Usuarios</a>
            </div>
            <div class="partebaja2">

                <form>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Apellidos</label>
                            <input type='text' name='apellido' id='apellido' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Nombres</label>
                            <input type='text' name='nombre' id='nombre' size='50' class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Usuario</label>
                            <input type='text' name='login' id='login' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Contraseña</label>
                            <input type='password' name='pwd' id='pwd' size='50' class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Repetir Contraseña</label>
                            <input type='password' name='rpwd' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Fecha de nacimiento</label>
                            <input type='text' name='fechanac' size='9' onclick='scwShow(this,event);' readonly class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Email Institucional</label>
                            <input type='text' name='email' id='email' maxlength='100' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Email Personal</label>
                            <input type='text' name='email2' id='email2' maxlength='100' size='50' class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Teléfono</label>
                            <input type='text' name='telefono' id='telefono' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Celular 1</label>
                            <input type='text' name='cel1' id='cel1' size='50' class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Celular 2</label>
                            <input type='text' name='cel2' id='cel2' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Dirección</label>
                            <input type='text' name='direccion' id='direccion' maxlength='50' size='50' class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Pais</label>
                            <select name="pais" size="1" id="pais" class="form-select">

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
                        </div>
                        <div class="primero" id="esteestadotag">
                            <label class="form-label">Departamento</label>
                            <div id="esteestado"><input type="text" name="departamento" id="departamento" value="" class="form-input"></div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Municipio</label>
                            <input type='text' name='municipio' id='municipio' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">No. de Documento</label>
                            <input type='text' name='numdoc' id='numdoc' size='50' class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">No. de NIT</label>
                            <input type='text' name='nit' id='nit' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">No. de AFP</label>
                            <input type='text' name='afp' id='afp' size='50' class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">No. Seguro Social</label>
                            <input type='text' name='isss' id='isss' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Salario ($)</label>
                            <input type='text' name='salario' id='salario' size='8' maxlength="8" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Total de Descuentos ($)</label>
                            <input type='text' name='descuentos' id='descuentos' size='8' maxlength="8" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Vacaciones</label>
                            <select name="vacaciones" id="vacaciones" class="form-select">

                                <option value=""></option>

                                <option value="Enero">Enero</option>

                                <option value="Febrero">Febrero</option>

                                <option value="Marzo">Marzo</option>

                                <option value="Abril">Abril</option>

                                <option value="Mayo">Mayo</option>

                                <option value="Junio">Junio</option>

                                <option value="Julio">Julio</option>

                                <option value="Agosto">Agosto</option>

                                <option value="Septiembre">Septiembre</option>

                                <option value="Octubre">Octubre</option>

                                <option value="Noviembre">Noviembre</option>

                                <option value="Diciembre">Diciembre</option>

                            </select>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Limite de Crédito ($)</label>
                            <input type='text' name='limite' id='limite' size='8' maxlength="8" value="5000.00" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Plazo Máximo (Días)</label>
                            <select name="plazo" id="plazo" class="form-select">
                                <option value=""></option>
                                <option value="30">30</option>
                                <option value="60">60</option>
                                <option value="90">90</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Rol</label>
                            <?php
                            echo "<select name='rol' id='rol' onchange='domedico();' class='form-select'>";
                            echo "<option value=''>Seleccione</option>";
                            while ($datos = $resultado1->fetch_array()) {
                                $id = $datos['id_rol'];
                                $rol = $datos['nombre_rol'];

                                echo "<option value='" . $id . "'>" . $rol . "</option>";
                            }
                            echo "</select>";
                            ?>
                        </div>
                        <div class="primero" id="med1" style="display:none;">
                            <label class="form-label">Médico a asignar</label>
                            <div id="med2" style="display:none;">
                                <input type="text" size="30" value="" name="medico_nombre" id="medico_nombre" onkeyup="lookup_medico_asoc(this.value);" onblur="fill_medico_asoc(this.value);" class="form-input">
                                <input type="hidden" name="medico_id" id="medico_id">
                                <div class="primero">
                                    <div class="suggestionsBox" id="suggestions_medico_asoc" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_medico_asoc">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="primero">
                        <input type='button' name='reg' id='reg' value='Registrar Usuario' class='submit-button' onclick="saveuser(this.form);">
                        <br>
                        <div id="result"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>