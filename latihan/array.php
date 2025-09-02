<?php
declare(strict_types=1);

// ==================== Arrays Table ====================

echo "<!DOCTYPE html><html><head><title>PHP Arrays</title>";
echo "<style>
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
      </style></head><body>";

echo "<h2 style='text-align:center'>PHP Arrays Output</h2>";
echo "<table>";
echo "<tr><th>Array Operation</th><th>Result</th></tr>";

// 1. Array declaration with different types
$example = ['Mike', 50.2, true, ['10', '20']];
$result = "Second element: {$example[1]}<br>Nested element: {$example[3][1]}";
echo "<tr><td>Array with mixed types</td><td>$result</td></tr>";

// 2. Simple array declaration & add element
$names = ['Mike', 'Peter', 'Shawn', 'John'];
$names[] = 'Micheal';
$result = implode(', ', $names);
echo "<tr><td>Simple array + add element</td><td>$result</td></tr>";

// 3. Merge arrays
$array1 = ['a', 'b'];
$array2 = ['c', 'd'];
$array3 = array_merge($array1, $array2);
$result = implode(', ', $array3);
echo "<tr><td>Merge arrays (array_merge)</td><td>$result</td></tr>";

// Merge with spread operator
$array3 = [...$array1, ...$array2];
$result = implode(', ', $array3);
echo "<tr><td>Merge arrays (spread operator)</td><td>$result</td></tr>";

// 4. Array concat with spread operator
$names2 = ['Mike', 'Peter', 'Paul'];
$people = ['John', ...$names2];
$result = implode(', ', $people);
echo "<tr><td>Array concat with spread</td><td>$result</td></tr>";

// Remove array entry
unset($names2[1]); // remove 'Peter'
$result = implode(', ', $names2);
echo "<tr><td>Remove array entry</td><td>$result</td></tr>";

// 5. Array to string
$result = implode(', ', $names);
echo "<tr><td>Array to string</td><td>$result</td></tr>";

// 6. String to array
$text = "Mike,Shawn,John";
$textArray = explode(',', $text);
$result = implode(', ', $textArray);
echo "<tr><td>String to array</td><td>$result</td></tr>";

// 7. Loop through array
$loopResult = [];
foreach ($names as $name) {
    $loopResult[] = "Hello $name";
}
$result = implode('<br>', $loopResult);
echo "<tr><td>Loop through array</td><td>$result</td></tr>";

// 8. Count array
$result = count($names);
echo "<tr><td>Number of items</td><td>$result</td></tr>";

// 9. Associative array
$person = ['age' => 45, 'genre' => 'men'];
$person['name'] = 'Mike';
$result = '';
foreach ($person as $k => $v) { $result .= "$k: $v<br>"; }
echo "<tr><td>Associative array</td><td>$result</td></tr>";

// 10. Check key exists
$result = array_key_exists('age', $person) ? 'true' : 'false';
echo "<tr><td>Check if key exists</td><td>$result</td></tr>";

// 11. Array keys
$result = implode(', ', array_keys($person));
echo "<tr><td>Array keys</td><td>$result</td></tr>";

// 12. Array values
$result = implode(', ', array_values($person));
echo "<tr><td>Array values</td><td>$result</td></tr>";

// 13. Array filter
$peopleStatus = [
    ['name'=>'Mike','active'=>true],
    ['name'=>'John','active'=>false],
    ['name'=>'Peter','active'=>true],
];
$filtered = array_filter($peopleStatus, fn($p)=>$p['active']);
$filteredNames = implode(', ', array_map(fn($p)=>$p['name'],$filtered));
echo "<tr><td>Array filter (active people)</td><td>$filteredNames</td></tr>";

// 14. Array map
$onlyNames = array_map(fn($p)=>$p['name'],$peopleStatus);
$result = implode(', ', $onlyNames);
echo "<tr><td>Array map (get names)</td><td>$result</td></tr>";

// 15. Search associative array
$items = [
    ['id'=>'100','name'=>'product 1'],
    ['id'=>'200','name'=>'product 2'],
    ['id'=>'300','name'=>'product 3'],
    ['id'=>'400','name'=>'product 4']
];
$found_key = array_search('product 3', array_column($items,'name'));
echo "<tr><td>Search array ('product 3')</td><td>$found_key</td></tr>";

echo "</table></body></html>";
