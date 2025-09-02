<?php
declare(strict_types=1);

// ==================== Conditional Examples ====================

// Variabel contoh
$condition = 10;
$condition2 = 5;
$isActive = true;
$name = null;
$a = 5;
$b = '5';
$isValid = true;
$color = 'red';
$names = ['Mike', 'Paul', 'John'];
$falseValues = [false, 0, 0.0, null, '0', '', []];
$colors = ['red' => '#ff0000'];
$user = null;

// ==================== HTML Table ====================
echo "<!DOCTYPE html><html><head><title>PHP Conditionals</title>";
echo "<style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
      </style></head><body>";

echo "<h2 style='text-align:center'>PHP Conditionals Output</h2>";
echo "<table>";
echo "<tr><th>Conditional</th><th>Result</th></tr>";

// 1. If / Elseif / Else
if ($condition == 10) {
    $result = "Condition is 10";
} elseif ($condition == 5) {
    $result = "Condition is 5";
} else {
    $result = "Condition is something else";
}
echo "<tr><td>If / Elseif / Else</td><td>$result</td></tr>";

// 2. AND
$result = ($condition === 10 && $condition2 === 5) ? "10 AND 5" : "Other";
echo "<tr><td>AND (&&)</td><td>$result</td></tr>";

// 3. OR
$result = ($condition === 10 || $condition2 === 5) ? "10 OR 5" : "Other";
echo "<tr><td>OR (||)</td><td>$result</td></tr>";

// 4. One line if
$result = $isActive ? "Active" : "Inactive";
echo "<tr><td>One line if</td><td>$result</td></tr>";

// 5. Null check
$result = is_null($name) ? "Name is null" : $name;
echo "<tr><td>Null check</td><td>$result</td></tr>";

// 6. Comparison operators
$comparison = [
    "\$a == \$b" => ($a == $b) ? "true" : "false",
    "\$a === \$b" => ($a === $b) ? "true" : "false",
    "\$a != \$b" => ($a != $b) ? "true" : "false",
    "\$a > 3" => ($a > 3) ? "true" : "false",
    "\$a < 10" => ($a < 10) ? "true" : "false",
];
foreach ($comparison as $cond => $res) {
    echo "<tr><td>$cond</td><td>$res</td></tr>";
}

// 7. Ternary operator
$result = $isValid ? "User valid" : "User not valid";
echo "<tr><td>Ternary operator</td><td>$result</td></tr>";

// 8. Null Coalesce
$result = $name ?? "Mike";
echo "<tr><td>Null Coalesce</td><td>$result</td></tr>";

// 9. Null Safe + Null Coalesce
$result = $user?->profile?->activate() ?? "Not applicable";
echo "<tr><td>Null Safe + Null Coalesce</td><td>$result</td></tr>";

// 10. Spaceship operator
usort($names, function($a,$b){ return $a <=> $b; });
$result = implode(", ", $names);
echo "<tr><td>Spaceship operator</td><td>$result</td></tr>";

// 11. False values detection
$falseCount = 0;
foreach($falseValues as $v){ if(!$v) $falseCount++; }
echo "<tr><td>False values count</td><td>$falseCount</td></tr>";

// 12. Switch
switch($color){
    case 'red': $result = "The color is red"; break;
    case 'yellow': $result = "The color is yellow"; break;
    case 'blue': $result = "The color is blue"; break;
    default: $result = "The color is unknown";
}
echo "<tr><td>Switch statement</td><td>$result</td></tr>";

// 13. Match expression (PHP 8)
$type = match($color){
    'red' => 'danger',
    'yellow','orange' => 'warning',
    'green' => 'success',
    default => 'Unknown'
};
echo "<tr><td>Match expression</td><td>$type</td></tr>";

// 14. Check if variable declared
$result = isset($colors['red']) ? "true" : "false";
echo "<tr><td>Variable isset</td><td>$result</td></tr>";

echo "</table></body></html>";
