<?php
declare(strict_types=1);

// --- OUTPUT EXAMPLES ---
$message = "Hello World";

// Debug variables
$names = ["Stella", "Valle", "Gerrard"];
$products = ["Laptop" => 1500, "Phone" => 800];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Input & Output Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 20px;
            padding: 20px;
        }
        h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
        }
        table {
            width: 60%;
            border-collapse: collapse;
            margin: 15px 0;
            background: #fff;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #3498db;
            color: white;
        }
        pre {
            background: #eef2f7;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
        }
        form {
            background: #fff;
            padding: 15px;
            width: 60%;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        input {
            padding: 6px;
            width: 95%;
            margin-top: 4px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background: #2980b9;
        }
        .result {
            margin-top: 20px;
            background: #dff9fb;
            border: 1px solid #7ed6df;
            padding: 15px;
            width: 60%;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <h2>Output Examples</h2>
    <table>
        <tr>
            <th>Type</th>
            <th>Output</th>
        </tr>
        <tr>
            <td><b>Echo</b></td>
            <td><?php echo $message; ?></td>
        </tr>
        <tr>
            <td><b>Debug $names (var_dump)</b></td>
            <td><pre><?php var_dump($names); ?></pre></td>
        </tr>
        <tr>
            <td><b>Debug $products (print_r)</b></td>
            <td><pre><?php print_r($products); ?></pre></td>
        </tr>
    </table>

    <h2>Input Example</h2>
    <form method="post">
        <label>
            What is your name:
            <input type="text" name="name" required>
        </label>
        <label>
            How old are you:
            <input type="number" name="age" required>
        </label>
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name = htmlspecialchars($_POST["name"]);
        $age = htmlspecialchars($_POST["age"]);

        echo "<div class='result'>";
        echo "<h3>Result:</h3>";
        echo "Nice to meet you, <b>$name</b>!<br>";
        echo "You are <b>$age</b> years old.";
        echo "<br>Next year, you will be <b>" . ($age + 1) . "</b> years old.";
        echo "</div>";
    }
    ?>
</body>
</html>
