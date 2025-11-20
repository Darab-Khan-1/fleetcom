<?php
function getSimStats($simId, $token) {
    // Initialize a cURL session
    $ch = curl_init();

    // Set the URL for the request
    $url = "https://cdn.emnify.net/api/v1/sim/" . $simId . "/stats";
    curl_setopt($ch, CURLOPT_URL, $url);

    // Set the HTTP method to GET
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

    // Set the headers
    $headers = [
        'Accept: application/json',
        'Authorization: Bearer ' . $token
    ];
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    // Return the response instead of outputting it directly
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute the request
    $response = curl_exec($ch);

    // Check for errors
    if (curl_errno($ch)) {
        echo 'cURL Error: ' . curl_error($ch);
        return null;
    }

    // Close the cURL session
    curl_close($ch);

    // Decode the JSON response
    return json_decode($response, true);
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

    // Return the auth_token from the response if available
    if (isset($responseData['auth_token'])) {
        return $responseData['auth_token'];
    } else {
        return null;
    }
}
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
    $token = getAuthToken($token);  // Assuming getAuthToken() is defined

    // Output the new token
    echo "Token: " . $token;

    // Prepare the data for the new token and timestamp
    $data = [
        "token" => $token,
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
    $token = $emnify['token'];
}
$data = json_decode(file_get_contents('php://input'), true);

// Save incoming data to debug file (optional, for troubleshooting)
file_put_contents("debug.json", json_encode($data, JSON_PRETTY_PRINT));

// Check if 'sim' and 'volume' keys exist in the incoming data
if (isset($data['sim']['id'])) {
    $sim_id = $data['sim']['iccid'];


    $sim_unique_id = $data['sim']['id'];
    $dataMonth = getSimStats($sim_unique_id, $token);

    // Check if 'current_month' and 'data' keys exist before accessing 'volume'
    $volume = $dataMonth['current_month']['data']['volume'] ?? null;

    if ($volume == null) {
        exit(); // Exit if volume is null
    }

    // Get other required data
    $cost = $data['cost'] ?? null;
    $cost_currency = $data['currency']['code'] ?? null;

    include '../../init.php';
    include '../../func/fn_common.php';

    // SQL query to get records with matching SIM number
    $sql = "SELECT * FROM gs_objects WHERE sim_number LIKE '%$sim_id%'";
    $r = mysqli_query($ms, $sql);

    // Check if any rows were returned
    if (mysqli_num_rows($r) < 1) {
        // If no rows, try again with a modified sim_id (trim last character)
        exit();
    }

    // Update records for each matching row
    while ($row = mysqli_fetch_assoc($r)) {
        $time = date('Y-m-d H:i:s');
        $sw = "UPDATE gs_objects SET data_volume = '$volume', data_cost = '$cost', data_cost_currency = '$cost_currency', data_connection_time = '$time' WHERE imei = '{$row['imei']}'";

        // Execute the update query
        if (mysqli_query($ms, $sw)) {
            // Optionally log successful update or take action here
        }
    }
} else {
    // If required keys are missing, log an error or handle the case accordingly
    // file_put_contents('error.log', 'Missing data keys: sim or volume in webhook data.\n', FILE_APPEND);
}
