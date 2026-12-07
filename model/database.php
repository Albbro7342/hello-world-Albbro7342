<?php
// Model: database connection.
require_once __DIR__ . '/../config.php';

const CUSTOMER_ID = 1;   // No login yet, so every visitor uses the default customer.

try {
    $db = new PDO(DB_DSN, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());   // Log the real error, don't show it.
    $error_message = 'Sorry, the store could not connect to the database. Please try again later.';
    include __DIR__ . '/../view/error.php';
    exit();
}
