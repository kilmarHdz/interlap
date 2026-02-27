function dotipotecnico(){
     let cat = document.getElementById("cat").value;

    if(cat == "Enfermería"){
        document.getElementById("divtipo").style.display = 'inline';
    }else {
        document.getElementById("divtipo").style.display = 'none';
    }
}