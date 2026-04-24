<?php 
    require_once '../db_info.php';
    require_once '../vendor/autoload.php';
    use Dotenv\Dotenv;

    $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();

    function getCloverData() {
        global $dbhi;
        $QRY = "
            SELECT 
                access_token,
                at_expires_at,
                refresh_token,
                rt_expires_at
            FROM global_settings
            WHERE id = 0
        ";
        $query = $dbhi->query($QRY) or die("Database query failed: " . $dbhi->error);
                
        if ($query->num_rows <= 0)  return null;

        $row = $query->fetch_assoc();
        $at_expires_at = strtotime($row['at_expires_at']);

        if ($at_expires_at < time()) {
            $refresh_result = getRefreshToken($row['refresh_token']);
            $new_access_token = $refresh_result['access_token'];
            $new_at_expires_at = date('Y-m-d H:i:s', time() + $refresh_result['expires_in']);
            $new_refresh_token = $refresh_result['refresh_token'];
            $new_rt_expires_at = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60)); // Assuming refresh token expires in 30 days
            saveNewTokens($new_access_token, $new_at_expires_at, $new_refresh_token, $new_rt_expires_at);
        }

        return json_encode([
            'access_token' => $row['access_token'],
            'at_expires_at' => $row['at_expires_at'],
            'refresh_token' => $row['refresh_token'],
            'rt_expires_at' => $row['rt_expires_at']
        ]);
    }

    function getRefreshToken($refresh_token) {
        $client_id = $_ENV['CLOVER_CLIENT_ID']; // or hardcode if needed

        $url = "https://apisandbox.dev.clover.com/oauth/v2/refresh";

        $data = [
            "client_id" => $client_id,
            "refresh_token" => $refresh_token
        ];

        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/x-www-form-urlencoded"
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            die("cURL error: " . curl_error($ch));
        }

        curl_close($ch);

        // Decode response
        $result = json_decode($response, true);
        return $result;
    }

    function saveNewTokens($access_token, $at_expires_at, $refresh_token, $rt_expires_at) {
        global $dbhi;
        $QRY = "
            UPDATE global_settings
            SET 
                access_token = '$access_token',
                at_expires_at = '$at_expires_at',
                refresh_token = '$refresh_token',
                rt_expires_at = '$rt_expires_at'
            WHERE id = 0
        ";
        $dbhi->query($QRY) or die("Database update failed: " . $dbhi->error);
        return true;
    }

    
    function processPayment($token, $amount) {
        // Validate token and amount
        if (empty($token) || empty($amount)) {
            return json_encode([
                'success' => false,
                'message' => 'Token and amount are required'
            ]);
        }

        if (!is_numeric($amount) || floatval($amount) <= 0) {
            return json_encode([
                'success' => false,
                'message' => 'Invalid amount'
            ]);
        }

        // Call Clover API to create charge
        $bearerToken = $_ENV['CLOVER_BEARER_TOKEN']; // Store this securely in your .env file
        $apiUrl = 'https://scl-sandbox.dev.clover.com/v1/charges';
        
        $postData = [
            "amount" => $amount,
            "currency" => "USD",
            "source" => $token
        ];

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $bearerToken,
            'Accept: application/json',
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            return json_encode([
                'success' => false,
                'message' => 'cURL Error: ' . $curlError
            ]);
        }

        $responseData = json_decode($response, true);

        if ($httpCode == 201 || $httpCode == 200) {
            return json_encode([
                'success' => true,
                'message' => 'Payment processed successfully',
                'chargeId' => $responseData['id'] ?? null,
                'data' => $responseData
            ]);
        } else {
            return json_encode([
                'success' => false,
                'message' => $responseData['message'] ?? 'Charge creation failed',
                'httpCode' => $httpCode,
                'response' => $responseData
            ]);
        }
    }
?>