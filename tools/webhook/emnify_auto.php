<?php

include '../../init.php';
include '../../func/fn_common.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function getSimStats($sim_id, $authToken) {
    $url = "https://cdn.emnify.net/api/v1/sim/$sim_id/stats";
    
    $authorization = "Authorization: Bearer $authToken"; // Insert your actual token here
    $headers = [
        'accept: application/json',
        $authorization,
    ];

    // Initialize cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute the request and decode the response
    $response = curl_exec($ch);
    $data = json_decode($response, true);

    curl_close($ch);

    // Return the desired data
    return [
        'current_month' => $data['current_month']['data']['volume'] ?? 0,
        'last_month' => $data['last_month']['data']['volume'] ?? 0
    ];
}
function getAuthToken($app_token) {
    $url = 'https://cdn.emnify.net/api/v1/authenticate';

    // Prepare the payload with the application token
    $data = json_encode([
        'application_token' => $app_token
    ]);

    // Set up the HTTP headers
    $headers = [
        'Accept: application/json',
        'Content-Type: application/json',
    ];

    // Initialize cURL
    $ch = curl_init($url);

    // Set cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    // Execute the request
    $response = curl_exec($ch);

    // Check for cURL errors
    if (curl_errno($ch)) {
        echo 'cURL error: ' . curl_error($ch);
        curl_close($ch);
        return null;
    }

    // Close the cURL session
    curl_close($ch);

    // Decode the response
    $responseData = json_decode($response, true);
    echo "<pre>";
    print_r($responseData);
    echo "</pre>";
    // Return the auth_token from the response if available
    if (isset($responseData['auth_token'])) {
        return $responseData['auth_token'];
    } else {
        return null;
    }
}
function getSimId($iccid, $authToken) {
    // API endpoint URL
    $url = 'https://cdn.emnify.net/api/v1/sim?q=iccid_with_luhn%3A' . urlencode($iccid) . '&per_page=1';
    
    // Set up the HTTP headers
    $headers = [
        "Authorization: Bearer $authToken",
        "Accept: application/json"
    ];
    
    // Initialize cURL
    $ch = curl_init($url);
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    
    // Execute the request and get the response
    $response = curl_exec($ch);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        echo 'cURL error: ' . curl_error($ch);
        curl_close($ch);
        return null;
    }
    
    // Close the cURL session
    curl_close($ch);
    
    // Decode the response (JSON)
    $data = json_decode($response, true);
    
    // echo "<pre>";
    // print_r($data);
    // echo "</pre>";
    // Check if the response is valid and contains SIM data
    if (!empty($data) && isset($data[0]['id'])) {
        // Return the SIM ID
        return $data[0];
    }
    
    // If no SIM found, return null
    return null;
}

if(isset($_REQUEST['imei'])){
    $emnify = @file_get_contents("emnify.json");
if ($emnify === false) {
    die("Error reading emnify.json");
}

$emnify = json_decode($emnify, true);
if (!$emnify) {
    $emnify = [];
}

// Check if the token has expired or is missing
if (!isset($emnify['time']) || $emnify['time'] < time() - 3600) {
    // Authorization token (replace with a valid token or handle securely)
    $token = "eyJhbGciOiJIUzM4NCJ9.eyJhdWQiOiJcL2FwaVwvdjFcL2FwcGxpY2F0aW9uX3Rva2VuIiwic3ViIjoiaW5mb0BlLXRlY2hzaG9wLmNvbSIsImVzYy5hcHBzZWNyZXQiOiIwMDJlOTY2ZS1kMmNhLTQ3ZTctYWY1OS1jNTNmNDA3NDU2YzUiLCJlc2MuYXBwIjoxMzQ1NCwiZXNjLnVzZXIiOjE5NDMyNywiZXNjLm9yZyI6MTk1MiwiZXNjLm9yZ05hbWUiOiJlLXRlY2hzaG9wIiwiaXNzIjoic3BjLWZyb250ZW5kMDAxQHNwYy1mcm9udGVuZCIsImlhdCI6MTcyODgzMDMxOH0.VvXDuxTYEAnZgPooSaoxsrPObqPEgmIoKT-9gOvdQOnVJwab_qGbDARuNZzVJwry";
    $authToken = getAuthToken($token);  // Assuming getAuthToken() is defined

    // Output the new token
    echo "Token: " . $authToken;

    // Prepare the data for the new token and timestamp
    $data = [
        "token" => $authToken,
        "time" => time()
    ];

    // Ensure the file is writable before updating it
    if (!is_writable("emnify.json")) {
        die("emnify.json is not writable");
    }

    // Save the new token and timestamp
    if (file_put_contents("emnify.json", json_encode($data, JSON_PRETTY_PRINT)) === false) {
        die("Failed to write to emnify.json");
    }
} else {
    // Token is still valid, use the existing one
    $authToken = $emnify['token'];
}

    $user_id_sql = "SELECT * FROM gs_objects WHERE imei = '{$_REQUEST['imei']}'";
    $user_result = mysqli_query($ms, $user_id_sql);
    while($row = mysqli_fetch_assoc($user_result)){
        $sim_number = $row['sim_number'];
        $sim = getSimId($sim_number, $authToken);
        $sim_id = $sim['id'];
        if($sim_id){
            
        echo "<pre>";
        echo "Sim ID for($sim_number): " . $sim_id . "<br>";
        echo "Sim Status for($sim_number): " . $sim['status']['description'] . "<br>";
        echo "<br>";
            $volume = getSimStats($sim_id, $authToken);
            if($volume){
                print_r($volume);
                $time = time();
                $sw = "UPDATE gs_objects SET sim_status = '{$sim['status']['description']}',data_volume = '{$volume['current_month']}', data_connection_time = '$time' WHERE imei = '{$_REQUEST['imei']}'";
    if(mysqli_query($ms,$sw)){
    }
            }
        }else{
            $sim_number = substr($sim_number, 0, -1);

            $sim = getSimId($sim_number, $authToken);
            $sim_id = $sim['id'];
            echo "<pre>";
            echo "Sim ID for($sim_number): " . $sim_id;
            echo "Sim Status for($sim_number): " . $sim['status']['description'];
            echo "<br>";
            if($sim_id){
            $volume = getSimStats($sim_id, $authToken);
            if($volume){
                print_r($volume);
                $time = time();
                $sw = "UPDATE gs_objects SET sim_status = '{$sim['status']['description']}',data_volume = '{$volume['current_month']}', data_connection_time = '$time' WHERE imei = '{$_REQUEST['imei']}'";
    if(mysqli_query($ms,$sw)){
    }
            }
        }
        }
    }
}