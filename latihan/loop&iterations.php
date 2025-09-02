<?php
declare(strict_types=1);

// ==================== Loops and Iterations Table ====================

echo "<!DOCTYPE html><html><head><title>PHP Loops & Iterations</title>";
echo "<style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
      </style></head><body>";

echo "<h2 style='text-align:center'>PHP Loops & Iterations Output</h2>";
echo "<table>";
echo "<tr><th>Loop Type</th><th>Iteration Result</th></tr>";

// 1. For loop
$forResults = [];
for ($i = 0; $i < 20; $i++) {
    $forResults[] = "i value = $i";
}
echo "<tr><td>For Loop</td><td>" . implode("<br>", $forResults) . "</td></tr>";

// 2. While loop
$number = 1;
$whileResults = [];
while ($number < 10) {
    $whileResults[] = "value: $number";
    $number++;
}
echo "<tr><td>While Loop</td><td>" . implode("<br>", $whileResults) . "</td></tr>";

// 3. Do While loop
$number = 1;
$doResults = [];
do {
    $doResults[] = "value: $number";
    $number++;
} while ($number < 10);
echo "<tr><td>Do While Loop</td><td>" . implode("<br>", $doResults) . "</td></tr>";

// 4. Foreach with break / continue
$values = ['one', 'two', 'three'];
$foreachResults = [];
foreach ($values as $value) {
    if ($value === 'two') {
        $foreachResults[] = "Breaking at value: $value";
        break;
    } elseif ($value === 'three') {
        $foreachResults[] = "Skipping value: $value";
        continue;
    } else {
        $foreachResults[] = "Value: $value";
    }
}
echo "<tr><td>Foreach with Break / Continue</td><td>" . implode("<br>", $foreachResults) . "</td></tr>";

echo "</table></body></html>";
