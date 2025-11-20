<?php 

try {
    $logEntry = date('Y-m-d H:i:s') . PHP_EOL;
    file_put_contents(__DIR__ . '/test.log', $logEntry, FILE_APPEND);
    die("Success");
} catch (\Throwable $th) {
    print_r($th);
}