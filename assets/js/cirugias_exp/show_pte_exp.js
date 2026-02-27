// function show_pte_exp(id) {
//     var XMLHttpRequestObject = false;
//     if (window.XMLHttpRequest) {
//         XMLHttpRequestObject = new XMLHttpRequest();
//     } else if (window.ActiveXObject) {
//         XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
//     }
//     if (XMLHttpRequestObject) {
//         var url = "controllers/cirugias_exp/show_pte_exp.php";

//         var passData = "id=" + id + "&t=" + new Date().getTime();
//         XMLHttpRequestObject.open("POST", url);
//         XMLHttpRequestObject.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
//         XMLHttpRequestObject.onreadystatechange = function () {
//             if (XMLHttpRequestObject.readyState == 4) {
//                 if (XMLHttpRequestObject.status == 200) {
//                     document.getElementById('nompac').innerHTML = id;
//                     document.getElementById('infopaciente').innerHTML = XMLHttpRequestObject.responseText;
//                     document.getElementById('nompac').style.display = 'block';
//                     document.getElementById('infopaciente').style.display = 'block';
//                     document.getElementById('inputString_pte_exp').value = "";


//                     delete XMLHttpRequestObject;
//                     XMLHttpRequestObject = null;
//                 }
//             } else {
//                 document.getElementById('infopaciente').innerHTML = "<img src='loading.gif'>";
//             }
//         }
//         XMLHttpRequestObject.send(passData);
//     }
// }
function show_pte_exp(id, clearInput = true) {
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }

    if (XMLHttpRequestObject) {
        //var url = "../../interlap/sistema/controllers/cirugias_exp/show_pte_exp.php";
        var url = "controllers/cirugias_exp/show_pte_exp.php";
        var passData = "id=" + id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function () {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200) {
                    document.getElementById('nompac').innerHTML = id;
                    document.getElementById('infopaciente').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('nompac').style.display = 'block';
                    document.getElementById('infopaciente').style.display = 'block';

                    if (clearInput) {
                        document.getElementById('inputString_pte_exp').value = "";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            } else {
                document.getElementById('infopaciente').innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}