<?php
if (isset($_GET['lat']) && isset($_GET['lng'])) {
    $lat = $_GET['lat'];
    $lng = $_GET['lng'];

    // OpenElevation API URL
    $url = "https://api.opentopodata.org/v1/test-dataset?locations=" . $lat . "," . $lng;

    // Initialize cURL session to make the request to the API
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute the cURL session and fetch data
    $response = curl_exec($ch);

    // Close the cURL session
    curl_close($ch);

    // Return the API response as JSON to the front-end
    header('Content-Type: application/json');
    echo $response;
} else {
    echo json_encode(["error" => "Latitude and longitude are required"]);
}
?>
