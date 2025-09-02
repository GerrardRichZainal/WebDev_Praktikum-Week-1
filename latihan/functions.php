<?php
declare(strict_types=1);

// = Functions Table =

echo "<!DOCTYPE html><html><head><title>PHP Functions</title>";
echo "<style>
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
      </style></head><body>";

echo "<h2 style='text-align:center'>PHP Functions Output</h2>";
echo "<table>";
echo "<tr><th>Function Type</th><th>Output</th></tr>";

// 1. Basic function with default parameter
function nameFunc(string $firstName, string $lastName = 'defaultvalue'): string {
    return "$firstName $lastName";
}
$result = nameFunc('Mike', 'Taylor') . "<br>" . nameFunc('Anna');
echo "<tr><td>Basic function with default param</td><td>$result</td></tr>";

// 2. Named parameters (PHP 8)
$result = nameFunc(firstName: 'Mike', lastName: 'Taylor') . "<br>" .
          nameFunc(lastName: 'Taylor', firstName: 'Mike');
echo "<tr><td>Named parameters</td><td>$result</td></tr>";

// 3. Function with variable parameters
function nameVarParams(...$params): string {
    return $params[0] . " " . $params[1];
}
$result = nameVarParams('John', 'Doe');
echo "<tr><td>Variadic function</td><td>$result</td></tr>";

// 4. Closure function
$welcome = function() {
    return "Welcome page view";
};
echo "<tr><td>Closure function</td><td>{$welcome()}</td></tr>";

// 5. Arrow function
$arrowFunc = fn() => "Welcome page view (arrow function)";
echo "<tr><td>Arrow function</td><td>{$arrowFunc()}</td></tr>";

// 6. Typed parameters and return type
function display(string $first, string $last): string {
    return "$first $last";
}
echo "<tr><td>Typed parameters & return</td><td>" . display('Mike','Taylor') . "</td></tr>";

// 7. Typed parameter nullable
function displayNullable(?string $name): string {
    return $name ?? "No name provided";
}
echo "<tr><td>Nullable parameter</td><td>" . displayNullable(null) . "</td></tr>";

// 8. Union type (string|int)
function displayUnion(string|int $data): string {
    return "Data: $data";
}
$result = displayUnion(123) . "<br>" . displayUnion("Hello");
echo "<tr><td>Union type (string|int)</td><td>$result</td></tr>";

// 9. Intersection type example
// Cannot demonstrate easily without proper Iterator & Countable object
echo "<tr><td>Intersection type (Iterator & Countable)</td><td>See PHP code example</td></tr>";

// 10. Function returning mixed
function logInfo(string $info): mixed {
    if (rand(0,1)) return $info;
    return null;
}
$result = var_export(logInfo("Test info"), true);
echo "<tr><td>Function returning mixed</td><td>$result</td></tr>";

// 11. Function with void return
function logMessage(string $info): void {
    echo "Log: $info";
}
ob_start(); // capture output
logMessage("This is a log message");
$logOutput = ob_get_clean();
echo "<tr><td>Void function</td><td>$logOutput</td></tr>";

echo "</table></body></html>";
