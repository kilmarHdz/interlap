function delprodticket(contador)
{
var XMLHttpRequestObject = false;
if (window.XMLHttpRequest) {
XMLHttpRequestObject = new XMLHttpRequest();
} else if (window.ActiveXObject) {
XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
}
if(XMLHttpRequestObject) {
var url = "delprodscarrito.php";

var esteitem = "itemid"+contador;

var itemid = document.getElementById(esteitem).value;

var hoja = document.getElementById('hoja').value;

var passData = "itemid="+ itemid + "&t=" + new Date().getTime();
XMLHttpRequestObject.open("POST", url);
XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
XMLHttpRequestObject.onreadystatechange = function()
{
if (XMLHttpRequestObject.readyState == 4) {
if (XMLHttpRequestObject.status == 200){


showticketactual(hoja);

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