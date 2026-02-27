<?php

class FuncionesExamenes
{
    public function Medida($exam)
    {
        switch ($exam) {
                //Casos perfil metabolico 1
            case 'Glucosa':
                $medida = 'mg/dL';
                break;
            case 'Acido Urico':
                $medida = 'mg/dL';
                break;
            case 'Colesterol Total':
                $medida = 'mg/dL';
                break;
            case 'Trigliceridos':
                $medida = 'mg/dL';
                break;
            case 'Proteinas Sericas':
                $medida = '%';
                break;
            case 'Albumina Serica':
                $medida = '%';
                break;
            case 'TSH':
                $medida = '%';
                break;
                //Fin perfil metabolico 1
                //Comienza el perfil metabolico 2
            case 'Nitrogeno Ureico':
                $medida = 'mg/dL';
                break;
            case 'Creatinina':
                $medida = 'mg/dL';
                break;
            case 'Transaminasa Oxalacetica-GOT/AST':
                $medida = 'U/L';
                break;
            case 'Transaminasa Piruvica-GPT /ALT':
                $medida = 'U/L';
                break;
            case 'Tiempo parcial de Tromboplastina TPT':
                $medida = '%';
                break;
            case 'Tiempo de Protrombina TP':
                $medida = '%';
                break;
            case 'I.N.R.':
                $medida = 'U/L';
                break;
                //Comienza de el perfil metabolico 3 
            case 'Hemoglobina Glicosilada':
                $medida = '%';
                break;
            case 'Colesterol Baja Densidad-LDL':
                $medida = '%';
                break;
            case 'VLDL':
                $medida = '%';
                break;
            case 'Colesterol Alta Densidad-HDL':
                $medida = '%';
                break;
                //Fin de el perfil metabolico 3
                //Comienza bacteriologia
            case 'Conteo de Colonias':
                $medida = 'UFC X Ml';
                break;
                //Fin de bacteriologia
                //comienza grupo hematologia
            case 'Eosinofilos en Sangre':
                $medida = '%';
                break;
            case 'Eritrosedimentacion':
                $medida = 'mm/Hora';
                break;
            case 'Hb. y Ht.':
                $medida = 'g/dl';
                break;
            case 'Leucograma':
                $medida = '%';
                break;
            case 'Plaquetas':
                $medida = '10^9/l';
                break;
            case 'Reticulocitos':
                $medida = '%';
                break;
                //Fin de el grupo de hematologia
                //Comienza el grupo de hematosis-coagulacion
            case 'Antitrombina III':
                $medida = '%';
                break;
            case 'Dimero D':
                $medida = 'mg/L';
                break;
            case 'Factores de Coagulacion':
                $medida = '%';
                break;
            case 'Fibrinogeno':
                $medida = 'mg/dL';
                break;
            case 'Generacion de Tromboplastina':
                $medida = 'seg';
                break;
            case 'Plasminogeno':
                $medida = 'mg/dL';
                break;
            case 'Proteina C':
                $medida = 'm/L';
                break;
            case 'Proteina S':
                $medida = 'm/L';
                break;
            case 'Tiempo y Valor de Protrombina':
                $medida = 'seg';
                break;
            case 'Recuento de Plaquetas':
                $medida = 'xmm^3';
                break;
            case 'Retraccion del Coagulo en 24h.':
                $medida = 'min';
                break;
            case 'Tiempo de Tromb. Parc. Activ. TTPA':
                $medida = 'seg';
                break;
            case 'Tiempo Coagulacion':
                $medida = 'Minutos';
                break;
            case 'Tiempo Sangramiento Ivy':
                $medida = 'min';
                break;
                //Fin de el grupo de hematosis-coagulacion
                //Comienza el grupo de inmuno-hematologia
            case 'Acaros IgA':
                $medida = 'mg/dL';
                break;
            case 'Antiestreptolisinas':
                $medida = 'UI/ml';
                break;
            case 'Antigenos Febriles':
                $medida = 'mg/dL';
                break;
            case 'Factor Reumatoideo (LatexFR)':
                $medida = 'UI/ml';
                break;
            case 'Monotest':
                $medida = 'meg/L';
                break;
            case 'Toxoplasma IgG, IgM':
                $medida = 'UI/ml';
                break;
            case 'Proteina C Reactiva':
                $medida = 'mg/L';
                break;
                //Fin de el grupo de inmuno-hematologia
                //Comienza el grupo de quimica sanguinea
            case 'Acido Folico':
                $medida = 'ng/dl';
                break;
            case 'Albumina':
                $medida = 'gr/dL';
                break;
            case 'Bilirrubina Total':
                $medida = 'mg/dL';
                break;
            case 'Calcio':
                $medida = 'mg/dL';
                break;
            case 'Cloro':
                $medida = 'mmol/L';
                break;
            case 'Creatina':
                $medida = '%';
                break;
            case 'Depuracion Creatinina':
                $medida = 'ml/min';
                break;
            case 'Evaluacion Totallipido':
                $medida = 'mg/dL';
                break;
            case 'Fosfatasa Acida':
                $medida = 'U/L';
                break;
            case 'Fosfatasa Alcalina':
                $medida = 'U/L';
                break;
            case 'Fosforo':
                $medida = 'mg/dL';
                break;
            case 'Glucosa Post-Prandrial':
                $medida = 'mg/dL';
                break;
            case 'Glucosa Tolerancia':
                $medida = 'mg/dL';
                break;
            case 'Hierro Serico':
                $medida = 'µg/dL';
                break;
            case 'Insulina Pre Prandial':
                $medida = 'µU/mL';
                break;
            case 'Magnesio':
                $medida = 'mg/dL';
                break;
            case 'Potasio':
                $medida = 'mmol/L';
                break;
            case 'Proteínas Tot. y Dif.':
                $medida = 'gr/dL';
                break;
            case 'Sodio':
                $medida = 'mmol/L';
                break;
            case 'Bilirrubina Directa':
                $medida = 'mg/dL';
                break;
            case 'Bilirrubina Indirecta':
                $medida = 'mg/dL';
                break;
                //Fin de el grupo de quimica sanguinea
                //Comienza el grupo de hormonas
            case 'Estradiol':
                $medida = 'pg/ml';
                break;
            case 'Estrogenos Totales':
                $medida = 'pg/ml';
                break;
            case 'FSH':
                $medida = 'mUI/ml';
                break;
            case 'Hormona de Crecimiento':
                $medida = 'ng/ml';
                break;
            case 'H.Gonad Corionica-P..-hCGCuant.':
                $medida = 'mUI/ml';
                break;
            case 'Hormona Paratiroidea':
                $medida = 'pg/ml';
                break;
            case 'LH':
                $medida = 'mUI/ml';
                break;
            case 'TSH Ultrasensible':
                $medida = 'µIU/mL';
                break;
            case 'Progesterona':
                $medida = 'ng/ml';
                break;
            case 'Prolactina':
                $medida = 'ng/ml';
                break;
            case 'T3-Total':
                $medida = 'nmol/L';
                break;
            case 'T4-Total':
                $medida = 'nmol/L';
                break;
            case 'T3-Libre':
                $medida = 'pg/ml';
                break;
            case 'T4-Libre':
                $medida = 'pg/ml';
                break;
            case 'Testosterona':
                $medida = 'ng/dl';
                break;
                //Finaliza el grupo de hormonas
                //Comienza el grupo de enzimas
            case 'Creatina-Cinasa MB (CK-MB)':
                $medida = 'ng/mL';
                break;
            case 'Troponina I':
                $medida = 'ng/ml';
                break;
                //Finaliza el grupo de enzimas
                //Comienza el grupo de Marcadores Tumorales
            case 'Antígeno Carcinoembrionario (CEA)':
                $medida = 'ng/mL';
                break;
            case 'PSA Total':
                $medida = 'ng/dL';
                break;
            case 'CA 15-3':
                $medida = 'U/mL';
                break;
                //Finaliza el grupo de Marcadores Tumorales
                //Comienza el grupo de tolerancia glucosa
            case 'Ayuno':
                $medida = 'mg/dl';
                break;
            case '60 MIN':
                $medida = 'mg/dl';
                break;
            case '120 MIN':
                $medida = 'mg/dl';
                break;
            case '180 MIN':
                $medida = 'mg/dl';
                break;
                //Finaliza el grupo de tolerancia glucosa
                //Comienza el grupo de frotis de sangre periferica
            case 'Neutrofilos maduros o segmentados':
                $medida = '%';
                break;
            case 'Linfocitos':
                $medida = '%';
                break;
            case 'Monocitos':
                $medida = '%';
                break;
                //Finaliza el grupo de frotis de sangre periferica
                //Comienza el grupo de perfil cardiaco
            case 'LDH (LACTATO DESHIDROGENASA)':
                $medida = 'U/L';
                break;
                //Finaliza el grupo de perfil cardiaco 
                //Comienza el grupo de perfil de coagulacion
            case 'Tiempo de Coagulacion':
                $medida = 'Minutos';
                break;
                //Finaliza el grupo de perfil de coagulacion
                //Comienza el perfil reumatoideo
            case 'Proteínas':
                $medida = 'gr/dL';
                break;
            default:
                $medida = '';
                break;
        }
        return $medida;
    }

    public function ValoresDeReferencia($exam)
    {
        switch ($exam) {
            case 'Glucosa':
                $ValorReferencia = '75 - 115 mg/dl';
                break;
            case 'Acido Urico':
                $ValorReferencia = 'Hombres: 3.4 - 7.0 mg/dl / Mujeres: 2.4 - 5.7 mg/dl';
                break;
            case 'Colesterol Total':
                $ValorReferencia = '0 - 200 mg/dl';
                break;
            case 'Trigliceridos':
                $ValorReferencia = '0 - 150 mg/dl';
                break;
            case 'Nitrogeno Ureico':
                $ValorReferencia = '4.7 - 23.4 mg/dl';
                break;
            case 'Creatinina' : 
                $ValorReferencia = 'Hombres: 0.6 - 1.2 mg/dl / Mujeres: 0.5 - 1.0 mg/dl';
                break;
            case 'Transaminasa Oxalacetica-GOT/AST':
                $ValorReferencia = '0 - 40 U/L';
                break;
            case 'Transaminasa Piruvica-GPT /ALT':
                $ValorReferencia = '0 - 42 U/L';
                break;
            case 'Hemoglobina Glicosilada':
                $ValorReferencia = 'Normal: 3.8% - 5.8%, Diabetico Controlado: < 7%';
                break;
            case 'TSH':
                $ValorReferencia = '0.37 - 4.7 mUI/L';
                break;
            case 'CA 15-3':
                $ValorReferencia = 'De 0.0 hasta 37.7';
                break;
            case 'Antígeno carcinoembrionario (CEA)':
                $ValorReferencia = 'menor de 4.7 ng/mL';
                break;
            case 'CREATINA-CINASA MB (CK-MB)':
                $ValorReferencia = '˂ 5.00 ng/ml';
                break;
            case 'Ayuno':
                $ValorReferencia = '˂ 115 mg/dL';
                break;
            case '60 MIN':
                $ValorReferencia = '˂ 190 mg/dL';
                break;
            case '120 MIN':
                $ValorReferencia = '˂ 165 mg/dL';
                break;
            case '180 MIN':
                $ValorReferencia = '˂ 145 mg/dL';
                break;
            case 'Dimero D':
                $ValorReferencia = 'menor de 0.50 mg/L';
                break;
            case 'Sodio':
                $ValorReferencia = '135 - 150';
                break;
            case 'Potasio':
                $ValorReferencia = '3.5 – 5.0';
                break;
            case 'Calcio':
                $ValorReferencia = '8.6 – 10.3';
                break;
            case 'Fosforo':
                $ValorReferencia = '2.5 – 5.0';
                break;
            case 'Magnesio':
                $ValorReferencia = '1.6 – 2.5';
                break;
            case 'Cloro':
                $ValorReferencia = '94 – 110 ';
                break;
            case 'Hierro Serico':
                $ValorReferencia = '37 – 145';
                break;
            case 'Acido Folico':
                $ValorReferencia = '4.6 – 18.7 ';
                break;
            case 'LDH (LACTATO DESHIDROGENASA)':
                $ValorReferencia = 'Menor 280 U/L';
                break;
            case 'Procalcitonina (PCT)':
                $ValorReferencia = '˂ 0.10 ng/ml Negativo';
                break;
            case 'Prolactina':
                $ValorReferencia = 'Pre menopausia 2.1 – 47.6<br/> 
                                    Post menopausia 0.0 – 41.4<br/>
                                    Jóvenes 1.2 – 19.5<br/>
                                    Hombres 3.3 – 20.8<br/>';
                break;
            case 'Insulina Pre Prandial':
                $ValorReferencia = '˂ 28.0 µU/mL';
                break;
            case 'TSH Ultrasensible':
                $ValorReferencia = '0.27 - 4.2';
                break;
            case 'T3-TOTAL':
                $ValorReferencia = '1.30 – 3.10';
                break;
            case 'T4-TOTAL':
                $ValorReferencia = '59.0 – 154';
                break;
            case 'T3-LIBRE':
                $ValorReferencia = '2.0 – 4.9';
                break;
            case 'T4-LIBRE':
                $ValorReferencia = '0.75 – 1.54';
                break;
            case 'PSA Total':
                $ValorReferencia = '< 4.00 ng/dL';
                break;
            case 'Albumina':
                $ValorReferencia = '';
                break;
            case 'Proteínas':
                $ValorReferencia = 'gr/dL';
                break;
            case 'Bilirrubina Total':
                $ValorReferencia = '0 – 1 mg/dL';
                break;
            case 'Bilirrubina Directa':
                $ValorReferencia = '0.0 – 0.2  mg/dL';
                break;
            case 'Bilirrubina Indirecta':
                $ValorReferencia = '0.2 – 0.7  mg/dL';
                break;
            case 'Fosfatasa Alcalina':
                $ValorReferencia = '0 – 115';
                break;
            case 'Eritrosedimentacion':
                $ValorReferencia = 'Mujeres 0 – 20.0 mm/Hora<br/>
                                    Hombres 0 – 10.0 mm/Hora';
                break;
            case 'Tiempo de Coagulacion':
                $ValorReferencia = '8 A 12 MINUTOS';
                break;
            case 'Troponina I':
                $ValorReferencia = '0.31 – 0.64 ng/ml';
                break;
            default:
                $ValorReferencia = '-';
                break;
        }
        return $ValorReferencia;
    }
}
