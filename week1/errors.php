<?php
// ============================================
// Errors Example in PHP
// ============================================

// Variabel contoh
$someCondition = true;
$data = null;

// Class DB palsu untuk contoh
class DB {
    public function checkData($data) {
        if ($data === null) {
            throw new Exception("❌ Data tidak boleh kosong");
        }
        return "✅ Data valid";
    }
}

$db = new DB();

$errorMessage = "";
$checkResult = "";

try {
    // Throw Error manual
    if ($someCondition) {
        throw new Exception('⚠️ Data format error (manual throw)');
    }

    // Kalau lolos, cek data
    $checkResult = $db->checkData($data);

} catch (Exception $e) {
    // Tangkap error
    $errorMessage = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Errors Example</title>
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
            width: 70%;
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
        .ok { color: #3c763d; font-weight: bold; }
        .err { color: #a94442; font-weight: bold; }
    </style>
</head>
<body>
    <h2>⚡ Errors Handling </h2>

    <table>
        <tr><th>Example</th><th>Result</th></tr>
        <tr>
            <td><code>throw new Exception('Data format error')</code></td>
            <td class="err"><?= $errorMessage ?: "Tidak error" ?></td>
        </tr>
        <tr>
            <td><code>$db->checkData($data)</code></td>
            <td class="<?= $checkResult ? 'ok' : 'err' ?>">
                <?= $checkResult ?: "Tidak dieksekusi karena sudah error" ?>
            </td>
        </tr>
        <tr>
            <td><code>$e->getMessage()</code></td>
            <td class="err"><?= $errorMessage ?></td>
        </tr>
    </table>
</body>
</html>
