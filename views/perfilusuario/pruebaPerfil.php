<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<!DOCTYPE html>

<html>

<head>

    <style>

        .table {

            display: flex;

            flex-direction: column;

            border: 1px solid black;

            border-collapse: collapse;

            width: 300px;

        }

        

        .row {

            display: flex;

            border: 1px solid black;

        }

        

        .cell {

            flex: 1;

            padding: 5px;

            border: 1px solid black;

        }

    </style>

</head>

<body>

    <div class="table">

        <div class="row">

            <div class="cell">Celda 1</div>

            <div class="cell">Celda 2</div>

            <div class="cell">Celda 3</div>

        </div>

        <div class="row">

            <div class="cell">Celda 4</div>

            <div class="cell">Celda 5</div>

            <div class="cell">Celda 6</div>

        </div>

        <div class="row">

            <div class="cell">Celda 7</div>

            <div class="cell">Celda 8</div>

            <div class="cell">Celda 9</div>

        </div>

    </div>

</body>

</html>

