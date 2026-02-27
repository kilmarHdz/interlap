function d1_peso_altura(){
    if (document.getElementById("sistemanum").value == "sistnum0"){
        document.getElementById("estatura1").style.display = 'inline';
        document.getElementById("estatura2").style.display = 'none';
        document.getElementById("estatura3").style.display = 'none';
        document.getElementById("cm1").style.display = 'inline';
        document.getElementById("pies").style.display = 'none';
        document.getElementById("pulgadas").style.display = 'none';
        document.getElementById("peso2").style.display = 'none';
        document.getElementById("kg1").style.display = 'none';
        document.getElementById("peso1").style.display = 'inline';
        document.getElementById("lbs1").style.display = 'inline';
    }else if (document.getElementById("sistemanum").value == "sistnum1"){
        document.getElementById("estatura1").style.display = 'none';
        document.getElementById("estatura2").style.display = 'inline';
        document.getElementById("estatura3").style.display = 'inline';
        document.getElementById("cm1").style.display = 'none';
        document.getElementById("pies").style.display = 'inline';
        document.getElementById("pulgadas").style.display = 'inline';
        document.getElementById("peso1").style.display = 'inline';
        document.getElementById("lbs1").style.display = 'inline';
        document.getElementById("peso2").style.display = 'none';
        document.getElementById("kg1").style.display = 'none';
    }else if (document.getElementById("sistemanum").value == "sistnum2"){
        document.getElementById("peso2").style.display = 'inline';
        document.getElementById("peso1").style.display = 'none';
        document.getElementById("kg1").style.display = 'inline';
        document.getElementById("lbs1").style.display = 'none';
        document.getElementById("estatura2").style.display = 'none';
        document.getElementById("estatura3").style.display = 'none';
        document.getElementById("pies").style.display = 'none';
        document.getElementById("pulgadas").style.display = 'none';
        document.getElementById("estatura1").style.display = 'inline';
        document.getElementById("cm1").style.display = 'inline';
    }
}

function limpiar_peso_altura(){
    document.getElementById('estatura1').value = "";
    document.getElementById('estatura2').value = "";
    document.getElementById('estatura3').value = "";
    document.getElementById('peso1').value = "";
    document.getElementById('peso2').value = "";
}

function borrar_peso_altura(id,proced,pid){
    var agree = confirm("¿Seguro desea borrar el registro de Peso y Estatura?");
    if (agree){
        window.location="index.php?acc=delete_peso_altura&id="+id+"&proced="+proced+"&pid="+pid;
    }else{
        return false ;
    }
}