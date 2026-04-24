<?php
    mysqli_report(MYSQLI_REPORT_STRICT);
    header('Content-Type: text/html; charset=UTF-8');

    try {
        $dbhi = new mysqli("localhost", "root", "", "clover");
        $dbhi->set_charset("utf8mb4");
    } catch (mysqli_sql_exception $e) {

        http_response_code(500);

        echo json_encode([
            'status' => 'error',
            'type' => 'db',
            'message' => 'Database connection failed'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
?>
