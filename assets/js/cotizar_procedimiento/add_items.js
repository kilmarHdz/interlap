function add_items_admins1(codigo, tipo) {
  var XMLHttpRequestObject = false;
  if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
  } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
  }
  if (XMLHttpRequestObject) {
    var url =
      "../../interlap/sistema/controllers/cotizar_procedimiento/add_items_admins1.php";
    var cantidad = document.getElementById("cantidad_items1").value;

    var passData =
      "codigo=" +
      codigo +
      "&tipo=" +
      tipo +
      "&cantidad=" +
      cantidad +
      "&t=" +
      new Date().getTime();
    XMLHttpRequestObject.open("POST", url);
    XMLHttpRequestObject.setRequestHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );
    XMLHttpRequestObject.onreadystatechange = function () {
      if (XMLHttpRequestObject.readyState == 4) {
        if (XMLHttpRequestObject.status == 200) {
          //eval(XMLHttpRequestObject.responseText);
          autoload_items();
          document.getElementById("inputString_items_admins1").value = "";
          document.getElementById("cantidad_items1").value = "1";
          $("#suggestions_items_admins1").hide();
          $("#inputString_items_admins1").val("");
          delete XMLHttpRequestObject;
          XMLHttpRequestObject = null;
        }
      } else {
      }
    };
    XMLHttpRequestObject.send(passData);
  }
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------

function add_items_admins2(codigo, tipo) {
  var XMLHttpRequestObject = false;
  if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
  } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
  }
  if (XMLHttpRequestObject) {
    var url =
      "../../interlap/sistema/controllers/cotizar_procedimiento/add_items_admins2.php";
    var cantidadd = document.getElementById("cantidad_items2").value;

    var passData =
      "codigo=" +
      codigo +
      "&tipo=" +
      tipo +
      "&cantidadd=" +
      cantidadd +
      "&t=" +
      new Date().getTime();
    XMLHttpRequestObject.open("POST", url);
    XMLHttpRequestObject.setRequestHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );
    XMLHttpRequestObject.onreadystatechange = function () {
      if (XMLHttpRequestObject.readyState == 4) {
        if (XMLHttpRequestObject.status == 200) {
          //eval(XMLHttpRequestObject.responseText);
          autoload_items();
          document.getElementById("inputStringg_items_admins2").value = "";
          document.getElementById("cantidad_items2").value = "1";
          $("#suggestionss_items_admins2").hide();
          $("#inputStringg_items_admins2").val("");
          delete XMLHttpRequestObject;
          XMLHttpRequestObject = null;
        }
      } else {
      }
    };
    XMLHttpRequestObject.send(passData);
  }
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------

function add_items_admins_enf(codigo, tipo) {
  var XMLHttpRequestObject = false;
  if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
  } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
  }
  if (XMLHttpRequestObject) {
    var url =
      "../../interlap/sistema/controllers/cotizar_procedimiento/add_items_admins_enf.php";
    var cantidad = document.getElementById("cantidad_items1").value;
    var rol = document.getElementById("user_rol").value;

    var passData =
      "codigo=" +
      codigo +
      "&tipo=" +
      tipo +
      "&cantidad=" +
      cantidad +
      "&t=" +
      new Date().getTime();
    XMLHttpRequestObject.open("POST", url);
    XMLHttpRequestObject.setRequestHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );
    XMLHttpRequestObject.onreadystatechange = function () {
      if (XMLHttpRequestObject.readyState == 4) {
        if (XMLHttpRequestObject.status == 200) {
          //eval(XMLHttpRequestObject.responseText);
          autoload_items2(rol);
          document.getElementById("inputString_items_admins_enf").value = "";
          document.getElementById("cantidad_items1").value = "1";

          delete XMLHttpRequestObject;
          XMLHttpRequestObject = null;
        }
      } else {
      }
    };
    XMLHttpRequestObject.send(passData);
  }
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------

function add_items_admins_enf2(codigo, tipo) {
  var XMLHttpRequestObject = false;
  if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
  } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
  }
  if (XMLHttpRequestObject) {
    var url =
      "../../interlap/sistema/controllers/cotizar_procedimiento/add_items_admins_enf2.php";
    var cantidadd = document.getElementById("cantidad_items2").value;
    var rol = document.getElementById("user_rol").value;

    var passData =
      "codigo=" +
      codigo +
      "&tipo=" +
      tipo +
      "&cantidadd=" +
      cantidadd +
      "&t=" +
      new Date().getTime();
    XMLHttpRequestObject.open("POST", url);
    XMLHttpRequestObject.setRequestHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );
    XMLHttpRequestObject.onreadystatechange = function () {
      if (XMLHttpRequestObject.readyState == 4) {
        if (XMLHttpRequestObject.status == 200) {
          //eval(XMLHttpRequestObject.responseText);
          autoload_items2(rol);
          document.getElementById("inputStringg_items_admins_enf2").value = "";
          document.getElementById("cantidad_items2").value = "1";

          delete XMLHttpRequestObject;
          XMLHttpRequestObject = null;
        }
      } else {
      }
    };
    XMLHttpRequestObject.send(passData);
  }
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------

function add_items_meds(codigo, tipo) {
  var XMLHttpRequestObject = false;
  if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
  } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
  }
  if (XMLHttpRequestObject) {
    var url =
      "../../interlap/sistema/controllers/cotizar_procedimiento/add_items_meds.php";
    var cantidad = document.getElementById("cantidad_items1").value;

    var passData =
      "codigo=" +
      codigo +
      "&tipo=" +
      tipo +
      "&cantidad=" +
      cantidad +
      "&t=" +
      new Date().getTime();
    XMLHttpRequestObject.open("POST", url);
    XMLHttpRequestObject.setRequestHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );
    XMLHttpRequestObject.onreadystatechange = function () {
      if (XMLHttpRequestObject.readyState == 4) {
        if (XMLHttpRequestObject.status == 200) {
          //eval(XMLHttpRequestObject.responseText);
          autoload_items3();
          document.getElementById("inputString_items_meds").value = "";
          document.getElementById("cantidad_items1").value = "1";

          delete XMLHttpRequestObject;
          XMLHttpRequestObject = null;
        }
      } else {
      }
    };
    XMLHttpRequestObject.send(passData);
  }
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------

function add_items_meds2(codigo, tipo) {
  var XMLHttpRequestObject = false;
  if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
  } else if (window.ActiveXObject) {
    XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
  }
  if (XMLHttpRequestObject) {
    var url =
      "../../interlap/sistema/controllers/cotizar_procedimiento/add_items_meds2.php";
    var cantidadd = document.getElementById("cantidad_items2").value;

    var passData =
      "codigo=" +
      codigo +
      "&tipo=" +
      tipo +
      "&cantidadd=" +
      cantidadd +
      "&t=" +
      new Date().getTime();
    XMLHttpRequestObject.open("POST", url);
    XMLHttpRequestObject.setRequestHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );
    XMLHttpRequestObject.onreadystatechange = function () {
      if (XMLHttpRequestObject.readyState == 4) {
        if (XMLHttpRequestObject.status == 200) {
          //eval(XMLHttpRequestObject.responseText);
          autoload_items3();
          document.getElementById("inputStringg_items_meds2").value = "";
          document.getElementById("cantidad_items2").value = "1";

          delete XMLHttpRequestObject;
          XMLHttpRequestObject = null;
        }
      } else {
      }
    };
    XMLHttpRequestObject.send(passData);
  }
}

//-----------------------------------------------------------------------------------------------------------------------------------------------------------
