function doagregar(form)
{

document.getElementById('addboton').disabled = true;

var XMLHttpRequestObject = false;
if (window.XMLHttpRequest) {
XMLHttpRequestObject = new XMLHttpRequest();
} else if (window.ActiveXObject) {
XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
}
if(XMLHttpRequestObject) {
var url = "addmed2.php";
var nombre = form.nombre.value;
var direccion = form.direccion.value;
var telefono1 = form.telefono1.value;
var cat = form.cat.value;
var email = form.email.value;
var jvpm = form.jvpm.value;

var hoja = form.hoja.value;

var passData = "nombre="+ nombre + "&direccion=" + direccion + "&telefono1=" + telefono1 + "&cat=" + cat + "&email=" + email + "&jvpm=" + jvpm + "&hoja=" + hoja + "&t=" + new Date().getTime();
XMLHttpRequestObject.open("POST", url);
XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
XMLHttpRequestObject.onreadystatechange = function()
{
if (XMLHttpRequestObject.readyState == 4) {
if (XMLHttpRequestObject.status == 200){

document.getElementById('directoriodiv').innerHTML = XMLHttpRequestObject.responseText;
document.getElementById('addboton').disabled = false;
document.getElementById('addboton').value = "AGREGAR NUEVO MEDICO";

eval(XMLHttpRequestObject.responseText);
delete XMLHttpRequestObject;
XMLHttpRequestObject = null;
}
}else{
document.getElementById('addboton').disabled = true;
document.getElementById('addboton').value = "Agregando...";
document.getElementById('directoriodiv').innerHTML = "<img src='loading.gif'>";

}
}
XMLHttpRequestObject.send(passData);


}
}






