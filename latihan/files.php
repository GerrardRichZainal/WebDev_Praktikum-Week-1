<?php
declare(strict_types=1);

// ==================== File Handling Table ====================

echo "<!DOCTYPE html><html><head><title>PHP File Handling</title>";
echo "<style>
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
      </style></head><body>";

echo "<h2 style='text-align:center'>PHP File Handling Output</h2>";
echo "<table>";
echo "<tr><th>Operation</th><th>Result</th></tr>";

// 1. Get current directory
$current_dir = __DIR__;
echo "<tr><td>Current directory (__DIR__)</td><td>$current_dir</td></tr>";

// 2. Check if file exists
$file_to_check = __DIR__ . '/posts/first.txt';
$file_exists = file_exists($file_to_check) ? 'File exists' : 'File does not exist';
echo "<tr><td>Check if file exists</td><td>$file_exists</td></tr>";

// 3. Read file content into one variable
$file_example = __DIR__ . '/test.txt';
// For demonstration, create the file if it doesn't exist
if (!file_exists($file_example)) {
    file_put_contents($file_example, "Line 1\nLine 2\nLine 3");
}
$post = file_get_contents($file_example);
echo "<tr><td>Read file content (file_get_contents)</td><td>" . nl2br($post) . "</td></tr>";

// 4. Read file line by line
$file_handle = fopen($file_example, 'r');
$lines = '';
while (!feof($file_handle)) {
    $line = fgets($file_handle);
    $lines .= $line ? htmlspecialchars($line) . "<br>" : '';
}
fclose($file_handle);
echo "<tr><td>Read file line by line (fgets)</td><td>$lines</td></tr>";

// 5. File write CSV
$csv_file = __DIR__ . '/export.csv';
$array = [
    ['name' => 'Mike', 'age' => 45],
    ['name' => 'Anna', 'age' => 30]
];
$file_csv = fopen($csv_file, 'w');
// Write header
fputcsv($file_csv, array_keys($array[0]));
// Write data
foreach ($array as $row) {
    fputcsv($file_csv, $row);
}
fclose($file_csv);
echo "<tr><td>Write CSV file (export.csv)</td><td>CSV file created with header and rows</td></tr>";

echo "</table></body></html>";
