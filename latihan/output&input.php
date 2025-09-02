<?php
declare(strict_types=1);

// Example data
$names = ['Stella', 'Gerrard', 'Vallerio'];
$products = [
    ['name' => 'Laptop', 'price' => 1500],
    ['name' => 'Phone', 'price' => 800]
];

// Handle form submission
$userInput = '';
$output = '';
if (isset($_POST['name'])) {
    $userInput = htmlspecialchars($_POST['name']);

    if (is_numeric($userInput)) {
        $index = (int)$userInput;
        if (isset($names[$index])) {
            $output = "Hello " . $names[$index] . "!";
        } else {
            $output = "Invalid number! Enter 0-" . (count($names)-1);
        }
    } else {
        $output = "Hello " . $userInput . "!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Output & Input Example</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 60%; margin-bottom: 20px; }
        th, td { border:1px solid #333; padding:8px 12px; text-align:left; }
        th { background:#cce5ff; }
        input[type="text"] { padding:6px; width:200px; }
        input[type="submit"] { padding:6px 12px; }
    </style>
</head>
<body>
    <h2>PHP Output & Input Example</h2>

    <h3>Simple Output</h3>
    <p><?='Hello World'?></p>

    <h3>Names Array</h3>
    <table>
        <tr><th>Index</th><th>Name</th></tr>
        <?php foreach($names as $i=>$n): ?>
        <tr><td><?=$i?></td><td><?=$n?></td></tr>
        <?php endforeach; ?>
    </table>

    <h3>Products Array</h3>
    <table>
        <tr><th>No</th><th>Product Name</th><th>Price</th></tr>
        <?php foreach($products as $i=>$p): ?>
        <tr><td><?=$i+1?></td><td><?=$p['name']?></td><td>$<?=$p['price']?></td></tr>
        <?php endforeach; ?>
    </table>

    <h3>Input Your Name or Number</h3>
    <form method="post">
        <label for="name">Enter a name or number (0-<?=count($names)-1?>):</label>
        <input type="text" name="name" id="name" required>
        <input type="submit" value="Submit">
    </form>

    <?php if($output): ?>
        <p><strong><?=$output?></strong></p>
    <?php endif; ?>

</body>
</html>
