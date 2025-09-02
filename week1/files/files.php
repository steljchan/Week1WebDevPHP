<?php


// Get the current dir
$current_dir = __DIR__;

// Check if file exist
$filePath = __DIR__ . "/posts/first.txt";
$existCheck = file_exists($filePath) ? "File ditemukan ✅" : "File tidak ditemukan ❌";

// Pastikan folder dan file ada untuk contoh
if (!is_dir(__DIR__ . "/posts")) {
    mkdir(__DIR__ . "/posts");
}
file_put_contents($filePath, "Hello, this is the first.txt file!");

// Read file content into one variable
$post = file_get_contents($filePath);

// File read (test.txt)
$testFile = __DIR__ . "/test.txt";
file_put_contents($testFile, "Line 1: Hello World\nLine 2: PHP Files Example\nLine 3: Done");

// Buka file dan baca baris per baris
$file = fopen($testFile, "r");
$lines = [];
while(!feof($file)) {
    $line = fgets($file);
    if ($line) {
        $lines[] = trim($line);
    }
}
fclose($file);

// File write (csv)
$csvFile = __DIR__ . "/export.csv";
$array = [
    ['name' => 'Mike', 'age' => 45],
    ['name' => 'Anna', 'age' => 30],
    ['name' => 'John', 'age' => 28]
];

$file = fopen($csvFile, 'w');
// Write key name as csv header
fputcsv($file, array_keys($array[0]));
// Write lines (format as csv)
foreach ($array as $row) {
    fputcsv($file, $row);
}
fclose($file);

// Baca isi csv kembali
$csvContent = file($csvFile, FILE_IGNORE_NEW_LINES);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Files</title>
    <style>
        body {
            background: #fdf8f8;
            font-family: 'Segoe UI', sans-serif;
        }
        h2 {
            text-align:center;
            color:#d17b88;
            margin: 20px;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th {
            background: #f7d6e0;
            padding: 12px;
            text-align:center;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #f1e3e7;
            text-align: center;
        }
        tr:nth-child(even) td { background: #fef1f4; }
        tr:nth-child(odd) td { background: #fff; }
        code {
            color: #a64d79;
            background: #fff0f6;
            padding: 2px 5px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h2>📂 PHP Files Handling Showcase</h2>

    <table>
        <tr><th>Example</th><th>Result</th></tr>
        <tr>
            <td><code>__DIR__</code></td>
            <td><?= $current_dir ?></td>
        </tr>
        <tr>
            <td><code>file_exists("posts/first.txt")</code></td>
            <td><?= $existCheck ?></td>
        </tr>
        <tr>
            <td><code>file_get_contents("posts/first.txt")</code></td>
            <td><?= $post ?></td>
        </tr>
        <tr>
            <td><code>fopen("test.txt", "r")</code> → baca isi</td>
            <td>
                <?php foreach ($lines as $line) { echo $line . "<br>"; } ?>
            </td>
        </tr>
        <tr>
            <td><code>fputcsv("export.csv")</code></td>
            <td>
                <?php foreach ($csvContent as $row) { echo $row . "<br>"; } ?>
            </td>
        </tr>
    </table>
</body>
</html>
