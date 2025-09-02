<?php
declare(strict_types=1);

// ==================== Enumerations Table ====================

echo "<!DOCTYPE html><html><head><title>PHP Enumerations</title>";
echo "<style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
      </style></head><body>";

echo "<h2 style='text-align:center'>PHP Enumerations Output</h2>";
echo "<table>";
echo "<tr><th>Enum Example</th><th>Output</th></tr>";

// 1. Basic enum declaration
enum InvoiceStatus
{
    case Sent;
    case Paid;
    case Cancelled;
}

function printInvoiceStatus(InvoiceStatus $status): string
{
    return $status->name;
}

$result = printInvoiceStatus(InvoiceStatus::Sent);
echo "<tr><td>Basic enum</td><td>$result</td></tr>";

// 2. Enum with explicit values and public method
enum InvoiceStatusWithValue : int
{
    case Sent = 0;
    case Paid = 1;
    case Cancelled = 2;

    public function text(): string
    {
        return match ($this) {
            self::Sent => 'Sent',
            self::Paid => 'Paid',
            self::Cancelled => 'Cancelled'
        };
    }
}

function getInvoiceStatus(InvoiceStatusWithValue $status): string
{
    return $status->text() . " (" . $status->value . ")";
}

$result = getInvoiceStatus(InvoiceStatusWithValue::Paid);
echo "<tr><td>Enum with value & method</td><td>$result</td></tr>";

echo "</table></body></html>";
