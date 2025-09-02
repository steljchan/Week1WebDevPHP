<?php
declare(strict_types=1);

// Variabel dasar
$name = 'Stella';
$text = "Hello World!\nHello Friends!";
$email = "sj000001@ciputra.ac.id";

// Cari posisi huruf 'k'
$pos = strpos($name, 'k');

// Contoh String Operations
$outputs = [
    "Single Quote" => 'Stella',
    "Double Quote" => "Stella J. Chandra",
    "Escape Characters" => "Hello Stella\nHello Friends!",
    "Interpolation" => "Hello $name",
    "Concatenation" => 'Hello ' . $name,
    "String Length" => strlen($name),
    "Trimmed Text" => trim($text),
    "Lowercase Email" => strtolower($email),
    "Uppercase Name" => strtoupper($name),
    "Ucfirst" => ucfirst($name),
    "Replace 'a' by 'b'" => str_replace('a', 'b', $text),
    "Contains 'ke'?" => str_contains($name, 'ke') ? "true" : "false",
    "Position of 'k'" => $pos !== false ? $pos : "not found",
    "Substring (0 to pos of 'k')" => $pos !== false ? substr($name, 0, $pos) : "not available"
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>String Functions</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #ffe6f0, #fff0f5);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            text-align: center;
            background: #ffffff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            width: 80%;
            max-width: 900px;
        }
        h2 {
            color: #d63384;
            margin-bottom: 20px;
            font-size: 26px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 14px;
            text-align: left;
        }
        th {
            background: #ff69b4;
            color: white;
            font-size: 16px;
        }
        tr:nth-child(even) { background: #fff0f5; }
        tr:nth-child(odd) { background: #ffe4ec; }
        td code {
            background: #fff;
            padding: 2px 6px;
            border-radius: 6px;
            color: #c71585;
            font-weight: bold;
        }
        td pre {
            margin: 0;
            font-family: Consolas, monospace;
            font-size: 14px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🌸 String Functions 🌸</h2>
        <table>
            <tr>
                <th>Function</th>
                <th>Result</th>
            </tr>
            <?php foreach ($outputs as $func => $result): ?>
                <tr>
                    <td><code><?= $func ?></code></td>
                    <td><pre><?= htmlspecialchars((string)$result) ?></pre></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
