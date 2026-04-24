<?php 
    require_once 'clover_com.php';
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $result = '';

    switch ($action) {
        case 'getCloverData':
            $result = getCloverData();
            break;
        case 'processPayment':
            $cloverToken = isset($_POST['cloverToken']) ? $_POST['cloverToken'] : '';
            $amount = isset($_POST['amount']) ? $_POST['amount'] : '';
            $result = processPayment($cloverToken, $amount);
            break;
    }

    echo $result;
?>