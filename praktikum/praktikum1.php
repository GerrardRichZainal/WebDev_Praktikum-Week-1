<!DOCTYPE html>
<html>
<head>
    <title>Tugas Praktikum 1</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>

<h3>=== Tugas Praktikum 1 ===</h3>

<?php

function printArray($label, $array) {
    echo "$label = [" . implode(", ", $array) . "]<br>";
}

function mergeSortedArray(array &$nums1, int $m, array $nums2, int $n): void {
    $i = $m - 1;
    $j = $n - 1;
    $k = $m + $n - 1;

    while ($i >= 0 && $j >= 0) {
        if ($nums1[$i] > $nums2[$j]) {
            $nums1[$k--] = $nums1[$i--];
        } else {
            $nums1[$k--] = $nums2[$j--];
        }
    }

    while ($j >= 0) {
        $nums1[$k--] = $nums2[$j--];
    }
}

// Example 1
$nums1 = [1, 2, 3, 0, 0, 0];
$m = 3;
$nums2 = [2, 5, 6];
$n = 3;

echo "<strong>Example 1:</strong><br>";
printArray("nums1", $nums1);
printArray("nums2", $nums2);
echo "m = $m<br>";
echo "n = $n<br>";

mergeSortedArray($nums1, $m, $nums2, $n);
echo "Output: [" . implode(", ", $nums1) . "]<br><br>";

// Example 2
$nums1 = [1];
$m = 1;
$nums2 = [];
$n = 0;

echo "<strong>Example 2:</strong><br>";
printArray("nums1", $nums1);
printArray("nums2", $nums2);
echo "m = $m<br>";
echo "n = $n<br>";

mergeSortedArray($nums1, $m, $nums2, $n);
echo "Output: [" . implode(", ", $nums1) . "]<br><br>";

// Example 3
$nums1 = [0];
$m = 0;
$nums2 = [1];
$n = 1;

echo "<strong>Example 3:</strong><br>";
printArray("nums1", $nums1);
printArray("nums2", $nums2);
echo "m = $m<br>";
echo "n = $n<br>";

mergeSortedArray($nums1, $m, $nums2, $n);
echo "Output: [" . implode(", ", $nums1) . "]<br>";

?>

</body>
</html>
