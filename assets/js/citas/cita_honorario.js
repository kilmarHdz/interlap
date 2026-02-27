function d1(selectTag){
    if(selectTag.value == 'Si'){
        document.getElementById('paciente1').style.visibility = "visible";
        document.getElementById('aseguradora2').style.visibility = "visible";
        document.getElementById('porcentaje1').style.visibility = "visible";
        document.getElementById('porcentaje2').style.visibility = "visible";
        document.getElementById('por1').style.visibility = "visible";
        document.getElementById('por2').style.visibility = "visible";
        document.getElementById('nom_ase').style.visibility = "visible";
        document.getElementById('nombre_aseguradora').style.visibility = "visible";
    }else{
        document.getElementById('paciente1').style.visibility = "hidden";
        document.getElementById('aseguradora2').style.visibility = "hidden";
        document.getElementById('porcentaje1').style.visibility = "hidden";
        document.getElementById('porcentaje2').style.visibility = "hidden";
        document.getElementById('por1').style.visibility = "hidden";
        document.getElementById('por2').style.visibility = "hidden";
        document.getElementById('nom_ase').style.visibility = "hidden";
        document.getElementById('nombre_aseguradora').style.visibility = "hidden";
    }
}