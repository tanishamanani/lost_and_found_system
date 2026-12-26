<?php
// db_connection.php

mysqli_report(MYSQLI_REPORT_OFF);

$servername = "sql107.infinityfree.com";
$username   = "if0_43780071";
$dbname     = "if0_43780071_lfsdb";
$password   = "";

// Load database.default.password from local private .env file
$envCandidates = [
    __DIR__ . '/.env',
    dirname(__DIR__) . '/.env',
];

foreach ($envCandidates as $envPath) {
    if (is_file($envPath) && is_readable($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines !== false) {
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || $trimmed[0] === '#') {
                    continue;
                }
                if (strpos($trimmed, '=') === false) {
                    continue;
                }
                list($key, $value) = explode('=', $trimmed, 2);
                if (trim($key) === 'database.default.password') {
                    $password = trim($value);
                    // Remove optional surrounding quotes
                    if (strlen($password) >= 2) {
                        $first = $password[0];
                        $last  = $password[strlen($password) - 1];
                        if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                            $password = substr($password, 1, -1);
                        }
                    }
                    break 2;
                }
            }
        }
    }
}

if ($password === "") {
    error_log("Database configuration error: database.default.password is missing or empty.");
    http_response_code(500);
    die("Database connection unavailable. Please try again later.");
}

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    http_response_code(500);
    die("Database connection unavailable. Please try again later.");
}
?>
