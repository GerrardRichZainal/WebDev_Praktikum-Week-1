<?php
declare(strict_types=1);

// ==================== Error Handling in PHP ====================

// Example condition
$someCondition = true;

// 1. Throw an error manually
try {
    if ($someCondition) {
        throw new Exception('Data format error');
    }
} catch (Exception $e) {
    echo "Caught an exception: " . $e->getMessage() . "<br>";
}

// 2. Catching an error from a function
// Example class with a method
class Database {
    public function checkData($data) {
        if (!is_array($data)) {
            throw new Exception("Invalid data type, array expected");
        }
        return true;
    }
}

$db = new Database();
$data = "invalid data"; // purposely wrong

try {
    $db->checkData($data);
} catch (Exception $e) {
    echo "Caught an exception from Database: " . $e->getMessage();
}
