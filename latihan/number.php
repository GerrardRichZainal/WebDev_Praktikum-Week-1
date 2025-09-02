<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Numbers Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 60%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {background-color: #f2f2f2;}
    </style>
</head>
<body>
    <h2>PHP Numbers Example</h2>
    <table>
        <tr>
            <th>Operation</th>
            <th>Result</th>
        </tr>
        <?php
        // Shortcut addition assignment
        $value = 10;
        $value++; 
        echo "<tr><td>Increment 10++</td><td>$value</td></tr>";

        $value = 10;
        $value += 1; 
        echo "<tr><td>Addition assignment 10 += 1</td><td>$value</td></tr>";

        // Shortcut subtraction assignment
        $value = 10;
        $value--; 
        echo "<tr><td>Decrement 10--</td><td>$value</td></tr>";

        $value = 10;
        $value -= 1; 
        echo "<tr><td>Subtraction assignment 10 -= 1</td><td>$value</td></tr>";

        // Check if numeric
        $check = is_numeric('59.99') ? 'true' : 'false';
        echo "<tr><td>is_numeric('59.99')</td><td>$check</td></tr>";

        // Round numbers
        $rounded1 = round(0.80);
        echo "<tr><td>Round 0.80</td><td>$rounded1</td></tr>";

        $rounded2 = round(1.49356, 2);
        echo "<tr><td>Round 1.49356 to 2 decimals</td><td>$rounded2</td></tr>";

        // Random number
        $randNum = rand(10, 100);
        echo "<tr><td>Random number between 10 and 100</td><td>$randNum</td></tr>";
        ?>
    </table>
</body>
</html>
