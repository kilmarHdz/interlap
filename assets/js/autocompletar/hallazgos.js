function cambio(divid,buttshow){
    var valor = document.getElementById(buttshow).value;
    
    if(valor == "Ver"){
        document.getElementById(divid).style.display = 'inline';
        document.getElementById(buttshow).value = "Ocultar";
        document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bver\b/,'ocultar');
    }else{
        document.getElementById(divid).style.display = 'none';
        document.getElementById(buttshow).value = "Ver";
        document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bocultar\b/,'ver');
    }
}

function cambio2(divid2,buttshow2){
    var valor = document.getElementById(buttshow2).value;
    
    if(valor == "Ver"){
        document.getElementById(divid2).style.display = 'inline';
        document.getElementById(buttshow2).value = "Ocultar";
        document.getElementById(buttshow2).className = document.getElementById(buttshow2).className.replace(/\bver\b/,'ocultar');
    }else{
        document.getElementById(divid2).style.display = 'none';
        document.getElementById(buttshow2).value = "Ver";
        document.getElementById(buttshow2).className = document.getElementById(buttshow2).className.replace(/\bocultar\b/,'ver');
    }
}

function cambio3(divid3,buttshow3){
    var valor = document.getElementById(buttshow3).value;
    
    if(valor == "Ver"){
        document.getElementById(divid3).style.display = 'inline';
        document.getElementById(buttshow3).value = "Ocultar";
        document.getElementById(buttshow3).className = document.getElementById(buttshow3).className.replace(/\bver\b/,'ocultar');
    }else{
        document.getElementById(divid3).style.display = 'none';
        document.getElementById(buttshow3).value = "Ver";
        document.getElementById(buttshow3).className = document.getElementById(buttshow3).className.replace(/\bocultar\b/,'ver');
    }
}