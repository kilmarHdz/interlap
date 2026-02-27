function show_items_admin(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cirugias_exp/autoload_detalles.php";
        
        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('show_items_admin').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('show_items_admin').innerHTML = "";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

function show_items_enfmed(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/cirugias_exp/autoload_detalles2.php";
        
        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('show_items_admin').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('show_items_admin').innerHTML = "";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}