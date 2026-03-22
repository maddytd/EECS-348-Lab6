<!DOCTYPE html>
<html>
<head>
    <title>Practice 4 - Multiplication Table</title>
    <style>
        table {
            border-collapse: collapse;
            margin-top: 20px;
        }
        td, th {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
            width: 50px;
        }
        th {
            background-color: #003366;
            color: white;
        }
        td {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>
    <h1>Multiplication Table</h1>

    <form method="GET">
        <label>Enter a number: </label>
        <input type="text" name="num">
        <button type="submit">Generate</button>
    </form>

    <?php
    if (isset($_GET['num']) && is_numeric($_GET['num'])) {
        $n = (int)$_GET['num'];
        
        echo "<table>";
        
        // Header row
        echo "<tr><th>x</th>";
        for ($i = 1; $i <= $n; $i++) {
            echo "<th>$i</th>";
        }
        echo "</tr>";
        
        // Table rows
        for ($i = 1; $i <= $n; $i++) {
            echo "<tr><th>$i</th>";
            for ($j = 1; $j <= $n; $j++) {
                echo "<td>" . ($i * $j) . "</td>";
            }
            echo "</tr>";
        }
        
        echo "</table>";
    }
    ?>

</body>
</html>
