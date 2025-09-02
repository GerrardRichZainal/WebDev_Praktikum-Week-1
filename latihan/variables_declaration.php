<?php
declare(strict_types=1);

// Variables
$name = 'Mike';
$isActive = true;
$number = 25;
$amount = 99.95;
$fruits = ['orange', 'apple', 'banana'];

// Constants
define('MAX_USERS', 50);
const MAX_AGE = 100;

// Reference
$name_1 = 'Alice';
$name_2 = &$name_1;
$name_2 = 'Bob'; // $name_1 juga berubah

// Handle age input from form
$age = '';
if (isset($_POST['age'])) {
    $age = (int)$_POST['age'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Variables Declaration</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 70%; margin-bottom: 20px; }
        th, td { border:1px solid #333; padding:8px; text-align:left; }
        th { background:#cce5ff; }
        input[type="number"] { padding:6px; width:100px; }
        input[type="submit"] { padding:6px 12px; }
    </style>
</head>
<body>
    <h2>Variables Declaration Example</h2>

    <h3>Variables Table</h3>
    <table>
        <tr><th>Type</th><th>Name</th><th>Value</th></tr>
        <tr><td>string</td><td>$name</td><td><?=$name?></td></tr>
        <tr><td>boolean</td><td>$isActive</td><td><?= $isActive ? 'true' : 'false' ?></td></tr>
        <tr><td>integer</td><td>$number</td><td><?=$number?></td></tr>
        <tr><td>float</td><td>$amount</td><td><?=$amount?></td></tr>
        <tr><td>array</td><td>$fruits</td><td><?=implode(', ', $fruits)?></td></tr>
        <tr><td>reference</td><td>$name_1 & $name_2</td><td><?=$name_1?>, <?=$name_2?></td></tr>
        <tr><td>constant</td><td>MAX_USERS</td><td><?=MAX_USERS?></td></tr>
        <tr><td>constant</td><td>MAX_AGE</td><td><?=MAX_AGE?></td></tr>
    </table>

    <h3>Input Age</h3>
    <form method="post">
        <label for="age">Your age:</label>
        <input type="number" name="age" id="age" required>
        <input type="submit" value="Submit">
    </form>

    <?php if($age !== ''): ?>
        <p>Your age is <strong><?=$age?></strong> and its type is <strong><?=gettype($age)?></strong></p>
        <p>is_int: <?=is_int($age) ? 'true' : 'false'?></p>
        <p>is_float(12.5): <?=is_float(12.5) ? 'true' : 'false'?></p>
        <p>is_string($name): <?=is_string($name) ? 'true' : 'false'?></p>
    <?php endif; ?>

</body>
</html>
