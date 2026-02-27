function filterTable(term, table) {
  dehighlight(table);
  var terms = term.value.toLowerCase().split(" ");
  var visibleRows = 0;
  var totalRows = table.rows.length - 1; // Descontar la fila de encabezados

  for (var r = 1; r < table.rows.length; r++) {
    var display = "";
    for (var i = 0; i < terms.length; i++) {
      if (
        table.rows[r].innerHTML
          .replace(/<[^>]+>/g, "")
          .toLowerCase()
          .indexOf(terms[i]) < 0
      ) {
        display = "none";
      } else {
        if (terms[i].length) highlight(terms[i], table.rows[r]);
      }
    }
    table.rows[r].style.display = display;
    if (display !== "none") visibleRows++;
  }

  // Mostrar mensaje de "no hay resultados" si es necesario
  var tableContainer = table.closest(".table-container");
  var noResultsMsg = tableContainer.querySelector(".no-results");
  if (noResultsMsg) {
    if (visibleRows === 0 && term.value.length > 0) {
      noResultsMsg.style.display = "block";
    } else {
      noResultsMsg.style.display = "none";
    }
  }

  // Actualizar contador de resultados si existe
  var counter = tableContainer.querySelector(".results-counter");
  if (counter && term.value.length > 0) {
    counter.textContent = `Mostrando ${visibleRows} de ${totalRows} resultados`;
    counter.style.display = "block";
  } else if (counter) {
    counter.style.display = "none";
  }
}

function dehighlight(container) {
  for (var i = 0; i < container.childNodes.length; i++) {
    var node = container.childNodes[i];
    if (
      node.attributes &&
      node.attributes["class"] &&
      node.attributes["class"].value == "highlighted"
    ) {
      node.parentNode.parentNode.replaceChild(
        document.createTextNode(
          node.parentNode.innerHTML.replace(/<[^>]+>/g, "")
        ),
        node.parentNode
      );
      // Stop here and process next parent
      return;
    } else if (node.nodeType != 3) {
      // Keep going onto other elements
      dehighlight(node);
    }
  }
}

function highlight(term, container) {
  for (var i = 0; i < container.childNodes.length; i++) {
    var node = container.childNodes[i];
    if (node.nodeType == 3) {
      // Text node
      var data = node.data;
      var data_low = data.toLowerCase();
      if (data_low.indexOf(term) >= 0) {
        //term found!
        var new_node = document.createElement("span");
        node.parentNode.replaceChild(new_node, node);
        var result;
        while ((result = data_low.indexOf(term)) != -1) {
          new_node.appendChild(document.createTextNode(data.substr(0, result)));
          new_node.appendChild(
            create_node(
              document.createTextNode(data.substr(result, term.length))
            )
          );
          data = data.substr(result + term.length);
          data_low = data_low.substr(result + term.length);
        }
        new_node.appendChild(document.createTextNode(data));
      }
    } else {
      // Keep going onto other elements
      highlight(term, node);
    }
  }
}

function create_node(child) {
  var node = document.createElement("span");
  node.setAttribute("class", "highlighted");
  node.attributes["class"].value = "highlighted";
  node.appendChild(child);
  return node;
}

// Aplicar filtro a todas las tablas crud
document.addEventListener("DOMContentLoaded", function () {
  tables = document.getElementsByTagName("table");
  for (var t = 0; t < tables.length; t++) {
    element = tables[t];
    if (element.classList.contains("crud")) {
      // Obtener el padre actual de la tabla
      var parentElement = element.parentNode;

      // Crear un contenedor principal
      var tableContainer = document.createElement("div");
      tableContainer.className = "table-container";

      // Crear contenedor para el buscador y la información
      var filterContainer = document.createElement("div");
      filterContainer.className = "filter-container";

      // Crear formulario con etiqueta
      var form = document.createElement("form");
      form.className = "filter";
      form.onsubmit = function (e) {
        e.preventDefault();
      };

      // Crear campo de búsqueda
      var input = document.createElement("input");
      input.type = "text";
      input.placeholder = "Buscar en la tabla...";

      // Guardar referencia a la tabla para el evento keyup
      input.setAttribute("data-table-id", "table-" + t);
      element.id = "table-" + t;

      input.onkeyup = function () {
        var tableId = this.getAttribute("data-table-id");
        var targetTable = document.getElementById(tableId);
        filterTable(this, targetTable);
      };

      // Añadir contador de resultados
      var counter = document.createElement("div");
      counter.className = "results-counter";
      counter.style.display = "none";

      // Añadir mensaje de no hay resultados
      var noResults = document.createElement("div");
      noResults.className = "no-results";
      noResults.textContent = "No se encontraron resultados para tu búsqueda";

      // Crear wrapper para la tabla con overflow-x
      var tableWrapper = document.createElement("div");
      tableWrapper.className = "table-wrapper";

      // Restructurar el DOM
      form.appendChild(input);
      filterContainer.appendChild(form);
      filterContainer.appendChild(counter);

      // Reemplazar la tabla original con nuestra estructura
      parentElement.replaceChild(tableContainer, element);

      // Añadir todos los elementos al nuevo contenedor
      tableContainer.appendChild(filterContainer);
      tableContainer.appendChild(noResults);
      tableContainer.appendChild(tableWrapper);
      tableWrapper.appendChild(element);
    }
  }
});
