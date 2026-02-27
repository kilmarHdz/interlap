function putprov()
{
var XMLHttpRequestObject = false;
if (window.XMLHttpRequest) {
XMLHttpRequestObject = new XMLHttpRequest();
} else if (window.ActiveXObject) {
XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
}
if(XMLHttpRequestObject) {
var url = "putp.php";

var medico = document.getElementById("medico").value;
var hoja = document.getElementById("hoja").value;

var passData = "medico="+ medico + "&hoja=" + hoja + "&t=" + new Date().getTime();
XMLHttpRequestObject.open("POST", url);
XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
XMLHttpRequestObject.onreadystatechange = function()
{
if (XMLHttpRequestObject.readyState == 4) {
if (XMLHttpRequestObject.status == 200){

$('select[name=medico]').val(0);
$('.selectpicker').selectpicker('refresh')


eval(XMLHttpRequestObject.responseText);


delete XMLHttpRequestObject;
XMLHttpRequestObject = null;
}
}else{

document.getElementById('infodiv').innerHTML = "<img src='loading.gif'>";

}
}
XMLHttpRequestObject.send(passData);


}
}