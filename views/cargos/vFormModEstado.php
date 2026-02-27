<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Estado de Cuenta</title>
    <script src="assets/js/cargos/fact_estado.js"></script>
    <link rel="stylesheet" href="./assets/css/cargos/modestadonew.css">
</head>

<body>
    <div class="principal">
        <?php
        $id = (int)$_GET['id'];
        $num = (int)$_GET['num'];

        $obj = new Cargos();
        $resultado1 = $obj->ObtenerEstadoCargoID($conx, $id);

        $resgetinfo = $obj->ObtenerCantEstadoCargoID($conx, $id);
        if ($resgetinfo < 1) {
            echo "<div class='recuadrogris' style='text-align: center;'><p>No existe esta Cuenta</p></div>";
        } else {
            while ($datos = $resultado1->fetch_array()) {
                $activo = $datos['activo'];
                $pid = $datos['pid'];
            }

            $mostraractivo = $activo == "s" ? "Abierta" : "Cerrada";
            $estadoClass = $activo == "s" ? "estado-abierta" : "estado-cerrada";
        ?>
            <div class="header">
                <h2 style="margin: 0;">Modificar Estado de Cuenta #<?php echo $num ?> y Crear Factura</h2>
            </div>

            <div class="recuadrogris" style="text-align: center;">
                <div class="textoazul"><b>Estado de la Cuenta</b></div>
                <div class="estado-badge <?php echo $estadoClass ?>">
                    <?php echo $mostraractivo ?>
                </div>
            </div>

            <div class="recuadrogris">
                <form>
                    <div class="form-group" id="divseguromed">
                        <label for="seguro_medico" class="form-label">Seguro Médico:</label>
                        <select name="seguro_medico" id="seguro_medico" class="form-select" onchange="doseguro();">
                            <option value="No">No</option>
                            <option value="Si">Si</option>
                        </select>
                    </div>

                    <div id="divseguro" style="display: none;">
                        <div class="recuadrogris">
                            <div class="form-group">
                                <label for="deducible" class="form-label">Deducible: US$</label>
                                <input type="text" name="deducible" id="deducible" size='10' class="form-input" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="tipofactura" class="form-label">Tipo de Doc. a Px:</label>
                                <input type='text' id='tipofactura' name='tipofactura' size='20' value="Consumidor Final" class="form-input" autocomplete='off' readonly>
                            </div>

                            <div class="form-group">
                                <label for="nombre_cliente" class="form-label">Cliente:</label>
                                <input type='text' id='nombre_cliente' name='nombre_cliente' size='40' class="form-input" autocomplete='off' onkeyup="lookup_aseguradora(this.value);" onblur="fill_aseguradora(this.value);">
                                <div class="prueba">
                                    <div class="suggestionsBox2" id="suggestions_aseguradora" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_aseguradora" style="width: 250px;">&nbsp;</div>
                                    </div>
                                </div>
                            </div>

                            <div class="info-text" style="margin-left: 168px; margin-bottom: 10px;">
                                ó primero <a href="../../../system/index.php?acc=vAddClientes" target='_blank' class="link-button">Agregar Cliente</a>
                            </div>

                            <div class="form-group">
                                <label for="porcentajeaseguradora" class="form-label">Porcentaje que pagará aseguradora:</label>
                                <input type='text' id='porcentajeaseguradora' name='porcentajeaseguradora' size='5' class="form-input" autocomplete='off'> % (Min: 0 - Max: 100)
                            </div>

                            <div class="important-notice">
                                ADICIONALMENTE, SE GENERARÁ EL CRÉDITO ROTATIVO DEL PORCENTAJE % QUE CORRESPONDE A LA ASEGURADORA DE FORMA AUTOMÁTICA
                            </div>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="form-group">
                        <label for="fact_fraccion" class="form-label" id="select_fac_fraccionada">Factura Fraccionada:</label>
                        <select name="fact_fraccion" id="fact_fraccion" class="form-select" onchange="dofraccion();">
                            <option value="No">No</option>
                            <option value="Si">Si</option>
                        </select>
                    </div>

                    <div id="divtipofrac" style="display:none;">
                        <div class="form-group">
                            <label for="tipo_fraccion" class="form-label">Tipo de Fracción:</label>
                            <select name="tipo_fraccion" id="tipo_fraccion" class="form-select" onchange="dotipofraccion();">
                                <option value=""></option>
                                <option value="Porcentajes">Porcentajes</option>
                            </select>
                        </div>
                    </div>

                    <!-- Cargo section -->
                    <div id="divcargo" style="display:none;">
                        <div class='recuadrogris'>
                            <table class="table-form">
                                <tr>
                                    <td colspan="2">
                                        <div class="checkbox-label">
                                            <input type="checkbox" name="pte_factura_cargo" id="pte_factura_cargo" value='factura_paciente' onchange="handleCheckboxChanges(this)">
                                            <span><b>Factura a Paciente</b></span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <div id="divcarpte" style="display:none;">
                                            <div class="checkbox-group">
                                                <label class="checkbox-label"><input type="checkbox" name="p1" id="p1" value='Medicamentos'>Medicamentos</label>
                                                <label class="checkbox-label"><input type="checkbox" name="p2" id="p2" value='Insumos'>Insumos</label>
                                                <label class="checkbox-label"><input type="checkbox" name="p3" id="p3" value='Alimentos'>Alimentos</label>
                                                <label class="checkbox-label"><input type="checkbox" name="p4" id="p4" value='Renta de Equipos'>Renta de Equipos</label>
                                                <label class="checkbox-label"><input type="checkbox" name="p5" id="p5" value='Servicios'>Servicios</label>
                                                <label class="checkbox-label"><input type="checkbox" name="p6" id="p6" value='Examenes'>Exámenes</label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Client 1 -->
                                <tr>
                                    <td width="40%">
                                        <div class="form-group">
                                            <label for="nombre_cliente1" class="form-label">Cliente:</label>
                                            <input type='text' id='nombre_cliente1' name='nombre_cliente1' size='30' class="form-input" autocomplete='off' onkeyup="lookup_cliente1(this.value);" onblur="fill_cliente1(this.value);">

                                            <div class="suggestionsBox" id="suggestions_cliente1" style="display: none;">
                                                <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                                <div class="suggestionList" id="autoSuggestionsList_cliente1" style="width: 250px;">&nbsp;</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="checkbox-group">
                                            <label class="checkbox-label"><input type="checkbox" name="a1" id="a1" value='Medicamentos'>Medicamentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="a2" id="a2" value='Insumos'>Insumos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="a3" id="a3" value='Alimentos'>Alimentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="a4" id="a4" value='Renta de Equipos'>Renta de Equipos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="a5" id="a5" value='Servicios'>Servicios</label>
                                            <label class="checkbox-label"><input type="checkbox" name="a6" id="a6" value='Examenes'>Exámenes</label>
                                        </div>
                                    </td>
                                </tr>
                                <!-- cliente2 -->
                                <tr>
                                    <td width="40%">
                                        <div class="form-group">
                                            <label for="nombre_cliente2" class="form-label">Cliente:</label>
                                            <input type='text' id='nombre_cliente2' name='nombre_cliente2' size='30' class="form-input" autocomplete='off' onkeyup="lookup_cliente2(this.value);" onblur="fill_cliente2(this.value);">

                                            <div class="suggestionsBox" id="suggestions_cliente2" style="display: none;">
                                                <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                                <div class="suggestionList" id="autoSuggestionsList_cliente2" style="width: 250px;">
                                                    &nbsp;
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="checkbox-group">
                                            <label class="checkbox-label"><input type="checkbox" name="b1" id="b1" value='Medicamentos'>Medicamentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="b2" id="b2" value='Insumos'>Insumos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="b3" id="b3" value='Alimentos'>Alimentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="b4" id="b4" value='Renta de Equipos'>Renta de Equipos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="b5" id="b5" value='Servicios'>Servicios</label>
                                            <label class="checkbox-label"><input type="checkbox" name="b6" id="b6" value='Examenes'>Exámenes</label>
                                        </div>
                                    </td>
                                </tr>
                                <!-- cliente3-->
                                <tr>
                                    <td width="40%">
                                        <div class="form-group">
                                            <label for="nombre_cliente3" class="form-label">Cliente:</label>
                                            <input type='text' id='nombre_cliente3' name='nombre_cliente3' size='30' class="form-input" autocomplete='off' onkeyup="lookup_cliente3(this.value);" onblur="fill_cliente3(this.value);">

                                            <div class="suggestionsBox" id="suggestions_cliente3" style="display: none;">
                                                <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                                <div class="suggestionList" id="autoSuggestionsList_cliente3" style="width: 250px;">
                                                    &nbsp;
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="checkbox-group">
                                            <label class="checkbox-label"><input type="checkbox" name="c1" id="c1" value='Medicamentos'>Medicamentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="c2" id="c2" value='Insumos'>Insumos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="c3" id="c3" value='Alimentos'>Alimentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="c4" id="c4" value='Renta de Equipos'>Renta de Equipos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="c5" id="c5" value='Servicios'>Servicios</label>
                                            <label class="checkbox-label"><input type="checkbox" name="c6" id="c6" value='Examenes'>Exámenes</label>
                                        </div>
                                    </td>
                                </tr>
                                <!-- cliente4-->
                                <tr>
                                    <td width="40%">
                                        <div class="form-group">
                                            <label for="nombre_cliente4" class="form-label">Cliente:</label>
                                            <input type='text' id='nombre_cliente4' name='nombre_cliente4' size='30' class="form-input" autocomplete='off' onkeyup="lookup_cliente4(this.value);" onblur="fill_cliente4(this.value);">

                                            <div class="suggestionsBox" id="suggestions_cliente3" style="display: none;">
                                                <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                                <div class="suggestionList" id="autoSuggestionsList_cliente3" style="width: 250px;">
                                                    &nbsp;
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="checkbox-group">
                                            <label class="checkbox-label"><input type="checkbox" name="d1" id="d1" value='Medicamentos'>Medicamentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="d2" id="d2" value='Insumos'>Insumos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="d3" id="d3" value='Alimentos'>Alimentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="d4" id="d4" value='Renta de Equipos'>Renta de Equipos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="d5" id="d5" value='Servicios'>Servicios</label>
                                            <label class="checkbox-label"><input type="checkbox" name="d6" id="d6" value='Examenes'>Exámenes</label>
                                        </div>
                                    </td>
                                </tr>
                                <!-- cliente5-->
                                <tr>
                                    <td width="40%">
                                        <div class="form-group">
                                            <label for="nombre_cliente5" class="form-label">Cliente:</label>
                                            <input type='text' id='nombre_cliente5' name='nombre_cliente5' size='30' class="form-input" autocomplete='off' onkeyup="lookup_cliente5(this.value);" onblur="fill_cliente5(this.value);">

                                            <div class="suggestionsBox" id="suggestions_cliente5" style="display: none;">
                                                <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                                <div class="suggestionList" id="autoSuggestionsList_cliente5" style="width: 250px;">
                                                    &nbsp;
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="checkbox-group">
                                            <label class="checkbox-label"><input type="checkbox" name="e1" id="e1" value='Medicamentos'>Medicamentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="e2" id="e2" value='Insumos'>Insumos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="e3" id="e3" value='Alimentos'>Alimentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="e4" id="e4" value='Renta de Equipos'>Renta de Equipos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="e5" id="e5" value='Servicios'>Servicios</label>
                                            <label class="checkbox-label"><input type="checkbox" name="e6" id="e6" value='Examenes'>Exámenes</label>
                                        </div>
                                    </td>
                                </tr>
                                <!-- cliente6-->
                                <tr>
                                    <td width="40%">
                                        <div class="form-group">
                                            <label for="nombre_cliente6" class="form-label">Cliente:</label>
                                            <input type='text' id='nombre_cliente6' name='nombre_cliente6' size='30' class="form-input" autocomplete='off' onkeyup="lookup_cliente6(this.value);" onblur="fill_cliente6(this.value);">

                                            <div class="suggestionsBox" id="suggestions_cliente6" style="display: none;">
                                                <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                                <div class="suggestionList" id="autoSuggestionsList_cliente6" style="width: 250px;">
                                                    &nbsp;
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="checkbox-group">
                                            <label class="checkbox-label"><input type="checkbox" name="f1" id="f1" value='Medicamentos'>Medicamentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="f2" id="f2" value='Insumos'>Insumos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="f3" id="f3" value='Alimentos'>Alimentos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="f4" id="f4" value='Renta de Equipos'>Renta de Equipos</label>
                                            <label class="checkbox-label"><input type="checkbox" name="f5" id="f5" value='Servicios'>Servicios</label>
                                            <label class="checkbox-label"><input type="checkbox" name="f6" id="f6" value='Examenes'>Exámenes</label>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" class="info-text" style="text-align: center; padding-top: 15px;">
                                        Si los clientes no aparecen puede <a href="https://www.intercirugia.com/system/clientes/add.php" target='_blank' class="link-button">Agregar Cliente</a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Porcentaje section - FIXED TO SHOW 4 CLIENTS PLUS PATIENT OPTION -->
                    <div id="divporcentaje" style="display:none;">
                        <div class='recuadrogris'>
                            <div class="form-group" style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0;">
                                <div class="checkbox-label">
                                    <input type="checkbox" name="pte_factura" id="pte_factura" value='factura_paciente' onchange="handleCheckboxChange(this)">
                                    <span><b>Factura a Paciente</b></span>
                                </div>
                                <div id="divporpte" style="display:none; margin-top: 10px; margin-left: 25px;">
                                    <label for="por_paciente" class="form-label">Porcentaje:</label>
                                    <input type='number' id='por_paciente' name='por_paciente' class="form-input percentage-input"> %
                                </div>
                            </div>

                            <!-- Client 1 -->
                            <div class="client-row">
                                <div class="client-container">
                                    <div class="client-name">
                                        <label for="nombre_cliente7" class="form-label"><b>Cliente 1:</b></label>
                                        <input type='text' id='nombre_cliente7' name='nombre_cliente7' class="form-input" style="width: calc(100% - 30px);" autocomplete='off' onkeyup="lookup_cliente7(this.value);" onblur="fill_cliente7(this.value);">

                                        <div class="suggestionsBox" id="suggestions_cliente7" style="display: none;">
                                            <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                            <div class="suggestionList" id="autoSuggestionsList_cliente7" style="width: 250px;">&nbsp;</div>
                                        </div>
                                    </div>
                                    <div class="client-percentage">
                                        <label for="por_cliente1" class="form-label"><b>Porcentaje:</b></label>
                                        <input type='number' id='por_cliente1' name='por_cliente1' class="form-input percentage-input"> %
                                    </div>
                                </div>
                            </div>

                            <!-- Client 2 -->
                            <div class="client-row">
                                <div class="client-container">
                                    <div class="client-name">
                                        <label for="nombre_cliente8" class="form-label"><b>Cliente 2:</b></label>
                                        <input type='text' id='nombre_cliente8' name='nombre_cliente8' class="form-input" style="width: calc(100% - 30px);" autocomplete='off' onkeyup="lookup_cliente8(this.value);" onblur="fill_cliente8(this.value);">

                                        <div class="suggestionsBox" id="suggestions_cliente8" style="display: none;">
                                            <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                            <div class="suggestionList" id="autoSuggestionsList_cliente8" style="width: 250px;">&nbsp;</div>
                                        </div>
                                    </div>
                                    <div class="client-percentage">
                                        <label for="por_cliente2" class="form-label"><b>Porcentaje:</b></label>
                                        <input type='number' id='por_cliente2' name='por_cliente2' class="form-input percentage-input"> %
                                    </div>
                                </div>
                            </div>

                            <!-- Client 3 -->
                            <div class="client-row">
                                <div class="client-container">
                                    <div class="client-name">
                                        <label for="nombre_cliente9" class="form-label"><b>Cliente 3:</b></label>
                                        <input type='text' id='nombre_cliente9' name='nombre_cliente9' class="form-input" style="width: calc(100% - 30px);" autocomplete='off' onkeyup="lookup_cliente9(this.value);" onblur="fill_cliente9(this.value);">

                                        <div class="suggestionsBox" id="suggestions_cliente9" style="display: none;">
                                            <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                            <div class="suggestionList" id="autoSuggestionsList_cliente9" style="width: 250px;">&nbsp;</div>
                                        </div>
                                    </div>
                                    <div class="client-percentage">
                                        <label for="por_cliente3" class="form-label"><b>Porcentaje:</b></label>
                                        <input type='number' id='por_cliente3' name='por_cliente3' class="form-input percentage-input"> %
                                    </div>
                                </div>
                            </div>

                            <!-- Client 4 -->
                            <div class="client-row">
                                <div class="client-container">
                                    <div class="client-name">
                                        <label for="nombre_cliente10" class="form-label"><b>Cliente 4:</b></label>
                                        <input type='text' id='nombre_cliente10' name='nombre_cliente10' class="form-input" style="width: calc(100% - 30px);" autocomplete='off' onkeyup="lookup_cliente10(this.value);" onblur="fill_cliente10(this.value);">

                                        <div class="suggestionsBox" id="suggestions_cliente10" style="display: none;">
                                            <img src="assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />
                                            <div class="suggestionList" id="autoSuggestionsList_cliente10" style="width: 250px;">&nbsp;</div>
                                        </div>
                                    </div>
                                    <div class="client-percentage">
                                        <label for="por_cliente4" class="form-label"><b>Porcentaje:</b></label>
                                        <input type='number' id='por_cliente4' name='por_cliente4' class="form-input percentage-input"> %
                                    </div>
                                </div>
                            </div>

                            <div class="info-text" style="text-align: center; margin-top: 15px;">
                                Si los clientes no aparecen puede <a href="" target='_blank' class="link-button">Agregar Cliente</a>
                            </div>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div style="text-align: center; margin-top: 20px;">
                        <input type="hidden" id="id" name="id" value="<?php echo $id ?>">
                        <input type="hidden" id="pid" name="pid" value="<?php echo $pid ?>">
                        <input type='button' value='Modificar y Crear Factura' name='botongen' id='botongen' class='botonazul' onclick="modestaddfact();">
                        <div id="montodiv" style="margin-top: 10px;"></div>
                    </div>
                </form>
            </div>
        <?php
        }
        ?>
    </div>
</body>

</html>