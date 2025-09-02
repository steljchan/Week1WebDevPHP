<?php
// =================================================
// Enum Declaration (basic)
// =================================================
enum InvoiceStatusBasic
{
    case Sent;
    case Paid;
    case Cancelled;
}

// Function using enum type
function printInvoiceStatus(InvoiceStatusBasic $status)
{
    return $status->name;
}

// Run example
$result1 = printInvoiceStatus(InvoiceStatusBasic::Sent); // "Sent"

// =================================================
// Enum with return value and public function
// =================================================
enum InvoiceStatus : int
{
    case Sent = 0;
    case Paid = 1;
    case Cancelled = 2;

    public function text() : string
    {
        return match ($this) {
            self::Sent => 'Sent',
            self::Paid => 'Paid',
            self::Cancelled => 'Cancelled'
        };
    }
}

function getInvoiceStatus(InvoiceStatus $status)
{
    // gabungkan text() dan value
    return $status->text() . " (" . $status->value . ")";
}

// Run example
$result2 = getInvoiceStatus(InvoiceStatus::Paid); // "Paid (1)"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Enum Showcase</title>
    <style>
        body {
            background: #fdf7f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        th {
            background: #f8d7e8;
            padding: 14px;
            font-size: 18px;
            color: #333;
            text-align: center;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #f3e0eb;
            text-align: center;
        }
        tr:nth-child(even) td {
            background: #fef1f7;
        }
        tr:nth-child(odd) td {
            background: #fff;
        }
        h2 {
            text-align:center;
            color:#cc6699;
            margin-top: 20px;
        }
        code {
            color: #b30059;
            background: #fff0f6;
            padding: 3px 6px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <h2>🌸 Enumerations 🌸</h2>
    <table>
        <tr>
            <th>Example</th>
            <th>Result</th>
        </tr>
        <tr>
            <td><code>printInvoiceStatus(InvoiceStatusBasic::Sent)</code></td>
            <td><?= $result1 ?></td>
        </tr>
        <tr>
            <td><code>getInvoiceStatus(InvoiceStatus::Paid)</code></td>
            <td><?= $result2 ?></td>
        </tr>
    </table>
</body>
</html>
