function dobuscarmodporexp(form){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest){
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject){
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject){
        var url = "index.php?acc=SearchExp";
        var numexp = form.numexp.value;

        var passData = "numexp="+ numexp + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4){
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('numexpdiv').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('numexpboton').disabled = false;
                    document.getElementById('numexpboton').value = "Buscar";

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('numexpboton').disabled = true;
                document.getElementById('numexpboton').value = "Buscando...";
                document.getElementById('numexpdiv').innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}