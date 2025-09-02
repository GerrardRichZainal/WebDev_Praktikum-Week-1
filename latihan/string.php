<?php
// string.php
$name = 'Mike';
$email = "Mike@example.com";
$text = "   Hello World   ";
$text2 = "I have a cat";
$pos = strpos($name, 'k'); // posisi pertama 'k'

?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP String Examples</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            line-height: 1.6;
        }
        .section {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        .section h2 {
            margin-top: 0;
        }
        .code {
            background: #f4f4f4;
            padding: 5px 10px;
            border-radius: 4px;
            font-family: monospace;
        }
    </style>
</head>
<body>

<div class="section">
    <h2>1. String Declaration</h2>
    <p>Single quote: <span class="code">'<?php echo $name; ?>'</span></p>
    <p>Double quote: <span class="code">"<?php echo $name; ?>"</span></p>
</div>

<div class="section">
    <h2>2. Escape Characters & Interpolation</h2>
    <p class="code"><?php echo "Hello Mike\nHello David"; ?></p>
    <p class="code"><?php echo "Hello $name"; ?></p>
</div>

<div class="section">
    <h2>3. Concatenation</h2>
    <p class="code"><?php echo 'Hello ' . $name; ?></p>
</div>

<div class="section">
    <h2>4. String Length</h2>
    <p class="code"><?php echo strlen($name); ?></p>
</div>

<div class="section">
    <h2>5. Trim Spaces</h2>
    <p>Before: <span class="code">'<?php echo $text; ?>'</span></p>
    <p>After: <span class="code">'<?php echo trim($text); ?>'</span></p>
</div>

<div class="section">
    <h2>6. Lowercase / Uppercase</h2>
    <p>Lowercase email: <span class="code"><?php echo strtolower($email); ?></span></p>
    <p>Uppercase name: <span class="code"><?php echo strtoupper($name); ?></span></p>
</div>

<div class="section">
    <h2>7. Uppercase First Character</h2>
    <p class="code"><?php echo ucfirst($name); ?></p>
</div>

<div class="section">
    <h2>8. Replace Text</h2>
    <p class="code"><?php echo str_replace('a', 'b', $text2); ?></p>
</div>

<div class="section">
    <h2>9. String Contains (PHP 8)</h2>
    <p class="code"><?php var_dump(str_contains($name, 'ke')); ?></p>
</div>

<div class="section">
    <h2>10. Position of Character</h2>
    <p class="code"><?php echo $pos; ?></p>
</div>

<div class="section">
    <h2>11. Substring</h2>
    <p class="code"><?php echo substr($name, 0, $pos); ?></p>
</div>

</body>
</html>
