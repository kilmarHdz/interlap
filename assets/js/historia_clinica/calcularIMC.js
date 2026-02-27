function cal0() {
    var pesoAct = document.getElementById("pesoahorita").value;

    var valorEstatura = document.getElementById("estatura").value;

    var divAdicional = document.getElementById("diagAdicional");

    var divCategoria = document.getElementById("categoriaIMC");
    if (divCategoria) {
        divCategoria.style.display = "none";
    }

    if(pesoAct < 0) {
        pesoAct = pesoAct * (-1);
    }

    if(isNaN(pesoAct)) {
        document.getElementById("calculoimc").value = "error";
    } else {
        valorEstatura = valorEstatura/100;

        estatcuad = valorEstatura * valorEstatura;

        pesoAct = pesoAct/(2.2);

        imc = pesoAct/estatcuad;

        imc = Math.round(imc*10)/10;

        document.getElementById("calculoimc").value = imc;

        if(imc < 18.5){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Bajo Peso";
            divAdicional.style.display = "block";
        }
        
        if(imc >= 18.5 && imc <= 24.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Normal";
            divAdicional.style.display = "none";
        }
        
        if(imc >= 25 && imc <= 29.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Sobrepeso";
            divAdicional.style.display = "block";
        }
        
        if(imc >= 30 && imc <= 34.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Obesidad grado I";
            divAdicional.style.display = "block";
        }
        
        if(imc >= 35 && imc <= 39.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Obesidad grado II";
            divAdicional.style.display = "block";
        }
        
        if(imc >= 40 && imc <= 49.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Obesidad grado III";
            divAdicional.style.display = "block";
        }
        
        if(imc >= 50 && imc <= 59.9){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Súper-Obesidad";
            divAdicional.style.display = "block";
        }
        
        if(imc >= 60){
            document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Súper-Súper-Obesidad";
            divAdicional.style.display = "block";
        }
    }
}

function verpeso(){

    var valorpeso = document.getElementById('pesoahorita').value;
    
    if(valorpeso != ""){
        if(isNaN(valorpeso)) {
            alert("Ingrese solamente numeros en PESO");
            return false;
        } else {
            return true;
        }
    }
    
}