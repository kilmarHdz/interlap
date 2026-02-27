//--------------------------------------------------------------------------------------

function verseguro(){
    if (document.getElementById("elseguro").value == ""){
        document.getElementById("segurodiv").style.display = 'none';
        document.getElementById("segurodiv2").style.display = 'inline';
    }
    
    if (document.getElementById("elseguro").value == "si"){
        document.getElementById("segurodiv").style.display = 'inline';
        document.getElementById("segurodiv2").style.display = 'none';
    }
    
    if (document.getElementById("elseguro").value == "no"){
        document.getElementById("segurodiv").style.display = 'none';
        document.getElementById("segurodiv2").style.display = 'inline';
    }
}

//--------------------------------------------------------------------------------------

function cambiar(){

if (document.getElementById("sistemanum").value == ""){
document.getElementById("seleccionediv").style.display = 'inline';
document.getElementById("0div").style.display = 'none';
document.getElementById("1div").style.display = 'none';
document.getElementById("2div").style.display = 'none';
limpiar();
}

if (document.getElementById("sistemanum").value == "sistnum0"){
document.getElementById("seleccionediv").style.display = 'none';
document.getElementById("0div").style.display = 'inline';
document.getElementById("1div").style.display = 'none';
document.getElementById("2div").style.display = 'none';
limpiar();
}

if (document.getElementById("sistemanum").value == "sistnum1"){
document.getElementById("seleccionediv").style.display = 'none';
document.getElementById("0div").style.display = 'none';
document.getElementById("1div").style.display = 'inline';
document.getElementById("2div").style.display = 'none';
limpiar();
}

if (document.getElementById("sistemanum").value == "sistnum2"){
document.getElementById("seleccionediv").style.display = 'none';
document.getElementById("0div").style.display = 'none';
document.getElementById("1div").style.display = 'none';
document.getElementById("2div").style.display = 'inline';
limpiar();
}

}

//--------------------------------------------------------------------------------------

function limpiar(){
document.getElementById("estaturapies").value = '';
document.getElementById("estaturapulgadas").value = '';
document.getElementById("estaturacm").value = '';
document.getElementById("estaturacm0").value = '';
document.getElementById("pesoactualkg").value = '';
document.getElementById("pesoactuallbs").value = '';
document.getElementById("pesoactuallbs0").value = '';
document.getElementById("res0").innerHTML = "";
document.getElementById("res2").innerHTML = "";
document.getElementById("res1").innerHTML = "";
}

//--------------------------------------------------------------------------------------

function cal0(){

var estat = document.getElementById("estaturacm0").value;
var pesoact = document.getElementById("pesoactuallbs0").value;

if(estat < 0){
estat = estat * (-1);
}

if(pesoact < 0){
pesoact = pesoact * (-1);
}

if(estat != "" && pesoact != ""){


if(estat == 0){
document.getElementById("res0").innerHTML = "La Estatura no puede ser Cero";
}else{

if(isNaN(estat) || isNaN(pesoact)){
document.getElementById("res0").innerHTML = "Ingrese solamente números";
}else{


if(estat < 30 || estat > 210){ 
document.getElementById("res0").innerHTML = "La Estatura no puede ser Menor a 30 cms. ni mayor a 210 cms.";
}else{


if(pesoact < 100 || pesoact > 1000){ 
document.getElementById("res0").innerHTML = "El Peso no puede ser Menor a 100 lbs. ni mayor a 1000 lbs.";
}else{


estatm = estat/100;

estatcuad = estatm * estatm;

pesoact = pesoact/(2.2);
//pesoact = Math.round(pesoact*10)/10;

imc = pesoact/estatcuad;

imc = Math.round(imc*10)/10;


document.getElementById("res0").innerHTML = "<b>IMC</b>: "+imc +" <span id='cat0'></span>";

// -----------------------------------------------

if(imc >= 18.5 && imc <= 24.9){
document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Normal";
}

if(imc >= 25 && imc <= 29.9){
document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Sobrepeso";
}

if(imc >= 30 && imc <= 34.9){
document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Obesidad";
}

if(imc >= 35 && imc <= 39.9){
document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Obesidad Severa";
}

if(imc >= 40 && imc <= 49.9){
document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Obesidad Mórbida";
}

if(imc >= 50 && imc <= 59.9){
document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Súper-Obesidad";
}

if(imc >= 60){
document.getElementById("cat0").innerHTML = " <b>CATEGORIA</b>: Súper-Súper-Obesidad";
}


// -----------------------------------------------

}

}

}

}



}else{

document.getElementById("res0").innerHTML = "Debe llenar ambos cuadros";

}

}


//--------------------------------------------------------------------------------------

function cal2(){

var estat = document.getElementById("estaturacm").value;
var pesoact = document.getElementById("pesoactualkg").value;

if(estat < 0){
estat = estat * (-1);
}

if(pesoact < 0){
pesoact = pesoact * (-1);
}

if(estat != "" && pesoact != ""){


if(estat == 0){
document.getElementById("res2").innerHTML = "La Estatura no puede ser Cero";
}else{

if(isNaN(estat) || isNaN(pesoact)){
document.getElementById("res2").innerHTML = "Ingrese solamente números";
}else{

if(estat < 30 || estat > 210){ 
document.getElementById("res2").innerHTML = "La Estatura no puede ser Menor a 30 cms. ni mayor a 210 cms.";
}else{


if(pesoact < 5 || pesoact > 450){ 
document.getElementById("res2").innerHTML = "El Peso no puede ser Menor a 5 Kg. ni mayor a 450 Kg.";
}else{


estatm = estat/100;

estatcuad = estatm * estatm;

imc = pesoact/estatcuad;

imc = Math.round(imc*10)/10;


document.getElementById("res2").innerHTML = "<b>IMC</b>: "+imc +" <span id='cat2'></span>";

// -----------------------------------------------

if(imc >= 18.5 && imc <= 24.9){
document.getElementById("cat2").innerHTML = " <b>CATEGORIA</b>: Normal";
}

if(imc >= 25 && imc <= 29.9){
document.getElementById("cat2").innerHTML = " <b>CATEGORIA</b>: Sobrepeso";
}

if(imc >= 30 && imc <= 34.9){
document.getElementById("cat2").innerHTML = " <b>CATEGORIA</b>: Obesidad";
}

if(imc >= 35 && imc <= 39.9){
document.getElementById("cat2").innerHTML = " <b>CATEGORIA</b>: Obesidad Severa";
}

if(imc >= 40 && imc <= 49.9){
document.getElementById("cat2").innerHTML = " <b>CATEGORIA</b>: Obesidad Mórbida";
}

if(imc >= 50 && imc <= 59.9){
document.getElementById("cat2").innerHTML = " <b>CATEGORIA</b>: Súper-Obesidad";
}

if(imc >= 60){
document.getElementById("cat2").innerHTML = " <b>CATEGORIA</b>: Súper-Súper-Obesidad";
}

}

}

}

}


}else{

document.getElementById("res2").innerHTML = "Debe llenar ambos cuadros";

}

}


//--------------------------------------------------------------------------------------

function cal1(){

var estatpies = document.getElementById("estaturapies").value;
var estatpulgadas = document.getElementById("estaturapulgadas").value;
var pesoactlbs = document.getElementById("pesoactuallbs").value;

if(estatpies < 0){
estatpies = estatpies * (-1);
}

if(estatpulgadas < 0){
estatpulgadas = estatpulgadas * (-1);
}

if(pesoactlbs < 0){
pesoactlbs = pesoactlbs * (-1);
}

if(estatpies != "" && estatpulgadas != "" && pesoactlbs != ""){


if(isNaN(estatpies) || isNaN(estatpulgadas) || isNaN(pesoactlbs)){
document.getElementById("res1").innerHTML = "Ingrese solamente números";
}else{

cuantaspulgadas = estatpies*12;

estatpulgadas = estatpulgadas * 1;

alturatotal = cuantaspulgadas + estatpulgadas;

estaturacuad = alturatotal * alturatotal;

imc = pesoactlbs/estaturacuad*703;

imc = Math.round(imc*10)/10;


document.getElementById("res1").innerHTML = "IMC: "+imc +" <span id='cat1'></span>";


// -----------------------------------------------

if(imc >= 18.5 && imc <= 24.9){
document.getElementById("cat1").innerHTML = " <b>CATEGORIA</b>: Normal";
}

if(imc >= 25 && imc <= 29.9){
document.getElementById("cat1").innerHTML = " <b>CATEGORIA</b>: Sobrepeso";
}

if(imc >= 30 && imc <= 34.9){
document.getElementById("cat1").innerHTML = " <b>CATEGORIA</b>: Obesidad";
}

if(imc >= 35 && imc <= 39.9){
document.getElementById("cat1").innerHTML = " <b>CATEGORIA</b>: Obesidad Severa";
}

if(imc >= 40 && imc <= 49.9){
document.getElementById("cat1").innerHTML = " <b>CATEGORIA</b>: Obesidad Mórbida";
}

if(imc >= 50 && imc <= 59.9){
document.getElementById("cat1").innerHTML = " <b>CATEGORIA</b>: Súper-Obesidad";
}

if(imc >= 60){
document.getElementById("cat1").innerHTML = " <b>CATEGORIA</b>: Súper-Súper-Obesidad";
}


}




}else{

document.getElementById("res1").innerHTML = "Debe llenar los 3 cuadros";

}

}








