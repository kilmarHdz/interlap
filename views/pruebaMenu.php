<!DOCTYPE html>
<html>
<head>
    <style>
        .dropdown {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 120px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            list-style-type: none; /* Oculta los marcadores de lista */
            padding: 0; /* Elimina el espacio interno */
            margin: 0; /* Elimina el espacio externo */
        }

        .dropdown.active .dropdown-content {
            display: block;
        }
    </style>
    <script>
        function toggleDropdown() {
            var dropdown = document.querySelector('.dropdown');
            dropdown.classList.toggle('active');
        }
    </script>
</head>
<body>
    <h3>Selecciona una opción:</h3>
    <div class="dropdown" onclick="toggleDropdown()">
        <span>Menú <i class="fas fa-chevron-down"></i></span>
        <ul class="dropdown-content">
            <li>Elemento 1</li>
            <li>Elemento 2</li>
            <li>Elemento 3</li>
        </ul>
    </div>
</body>
</html>
