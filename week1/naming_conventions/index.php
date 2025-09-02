<?php
declare(strict_types=1);

// Include file Product.php
require 'product.php';

use App\Product; // pakai namespace dari Product.php

// Naming Conventions
// =============================
$firstName = "Mike";
$lastName = "Wazowski";

function updateProduct(int $id, string $newName): string {
    return "Product with ID {$id} updated to {$newName}";
}

class ProductItem {
    public const ACCESS_KEY = "123ABC";
    private string $name;

    public function __construct(string $productName) {
        $this->name = $productName;
    }

    public function getProductName(): string {
        return $this->name;
    }
}

$item = new ProductItem("Smartphone");
$product = new Product("Tablet");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Naming Conventions Demo</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 40px; 
            background: #f9f9f9; 
            color: #333;
        }
        h2 {
            text-align: center;
            color: #444;
            margin-bottom: 25px;
        }
        table { 
            border-collapse: collapse; 
            width: 80%; 
            margin: auto;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 12px 15px; 
            text-align: left;
        }
        th { 
            background: #4CAF50; 
            color: white; 
            text-transform: uppercase;
            font-size: 14px;
        }
        tr:nth-child(even) { background: #f2f2f2; }
        tr:hover { background: #eafaf1; }
        td { font-size: 14px; }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <h2><?= "✨ Naming Conventions Demo ✨" ?></h2>

    <table>
        <tr><th>Type</th><th>Name</th><th>Value / Output</th></tr>
        <tr><td>Variable</td><td>$firstName</td><td><?= $firstName ?></td></tr>
        <tr><td>Variable</td><td>$lastName</td><td><?= $lastName ?></td></tr>
        <tr><td>Function</td><td>updateProduct()</td><td><?= updateProduct(101, "New Laptop") ?></td></tr>
        <tr><td>Class</td><td>ProductItem</td><td><?= $item->getProductName() ?></td></tr>
        <tr><td>Constant</td><td>ACCESS_KEY</td><td><?= ProductItem::ACCESS_KEY ?></td></tr>
        <tr><td>Imported Class</td><td>Product</td><td><?= $product->getName() ?></td></tr>
    </table>

</body>
</html>
