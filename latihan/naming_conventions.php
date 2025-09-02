<?php
declare(strict_types=1);

// Variables using camelCase
$firstName = 'Mike';
$middleName = 'Lebnia';
$lastName = 'Situmorang';

// Function using camelCase
function updateProduct() {
    return "Hello World";
}

// Class using StudlyCaps
class ProductItem {
    public $name = "Laptop";
}

// Constant using all upper case with underscore
const ACCESS_KEY = '123ABC';
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Naming Conventions Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid black;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #cce5ff;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">PHP Naming Conventions Table</h2>
    <table>
        <tr>
            <th>Type</th>
            <th>Name</th>
            <th>Output</th>
        </tr>
        <tr>
            <td>Variable</td>
            <td>$firstName</td>
            <td><?= $firstName ?></td>
        </tr>
        <tr>
            <td>Variable</td>
            <td>$middleName</td>
            <td><?= $middleName ?></td>
        </tr>
        <tr>
            <td>Variable</td>
            <td>$lastName</td>
            <td><?= $lastName ?></td>
        </tr>
        <tr>
            <td>Function</td>
            <td>updateProduct()</td>
            <td><?= updateProduct() ?></td>
        </tr>
        <tr>
            <td>Class</td>
            <td>ProductItem</td>
            <td>
                <?php 
                $product = new ProductItem();
                echo $product->name; 
                ?>
            </td>
        </tr>
        <tr>
            <td>Constant</td>
            <td>ACCESS_KEY</td>
            <td><?= ACCESS_KEY ?></td>
        </tr>
    </table>
</body>
</html>
