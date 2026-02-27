function deshabilitar(){



var inputs = document.getElementsByTagName("input");

for (var i = 0; i < inputs.length; i++) {

    if (inputs[i].type === 'button') {

        inputs[i].disabled = true;

    }

}



}



function showticketactual(id)

{

var XMLHttpRequestObject = false;

if (window.XMLHttpRequest) {

XMLHttpRequestObject = new XMLHttpRequest();

} else if (window.ActiveXObject) {

XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

}

if(XMLHttpRequestObject) {

var url = "autoload.php";





var passData = "id=" + id + "&t=" + new Date().getTime();

XMLHttpRequestObject.open("POST", url);

XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

XMLHttpRequestObject.onreadystatechange = function()

{

if (XMLHttpRequestObject.readyState == 4) {

if (XMLHttpRequestObject.status == 200){

document.getElementById('ticketactualdiv').innerHTML = XMLHttpRequestObject.responseText;







delete XMLHttpRequestObject;

XMLHttpRequestObject = null;



}

}else{

document.getElementById('ticketactualdiv').innerHTML = "<img src='loading.gif'>";



}

}

XMLHttpRequestObject.send(passData);



}

}









function dorol(contador)

{

var XMLHttpRequestObject = false;

if (window.XMLHttpRequest) {

XMLHttpRequestObject = new XMLHttpRequest();

} else if (window.ActiveXObject) {

XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

}

if(XMLHttpRequestObject) {

var url = "dorol.php";



var esterol = "rol"+contador;

var esteroldiv = "roldiv"+contador;

var esteid = "itemid"+contador;



var rol = document.getElementById(esterol).value;

var id = document.getElementById(esteid).value;

var hoja = document.getElementById('hoja').value;





var passData = "rol=" + rol + "&id=" + id + "&t=" + new Date().getTime();

XMLHttpRequestObject.open("POST", url);

XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

XMLHttpRequestObject.onreadystatechange = function()

{

if (XMLHttpRequestObject.readyState == 4) {

if (XMLHttpRequestObject.status == 200){

document.getElementById(esteroldiv).innerHTML = XMLHttpRequestObject.responseText;



document.getElementById(esteroldiv).innerHTML = "<img src='okk.png'>";



delete XMLHttpRequestObject;

XMLHttpRequestObject = null;



}

}else{

document.getElementById(esteroldiv).innerHTML = "<img src='cargando.gif'>";



}

}

XMLHttpRequestObject.send(passData);



}

}







